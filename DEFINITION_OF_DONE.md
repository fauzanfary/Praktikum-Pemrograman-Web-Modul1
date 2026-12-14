# Definition of Done (DoD) — Proyek Pangan Tarakanku

**Mahasiswa:** Ahmad Fauzan Al Ghifari (NPM: `2440304012`)  
**Versi Release Candidate:** `v1.0.0-rc1`  
**Lingkungan Baseline:** Laragon 5 + Apache 2.4 + MySQL 5.7 + PHP 8.4

Sebuah fitur pada aplikasi **Pangan Tarakanku** dinyatakan selesai (*Done*) apabila memenuhi seluruh kriteria berikut:

- [x] **Integrasi Full-Stack:** Frontend (`index.html`, `js/app.js`, `styles.css`), REST API PHP (`api/*.php`), dan basis data MySQL (`pemweb_obe`) terhubung dan berjalan normal.
- [x] **Autentikasi & Otorisasi (RBAC):** Register, login, logout, dan `/api/me.php` aktif; operasi modifikasi (`POST`, `PUT`, `DELETE`) pada `/api/komoditas.php` dibatasi hanya untuk peran `admin` dan `petugas` (`401`/`403` teruji).
- [x] **Keamanan (OWASP Top 10:2025):** Query memakai PDO Prepared Statements, output HTML memakai `textContent` / `htmlspecialchars`, CSRF token memakai `random_bytes(32)` + `hash_equals()`, file `.env` diabaikan `.gitignore`, dan `display_errors=Off` aktif saat mode production.
- [x] **Pengujian & Kualitas:** Minimal 12 test case (tersedia 14 test case di `TEST_PLAN.md`) lulus 100% (`php uji_modul_14.php` → `14/14 PASS`), serta audit Lighthouse diperbaiki (`SEO 100`, `Accessibility 95`, `Best Practices 96`, `CLS 0`).
- [x] **Code Review & Refactor:** Kode sudah ditinjau, duplikasi blok berita di `index.html` dihapus, dan seluruh file PHP lulus syntax check (`php -l`).
- [x] **Dokumentasi & Fallback Demo:** `README.md`, `docs/api.md`, `docs/USER_GUIDE.md`, `docs/ERD.md`, `AI_USAGE_LOG.md`, `RELEASE_NOTES.md`, dan fallback lokal Laragon 5 tersedia.
