<?php
declare(strict_types=1);

/**
 * Automated Test Suite Modul 14: Testing, Audit, Production Config & Regression Check
 * Proyek: Pangan Tarakanku (Ahmad Fauzan Al Ghifari - 2440304012)
 */

$baseUrl = 'http://localhost/pemweb-obe';
$cookieAdmin = __DIR__ . '/cookie_admin_m14.txt';
$cookieViewer = __DIR__ . '/cookie_viewer_m14.txt';

@unlink($cookieAdmin);
@unlink($cookieViewer);

function httpRequest(string $method, string $url, ?array $body = null, ?string $cookieFile = null, bool $saveCookie = false, bool $jsonHeader = true): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $headers = [];
    if ($jsonHeader && in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
        $headers[] = 'Content-Type: application/json';
    }
    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    if ($cookieFile !== null) {
        if ($saveCookie) {
            curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        }
        if (file_exists($cookieFile)) {
            curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
        }
    }

    $response = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    return [
        'status' => $status,
        'body'   => (string)$response,
        'json'   => json_decode((string)$response, true),
        'error'  => $err
    ];
}

$results = [];
function recordTest(string $id, string $name, bool $pass, string $detail): void
{
    global $results;
    $results[] = [$id, $name, $pass ? 'PASS' : 'FAIL', $detail];
    $badge = $pass ? '[PASS]' : '[FAIL]';
    echo sprintf("%-6s %-7s %-45s | %s\n", $id, $badge, $name, $detail);
}

echo "====================================================================================================\n";
echo "  UJI OTOMATIS MODUL 14 - PANGAN TARAKANKU (14 TEST CASES + PRODUCTION MODE CHECK)\n";
echo "====================================================================================================\n";

// TC-01: Login valid (Admin) -> 200 OK
$r1 = httpRequest('POST', "$baseUrl/api/login.php", [
    'email' => 'admin@tarakanku.go.id',
    'password' => 'AdminTarakan2026!'
], $cookieAdmin, true);
recordTest('TC-01', 'Login valid (Admin)', $r1['status'] === 200 && ($r1['json']['status'] ?? '') === 'success', "HTTP {$r1['status']}");

// TC-02: Password salah -> 401 Unauthorized pesan generik
$r2 = httpRequest('POST', "$baseUrl/api/login.php", [
    'email' => 'admin@tarakanku.go.id',
    'password' => 'SalahTotal123!'
]);
recordTest('TC-02', 'Login password salah', $r2['status'] === 401, "HTTP {$r2['status']} - " . ($r2['json']['error']['message'] ?? ''));

// TC-03: Anonymous POST komoditas -> 401 Unauthorized
$r3 = httpRequest('POST', "$baseUrl/api/komoditas.php", [
    'nama' => 'Beras Uji Anon',
    'kategori' => 'Bahan Pokok',
    'harga' => 15000,
    'kondisi' => 'Harga Stabil'
]);
recordTest('TC-03', 'Anonymous POST komoditas (ditolak 401)', $r3['status'] === 401, "HTTP {$r3['status']}");

// Login sebagai viewer untuk TC-04 & TC-05
httpRequest('POST', "$baseUrl/api/login.php", [
    'email' => 'warga@tarakanku.go.id',
    'password' => 'WargaTarakan123!'
], $cookieViewer, true);

// TC-04: Viewer POST komoditas -> 403 Forbidden
$r4 = httpRequest('POST', "$baseUrl/api/komoditas.php", [
    'nama' => 'Beras Uji Viewer',
    'kategori' => 'Bahan Pokok',
    'harga' => 15000,
    'kondisi' => 'Harga Stabil'
], $cookieViewer);
recordTest('TC-04', 'Viewer POST komoditas (ditolak 403)', $r4['status'] === 403, "HTTP {$r4['status']}");

// TC-05: Viewer DELETE komoditas -> 403 Forbidden
$r5 = httpRequest('DELETE', "$baseUrl/api/komoditas.php?id=1", null, $cookieViewer);
recordTest('TC-05', 'Viewer DELETE komoditas (ditolak 403)', $r5['status'] === 403, "HTTP {$r5['status']}");

// TC-06: GET daftar komoditas (publik) -> 200 OK
$r6 = httpRequest('GET', "$baseUrl/api/komoditas.php");
recordTest('TC-06', 'GET daftar komoditas (publik)', $r6['status'] === 200 && ($r6['json']['status'] ?? '') === 'success', "HTTP {$r6['status']}");

