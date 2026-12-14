<?php
declare(strict_types=1);

require_once __DIR__ . '/middleware.php';
require_once dirname(__DIR__) . '/src/AuthHelper.php';

applyApiMiddleware();

$method = strtoupper(trim($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($method !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

$token = generateCsrfToken();

http_response_code(200);
echo json_encode([
    'status'     => 'success',
    'csrf_token' => $token
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;
