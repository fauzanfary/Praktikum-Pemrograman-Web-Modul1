<?php
declare(strict_types=1);

/**
 * Helper Autentikasi dan Otorisasi Berbasis Session (Modul 12)
 * Proyek: Pangan Tarakanku (Sistem Monitoring Harga Pangan Tarakan)
 */

if (!function_exists('startSecureSession')) {
    /**
     * Memulai sesi PHP dengan konfigurasi cookie aman:
     * HttpOnly=true, SameSite=Lax, Secure=(true saat HTTPS)
     */
    function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        if (!headers_sent()) {
            session_set_cookie_params([
                'lifetime' => 0, // Session cookie habis saat browser ditutup
                'path'     => '/',
                'secure'   => $isHttps, // false saat localhost HTTP; wajib true pada production HTTPS
                'httponly' => true,     // Mencegah cookie dicuri via JavaScript / XSS
                'samesite' => 'Lax',    // Proteksi dasar CSRF
            ]);
        }

        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            session_start();
        } elseif (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
    }
}

if (!function_exists('generateCsrfToken')) {
    
    function generateCsrfToken(): string
    {
        startSecureSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['csrf_token'];
    }
}

if (!function_exists('verifyCsrfToken')) {
    /**
     * Memverifikasi token CSRF dari header X-CSRF-Token atau request body
     * Menggunakan hash_equals() untuk mencegah timing attack
     */
    function verifyCsrfToken(?string $token = null): bool
    {
        startSecureSession();
        $sessionToken = (string)($_SESSION['csrf_token'] ?? '');
        if ($sessionToken === '') {
            return false;
        }

        if ($token === null) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
        }

        return hash_equals($sessionToken, (string)$token);
    }
}

if (!function_exists('requireLogin')) {
    /**
     * Memastikan user telah login. Jika belum, kirim respon 401 Unauthorized.
     *
     * @return array{user_id: int, role: string, nama: string, email: string}
     */
    function requireLogin(): array
    {
        startSecureSession();

        if (empty($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 401,
                    'message' => 'Silakan login terlebih dahulu untuk mengakses sumber daya ini.',
                    'fields'  => ['auth' => 'Unauthorized']
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        return [
            'user_id' => (int)$_SESSION['user_id'],
            'role'    => (string)($_SESSION['role'] ?? 'viewer'),
            'nama'    => (string)($_SESSION['nama'] ?? ''),
            'email'   => (string)($_SESSION['email'] ?? '')
        ];
    }
}

if (!function_exists('requireRole')) {
    /**
     * Memeriksa otorisasi role user.
     * Jika belum login -> 401 Unauthorized.
     * Jika login tapi role tidak diizinkan -> 403 Forbidden.
     *
     * @param array<int, string> $allowedRoles
     * @return array{user_id: int, role: string, nama: string, email: string}
     */
    function requireRole(array $allowedRoles): array
    {
        $user = requireLogin();

        if (!in_array($user['role'], $allowedRoles, true)) {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 403,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melakukan tindakan ini.',
                    'fields'  => [
                        'required_roles' => $allowedRoles,
                        'current_role'   => $user['role']
                    ]
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        return $user;
    }
}
