<?php
declare(strict_types=1);

require_once __DIR__ . '/middleware.php';
require_once dirname(__DIR__) . '/src/KomoditasRepository.php';
require_once dirname(__DIR__) . '/src/AuthHelper.php';

applyApiMiddleware();

$method = strtoupper(trim($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$repository = new KomoditasRepository();

// [Modul 12 Langkah 5]: Lindungi endpoint Create, Update, dan Delete agar hanya role admin atau petugas
if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    requireRole(['admin', 'petugas']);
}

// Ambil ID dari query string jika ada (misal: /api/komoditas.php?id=1)
$idParam = $_GET['id'] ?? null;
$id = null;
if ($idParam !== null && trim((string)$idParam) !== '') {
    $filteredId = filter_var($idParam, FILTER_VALIDATE_INT);
    if ($filteredId === false || $filteredId <= 0) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'error'  => [
                'code'    => 400,
                'message' => 'Format ID tidak valid. ID harus berupa bilangan bulat positif.',
                'fields'  => ['id' => 'ID harus integer > 0']
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
    $id = (int)$filteredId;
}

try {
    // [Modul 11 - Latihan 3]: Endpoint trigger untuk simulasi error DB via parameter ?simulate_db_error=1
    if (isset($_GET['simulate_db_error']) && $_GET['simulate_db_error'] === '1') {
        throw new PDOException("SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: YES)");
    }
    // -----------------------------------------------------------------------------
    // 1. GET: Ambil collection (dengan filter, search, pagination) atau single by ID
    // -----------------------------------------------------------------------------
    if ($method === 'GET') {
        if ($id !== null) {
            // GET by ID
            $item = $repository->findById($id);
            if ($item === null) {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'error'  => [
                        'code'    => 404,
                        'message' => "Komoditas dengan ID {$id} tidak ditemukan.",
                        'fields'  => ['id' => 'Data tidak ada']
                    ]
                ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                exit;
            }

            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'data'   => $item
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        // GET Collection dengan query parameters
        $kategori = isset($_GET['kategori']) && trim((string)$_GET['kategori']) !== '' ? trim((string)$_GET['kategori']) : null;
        $search = isset($_GET['search']) && trim((string)$_GET['search']) !== '' ? trim((string)$_GET['search']) : null;
        $page = isset($_GET['page']) ? filter_var($_GET['page'], FILTER_VALIDATE_INT) : 1;
        $perPage = isset($_GET['per_page']) ? filter_var($_GET['per_page'], FILTER_VALIDATE_INT) : 10;

        if ($page === false || $page < 1) $page = 1;
        if ($perPage === false || $perPage < 1) $perPage = 10;

        $result = $repository->getPaginated($kategori, $search, $page, $perPage);

        http_response_code(200);
        echo json_encode([
            'status'     => 'success',
            'data'       => $result['data'],
            'pagination' => [
                'total'       => $result['total'],
                'page'        => $result['page'],
                'per_page'    => $result['per_page'],
                'total_pages' => $result['total_pages']
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // -----------------------------------------------------------------------------
    // 2. POST: Tambah komoditas baru (Create)
    // -----------------------------------------------------------------------------
    if ($method === 'POST') {
        $rawBody = file_get_contents('php://input');
        try {
    // [Modul 11 - Latihan 3]: Endpoint trigger untuk simulasi error DB via parameter ?simulate_db_error=1
    if (isset($_GET['simulate_db_error']) && $_GET['simulate_db_error'] === '1') {
        throw new PDOException("SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: YES)");
    }
            $payload = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 400,
                    'message' => 'Format payload JSON rusak/tidak valid.',
                    'fields'  => ['body' => $e->getMessage()]
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        if (!is_array($payload)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 400,
                    'message' => 'Payload JSON harus berupa object.',
                    'fields'  => []
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        // Validasi input
        $nama = trim((string)($payload['nama'] ?? ''));
        $kategori = trim((string)($payload['kategori'] ?? ''));
        $harga = filter_var($payload['harga'] ?? null, FILTER_VALIDATE_INT);
        $kondisi = trim((string)($payload['kondisi'] ?? 'Harga Stabil'));

        $fieldsError = [];
        if ($nama === '') {
            $fieldsError['nama'] = 'Nama komoditas wajib diisi.';
        } elseif (mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
            $fieldsError['nama'] = 'Nama komoditas harus antara 3 hingga 120 karakter.';
        }

        $allowedKategori = ['Bahan Pokok', 'Bumbu Dapur', 'Daging', 'Daging & Telur', 'Minyak', 'Alat Ukur Pasar'];
        if ($kategori === '') {
            $fieldsError['kategori'] = 'Kategori wajib diisi.';
        } elseif (!in_array($kategori, $allowedKategori, true)) {
            $fieldsError['kategori'] = 'Kategori tidak valid. Pilihan: ' . implode(', ', $allowedKategori);
        }

        if ($harga === false || $harga < 0) {
            $fieldsError['harga'] = 'Harga harus berupa bilangan bulat positif (>= 0).';
        }

        $allowedKondisi = ['Harga Naik', 'Harga Turun', 'Harga Stabil'];
        if ($kondisi !== '' && !in_array($kondisi, $allowedKondisi, true)) {
            $fieldsError['kondisi'] = 'Kondisi tidak valid. Pilihan: ' . implode(', ', $allowedKondisi);
        }

        if (!empty($fieldsError)) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 422,
                    'message' => 'Validasi data komoditas gagal.',
                    'fields'  => $fieldsError
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $created = $repository->create([
            'nama'     => $nama,
            'kategori' => $kategori,
            'harga'    => (int)$harga,
            'kondisi'  => $kondisi !== '' ? $kondisi : 'Harga Stabil'
        ]);

        http_response_code(201);
        echo json_encode([
            'status'  => 'success',
            'message' => 'Komoditas berhasil ditambahkan.',
            'data'    => $created
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // -----------------------------------------------------------------------------
    // 3. PUT / PATCH: Update komoditas berdasarkan ID
    // -----------------------------------------------------------------------------
    if ($method === 'PUT' || $method === 'PATCH') {
        if ($id === null) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 400,
                    'message' => 'Parameter id komoditas wajib disertakan (contoh: ?id=1).',
                    'fields'  => ['id' => 'ID wajib diisi']
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $existing = $repository->findById($id);
        if ($existing === null) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 404,
                    'message' => "Komoditas dengan ID {$id} tidak ditemukan untuk diupdate.",
                    'fields'  => ['id' => 'Data tidak ada']
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $rawBody = file_get_contents('php://input');
        try {
    // [Modul 11 - Latihan 3]: Endpoint trigger untuk simulasi error DB via parameter ?simulate_db_error=1
    if (isset($_GET['simulate_db_error']) && $_GET['simulate_db_error'] === '1') {
        throw new PDOException("SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: YES)");
    }
            $payload = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 400,
                    'message' => 'Format payload JSON rusak/tidak valid.',
                    'fields'  => ['body' => $e->getMessage()]
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        if (!is_array($payload)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 400,
                    'message' => 'Payload JSON harus berupa object.',
                    'fields'  => []
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $updateData = [];
        $fieldsError = [];

        // Validasi Nama jika dikirim
        if (array_key_exists('nama', $payload)) {
            $nama = trim((string)$payload['nama']);
            if ($nama === '' || mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
                $fieldsError['nama'] = 'Nama komoditas harus antara 3 hingga 120 karakter.';
            } else {
                $updateData['nama'] = $nama;
            }
        }

        // Validasi Kategori jika dikirim
        if (array_key_exists('kategori', $payload)) {
            $kategori = trim((string)$payload['kategori']);
            $allowedKategori = ['Bahan Pokok', 'Bumbu Dapur', 'Daging', 'Daging & Telur', 'Minyak', 'Alat Ukur Pasar'];
            if (!in_array($kategori, $allowedKategori, true)) {
                $fieldsError['kategori'] = 'Kategori tidak valid.';
            } else {
                $updateData['kategori'] = $kategori;
            }
        }

        // Validasi Harga jika dikirim
        if (array_key_exists('harga', $payload)) {
            $harga = filter_var($payload['harga'], FILTER_VALIDATE_INT);
            if ($harga === false || $harga < 0) {
                $fieldsError['harga'] = 'Harga harus berupa bilangan bulat positif (>= 0).';
            } else {
                $updateData['harga'] = (int)$harga;
            }
        }

        // Validasi Kondisi jika dikirim
        if (array_key_exists('kondisi', $payload)) {
            $kondisi = trim((string)$payload['kondisi']);
            $allowedKondisi = ['Harga Naik', 'Harga Turun', 'Harga Stabil'];
            if (!in_array($kondisi, $allowedKondisi, true)) {
                $fieldsError['kondisi'] = 'Kondisi tidak valid.';
            } else {
                $updateData['kondisi'] = $kondisi;
            }
        }

        if (!empty($fieldsError)) {
            http_response_code(422);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 422,
                    'message' => 'Validasi data komoditas gagal.',
                    'fields'  => $fieldsError
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $updated = $repository->update($id, $updateData);

        http_response_code(200);
        echo json_encode([
            'status'  => 'success',
            'message' => 'Komoditas berhasil diperbarui.',
            'data'    => $updated
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // -----------------------------------------------------------------------------
    // 4. DELETE: Hapus komoditas dengan verifikasi existence
    // -----------------------------------------------------------------------------
    if ($method === 'DELETE') {
        if ($id === null) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 400,
                    'message' => 'Parameter id komoditas wajib disertakan (contoh: ?id=1).',
                    'fields'  => ['id' => 'ID wajib diisi']
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $existing = $repository->findById($id);
        if ($existing === null) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'error'  => [
                    'code'    => 404,
                    'message' => "Komoditas dengan ID {$id} tidak ditemukan untuk dihapus.",
                    'fields'  => ['id' => 'Data tidak ada']
                ]
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        $success = $repository->delete($id);
        if ($success) {
            http_response_code(200);
            echo json_encode([
                'status'  => 'success',
                'message' => "Komoditas dengan ID {$id} berhasil dihapus."
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        throw new RuntimeException("Gagal menghapus data komoditas ID {$id}.");
    }

    // Method tidak diizinkan
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'error'  => [
            'code'    => 405,
            'message' => 'Method tidak diizinkan. Gunakan GET, POST, PUT, PATCH, atau DELETE.',
            'fields'  => []
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;

} catch (Throwable $e) {
    // [Modul 11 Langkah 5 & Latihan 3]
    // Log error internal ke sistem log server (bukan dikirim ke client)
    error_log(sprintf(
        "[API ERROR] [%s] %s in %s on line %d\nStack Trace:\n%s",
        date('Y-m-d H:i:s'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    ));

    // Response 500 generik tanpa membocorkan kredensial basis data atau stack trace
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
