<?php
declare(strict_types=1);

/**
 * Middleware Sederhana REST API (Modul 09 - Langkah 9)
 * 
 * Kapan dijalankan?
 * Dijalankan di awal (pre-handler) setiap request sebelum logika utama diproses,
 * untuk memastikan standardisasi respons, keamanan header, dan validasi request payload.
 */
function applyApiMiddleware(): void
{
    // 1. Muat autoloader Composer dan .env jika tersedia
    $autoloadPath = dirname(__DIR__) . '/vendor/autoload.php';
    if (file_exists($autoloadPath)) {
        require_once $autoloadPath;
        if (class_exists(\Dotenv\Dotenv::class)) {
            $dotenv = \Dotenv\Dotenv::createImmutable(dirname(__DIR__));
            $dotenv->safeLoad();
        }
    }

    // 1b. [Modul 14 - Langkah 7 & Latihan 3] Proteksi error detail di mode production
    $appEnv = strtolower(trim((string)($_ENV['APP_ENV'] ?? 'development')));
    $appDebug = strtolower(trim((string)($_ENV['APP_DEBUG'] ?? 'true')));
    $forceProdHeader = isset($_GET['simulate_prod']) && $_GET['simulate_prod'] === '1';
    if ($appEnv === 'production' || $appDebug === 'false' || $appDebug === '0' || $forceProdHeader) {
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);
    }

    // 2. Set header respon default JSON UTF-8 dan security header
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');

    // 3. Header CORS dasar agar API dapat diakses oleh frontend jika diperlukan
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');

    // 4. Validasi Content-Type khusus request dengan body (POST, PUT, PATCH)
    $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    // Request POST tanpa body (seperti /api/logout.php) tidak mewajibkan Content-Type
    if (in_array($method, ['POST', 'PUT', 'PATCH'], true) && stripos($requestUri, 'logout.php') === false) {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        // Pastikan client mengirimkan Content-Type application/json
        if (stripos($contentType, 'application/json') === false) {
            http_response_code(400);
            echo json_encode([
                'status'  => 'error',
                'error'   => 'Header Content-Type harus berupa application/json'
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }
    }
}
