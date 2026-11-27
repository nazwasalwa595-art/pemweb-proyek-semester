<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/helpers/auth.php';

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function normalizeDeadline(string $value): ?string
{
    foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i', 'Y-m-d H:i:s'] as $format) {
        $d = DateTime::createFromFormat($format, $value);
        if ($d !== false && $d->format($format) === $value) {
            return $d->format('Y-m-d H:i:s');
        }
    }
    return null;
}

/** Validasi + normalisasi input sesi. Menghentikan request dengan 422 bila tidak valid. */
function readSesiInput(array $input): array
{
    $nama     = trim((string)($input['nama_sesi'] ?? ''));
    $kode     = trim((string)($input['kode_qr'] ?? ''));
    $kategori = trim((string)($input['kategori'] ?? ''));
    $berlaku  = normalizeDeadline(trim((string)($input['berlaku_sampai'] ?? '')));

    if (
        $nama === '' || mb_strlen($nama) > 100 ||
        $kode === '' || mb_strlen($kode) > 50 || !preg_match('/^[A-Za-z0-9_\-]+$/', $kode) ||
        $kategori === '' || mb_strlen($kategori) > 50 ||
        $berlaku === null
    ) {
        respond(422, [
            'success' => false,
            'message' => 'Input tidak valid! Semua kolom wajib diisi (nama maks 100 karakter, kode QR maks 50 karakter huruf/angka/-/_, batas waktu berformat tanggal-jam).'
        ]);
    }

    return ['nama_sesi' => $nama, 'kode_qr' => $kode, 'kategori' => $kategori, 'berlaku_sampai' => $berlaku];
}

function assertOwnsSesi(int $id, int $uid): void
{
    $stmt = db()->prepare('SELECT id FROM sesi_qr WHERE id = :id AND created_by = :uid LIMIT 1');
    $stmt->execute(['id' => $id, 'uid' => $uid]);
    if (!$stmt->fetch()) {
        respond(404, ['success' => false, 'message' => 'Sesi tidak ditemukan atau bukan milik Anda.']);
    }
}

function executeUnique(PDOStatement $stmt, array $params): void
{
    try {
        $stmt->execute($params);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            respond(409, ['success' => false, 'message' => 'Kode QR sudah dipakai, gunakan kode lain.']);
        }
        throw $e;
    }
}

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;

    $input = json_decode((string)file_get_contents('php://input'), true);
    $input = is_array($input) ? $input : [];

    // Semua method: wajib login sebagai guru (GET juga, agar kode QR tidak bocor)
    requireRole(['guru']);
    $uid = (int)$_SESSION['user_id'];

    // Mutasi: wajib CSRF token
    if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
        $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['csrf_token'] ?? null);
        verifyCsrfToken(is_string($csrf) ? $csrf : null);
    }

    if ($method === 'GET') {
        $search = trim((string)($_GET['q'] ?? ''));
        if ($search !== '') {
            $stmt = db()->prepare(
                'SELECT * FROM sesi_qr WHERE created_by = :uid
                 AND (nama_sesi LIKE :s1 OR kode_qr LIKE :s2 OR kategori LIKE :s3) ORDER BY id DESC'
            );
            $like = '%' . $search . '%';
            $stmt->execute(['uid' => $uid, 's1' => $like, 's2' => $like, 's3' => $like]);
        } else {
            $stmt = db()->prepare('SELECT * FROM sesi_qr WHERE created_by = :uid ORDER BY id DESC');
            $stmt->execute(['uid' => $uid]);
        }
        $data = $stmt->fetchAll();
        respond(200, ['success' => true, 'count' => count($data), 'data' => $data]);
    }

    if ($method === 'POST') {
        $d = readSesiInput($input);
        $stmt = db()->prepare(
            'INSERT INTO sesi_qr (nama_sesi, kode_qr, kategori, berlaku_sampai, created_by)
             VALUES (:nama_sesi, :kode_qr, :kategori, :berlaku_sampai, :uid)'
        );
        executeUnique($stmt, $d + ['uid' => $uid]);
        respond(201, ['success' => true, 'message' => 'Sesi mata kuliah berhasil ditambahkan!', 'id' => (int)db()->lastInsertId()]);
    }

    if ($method === 'PUT' || $method === 'DELETE') {
        if ($id === null || $id === false || $id <= 0) {
            respond(400, ['success' => false, 'message' => 'ID Sesi wajib disertakan!']);
        }
        assertOwnsSesi($id, $uid);

        if ($method === 'PUT') {
            $d = readSesiInput($input);
            $stmt = db()->prepare(
                'UPDATE sesi_qr SET nama_sesi = :nama_sesi, kode_qr = :kode_qr, kategori = :kategori,
                 berlaku_sampai = :berlaku_sampai WHERE id = :id AND created_by = :uid'
            );
            executeUnique($stmt, $d + ['id' => $id, 'uid' => $uid]);
            respond(200, ['success' => true, 'message' => 'Sesi mata kuliah berhasil diperbarui!']);
        }

        $stmt = db()->prepare('DELETE FROM sesi_qr WHERE id = :id AND created_by = :uid');
        $stmt->execute(['id' => $id, 'uid' => $uid]);
        respond(200, ['success' => true, 'message' => 'Sesi mata kuliah berhasil dihapus!']);
    }

    header('Allow: GET, POST, PUT, DELETE');
    respond(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
} catch (Throwable $e) {
    error_log('Sesi API Error: ' . $e->getMessage());
    respond(500, ['success' => false, 'message' => 'Terjadi kesalahan internal pada server']);
}