# Release Notes — Pangan Tarakanku (`v1.0.0-rc1`)
## Perubahan Minggu 9 s.d. Minggu 15

### `v1.0.0-rc1` (Minggu 15 — Finalisasi, Code Review & Dokumentasi)
* Melengkapi dokumentasi final: `README.md` (13 bagian standar), `DEFINITION_OF_DONE.md`, `docs/api.md`, `docs/USER_GUIDE.md`, `docs/ERD.md`, dan `AI_USAGE_LOG.md`.
* Menambahkan catatan pemetaan arsitektur ke framework modern (Laravel / React) sebagai pengayaan.
* Menyiapkan paket *release candidate* beserta panduan fallback demo lokal Laragon 5 + PHP 8.4.

### Minggu 14 — Testing, Quality Audit, Deployment & CI
* Menyusun `TEST_PLAN.md` berisi 14 skenario pengujian (termasuk 2 *negative test*) dan skrip uji otomatis `uji_modul_14.php` dengan hasil **14/14 PASS (100%)**.
* Memperbaiki 5 isu Lighthouse di `index.html`: menghapus duplikasi blok berita, menambahkan `aria-label` tombol/input, menambahkan `width`/`height` & `loading="lazy"` gambar, serta menambah `<meta name="description">` dan `<h1>` (skor: **SEO 100**, **Accessibility 95**, **Best Practices 96**, **CLS 0**).
* Menambahkan mode production (`display_errors=Off`) pada `api/middleware.php` dan pipeline CI `.github/workflows/php-lint.yml` berbasis PHP 8.4.

### Minggu 13 — Security Review & OWASP Top 10:2025
* Membuat branch `security-review` dan mengaudit 7 area risiko OWASP Top 10:2025.
* Menambahkan CSRF token kriptografis (`random_bytes(32)`) dan verifikasi *timing-safe* (`hash_equals()`) di `src/AuthHelper.php` serta endpoint `api/csrf.php`.
* Memastikan seluruh query memakai PDO Prepared Statements, render DOM memakai `textContent`, `.env` diabaikan `.gitignore`, dan dependensi Composer lulus validasi (`composer.phar validate`).

### Minggu 12 — Authentication, Session & Authorization
* Menambahkan tabel `users` dan seeder `database/seed_users.php` dengan password hashing BCrypt (`password_hash()`).
* Membuat endpoint `api/register.php`, `api/login.php`, `api/me.php`, dan `api/logout.php` berbasis session cookie (`HttpOnly`, `SameSite=Lax`, `session_regenerate_id(true)`).
* Menambahkan helper `requireLogin()` dan `requireRole(['admin', 'petugas'])` di `src/AuthHelper.php` untuk melindungi operasi modifikasi komoditas.

### Minggu 9–11 — REST API, Database MySQL & CRUD Full-Stack
* Membangun REST API dasar (`api/middleware.php`, `api/health.php`, `api/komoditas.php`) dengan format respon JSON konsisten.
* Menghubungkan aplikasi ke basis data MySQL (`pemweb_obe`) melalui PDO (`config/database.php` & `src/KomoditasRepository.php`).
* Mengimplementasikan CRUD penuh (Create, Read, Update, Delete), filter kategori, pencarian, pagination, validasi input (`422`), dan penanganan error terstruktur (`400`, `404`, `500`).
