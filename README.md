# Pangan Tarakanku — Sistem Informasi Pemantauan Harga Pangan Kota Tarakan (`v1.0.0-rc1`)

## 1. Nama dan Tujuan Aplikasi
**Pangan Tarakanku** adalah aplikasi web full-stack untuk memantau harga pangan pokok harian, peta sebaran harga per wilayah, informasi Harga Eceran Tertinggi (HET), serta berita pangan di Kota Tarakan, Kalimantan Utara. Proyek ini dikembangkan secara inkremental sebagai proyek individu Mata Kuliah Praktikum Pemrograman Web OBE 2026 (Program Studi Sarjana Teknik Komputer, Universitas Borneo Tarakan).

## 2. Masalah dan Pengguna Sasaran
* **Masalah:** Masyarakat dan pedagang di wilayah pesisir/perbatasan (Kota Tarakan) sering kesulitan memantau fluktuasi harga bahan pokok harian antar pasar secara transparan dan cepat.
* **Pengguna Sasaran:**
  1. **Masyarakat Umum (`viewer` / Publik):** Memantau harga harian, HET, peta wilayah, dan berita pangan.
  2. **Petugas Pasar (`petugas`):** Mencatat dan memperbarui data harga komoditas pasar.
  3. **Admin Dinas (`admin`):** Mengelola penuh data komoditas dan memantau kualitas data.

## 3. Fitur Utama
* Dashboard kartu harga rata-rata komoditas dengan slider interaktif, pencarian, filter kondisi harga, dan mode terang/gelap.
* Peta wilayah Kota Tarakan, tabel peraturan & HET, serta berita pangan terkini berbasis Fetch API.
* REST API CRUD penuh pada entitas komoditas (`/api/komoditas.php`) dengan filter, pencarian, pagination, dan validasi input.
* Sistem Autentikasi & Otorisasi berbasis peran (`admin`, `petugas`, `viewer`) menggunakan session cookie (`HttpOnly`, `SameSite=Lax`) dan hashing BCrypt.
* Pertahanan keamanan OWASP Top 10:2025: PDO Prepared Statements, `textContent` anti-XSS, CSRF Token (`hash_equals`), dan mode production `display_errors=Off`.

## 4. Arsitektur dan Stack Teknologi
* **Frontend:** HTML5 Semantik, CSS3 Modern (Flexbox, Grid, Custom Properties, Responsive), JavaScript ES Modules (`js/app.js`).
* **Backend:** PHP 8.4 Native Modular (`api/*.php`, `src/KomoditasRepository.php`, `src/AuthHelper.php`, `api/middleware.php`).
* **Database:** MySQL 5.7+ / MariaDB (`pemweb_obe`) melalui PDO.
* **Dependency & CI:** Composer (`vlucas/phpdotenv`), GitHub Actions (`.github/workflows/php-lint.yml`).
* **Server Lokal Standar:** Laragon 5 (`Apache 2.4` + `PHP 8.4` + `MySQL`).

## 5. Persyaratan dan Instalasi (Mode Lokal — Laragon 5 + PHP 8.4)
1. Pasang **Laragon 5** dengan **PHP 8.4** dan **MySQL** aktif.
2. Clone repositori ke direktori web Laragon:
   ```cmd
   cd C:\laragon\www
   git clone https://github.com/fauzanfary/Praktikum-Pemrograman-Web-Modul1.git pemweb-obe
   cd pemweb-obe
   ```
3. Pasang dependensi Composer:
   ```cmd
   php C:\laragon\bin\composer\composer.phar install
   ```
4. Salin konfigurasi environment lokal:
   ```cmd
   copy .env.example .env
   ```
5. Jalankan **Laragon 5 → Start All**, lalu akses aplikasi pada `http://localhost/pemweb-obe/index.html`.

## 6. Konfigurasi Environment (`.env`)
File `.env` lokal tidak pernah di-commit ke Git (diblokir di `.gitignore`). Gunakan `.env.example` sebagai acuan:
```env
APP_ENV=development
APP_DEBUG=true
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pemweb_obe
DB_USERNAME=root
DB_PASSWORD=
```
*Untuk server production, ubah `APP_ENV=production` dan `APP_DEBUG=false` agar `display_errors=Off` aktif otomatis.*

