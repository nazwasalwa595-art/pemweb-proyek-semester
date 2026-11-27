<?php
declare(strict_types=1);

ini_set('display_errors', '0');

require_once dirname(__DIR__) . '/vendor/autoload.php';

if (file_exists(dirname(__DIR__) . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->load();
}

function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $host     = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $dbname   = $_ENV['DB_NAME'] ?? 'absensiqr_db';
        $username = $_ENV['DB_USER'] ?? 'root';
        $password = $_ENV['DB_PASS'] ?? '';

        try {
            $pdo = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            error_log('Database Connection Error: ' . $e->getMessage());
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Terjadi gangguan koneksi pada server'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    return $pdo;
}