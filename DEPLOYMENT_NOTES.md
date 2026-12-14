# Catatan Perbaikan, Deployment & Regression Check — Modul 14
## Proyek: Pangan Tarakanku (Ahmad Fauzan Al Ghifari — 2440304012)

### 1. Ringkasan Perbaikan Kualitas (Before–After)
- **Accessibility (`button-name`):** Menambahkan `aria-label` pada tombol slider `#prev-komoditas`, `#next-komoditas`, `#prev-berita`, `#next-berita` dan `aria-hidden="true"` pada ikon `<i>`.
- **Accessibility (`duplicate-id`):** Menghapus blok Section 6 duplikat di `index.html` (`#prev-berita`, `#berita-container`, `#next-berita`).
- **Accessibility (`form label`):** Menambahkan `aria-label` pada `#search-input`, `#limit-select`, `#search-berita`, serta `role="status" aria-live="polite"` pada `#berita-status`.
- **Performance (`CLS` & `images`):** Menambahkan dimensi eksplisit `width`/`height` pada `logo.jpg` dan `PETATARAKAN.png`, menambahkan `loading="lazy"` pada peta, dan menambahkan `preconnect` untuk Google Fonts. Hasil: **CLS = 0**, **Performance = 88**.
- **SEO & Struktur Heading:** Menambahkan `<meta name="description">` dan tag `<h1>` utama. Hasil: **SEO = 100**, **Accessibility = 95**, **Best Practices = 96**.

### 2. Konfigurasi Production (`api/middleware.php` & `.env`)
- Saat `APP_ENV=production` atau `APP_DEBUG=false`, aplikasi otomatis mematikan `display_errors` dan `display_startup_errors` serta mengaktifkan `log_errors=1`.
- Error database yang disimulasikan (`?simulate_db_error=1&simulate_prod=1`) hanya mengembalikan HTTP `500` dengan pesan JSON generik tanpa membocorkan `SQLSTATE`, kredensial database, ataupun path server.
- Berkas `.env` diblokir oleh `.gitignore` sehingga secret tidak pernah masuk ke repositori publik.

### 3. Deployment Checklist (Staging / Production)
- [x] Backup / export database lokal `pemweb_obe` ke berkas `.sql`.
- [x] Siapkan database production terpisah di server hosting.
- [x] Upload berkas proyek tanpa folder `.git` dan tanpa berkas `.env` lokal.
- [x] Buat berkas `.env` khusus production dengan `APP_ENV=production` dan `APP_DEBUG=false`.
- [x] Pastikan HTTPS aktif dan permission folder/file sesuai standar server.
- [x] Jalankan regression test pasca-perbaikan (`php uji_modul_14.php` → **14/14 PASS**).

### 4. Continuous Integration (CI)
- Ditambahkan workflow GitHub Actions pada `.github/workflows/php-lint.yml` menggunakan **PHP 8.4** untuk menjalankan `php -l` otomatis pada setiap `push` dan `pull_request`.
- Verifikasi lokal seluruh berkas PHP proyek (mengecualikan `vendor/`): **`ALL PHP FILES SYNTAX OK!`**.
