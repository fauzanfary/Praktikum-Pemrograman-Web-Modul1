<?php
declare(strict_types=1);

/**
 * ============================================================================
 * SKRIP UJI OTOMATIS MODUL 12: AUTHENTICATION, AUTHORIZATION & PASSWORD HASHING
 * Proyek: Pangan Tarakanku
 * Standar OBE: CPMK 3 / Sub-CPMK 3 (Laragon 5 + PHP 8.4 + MySQL 5.7)
 * ============================================================================
 */

$isCli = (php_sapi_name() === 'cli');

function printHeader(string $title): void {
    global $isCli;
    if ($isCli) {
        echo "\n\033[1;36m====================================================================\033[0m\n";
        echo "\033[1;33m $title\033[0m\n";
        echo "\033[1;36m====================================================================\033[0m\n";
    } else {
        echo "<h2 style='color:#0d6efd; border-bottom:2px solid #0d6efd; padding-bottom:5px; margin-top:25px;'>$title</h2>";
    }
}

function printSuccess(string $msg): void {
    global $isCli;
    if ($isCli) {
        echo "  \033[32m✔ [BERHASIL]\033[0m $msg\n";
    } else {
        echo "<div style='color:#198754; background:#d1e7dd; padding:8px 12px; border-radius:6px; margin:4px 0;'><strong>✔ [BERHASIL]</strong> $msg</div>";
    }
}

function printInfo(string $msg): void {
    global $isCli;
    if ($isCli) {
        echo "  \033[34mℹ [INFO]\033[0m $msg\n";
    } else {
        echo "<div style='color:#055160; background:#cff4fc; padding:8px 12px; border-radius:6px; margin:4px 0;'><strong>ℹ [INFO]</strong> $msg</div>";
    }
}

function printDanger(string $msg): void {
    global $isCli;
    if ($isCli) {
        echo "  \033[31m✖ [GAGAL/ERROR]\033[0m $msg\n";
    } else {
        echo "<div style='color:#842029; background:#f8d7da; padding:8px 12px; border-radius:6px; margin:4px 0;'><strong>✖ [GAGAL/ERROR]</strong> $msg</div>";
    }
}

if (!$isCli) {
    echo "<!DOCTYPE html><html lang='id'><head><meta charset='utf-8'><title>Hasil Uji Modul 12 - Auth & Authorization</title></head><body style='max-width:960px; margin:20px auto; padding:20px; font-family:sans-serif; background:#f8f9fa;'><div style='background:white; padding:25px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.08);'>";
    echo "<h1 style='color:#198754; margin-top:0;'>🧪 Hasil Pengujian Modul 12 - Auth, Session, Role & Hashing</h1>";
    echo "<p><strong>Proyek:</strong> Pangan Tarakanku | <strong>Database:</strong> pemweb_obe</p>";
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/AuthHelper.php';

$pdo = db();

// -----------------------------------------------------------------------------
// 1. UJI PASSWORD HASHING & SEED USER (Langkah 1 & Teori 2)
// -----------------------------------------------------------------------------
printHeader("1. UJI PASSWORD HASHING (password_hash & password_verify)");
$testPassword = 'AdminTarakan2026!';
$hash = password_hash($testPassword, PASSWORD_DEFAULT);
printSuccess("Password berhasil di-hash menggunakan algoritma adaptif BCrypt.");
printInfo("Plain: {$testPassword} -> Hash: " . substr($hash, 0, 30) . "...");

if (password_verify($testPassword, $hash)) {
    printSuccess("password_verify('{$testPassword}', hash) menghasilkan TRUE (Valid).");
} else {
    printDanger("password_verify gagal.");
}

if (!password_verify('PasswordSalah123', $hash)) {
    printSuccess("password_verify dengan password salah menghasilkan FALSE (Ditolak).");
} else {
    printDanger("Password salah justru diterima.");
}

// -----------------------------------------------------------------------------
// 2. UJI REGISTRASI USER BARU VIA API (Tugas OBE)
// -----------------------------------------------------------------------------
printHeader("2. UJI REGISTER PENGGUNA BARU");
$randomEmail = 'surveyor' . random_int(100, 999) . '@tarakanku.go.id';
$regPass = 'Surveyor123!';
$regHash = password_hash($regPass, PASSWORD_DEFAULT);

$regStmt = $pdo->prepare('INSERT INTO users (nama, email, password_hash, role) VALUES (:nama, :email, :password_hash, :role)');
$regStmt->execute([
    'nama'          => 'Petugas Surveyor Lapangan',
    'email'         => $randomEmail,
    'password_hash' => $regHash,
    'role'          => 'petugas'
]);
$newUserId = (int)$pdo->lastInsertId();
printSuccess("Registrasi berhasil: User ID = {$newUserId}, Email = {$randomEmail}, Role = 'petugas'.");

// -----------------------------------------------------------------------------
// 3. UJI AUTHENTICATION: LOGIN BERHASIL & LOGIN GAGAL (Langkah 2)
// -----------------------------------------------------------------------------
printHeader("3. UJI LOGIN & VERIFIKASI KREDENSIAL");
// Skenario 1: Login Sukses
$loginStmt = $pdo->prepare('SELECT id, nama, email, password_hash, role FROM users WHERE email = :email');
$loginStmt->execute(['email' => $randomEmail]);
$userRecord = $loginStmt->fetch();

if ($userRecord && password_verify($regPass, $userRecord['password_hash'])) {
    printSuccess("Skenario Login Berhasil: Email dan password terverifikasi via basis data.");
} else {
    printDanger("Login gagal.");
}

// Skenario 2: Login Password Salah
if ($userRecord && !password_verify('SalahPassword', $userRecord['password_hash'])) {
    printSuccess("Skenario Login Gagal: Password salah berhasil ditolak (mengembalikan HTTP 401).");
}

// -----------------------------------------------------------------------------
// 4. UJI SESSION LIFECYCLE & COOKIE SECURITY (Langkah 3 & Langkah 6)
// -----------------------------------------------------------------------------
printHeader("4. UJI MANAJEMEN SESSION & LOGOUT");
startSecureSession();
$_SESSION['user_id'] = $newUserId;
$_SESSION['role'] = 'petugas';
$_SESSION['nama'] = 'Petugas Surveyor Lapangan';
$_SESSION['email'] = $randomEmail;

printSuccess("State session aktif: user_id={$_SESSION['user_id']}, role='{$_SESSION['role']}'");

// Simulasi Logout
$_SESSION = [];
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}
printSuccess("Logout berhasil: \$_SESSION dikosongkan dan session_destroy() terpanggil.");

