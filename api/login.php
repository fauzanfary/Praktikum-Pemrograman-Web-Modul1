<?php
declare(strict_types=1);

/**
 * Endpoint Login Pengguna (Modul 12 Langkah 2 & 3)
 * Method: POST
 * Payload: { "email": "...", "password": "..." }
 */

require_once __DIR__ . '/middleware.php';
require_once dirname(__DIR__) . '/config/database.php';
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
            'message' => 'Method tidak diizinkan. Gunakan POST untuk login.',
            'fields'  => []
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

try {
    $rawBody = file_get_contents('php://input');
    $payload = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($payload)) {
        throw new InvalidArgumentException('Payload harus berupa object JSON.');
    }

    $email = trim((string)($payload['email'] ?? ''));
    $password = (string)($payload['password'] ?? '');

    if ($email === '' || $password === '') {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'error'  => [
                'code'    => 400,
                'message' => 'Email dan password wajib diisi.',
                'fields'  => [
                    'email'    => $email === '' ? 'Wajib diisi' : null,
                    'password' => $password === '' ? 'Wajib diisi' : null
                ]
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    $pdo = db();
    $stmt = $pdo->prepare('SELECT id, nama, email, password_hash, role FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    // Verifikasi password dengan password_verify() (Modul 12 Langkah 2)
    if (!$user || !password_verify($password, (string)$user['password_hash'])) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'error'  => [
                'code'    => 401,
                'message' => 'Email atau kata sandi tidak cocok.',
                'fields'  => ['credentials' => 'Invalid email or password']
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // Inisialisasi Cookie Session Aman (Modul 12 Langkah 3)
    startSecureSession();

    // Regenerasi session ID untuk mencegah serangan Session Fixation
    session_regenerate_id(true);

    // Simpan state login ke $_SESSION
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = (string)$user['role'];
    $_SESSION['nama']    = (string)$user['nama'];
    $_SESSION['email']   = (string)$user['email'];

    http_response_code(200);
    echo json_encode([
        'status'  => 'success',
        'message' => 'Login berhasil.',
        'data'    => [
            'id'    => (int)$user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role']
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;

} catch (JsonException $e) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'error'  => [
            'code'    => 400,
            'message' => 'Format JSON tidak valid.',
            'fields'  => ['body' => $e->getMessage()]
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
} catch (Throwable $e) {
    error_log("[LOGIN ERROR] " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'error'  => [
            'code'    => 500,
            'message' => 'Terjadi kesalahan pada server basis data.',
            'fields'  => []
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

