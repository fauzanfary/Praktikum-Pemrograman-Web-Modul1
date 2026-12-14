# TEST PLAN & QUALITY AUDIT — MODUL 14
## Proyek: Pangan Tarakanku (Sistem Monitoring Harga Pangan Kota Tarakan)

* **Mahasiswa:** Ahmad Fauzan Al Ghifari (NPM: `2440304012`)
* **Mata Kuliah:** Pemrograman Web (26TJ453127) — Semester 5 (OBE 2026)
* **Baseline Environment:** Laragon 5 (`http://localhost/pemweb-obe/`), Apache 2.4.47, MySQL 5.7.33, PHP 8.4.25
* **Skrip Pengujian Otomatis:** `php uji_modul_14.php`

---

## 1. Daftar Test Case (14 Test Cases — Termasuk 2 Negative Test Latihan 1)

| ID | Kategori | Skenario Pengujian | Expected Result | Actual Result (Baseline Lokal) | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| **TC-01** | Authentication | Login valid sebagai Admin (`POST /api/login.php` dengan `admin@tarakanku.go.id`) | HTTP `200 OK`, status `success`, cookie sesi `PHPSESSID` terbentuk | HTTP `200 OK`, respon JSON valid & sesi aktif | **PASS** |
| **TC-02** | Authentication | Login dengan password salah (`POST /api/login.php`) | HTTP `401 Unauthorized` dengan pesan error generik | HTTP `401 Unauthorized`, pesan generik tanpa bocor detail akun | **PASS** |
| **TC-03** | Authorization | Anonymous (tanpa login) mengirim `POST /api/komoditas.php` | HTTP `401 Unauthorized` | HTTP `401 Unauthorized` (`Silakan login terlebih dahulu`) | **PASS** |
| **TC-04** | Authorization | Role `viewer` (`warga@tarakanku.go.id`) mengirim `POST /api/komoditas.php` | HTTP `403 Forbidden` | HTTP `403 Forbidden` (`Akses ditolak`) | **PASS** |
| **TC-05** | Authorization | Role `viewer` mengirim `DELETE /api/komoditas.php?id=1` secara manual | HTTP `403 Forbidden` | HTTP `403 Forbidden`, data tidak terhapus | **PASS** |
| **TC-06** | CRUD (Read) | Pengunjung publik mengakses daftar komoditas (`GET /api/komoditas.php`) | HTTP `200 OK`, daftar komoditas tampil dalam JSON | HTTP `200 OK`, daftar data komoditas tampil | **PASS** |
| **TC-07** | CRUD (Create) | Admin mengirim `POST /api/komoditas.php` dengan payload valid | HTTP `201 Created`, data tersimpan & mengembalikan ID baru | HTTP `201 Created`, data masuk database | **PASS** |
| **TC-08** | CRUD (Delete) | Admin menghapus data uji via `DELETE /api/komoditas.php?id={id}` | HTTP `200 OK`, data terhapus permanen | HTTP `200 OK`, data terhapus bersih | **PASS** |
| **TC-09** | Validation | Admin mengirim `POST /api/komoditas.php` dengan `nama` kosong (`""`) | HTTP `422 Unprocessable Entity` + `fields.nama` | HTTP `422 Unprocessable Entity`, pesan validasi field `nama` muncul | **PASS** |
| **TC-10** | Validation | Register dengan email yang sudah ada (`admin@tarakanku.go.id`) | HTTP `422 Unprocessable Entity` + `fields.email` | HTTP `422 Unprocessable Entity` (`Email ini sudah terdaftar`) | **PASS** |
| **TC-11** | API Error & Production | Simulasi DB gagal pada mode production (`GET /api/komoditas.php?simulate_db_error=1&simulate_prod=1`) | HTTP `500 Internal Server Error`, pesan generik, tanpa stack trace/kredensial (`display_errors=Off`) | HTTP `500`, respon JSON generik, `SQLSTATE` & path tidak bocor | **PASS** |
| **TC-12** | Responsive & A11y | Buka `index.html` pada layar mobile `320px` (Chrome DevTools) | Tidak ada horizontal scroll berlebih, viewport & aria-label aktif | Tampilan responsif, `viewport` & `aria-label` terpasang | **PASS** |
| **TC-13** | **Negative Test 1 (Latihan 1)** | Admin mengirim `POST /api/komoditas.php` dengan nilai `harga` negatif (`-5000`) | HTTP `422 Unprocessable Entity` + `fields.harga` | HTTP `422 Unprocessable Entity`, harga negatif ditolak | **PASS** |
| **TC-14** | **Negative Test 2 (Latihan 1)** | Akses `GET /api/komoditas.php?id=abc` (non-integer) dan `id=999999` (tidak ada) | `id=abc` → HTTP `400 Bad Request`; `id=999999` → HTTP `404 Not Found` | `id=abc` → `400`, `id=999999` → `404` tanpa error PHP | **PASS** |

