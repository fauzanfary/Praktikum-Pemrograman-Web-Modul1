<?php
declare(strict_types=1);

require_once __DIR__ . '/middleware.php';
applyApiMiddleware();

http_response_code(200);

echo json_encode([
    'app'       => $_ENV['APP_NAME'] ?? 'REST API Pemweb OBE',
    'env'       => $_ENV['APP_ENV'] ?? 'local',
    'php'       => PHP_VERSION,
    'message'   => 'Selamat datang di REST API Pemweb OBE (PHP 8.4)',
    'endpoints' => [
        'GET /api/index.php',
        'GET /api/health.php',
        'GET /api/alats.php',
        'POST /api/alats.php'
    ]
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
