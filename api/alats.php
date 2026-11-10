<?php
declare(strict_types=1);

require_once __DIR__ . '/middleware.php';
applyApiMiddleware();

$method = strtoupper(trim($_SERVER['REQUEST_METHOD'] ?? 'GET'));

// -----------------------------------------------------------------------------
// 1. Method GET: Mengembalikan array data sementara
// -----------------------------------------------------------------------------
if ($method === 'GET') {
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'data'   => [
            ['id' => 1, 'nama' => 'Router', 'jumlah' => 4],
            ['id' => 2, 'nama' => 'Multimeter', 'jumlah' => 6],
            ['id' => 3, 'nama' => 'Access Point Outdoor', 'jumlah' => 2]
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// -----------------------------------------------------------------------------
// 2. Method POST: Menerima dan memvalidasi input JSON
// -----------------------------------------------------------------------------
if ($method === 'POST') {
    // A. Parse input JSON dengan penanganan sintaks rusak (Status 400 Bad Request)
    try {
        $rawBody = file_get_contents('php://input');
        $payload = json_decode(
            $rawBody,
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    } catch (JsonException $e) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'error'  => 'Format JSON tidak valid'
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // B. Pastikan root body adalah JSON object/array asosiatif
    if (!is_array($payload)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'error'  => 'Body JSON harus berupa object'
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // C. Sanitasi dan ekstraksi field
    $nama = trim((string)($payload['nama'] ?? ''));
    $jumlah = filter_var($payload['jumlah'] ?? null, FILTER_VALIDATE_INT);

    // D. Validasi Aturan Bisnis (Status 422 Unprocessable Content)
    $errors = [];

    // Validasi field nama
    if ($nama === '') {
        $errors[] = 'Nama wajib diisi dan tidak boleh kosong.';
    } elseif (mb_strlen($nama) > 100) {
        // Latihan No. 2: Maksimal panjang nama 100 karakter
        $errors[] = 'Panjang nama tidak boleh melebihi 100 karakter.';
    }

    // Validasi field jumlah
    if ($jumlah === false || $jumlah < 0) {
        $errors[] = 'Jumlah harus berupa bilangan bulat dan tidak boleh negatif.';
    }

    // Jika terdapat pelanggaran aturan bisnis
    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode([
            'status'  => 'error',
            'error'   => 'Data tidak valid',
            'details' => $errors
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // E. Data lolos validasi (Status 201 Created)
    http_response_code(201);
    echo json_encode([
        'status'  => 'success',
        'message' => 'Data diterima',
        'data'    => [
            'id'     => random_int(100, 999),
            'nama'   => $nama,
            'jumlah' => $jumlah
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// -----------------------------------------------------------------------------
// 3. Method Tidak Diizinkan (Latihan No. 3: DELETE, PUT, dsb -> Status 405)
// -----------------------------------------------------------------------------
header('Allow: GET, POST');
http_response_code(405);
echo json_encode([
    'status' => 'error',
    'error'  => 'Method tidak diizinkan'
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;