// TC-07: Admin POST komoditas valid -> 201 Created
$r7 = httpRequest('POST', "$baseUrl/api/komoditas.php", [
    'nama' => 'Beras Uji Modul 14',
    'kategori' => 'Bahan Pokok',
    'harga' => 16500,
    'kondisi' => 'Harga Stabil'
], $cookieAdmin);
$createdId = (int)($r7['json']['data']['id'] ?? 0);
recordTest('TC-07', 'Admin POST komoditas valid (CRUD Create)', $r7['status'] === 201 && $createdId > 0, "HTTP {$r7['status']}, ID={$createdId}");

// TC-08: Admin DELETE komoditas yang baru dibuat -> 200 OK
$r8 = $createdId > 0
    ? httpRequest('DELETE', "$baseUrl/api/komoditas.php?id={$createdId}", null, $cookieAdmin)
    : ['status' => 0];
recordTest('TC-08', 'Admin DELETE komoditas (CRUD Delete)', $r8['status'] === 200, "HTTP {$r8['status']}");

// TC-09: Validasi nama komoditas kosong -> 422 + field error
$r9 = httpRequest('POST', "$baseUrl/api/komoditas.php", [
    'nama' => '',
    'kategori' => 'Bahan Pokok',
    'harga' => 15000,
    'kondisi' => 'Harga Stabil'
], $cookieAdmin);
recordTest('TC-09', 'Validasi nama kosong -> 422 + field error', $r9['status'] === 422 && isset($r9['json']['error']['fields']['nama']), "HTTP {$r9['status']}");

// TC-10: Register email duplikat -> 422 + field error
$r10 = httpRequest('POST', "$baseUrl/api/register.php", [
    'nama' => 'Duplikat Admin',
    'email' => 'admin@tarakanku.go.id',
    'password' => 'AdminTarakan2026!',
    'role' => 'viewer'
]);
recordTest('TC-10', 'Register email duplikat -> 422', $r10['status'] === 422 && isset($r10['json']['error']['fields']['email']), "HTTP {$r10['status']}");

// TC-11: Simulasi API database gagal + mode production (display_errors=Off) -> 500 pesan generik tanpa stack trace
$r11 = httpRequest('GET', "$baseUrl/api/komoditas.php?simulate_db_error=1&simulate_prod=1");
$noLeak = stripos($r11['body'], 'SQLSTATE') === false && stripos($r11['body'], 'C:\\laragon') === false && stripos($r11['body'], 'root') === false;
recordTest('TC-11', 'API DB error (display_errors=Off) -> 500 aman', $r11['status'] === 500 && $noLeak, "HTTP {$r11['status']}, NoLeak=" . ($noLeak ? 'YES' : 'NO'));

// TC-12: Cek Halaman Utama (HTML + viewport meta + aksesibilitas) -> 200 OK
$r12 = httpRequest('GET', "$baseUrl/index.html");
$hasViewport = stripos($r12['body'], 'width=device-width, initial-scale=1.0') !== false;
$hasMetaDesc = stripos($r12['body'], 'name="description"') !== false;
$hasAria = stripos($r12['body'], 'aria-label="Komoditas sebelumnya"') !== false;
recordTest('TC-12', 'Halaman utama HTML responsive & aksesibel', $r12['status'] === 200 && $hasViewport && $hasMetaDesc && $hasAria, "HTTP {$r12['status']}, Viewport+Meta+Aria=OK");

// TC-13 [Latihan 1 - Negative Test 1]: Input harga negatif -> 422
$r13 = httpRequest('POST', "$baseUrl/api/komoditas.php", [
    'nama' => 'Cabai Harga Negatif',
    'kategori' => 'Bumbu Dapur',
    'harga' => -5000,
    'kondisi' => 'Harga Naik'
], $cookieAdmin);
recordTest('TC-13', '[Negative] Input harga negatif -> 422', $r13['status'] === 422 && isset($r13['json']['error']['fields']['harga']), "HTTP {$r13['status']}");

// TC-14 [Latihan 1 - Negative Test 2]: ID komoditas tidak valid (non-integer) -> 400 & tidak ditemukan -> 404
$r14a = httpRequest('GET', "$baseUrl/api/komoditas.php?id=abc");
$r14b = httpRequest('GET', "$baseUrl/api/komoditas.php?id=999999");
recordTest('TC-14', '[Negative] ID tidak valid (400) & 404 Not Found', $r14a['status'] === 400 && $r14b['status'] === 404, "id=abc: HTTP {$r14a['status']}, id=999999: HTTP {$r14b['status']}");

@unlink($cookieAdmin);
@unlink($cookieViewer);

$passed = count(array_filter($results, fn($r) => $r[2] === 'PASS'));
$total = count($results);
echo "====================================================================================================\n";
echo "  RINGKASAN: {$passed}/{$total} TEST CASES LULUS (" . round(($passed / $total) * 100) . "%)\n";
echo "====================================================================================================\n";
exit($passed === $total ? 0 : 1);
