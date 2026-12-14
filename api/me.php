<?php
declare(strict_types=1);

/**
 * Endpoint Profil User Login (Modul 12 Latihan 2)
 * Mengembalikan data profil user yang sedang aktif tanpa password hash
 * Method: GET
 */

require_once __DIR__ . '/middleware.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/src/AuthHelper.php';

applyApiMiddleware();

$method = strtoupper(trim($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($method !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'error'  => [
            'code'    => 405,
            'message' => 'Method tidak diizinkan. Gunakan GET.',
            'fields'  => []
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

try {
    // Wajib login (akan 401 jika belum login)
    $sessionUser = requireLogin();

    $pdo = db();
    $stmt = $pdo->prepare('SELECT id, nama, email, role, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $sessionUser['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'error'  => [
                'code'    => 404,
                'message' => 'Pengguna tidak ditemukan.',
                'fields'  => []
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // Pastikan tidak ada password_hash yang terekspos (Latihan 2)
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'data'   => [
            'id'         => (int)$user['id'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'created_at' => $user['created_at']
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;

} catch (Throwable $e) {
    error_log("[ME ERROR] " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'error'  => [
            'code'    => 500,
            'message' => 'Terjadi kesalahan pada server.',
            'fields'  => []
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

