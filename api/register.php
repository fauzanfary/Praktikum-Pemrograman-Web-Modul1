<?php
declare(strict_types=1);

/**
 * Endpoint Registrasi Akun Pengguna Baru (Tugas OBE Modul 12)
 * Method: POST
 * Payload: { "nama": "...", "email": "...", "password": "...", "role": "viewer|petugas|admin" }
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
            'message' => 'Method tidak diizinkan. Gunakan POST untuk registrasi.',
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

    $nama = trim((string)($payload['nama'] ?? ''));
    $email = trim((string)($payload['email'] ?? ''));
    $password = (string)($payload['password'] ?? '');
    $role = trim((string)($payload['role'] ?? 'viewer'));

    $errors = [];
    if ($nama === '' || mb_strlen($nama) < 3) {
        $errors['nama'] = 'Nama wajib diisi minimal 3 karakter.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if (mb_strlen($password) < 6) {
        $errors['password'] = 'Password minimal 6 karakter.';
    }

    $allowedRoles = ['admin', 'petugas', 'viewer'];
    if (!in_array($role, $allowedRoles, true)) {
        $errors['role'] = 'Role tidak valid. Pilihan: ' . implode(', ', $allowedRoles);
    }

    $pdo = db();

    // Cek apakah email sudah terdaftar
    if (empty($errors)) {
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $checkStmt->execute(['email' => $email]);
        if ($checkStmt->fetch()) {
            $errors['email'] = 'Email ini sudah terdaftar. Gunakan email lain.';
        }
    }

    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode([
            'status' => 'error',
            'error'  => [
                'code'    => 422,
                'message' => 'Validasi pendaftaran akun gagal.',
                'fields'  => $errors
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // Hash password menggunakan PASSWORD_DEFAULT (BCrypt)
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare(
        'INSERT INTO users (nama, email, password_hash, role) 
         VALUES (:nama, :email, :password_hash, :role)'
    );
    $insertStmt->execute([
        'nama'          => $nama,
        'email'         => $email,
        'password_hash' => $passwordHash,
        'role'          => $role
    ]);

    $newId = (int)$pdo->lastInsertId();

    http_response_code(201);
    echo json_encode([
        'status'  => 'success',
        'message' => 'Akun berhasil didaftarkan.',
        'data'    => [
            'id'    => $newId,
            'nama'  => $nama,
            'email' => $email,
            'role'  => $role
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
    error_log("[REGISTER ERROR] " . $e->getMessage());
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

