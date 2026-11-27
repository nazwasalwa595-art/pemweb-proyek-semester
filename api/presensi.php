<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/helpers/auth.php';

date_default_timezone_set('Asia/Makassar'); // WITA, sama dengan input datetime-local guru

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $method = $_SERVER['REQUEST_METHOD'];

    // ---------- GET: riwayat (siswa) / rekap per sesi (guru) ----------
    if ($method === 'GET') {
        requireLogin();
        $uid  = (int)$_SESSION['user_id'];
        $role = $_SESSION['role'] ?? '';

        if ($role === 'guru') {
            $sesiId = filter_var($_GET['sesi_id'] ?? null, FILTER_VALIDATE_INT);
            if ($sesiId === false || $sesiId === null || $sesiId <= 0) {
                respond(400, ['success' => false, 'message' => 'Parameter sesi_id wajib disertakan!']);
            }

            $stmt = db()->prepare('SELECT id, nama_sesi FROM sesi_qr WHERE id = :id AND created_by = :uid LIMIT 1');
            $stmt->execute(['id' => $sesiId, 'uid' => $uid]);
            $sesi = $stmt->fetch();
            if (!$sesi) {
                respond(404, ['success' => false, 'message' => 'Sesi tidak ditemukan atau bukan milik Anda.']);
            }

            $stmt = db()->prepare(
                'SELECT u.username, u.nama, p.status, p.waktu_absen
                 FROM presensi_qr p JOIN users u ON u.id = p.user_id
                 WHERE p.sesi_id = :sid ORDER BY p.waktu_absen ASC'
            );
            $stmt->execute(['sid' => $sesiId]);
            $rows = $stmt->fetchAll();

            respond(200, ['success' => true, 'sesi' => $sesi, 'count' => count($rows), 'data' => $rows]);
        }

        // siswa
        $stmt = db()->prepare(
            'SELECT p.id, p.status, p.waktu_absen, s.nama_sesi, s.kategori
             FROM presensi_qr p JOIN sesi_qr s ON s.id = p.sesi_id
             WHERE p.user_id = :uid ORDER BY p.waktu_absen DESC LIMIT 100'
        );
        $stmt->execute(['uid' => $uid]);
        $riwayat = $stmt->fetchAll();

        $stmt = db()->prepare('SELECT status, COUNT(*) AS total FROM presensi_qr WHERE user_id = :uid GROUP BY status');
        $stmt->execute(['uid' => $uid]);
        $ringkasan = ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $ringkasan[$row['status']] = (int)$row['total'];
        }

        respond(200, ['success' => true, 'ringkasan' => $ringkasan, 'data' => $riwayat]);
    }

    // ---------- POST: siswa mengirim presensi ----------
    if ($method === 'POST') {
        requireRole(['siswa']);

        $input = json_decode((string)file_get_contents('php://input'), true);
        $input = is_array($input) ? $input : [];

        $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['csrf_token'] ?? null);
        verifyCsrfToken(is_string($csrf) ? $csrf : null);

        $kode   = trim((string)($input['kode_qr'] ?? ''));
        $status = trim((string)($input['status'] ?? 'Hadir'));

        if ($kode === '' || mb_strlen($kode) > 50 || !in_array($status, ['Hadir', 'Izin', 'Sakit'], true)) {
            respond(422, ['success' => false, 'message' => 'Kode sesi wajib diisi (maks 50 karakter) dan status harus Hadir/Izin/Sakit.']);
        }

        $stmt = db()->prepare('SELECT id, nama_sesi, berlaku_sampai FROM sesi_qr WHERE kode_qr = :kode LIMIT 1');
        $stmt->execute(['kode' => $kode]);
        $sesi = $stmt->fetch();

        if (!$sesi) {
            respond(404, ['success' => false, 'message' => 'Kode sesi QR tidak ditemukan.']);
        }
        if (strtotime((string)$sesi['berlaku_sampai']) < time()) {
            respond(410, ['success' => false, 'message' => 'Sesi sudah berakhir, presensi ditutup.']);
        }

        try {
            $stmt = db()->prepare('INSERT INTO presensi_qr (sesi_id, user_id, status) VALUES (:sid, :uid, :status)');
            $stmt->execute(['sid' => (int)$sesi['id'], 'uid' => (int)$_SESSION['user_id'], 'status' => $status]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                respond(409, ['success' => false, 'message' => 'Anda sudah melakukan presensi pada sesi ini.']);
            }
            throw $e;
        }

        respond(201, ['success' => true, 'message' => 'Presensi sesi "' . $sesi['nama_sesi'] . '" berhasil dicatat!']);
    }

    header('Allow: GET, POST');
    respond(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
} catch (Throwable $e) {
    error_log('Presensi API Error: ' . $e->getMessage());
    respond(500, ['success' => false, 'message' => 'Terjadi kesalahan internal pada server']);
}