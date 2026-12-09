<?php
declare(strict_types=1);

/**
 * Kirim respons JSON lalu hentikan eksekusi.
 * Sebelumnya fungsi ini ditulis ganda di api/sesi.php dan api/presensi.php.
 */
function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}