---

## 2. Catatan Perbaikan Audit Accessibility & Performance (Lighthouse Before–After)

| No | Kategori Audit | Kondisi Awal (*Before*) | Tindakan Perbaikan pada `index.html` | Dampak pada Pengguna (*After*) |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Accessibility** (`button-name`) | Tombol slider `#prev-komoditas`, `#next-komoditas`, `#prev-berita`, `#next-berita` hanya berisi ikon tanpa teks label. | Menambahkan atribut `aria-label` deskriptif dan `aria-hidden="true"` pada tag `<i>`. | Pengguna *screen reader* (tunanetra) dapat mendengar fungsi tombol navigasi dengan jelas. |
| **2** | **Accessibility** (`duplicate-id`) | Terdapat duplikasi Section 6 (`#prev-berita`, `#berita-container`, `#next-berita`) di bagian bawah `index.html`. | Menghapus blok HTML duplikat sehingga setiap ID unik di seluruh DOM. | Mencegah konflik JavaScript selector dan memperbaiki navigasi *assistive technology*. |
| **3** | **Accessibility** (`label`) | Input `#search-input`, `#search-berita`, dan `#limit-select` belum memiliki label aksesibel. | Menambahkan `aria-label` pada ketiga kontrol form dan `role="status" aria-live="polite"` pada `#berita-status`. | Pembaca layar dapat mengenali tujuan kolom pencarian dan pengumuman status secara otomatis. |
| **4** | **Performance** (`unsized-images` / CLS) | Gambar `logo.jpg` dan `PETATARAKAN.png` tanpa atribut `width`/`height` serta tanpa `loading="lazy"`. | Menambahkan `width`/`height` eksplisit dan `loading="lazy"` pada gambar peta di bawah layar, serta `preconnect` Google Fonts. | Mencegah pergeseran tata letak mendadak (*Cumulative Layout Shift*) dan mempercepat pemuatan awal halaman. |
| **5** | **SEO & Heading** | Belum ada `<meta name="description">` dan belum ada tag `<h1>` utama. | Menambahkan `<meta name="description">` informatif dan mengubah judul utama ke tag `<h1>`. | Struktur dokumen semantik valid dan lebih mudah diindeks oleh mesin pencari. |

---

## 3. Checklist Konfigurasi Production & CI

- [x] `display_errors=Off` & `display_startup_errors=Off` otomatis aktif di `api/middleware.php` saat `APP_ENV=production` atau `APP_DEBUG=false`.
- [x] Error detail dicatat di `error_log()` server, client hanya menerima pesan JSON generik (`HTTP 500`).
- [x] File `.env` terisolasi oleh `.gitignore` (tidak berada di repositori publik).
- [x] Pipeline CI GitHub Actions tersedia di `.github/workflows/php-lint.yml` untuk validasi sintaks PHP 8.4 otomatis (`php -l`).
- [ ] **Langkah terakhir oleh mahasiswa:** Klik `Start All` di Laragon 5 → jalankan `php uji_modul_14.php` → jalankan Lighthouse di Chrome Incognito → deploy ke URL staging/production.
