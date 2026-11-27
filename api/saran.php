<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$jsonFile = __DIR__ . '/../data/users.json';

// 1. GET - Daftar saran (tanpa email, demi privasi)
if ($method === 'GET') {
    $data = [];
    if (file_exists($jsonFile)) {
        $data = json_decode((string)file_get_contents($jsonFile), true) ?? [];
    }

    $publik = array_map(
        static fn(array $r): array => [
            'id'         => $r['id'] ?? null,
            'nama'       => $r['nama'] ?? '',
            'saran'      => $r['saran'] ?? '',
            'created_at' => $r['created_at'] ?? null,
        ],
        $data
    );

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Data saran AbsensiQR berhasil dimuat',
        'total'   => count($publik),
        'data'    => $publik
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// 2. POST - Terima & validasi saran baru
if ($method === 'POST') {
    try {
        $payload = json_decode(
            (string)file_get_contents('php://input'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Format payload JSON tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!is_array($payload)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Body request JSON harus berupa object'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $nama  = trim((string)($payload['nama'] ?? ''));
    $email = trim((string)($payload['email'] ?? ''));
    $saran = trim((string)($payload['saran'] ?? ''));

    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'error' => 'Nama wajib diisi minimal 3 karakter dan maksimal 100 karakter'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'error' => 'Format email tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (mb_strlen($saran) < 10 || mb_strlen($saran) > 1000) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'error' => 'Saran harus 10 sampai 1000 karakter'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $currentData = [];
    if (file_exists($jsonFile)) {
        $currentData = json_decode((string)file_get_contents($jsonFile), true) ?? [];
    }

    $newItem = [
        'id'         => count($currentData) > 0 ? end($currentData)['id'] + 1 : 1,
        'nama'       => $nama,
        'email'      => $email,
        'saran'      => $saran,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $currentData[] = $newItem;
    file_put_contents(
        $jsonFile,
        json_encode($currentData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Saran Anda berhasil tersimpan di server AbsensiQR!',
        'data'    => ['id' => $newItem['id'], 'nama' => $nama, 'saran' => $saran]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

header('Allow: GET, POST');
http_response_code(405);
echo json_encode([
    'success' => false,
    'error' => 'Method tidak diizinkan untuk endpoint saran'
], JSON_UNESCAPED_UNICODE);