<?php
declare(strict_types=1);

require_once __DIR__ . '/middleware.php';
applyApiMiddleware();

$method = strtoupper(trim($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if ($method === 'GET') {
    http_response_code(200);
    echo json_encode([
        'status'    => 'ok',
        'service'   => $_ENV['APP_NAME'] ?? 'REST API Pemweb OBE',
        'env'       => $_ENV['APP_ENV'] ?? 'local',
        'timestamp' => date('c'),
        'php'       => PHP_VERSION
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Method selain GET ditolak (405 Method Not Allowed)
header('Allow: GET');
http_response_code(405);
echo json_encode([
    'status'  => 'error',
    'error'   => 'Method tidak diizinkan. Gunakan GET.'
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;