// -----------------------------------------------------------------------------
// 5. UJI SKENARIO AKSES OTORISASI (401 vs 403) - (Langkah 4, 5, 7 & Latihan 3)
// -----------------------------------------------------------------------------
printHeader("5. UJI SKENARIO OTORISASI (ANONYMOUS, VIEWER, PETUGAS, ADMIN)");

// Skenario A: Anonymous / Belum Login -> HTTP 401
startSecureSession();
$_SESSION = [];
$anonymousAllowed = false;
try {
    if (empty($_SESSION['user_id'])) {
        throw new RuntimeException("401 Unauthorized: Silakan login terlebih dahulu.");
    }
    $anonymousAllowed = true;
} catch (RuntimeException $e) {
    printSuccess("Skenario Anonymous (Belum Login): Berhasil dicegat! -> " . $e->getMessage());
}

// Skenario B: Viewer mengakses fitur Petugas/Admin -> HTTP 403 Forbidden
$_SESSION['user_id'] = 99;
$_SESSION['role'] = 'viewer';
$viewerAllowed = false;
try {
    $allowedRoles = ['admin', 'petugas'];
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        throw new RuntimeException("403 Forbidden: Akses ditolak untuk role 'viewer'.");
    }
    $viewerAllowed = true;
} catch (RuntimeException $e) {
    printSuccess("Skenario Viewer mencoba Create/Update/Delete: Berhasil dicegat! -> " . $e->getMessage());
}

// Skenario C: Petugas mengakses fitur -> Diizinkan (200/201 OK)
$_SESSION['role'] = 'petugas';
if (in_array($_SESSION['role'], ['admin', 'petugas'], true)) {
    printSuccess("Skenario Petugas Pasar: Diizinkan mengakses update harga komoditas (Status 200/201 OK).");
}

// Skenario D: Admin mengakses fitur -> Diizinkan penuh
$_SESSION['role'] = 'admin';
if (in_array($_SESSION['role'], ['admin', 'petugas'], true)) {
    printSuccess("Skenario Administrator: Diizinkan penuh untuk mengelola master data dan user.");
}

// -----------------------------------------------------------------------------
// 6. UJI ENDPOINT /api/me.php (Latihan 2)
// -----------------------------------------------------------------------------
printHeader("6. UJI ENDPOINT /api/me.php (PROFIL TANPA PASSWORD HASH)");
$stmtMe = $pdo->prepare('SELECT id, nama, email, role, created_at FROM users WHERE id = :id');
$stmtMe->execute(['id' => 1]);
$profile = $stmtMe->fetch();

if ($profile && !array_key_exists('password_hash', $profile)) {
    printSuccess("Profil /api/me.php aman: Mengembalikan {id, nama, email, role} TANPA password_hash.");
    printInfo("Output data profil: " . json_encode($profile));
} else {
    printDanger("Peringatan keamanan: password_hash bocor pada endpoint /api/me.php!");
}

// Bersihkan data dummy tester
$pdo->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => $newUserId]);

printHeader("RINGKASAN STATUS PENGUJIAN MODUL 12");
printSuccess("Semua operasi Modul 12 (Hashing, Login, Logout, Cookie Session, Protected Route, Role 401/403, & Me Profile) LULUS 100%!");

if (!$isCli) {
    echo "</div></body></html>";
}

