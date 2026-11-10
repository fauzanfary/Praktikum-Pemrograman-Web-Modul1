# Dokumentasi REST API - Resource Komoditas Pangan
**Proyek:** Pangan Tarakanku (Sistem Monitoring Harga Pangan Kota Tarakan)  
**Standar:** Pemrograman Web OBE 2026 - Modul 11 (CRUD Full-Stack, Validation & Error Handling)  
**Base URL:** `http://localhost/pemweb-obe/api/komoditas.php`

---

## Ringkasan Endpoint

| HTTP Method | Path | Tujuan | Parameter / Body | Status Code Sukses | Status Code Gagal |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/komoditas.php` | Mengambil daftar komoditas | Query: `kategori`, `search`, `page`, `per_page` | `200 OK` (JSON Array & Pagination) | `400 Bad Request` |
| `GET` | `/api/komoditas.php?id={id}` | Mengambil detail 1 komoditas | Query: `id` (integer) | `200 OK` (JSON Object) | `400 Bad Request`, `404 Not Found` |
| `POST` | `/api/komoditas.php` | Menambah komoditas baru | JSON Body: `nama`, `kategori`, `harga`, `kondisi` | `201 Created` | `400 Bad Request`, `422 Unprocessable` |
| `PUT / PATCH`| `/api/komoditas.php?id={id}` | Memperbarui komoditas | Query: `id`, JSON Body: field yang ingin diperbarui | `200 OK` | `400 Bad Request`, `404 Not Found`, `422 Unprocessable` |
| `DELETE` | `/api/komoditas.php?id={id}` | Menghapus komoditas | Query: `id` (integer) | `200 OK` | `400 Bad Request`, `404 Not Found` |

---

## Format Standar Respons

### 1. Respons Berhasil (Success)
```json
{
  "status": "success",
  "data": { ... },
  "pagination": {
    "total": 5,
    "page": 1,
    "per_page": 10,
    "total_pages": 1
  }
}
```

### 2. Respons Error Konsisten
Sesuai standar Modul 11 Dasar Teori 2: `{ "error": { "code", "message", "fields" } }` tanpa membocorkan kredensial basis data atau stack trace.
```json
{
  "status": "error",
  "error": {
    "code": 422,
    "message": "Validasi data komoditas gagal.",
    "fields": {
      "nama": "Nama komoditas harus antara 3 hingga 120 karakter.",
      "harga": "Harga harus berupa bilangan bulat positif (>= 0)."
    }
  }
}
```

---

## Rincian Spesifikasi Endpoint

### 1. GET /api/komoditas.php (Collection, Filter, Search, Pagination)
* **Tujuan:** Mengambil data komoditas pangan pokok dengan pencarian, filter kategori, dan pembatasan halaman.
* **Query Parameters:**
  * `kategori` *(string, opsional)*: Pilihan kategori (misal: `Bumbu Dapur`, `Bahan Pokok`, `Daging`, `Minyak`).
  * `search` *(string, opsional)*: Kata kunci nama komoditas.
  * `page` *(int, opsional, default: 1)*: Nomor halaman.
  * `per_page` *(int, opsional, default: 10)*: Jumlah data per halaman.
* **Contoh Request:** `GET /api/komoditas.php?kategori=Bumbu%20Dapur&page=1&per_page=5`
* **Contoh Respons (200 OK):**
```json
{
  "status": "success",
  "data": [
    {
      "id": 3,
      "nama": "Cabai Rawit Merah",
      "kategori": "Bumbu Dapur",
      "harga": 75000,
      "kondisi": "Harga Naik",
      "created_at": "2026-10-28 10:32:00",
      "updated_at": "2026-10-28 10:32:00"
    }
  ],
  "pagination": {
    "total": 1,
    "page": 1,
    "per_page": 5,
    "total_pages": 1
  }
}
```

---

### 2. GET /api/komoditas.php?id={id} (Single Resource)
* **Tujuan:** Mengambil satu record komoditas berdasarkan kunci primer `id`.
* **Contoh Request:** `GET /api/komoditas.php?id=1`
* **Contoh Respons (200 OK):**
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "nama": "Beras Medium",
    "kategori": "Bahan Pokok",
    "harga": 14500,
    "kondisi": "Harga Naik"
  }
}
```
* **Contoh Respons jika ID Tidak Ditemukan (404 Not Found):**
```json
{
  "status": "error",
  "error": {
    "code": 404,
    "message": "Komoditas dengan ID 99999 tidak ditemukan.",
    "fields": { "id": "Data tidak ada" }
  }
}
```

---

### 3. POST /api/komoditas.php (Create Resource)
* **Tujuan:** Menambahkan data komoditas baru ke database dengan prepared statement.
* **Headers:** `Content-Type: application/json`
* **Body Request:**
```json
{
  "nama": "Ikan Bandeng Juata",
  "kategori": "Daging & Telur",
  "harga": 38000,
  "kondisi": "Harga Stabil"
}
```
* **Contoh Respons Berhasil (201 Created):**
```json
{
  "status": "success",
  "message": "Komoditas berhasil ditambahkan.",
  "data": {
    "id": 7,
    "nama": "Ikan Bandeng Juata",
    "kategori": "Daging & Telur",
    "harga": 38000,
    "kondisi": "Harga Stabil"
  }
}
```

---

### 4. PUT / PATCH /api/komoditas.php?id={id} (Update Resource)
* **Tujuan:** Memperbarui data komoditas yang ada berdasarkan ID.
* **Headers:** `Content-Type: application/json`
* **Query Parameter:** `id` (integer)
* **Body Request:**
```json
{
  "harga": 40000,
  "kondisi": "Harga Naik"
}
```
* **Contoh Respons Berhasil (200 OK):**
```json
{
  "status": "success",
  "message": "Komoditas berhasil diperbarui.",
  "data": {
    "id": 7,
    "nama": "Ikan Bandeng Juata",
    "kategori": "Daging & Telur",
    "harga": 40000,
    "kondisi": "Harga Naik"
  }
}
```

---

### 5. DELETE /api/komoditas.php?id={id} (Delete Resource)
* **Tujuan:** Menghapus komoditas setelah memeriksa existence datanya.
* **Query Parameter:** `id` (integer)
* **Contoh Request:** `DELETE /api/komoditas.php?id=7`
* **Contoh Respons Berhasil (200 OK):**
```json
{
  "status": "success",
  "message": "Komoditas dengan ID 7 berhasil dihapus."
}
```
* **Contoh Respons jika ID Tidak Ada (404 Not Found):**
```json
{
  "status": "error",
  "error": {
    "code": 404,
    "message": "Komoditas dengan ID 99999 tidak ditemukan untuk dihapus.",
    "fields": { "id": "Data tidak ada" }
  }
}
```