## 7. Skema Database & Migration / Seeding
1. Buat database `pemweb_obe` lalu import [database/schema.sql](database/schema.sql).
2. Jalankan seeder akun awal:
   ```cmd
   php database/seed_users.php
   ```
3. Diagram ERD lengkap tersedia pada [docs/ERD.md](docs/ERD.md).

## 8. Dokumentasi API
Dokumentasi lengkap seluruh endpoint aktual tersedia di [docs/api.md](docs/api.md), dan panduan pengguna di [docs/USER_GUIDE.md](docs/USER_GUIDE.md).

| Method | Endpoint | Tujuan | Auth / Role | Status Code |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/register.php` | Daftar akun baru | Publik | `201`, `422` |
| `POST` | `/api/login.php` | Login & buat sesi | Publik | `200`, `401` |
| `GET` | `/api/me.php` | Profil user login | Login | `200`, `401` |
| `POST` | `/api/logout.php` | Akhiri sesi | Login | `200` |
| `GET` | `/api/csrf.php` | Ambil CSRF token | Publik / Sesi | `200` |
| `GET` | `/api/komoditas.php` | Daftar / detail komoditas | Publik | `200`, `400`, `404` |
| `POST` | `/api/komoditas.php` | Tambah komoditas | `admin`, `petugas` | `201`, `401`, `403`, `422` |
| `PUT/PATCH` | `/api/komoditas.php?id={id}` | Ubah komoditas | `admin`, `petugas` | `200`, `401`, `403`, `404`, `422` |
| `DELETE` | `/api/komoditas.php?id={id}` | Hapus komoditas | `admin`, `petugas` | `200`, `401`, `403`, `404` |

## 9. Akun Demo & Peran (Lokal)
| Role | Email | Password Demo | Hak Akses |
| :--- | :--- | :--- | :--- |
| `admin` | `admin@tarakanku.go.id` | `AdminTarakan2026!` | Penuh (GET, POST, PUT, DELETE) |
| `petugas` | `petugas.gusher@tarakanku.go.id` | `PetugasGusher123!` | Kelola komoditas (GET, POST, PUT, DELETE) |
| `viewer` | `warga@tarakanku.go.id` | `WargaTarakan123!` | Hanya baca (GET); POST/DELETE ditolak `403` |

## 10. Testing, Security & Deployment (Ringkasan Before–After Modul 13–14)
* **Security Review (Modul 13):** 7 area OWASP Top 10:2025 diaudit; `requireRole(['admin','petugas'])` menegakkan `401`/`403`; CSRF token `random_bytes(32)` + `hash_equals()` aktif; `php uji_modul_13.php` lulus 100%; `composer.phar validate` valid.
* **Testing & Audit (Modul 14):** 14 test case di [TEST_PLAN.md](TEST_PLAN.md) lulus 100% (`php uji_modul_14.php` → `14/14 PASS`). Perbaikan 5 isu Lighthouse di `index.html` menghasilkan skor **Performance 88 (CLS 0)**, **Accessibility 95**, **Best Practices 96**, dan **SEO 100**.
* **URL Deployment & Fallback Lokal:**
  * Staging/Production: *(isi URL hosting aktif saat demo)*
  * Fallback Demo Lokal: `http://localhost/pemweb-obe/index.html` (Laragon 5 + PHP 8.4 + export database lokal). Lihat [DEPLOYMENT_NOTES.md](DEPLOYMENT_NOTES.md) dan [RELEASE_NOTES.md](RELEASE_NOTES.md).

## 11. Kontributor
* **Ahmad Fauzan Al Ghifari** — NPM `2440304012` (Program Studi Sarjana Teknik Komputer, Fakultas Teknik, Universitas Borneo Tarakan).

## 12. AI Usage Disclosure
Penggunaan AI dalam proyek ini bersifat membantu penyusunan struktur kode, audit keamanan/aksesibilitas, dan perancangan test case. Seluruh kode dan hasil pengujian diverifikasi secara mandiri di Laragon 5, Postman, dan Chrome DevTools. Catatan lengkap tersedia pada [AI_USAGE_LOG.md](AI_USAGE_LOG.md).

## 13. Lisensi dan Sumber Aset
Dikembangkan untuk keperluan akademik Praktikum Pemrograman Web OBE 2026 Universitas Borneo Tarakan. Ikon antarmuka menggunakan Font Awesome 6 dan tipografi menggunakan Google Fonts (`Inter`).
