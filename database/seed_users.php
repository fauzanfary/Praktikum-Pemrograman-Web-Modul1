<?php
declare(strict_types=1);

/**
 * Script Seeder Akun Pengguna Modul 12
 * Menyimpan password dalam bentuk hash aman menggunakan password_hash(..., PASSWORD_DEFAULT)
 */

require_once dirname(__DIR__) . '/config/database.php';

$pdo = db();

echo "=== SEEDING USERS WITH SECURE PASSWORD_HASH (MODUL 12) ===" . PHP_EOL;

$usersToSeed = [
    [
        'nama'     => 'Fauzan Administrator',
        'email'    => 'admin@tarakanku.go.id',
        'password' => 'AdminTarakan2026!',
        'role'     => 'admin'
    ],
    [
        'nama'     => 'Petugas Pasar Gusher',
        'email'    => 'petugas.gusher@tarakanku.go.id',
        'password' => 'PetugasGusher123!',
        'role'     => 'petugas'
    ],
    [
        'nama'     => 'Warga Tarakan Viewer',
        'email'    => 'warga@tarakanku.go.id',
        'password' => 'WargaTarakan123!',
        'role'     => 'viewer'
    ]
];

$stmt = $pdo->prepare(
    'INSERT INTO users (nama, email, password_hash, role) 
     VALUES (:nama, :email, :password_hash, :role)
     ON DUPLICATE KEY UPDATE 
        nama = VALUES(nama),
        password_hash = VALUES(password_hash),
        role = VALUES(role)'
);

foreach ($usersToSeed as $u) {
    // Generate secure hash (bcrypt)
    $hash = password_hash($u['password'], PASSWORD_DEFAULT);
    
    $stmt->execute([
        'nama'          => $u['nama'],
        'email'         => $u['email'],
        'password_hash' => $hash,
        'role'          => $u['role']
    ]);
    
    echo "  ✔ [TERDAFTAR] {$u['nama']} ({$u['email']}) | Role: {$u['role']}" . PHP_EOL;
    echo "    Password plain : {$u['password']}" . PHP_EOL;
    echo "    Hash tersimpan : " . substr($hash, 0, 30) . "..." . PHP_EOL . PHP_EOL;
}

echo "Seeding user berhasil selesai!" . PHP_EOL;
