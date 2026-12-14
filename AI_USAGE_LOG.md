# Log Penggunaan AI

**Mata Kuliah:** Praktikum Pemrograman Web (OBE)  
**Proyek:** Sembako Hub Tarakan  
**Pengembang:** Ahmad Fauzan Al Ghifari  

**AI Usage Log Modul1:**
| Tanggal | Tujuan Penggunaan AI | Prompt Ringkas | Hasil | Verifikasi | Keputusan Mahasiswa |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 26 Agustus 2026 | Memperbaiki localhost yang nyasar ke XAMPP, padahal sedang pakai Laragon. | "kenapa saat test keluarnya XAMPP padahal pakai Laragon" | AI menjelaskan Port 80 bentrok karena XAMPP masih aktif, dan menyuruh mematikan XAMPP. | Mematikan Apache di panel XAMPP dan melakukan restart server di Laragon. | Solusi berhasil. Localhost kembali mengarah ke folder kerja Laragon. |
| 26 Agustus 2026 | Memperbaiki error saat `git add` dan `git commit` di langkah 7. | "nothing added to commit... ini di langkah ke 7 gimana" | AI mengoreksi ada salah ketik (typo) dan memberi perintah `git config` untuk mendaftar identitas. | Mengetik ulang perintah Git tanpa typo dan mendaftarkan nama serta email. | Identitas Git beres, dan commit berhasil tersimpan di lokal (siap push). |

**AI Usage Log Modul2:**
| Tanggal | Tujuan Penggunaan AI | Prompt Ringkas | Hasil | Verifikasi | Keputusan Mahasiswa |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 08 Sept 2026 | Membuat kerangka semantic & aksesibilitas WCAG 2.1. | "Meminta evaluasi kode HTML terhadap parameter aksesibilitas WCAG 2.1" | Identifikasi kekurangan aksesibilitas keyboard dan penambahan fitur skip link. | Menguji navigasi keyboard (Tab) pada browser lokal. | Menambahkan `<a href="#konten-utama">` untuk aksesibilitas. |
| 08 Sept 2026 | Menyisipkan gambar dengan tag semantik. | "Meminta panduan menyisipkan file gambar lokal ke dalam struktur HTML semantik." | Implementasi tag `<figure>`, `<img>`, dan `<figcaption>`. | Mencocokkan teks *alt* dengan referensi visual dashboard harga pangan BI. | Memakai tag semantic tersebut pada halaman artikel berita. |
| 08 Sept 2026 | Visualisasi sitemap dan wireframe. | "Meminta pembuatan visualisasi sitemap dan wireframe awal." | Pembuatan hierarki blok diagram ASCII dan kode diagram Mermaid.js. | Meninjau kesesuaian diagram dengan alur navigasi web yang dirancang. | Menggunakan diagram untuk keperluan laporan dokumentasi proyek. |

**AI Usage Log Modul4:**
| Tanggal | Tujuan Penggunaan AI | Prompt Ringkas | Hasil | Verifikasi | Keputusan Mahasiswa |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 22 Sept 2026 | Validasi kriteria rubrik Modul 4 (JavaScript Modern). | "Tugas 4 - Logika JavaScript Modern... bantu saya mengerjakan tugas ini" | AI memetakan kode `app.js` & `utils.js` ke kriteria rubrik (ES Modules, Array Methods, Error Handling). | Membaca silang penjelasan AI dengan baris kode asli yang telah dibuat. | Memakai poin-poin tersebut sebagai referensi argumen saat verifikasi/wawancara dengan dosen. |
| 22 Sept 2026 | Panduan pengujian (testing) dan penyusunan laporan. | "sekarang beritahu untuk laporan nya dan gimana test dan apa yang harus di ss" | Mendapat instruksi detail cara cek *Console* & *Network*, daftar screenshot, dan draf refleksi. | Melakukan praktik inspeksi (*F12*) langsung pada peramban web. | Menjadikan draf refleksi dan hasil uji sebagai isi laporan tugas. |

<!-- SUKSES LANCAR REZEKI -->


**AI Usage Log Modul 11–15:**
| Tanggal | Tujuan Penggunaan AI | Prompt Ringkas | Hasil | Verifikasi | Keputusan Mahasiswa |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 10 Nov 2026 | Implementasi CRUD full-stack & validasi API komoditas (Modul 11). | "Bantu buat CRUD komoditas, validasi 422, dan error handling 500" | Pembuatan `src/KomoditasRepository.php`, `api/komoditas.php`, dan `docs/api.md`. | Uji langsung semua method CRUD di Postman & MySQL lokal. | Dipakai sebagai backend utama proyek Pangan Tarakanku. |
| 11 Nov 2026 | Implementasi autentikasi session, BCrypt, dan RBAC 401/403 (Modul 12). | "Bantu buat register, login, logout, /api/me.php, dan requireRole" | Pembuatan `src/AuthHelper.php`, `api/login.php`, `api/register.php`, `api/me.php`, `api/logout.php`. | Uji matriks role anonymous, viewer, petugas, admin di Postman. | Diterapkan penuh untuk melindungi endpoint modifikasi data. |
| 20 Nov 2026 | Security review OWASP Top 10:2025 & CSRF defense (Modul 13). | "Bantu kerjakan security review, CSRF token hash_equals, dan composer validate" | Penambahan `generateCsrfToken()`, `verifyCsrfToken()`, `api/csrf.php`, dan `uji_modul_13.php`. | Menjalankan `php uji_modul_13.php` (100% lulus) dan cek Postman 403. | Dipakai sebagai bukti remediasi keamanan pada branch `security-review`. |
| 01 Des 2026 | Testing 14 case, perbaikan Lighthouse, mode production & CI (Modul 14). | "Bantu buat TEST_PLAN, perbaiki isu Lighthouse, display_errors=Off, dan CI" | Pembuatan `TEST_PLAN.md`, perbaikan 5 isu `index.html`, proteksi `api/middleware.php`, `.github/workflows/php-lint.yml`. | Menjalankan `php uji_modul_14.php` (14/14 PASS) dan audit ulang Lighthouse (SEO 100, A11y 95). | Dipakai sebagai baseline kualitas sebelum rilis. |
| 10 Des 2026 | Finalisasi dokumentasi Release Candidate `v1.0.0-rc1` (Modul 15). | "Bantu rangkum modul 15 dan lengkapi dokumentasi final proyek" | Pembaruan `README.md`, `docs/api.md`, `docs/USER_GUIDE.md`, `docs/ERD.md`, `DEFINITION_OF_DONE.md`, `RELEASE_NOTES.md`. | Pemeriksaan ulang kesesuaian seluruh dokumen dengan endpoint aktual proyek. | Disimpan di repositori sebagai dokumentasi final proyek semester. |
