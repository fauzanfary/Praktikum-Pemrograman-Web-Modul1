# Panduan Pengguna (User Guide) — Pangan Tarakanku

**Pangan Tarakanku** adalah aplikasi web pemantauan harga pangan harian, peta wilayah, Harga Eceran Tertinggi (HET), dan berita pangan untuk masyarakat serta petugas pasar di Kota Tarakan.

---

## 1. Alur Penggunaan untuk Masyarakat Umum (`viewer` / Publik)
1. Buka halaman utama aplikasi (`http://localhost/pemweb-obe/index.html` atau URL deployment).
2. Lihat kartu harga rata-rata komoditas hari ini dan geser menggunakan tombol panah kiri/kanan.
3. Pantau peta wilayah Tarakan serta tabel Harga Eceran Tertinggi (HET).
4. Gunakan kotak pencarian (**Cari komoditas...**), filter kondisi (**Harga Naik / Turun / Stabil**), dan tombol **Mode Terang / Gelap** untuk menyesuaikan tampilan.
5. Baca berita pangan terkini di bagian bawah halaman dan cari judul berita lewat kolom pencarian berita.

## 2. Alur Penggunaan untuk Petugas Pasar (`petugas`) & Admin Dinas (`admin`)
1. Login melalui endpoint `POST /api/login.php` memakai akun resmi:
   * Admin: `admin@tarakanku.go.id`
   * Petugas: `petugas.gusher@tarakanku.go.id`
2. Setelah sesi login aktif (`PHPSESSID`), petugas/admin dapat:
   * **Menambah data komoditas baru** melalui form pendataan di halaman utama atau `POST /api/komoditas.php`.
   * **Memperbarui harga/kondisi komoditas** melalui `PUT / PATCH /api/komoditas.php?id={id}`.
   * **Menghapus data komoditas** melalui `DELETE /api/komoditas.php?id={id}`.
3. Setelah selesai, akhiri sesi secara aman melalui `POST /api/logout.php`.

## 3. Batasan Hak Akses
* Pengguna belum login (*anonymous*) yang mencoba menambah/menghapus data akan ditolak dengan **HTTP 401 Unauthorized**.
* Pengguna dengan peran `viewer` yang mencoba menambah/menghapus data akan ditolak dengan **HTTP 403 Forbidden**.
