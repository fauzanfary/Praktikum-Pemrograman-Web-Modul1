# Laporan Peer Review Kode Proyek Teman Sejawat — Modul 15

* **Reviewer:** Ahmad Fauzan Al Ghifari (NPM: `2440304012`)
* **Proyek yang Ditinjau:** SKENA — Sistem Katalog Event dan Narasi Audio (**Reza Randika Putra**, NPM: `2440304016`)
* **Berkas yang Ditinjau:** `index.html` dan `README.md` (dari arsip `pemweb-obe-main.zip`)

---

## 1. Catatan Positif
* Struktur HTML5 sudah semantik (`<header>`, `<main>`, `<section>`, `<article>`, `<footer>`).
* Sudah menerapkan atribut bahasa `<html lang="id">`, *skip link* (`Lewati ke konten utama`), serta keterhubungan eksplisit `<label for="...">` dengan `id` pada seluruh elemen form.

---

## 2. Temuan dan Saran Perbaikan (*Actionable*)

### 1) [Keamanan Form & Validasi] Belum ada proteksi CSRF dan validasi sisi server (`index.html` baris 64)
* **Masalah:** Form pendaftaran kreator menggunakan `method="POST"` ke `/submit-pendaftaran`, tetapi belum menyertakan token CSRF dan validasi baru mengandalkan atribut `required` pada HTML (mudah dilewati lewat Postman/cURL). Endpoint `/submit-pendaftaran` juga belum tersedia di repositori.
* **Saran Perbaikan:** Tambahkan `<input type="hidden" name="csrf_token" ...>` di dalam form, buat endpoint PHP penerima yang memverifikasi token dengan `hash_equals()`, serta lakukan validasi ulang input (`nama-lengkap`, `email`, `kategori`) di sisi server.

### 2) [Performa & Standar HTML] Atribut `width` dan `height` gambar memakai persentase (`index.html` baris 28)
* **Masalah:** Tag `<img src="Asset/aku_gitaris.jpg" width="10%" height="10%" ...>` memakai satuan persen pada atribut HTML. Pada standar HTML5, atribut `width` dan `height` seharusnya berupa angka piksel agar browser dapat memesan ruang layout sejak awal (mencegah *Cumulative Layout Shift / CLS*).
* **Saran Perbaikan:** Ubah atribut HTML menjadi ukuran piksel asli gambar (misalnya `width="300" height="200"`), lalu atur tampilan responsifnya melalui CSS (`max-width: 100%; height: auto;`).

### 3) [Struktur Kode, UX & Aset] Pemakaian `<br><br>`, typo teks, dan aset belum tersedia (`index.html` baris 31, 44, 53, 61, 67–80 & `README.md`)
* **Masalah:**
  * Form menggunakan `<br><br>` untuk memberi jarak antar kolom input dan terdapat typo pada heading baris 61 (`"Berikan Masukkan dan bargabunglah"`).
  * Tautan `/event/suara-pesisir` serta file audio `/audio/midwest-emo.mp3` dan `/audio/metalhead.mp3` belum ada di direktori proyek sehingga berisiko menghasilkan `404 Not Found`.
  * Pada `README.md` terdapat typo URL (`httpp://localhost/pemweb-obe/`).
* **Saran Perbaikan:** Ganti `<br><br>` dengan CSS (`margin-bottom` atau `gap`), perbaiki typo teks menjadi *"Berikan Masukan dan Bergabunglah"* serta `http://localhost/pemweb-obe/`, dan pastikan seluruh file aset maupun halaman tujuan tersedia.
