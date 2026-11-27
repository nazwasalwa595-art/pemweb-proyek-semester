<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/helpers/auth.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $userModel = new User();
    $action = $_GET['action'] ?? '';
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    // ==========================================
    // ACTION 1: REGISTER AKUN BARU KE DB
    // ==========================================
    if ($action === 'register') {
        $username = trim((string)($input['username'] ?? ''));
        $nama     = trim((string)($input['nama'] ?? ''));
        $email    = trim((string)($input['email'] ?? ''));
        $password = (string)($input['password'] ?? '');
        $rawPeran = trim((string)($input['peran'] ?? 'Siswa/Mahasiswa'));

        if ($username === '' || $nama === '' || $email === '' || $password === '') {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Semua kolom pendaftaran wajib diisi'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (!preg_match('/^[0-9]{8,18}$/', $username)) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Username harus berupa angka 8–18 digit'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if (!preg_match("/^[a-zA-Z\s.']{3,100}$/", $nama)) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Nama 3–100 karakter, hanya huruf, spasi, titik, atau petik'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Format email tidak valid'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if (strlen($password) < 6 || strlen($password) > 72) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Kata sandi harus 6–72 karakter'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $roleLower = strtolower($rawPeran);
        $peran = (str_contains($roleLower, 'guru') || str_contains($roleLower, 'dosen')) ? 'Guru/Dosen' : 'Siswa/Mahasiswa';

        if ($userModel->findByUsername($username)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Username (NIP/NIM) sudah terdaftar!'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $userModel->register($username, $nama, $email, $password, $peran);

        http_response_code(201);
        echo json_encode(['success' => true, 'message' => 'Pendaftaran akun berhasil! Silakan login.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ==========================================
    // ACTION 2: LOGIN VIA DATABASE + SECURE SESSION + CSRF TOKEN
    // ==========================================
    if ($action === 'login') {
        $username = trim((string)($input['username'] ?? ''));
        $password = (string)($input['password'] ?? '');

        if ($username === '' || $password === '') {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Username dan kata sandi wajib diisi'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Username atau kata sandi salah!'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $roleStr = strtolower($user['peran']);
        $role = (str_contains($roleStr, 'guru') || str_contains($roleStr, 'dosen')) ? 'guru' : 'siswa';

        startSecureSession();
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $role;

        $csrfToken = getCsrfToken();

        http_response_code(200);
        echo json_encode([
            'success'    => true,
            'message'    => 'Login berhasil',
            'csrf_token' => $csrfToken,
            'data' => [
                'id'       => $user['id'],
                'username' => $user['username'],
                'nama'     => $user['nama'],
                'peran'    => $user['peran'],
                'role'     => $role
            ]
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ==========================================
    // ACTION 3: LOGOUT VIA POST (VERIFIKASI CSRF)
    // ==========================================
    if ($action === 'logout') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method logout harus POST'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['csrf_token'] ?? null);
        verifyCsrfToken(is_string($csrfHeader) ? $csrfHeader : null);

        startSecureSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'] ?? '',
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();

        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Logout berhasil'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Aksi autentikasi tidak valid'], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Auth API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server saat autentikasi'], JSON_UNESCAPED_UNICODE);
}