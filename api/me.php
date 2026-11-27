<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/helpers/auth.php';

header('Content-Type: application/json; charset=utf-8');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    requireLogin();

    $stmt = db()->prepare('SELECT id, username, nama, email, peran FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => (int)$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION = [];
        session_destroy();
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized: akun tidak ditemukan'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $user['role'] = $_SESSION['role'];

    http_response_code(200);
    echo json_encode([
        'success'    => true,
        'csrf_token' => getCsrfToken(),
        'data'       => $user
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('Me API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan internal pada server'], JSON_UNESCAPED_UNICODE);
}