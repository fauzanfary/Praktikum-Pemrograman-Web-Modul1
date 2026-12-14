<?php
declare(strict_types=1);

/**
 * Endpoint Logout Pengguna (Modul 12 Langkah 6)
 * Mengosongkan session, menghapus cookie session, dan memanggil session_destroy()
 * Method: POST
 */

require_once __DIR__ . '/middleware.php';
require_once dirname(__DIR__) . '/src/AuthHelper.php';

applyApiMiddleware();

$method = strtoupper(trim($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($method !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'error'  => [
            'code'    => 405,
            'message' => 'Method tidak diizinkan. Logout harus menggunakan POST.',
            'fields'  => []
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

startSecureSession();

// 1. Kosongkan array $_SESSION
$_SESSION = [];

// 2. Hapus cookie session jika digunakan
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires'  => time() - 42000,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => (bool)$params['secure'],
            'httponly' => (bool)$params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]
    );
}

// 3. Hancurkan session di server
session_destroy();

http_response_code(200);
echo json_encode([
    'status'  => 'success',
    'message' => 'Logout berhasil. Sesi telah diakhiri.'
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;

