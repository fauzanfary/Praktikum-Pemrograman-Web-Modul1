<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

// Muat variabel lingkungan dari file .env (gagal eksplisit jika file .env belum tersedia)
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

if (!function_exists('envRequired')) {
    function envRequired(string $key): string
    {
        $value = $_ENV[$key] ?? '';
        if ($value === '') {
            throw new RuntimeException("Konfigurasi {$key} belum diisi pada .env");
        }
        return $value;
    }
}

if (!function_exists('db')) {
    function db(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $host = envRequired('DB_HOST');
        $name = envRequired('DB_NAME');
        $user = envRequired('DB_USER');

        // DB_PASS boleh kosong pada instalasi Laragon lokal tertentu, tetapi tetap harus didefinisikan di .env.
        if (!array_key_exists('DB_PASS', $_ENV)) {
            throw new RuntimeException('Konfigurasi DB_PASS belum didefinisikan pada .env');
        }
        $pass = (string) $_ENV['DB_PASS'];

        $port = $_ENV['DB_PORT'] ?? '3306';
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        return $pdo;
    }
}
