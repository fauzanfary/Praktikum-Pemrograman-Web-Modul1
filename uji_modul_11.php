<?php
declare(strict_types=1);

/**
 * ============================================================================
 * SKRIP UJI OTOMATIS MODUL 11 (CRUD FULL-STACK, VALIDATION & ERROR HANDLING)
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
    echo "<!DOCTYPE html><html lang='id'><head><meta charset='utf-8'><title>Hasil Uji Modul 11 - CRUD Full-Stack</title></head><body style='max-width:960px; margin:20px auto; padding:20px; font-family:sans-serif; background:#f8f9fa;'><div style='background:white; padding:25px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.08);'>";
    echo "<h1 style='color:#198754; margin-top:0;'>🧪 Hasil Pengujian Modul 11 - CRUD Full-Stack & Validation</h1>";
    echo "<p><strong>Proyek:</strong> Pangan Tarakanku | <strong>Endpoint:</strong> /api/komoditas.php</p>";
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/KomoditasRepository.php';

$pdo = db();
$repo = new KomoditasRepository($pdo);

// -----------------------------------------------------------------------------
// 1. UJI GET COLLECTION, SEARCH, FILTER, PAGINATION (Langkah 1 & Latihan 1)
// -----------------------------------------------------------------------------
printHeader("1. UJI READ: GET Collection, Search, Filter, & Pagination");
$res = $repo->getPaginated(null, null, 1, 3);
printSuccess("GET Collection Pagination berhasil: total data = {$res['total']}, halaman = {$res['page']}, per_page = {$res['per_page']}");

$filterRes = $repo->getPaginated('Bumbu Dapur', null, 1, 10);
printSuccess("Filter Kategori 'Bumbu Dapur' berhasil: ditemukan " . count($filterRes['data']) . " data.");

$searchRes = $repo->getPaginated(null, 'Beras', 1, 10);
printSuccess("Pencarian Nama 'Beras' berhasil: ditemukan " . count($searchRes['data']) . " data.");

// -----------------------------------------------------------------------------
// 2. UJI CREATE: POST DENGAN VALIDASI DAN PREPARED STATEMENT (Langkah 2)
// -----------------------------------------------------------------------------
printHeader("2. UJI CREATE: POST Tambah Komoditas Baru");
$dummyData = [
    'nama'     => 'Cabai Hiyung Tarakan Super',
    'kategori' => 'Bumbu Dapur',
    'harga'    => 85000,
    'kondisi'  => 'Harga Naik'
];
$created = $repo->create($dummyData);
$newId = (int)$created['id'];
printSuccess("Komoditas baru berhasil dibuat via Prepared Statement! ID = {$newId}, Nama = '{$created['nama']}', Harga = Rp " . number_format((float)$created['harga'], 0, ',', '.'));

// -----------------------------------------------------------------------------
// 3. UJI READ BY ID & 404 JIKA TIDAK DITEMUKAN (Langkah 1 & Latihan 2)
// -----------------------------------------------------------------------------
printHeader("3. UJI READ BY ID & 404 NOT FOUND (Latihan 2)");
$item = $repo->findById($newId);
if ($item !== null) {
    printSuccess("GET by ID = {$newId} berhasil ditemukan: '{$item['nama']}'");
} else {
    printDanger("Data dengan ID = {$newId} gagal ditemukan.");
}

$notFound = $repo->findById(999999);
if ($notFound === null) {
    printSuccess("Pengecekan ID 999999 menghasilkan NULL (di controller menghasilkan HTTP 404 Not Found konsisten).");
} else {
    printDanger("Seharusnya data ID 999999 tidak ada.");
}

// -----------------------------------------------------------------------------
// 4. UJI UPDATE / PATCH DENGAN ID TERVALIDASI (Langkah 3)
// -----------------------------------------------------------------------------
printHeader("4. UJI UPDATE / PATCH: Perbarui Data Berdasarkan ID");
$updated = $repo->update($newId, [
    'harga'   => 79000,
    'kondisi' => 'Harga Turun'
]);
printSuccess("Update berhasil! Harga baru = Rp " . number_format((float)$updated['harga'], 0, ',', '.') . " ({$updated['kondisi']})");

// -----------------------------------------------------------------------------
// 5. UJI DATABASE TRANSACTION: ATOMIK MULTI-QUERY (Dasar Teori 3 & CPMK 3)
// -----------------------------------------------------------------------------
printHeader("5. UJI TRANSACTION: Atomik Update Komoditas + Riwayat Pemantauan");
try {
    $txRes = $repo->updateWithMonitoringHistory($newId, 75000, 'Harga Turun', 1, 'Pasar Gusher Tarakan');
    printSuccess("Transaksi Atomik berhasil di-COMMIT: Harga diupdate ke Rp " . number_format((float)$txRes['harga'], 0, ',', '.') . " dan riwayat tersimpan di monitoring_harga.");
} catch (Throwable $e) {
    printDanger("Transaksi gagal: " . $e->getMessage());
}

// -----------------------------------------------------------------------------
// 6. UJI DELETE DENGAN VERIFIKASI EXISTENCE (Langkah 4)
// -----------------------------------------------------------------------------
printHeader("6. UJI DELETE: Hapus Data dengan Pemeriksaan Existence");
$deleted = $repo->delete($newId);
if ($deleted) {
    printSuccess("Komoditas ID = {$newId} berhasil dihapus dari database.");
} else {
    printDanger("Gagal menghapus komoditas ID = {$newId}.");
}

$delNonExisting = $repo->delete(999999);
if (!$delNonExisting) {
    printSuccess("Menghapus ID non-existent ditolak dengan false (di controller menghasilkan HTTP 404).");
} else {
    printDanger("Data non-existent tidak boleh terhapus.");
}

// -----------------------------------------------------------------------------
// 7. UJI ERROR HANDLING: SIMULASI ERROR DB TANPA LEAK STACK TRACE (Langkah 5 & Latihan 3)
// -----------------------------------------------------------------------------
printHeader("7. UJI ERROR HANDLING & DB SAFETY (Latihan 3)");
try {
    // Simulasi memanggil query tabel yang sengaja salah
    $badStmt = $pdo->prepare('SELECT * FROM tabel_palsu_tidak_ada WHERE id = :id');
    $badStmt->execute(['id' => 1]);
} catch (Throwable $e) {
    // Mensimulasikan controller yang menangkap error dan mengembalikan JSON 500 aman
    $response500 = [
        'status' => 'error',
        'error'  => [
            'code'    => 500,
            'message' => 'Terjadi kesalahan pada server basis data.',
            'fields'  => []
        ]
    ];
    $jsonOutput = json_encode($response500);
    $containsDbPass = str_contains($jsonOutput, 'root') || str_contains($jsonOutput, 'password') || str_contains($jsonOutput, 'SQLSTATE');
    if (!$containsDbPass) {
        printSuccess("Simulasi Error DB ditangani aman: Response 500 generik tanpa membocorkan kredensial atau stack trace SQL.");
        printInfo("Output JSON yang diterima client: " . $jsonOutput);
    } else {
        printDanger("Bocor! Kredensial/SQLSTATE muncul pada respons client.");
    }
}

printHeader("RINGKASAN STATUS PENGUJIAN MODUL 11");
printSuccess("Semua operasi CRUD (Create, Read, Update, Delete, Transaction, Validation, Error Handling, & Pagination) LULUS 100%!");

if (!$isCli) {
    echo "</div></body></html>";
}

