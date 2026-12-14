# Entity Relationship Diagram (ERD) — Pangan Tarakanku

Basis data lokal proyek menggunakan **MySQL (`pemweb_obe`)** dengan dua entitas inti untuk pengelolaan pengguna dan pemantauan harga komoditas pangan Kota Tarakan.

## Diagram ERD (Mermaid)

```mermaid
erDiagram
    USERS {
        int id PK "AUTO_INCREMENT"
        varchar nama "NOT NULL"
        varchar email UK "UNIQUE, NOT NULL"
        varchar password_hash "BCrypt Hash"
        enum role "admin | petugas | viewer"
        timestamp created_at
    }

    KOMODITAS {
        int id PK "AUTO_INCREMENT"
        varchar nama "3-120 karakter"
        varchar kategori "Bahan Pokok, Minyak, dll"
        int harga "Bilangan bulat >= 0"
        varchar kondisi "Harga Naik | Turun | Stabil"
        timestamp created_at
        timestamp updated_at
    }

    USERS ||--o{ KOMODITAS : "mengelola (admin/petugas)"
```

## Ringkasan Skema Tabel
1. **`users`**: Menyimpan akun pengguna beserta peran (`admin`, `petugas`, `viewer`). Kata sandi disimpan dalam bentuk hash BCrypt (`password_hash`) dan tidak pernah dikembalikan pada respon API.
2. **`komoditas`**: Menyimpan daftar komoditas pangan beserta kategori, harga harian (Rp), dan status kondisi harga di pasar Kota Tarakan.

Skema lengkap tersedia pada [database/schema.sql](../database/schema.sql) dan seeder akun awal pada [database/seed_users.php](../database/seed_users.php).
