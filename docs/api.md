# Dokumentasi REST API — Pangan Tarakanku (`v1.0.0-rc1`)

**Proyek:** Pangan Tarakanku (Sistem Monitoring Harga Pangan Kota Tarakan)  
**Base URL Lokal:** `http://localhost/pemweb-obe`  
**Format Data:** `application/json; charset=utf-8`

---

## Ringkasan Seluruh Endpoint Aktual

| Method | Endpoint | Tujuan | Auth / Role | Request | Response | Status Code |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/health.php` | Cek status kesehatan API | Publik | - | `{ "status": "ok", ... }` | `200` |
| `GET` | `/api/csrf.php` | Mengambil CSRF token sesi aktif | Publik / Sesi | Cookie `PHPSESSID` | `{ "status": "success", "csrf_token": "..." }` | `200` |
| `POST` | `/api/register.php` | Mendaftarkan akun baru | Publik | JSON: `nama`, `email`, `password`, `role` | `{ "status": "success", "data": { id, nama, email, role } }` | `201`, `400`, `422` |
| `POST` | `/api/login.php` | Autentikasi & membuat sesi cookie | Publik | JSON: `email`, `password` | `{ "status": "success", "data": { id, nama, email, role } }` + `Set-Cookie` | `200`, `400`, `401` |
| `GET` | `/api/me.php` | Melihat profil user yang sedang login | Login (semua role) | Cookie `PHPSESSID` | `{ "status": "success", "data": { id, nama, email, role, created_at } }` | `200`, `401` |
| `POST` | `/api/logout.php` | Menghapus sesi & cookie login | Login (semua role) | Cookie `PHPSESSID` | `{ "status": "success", "message": "Logout berhasil..." }` | `200` |
| `GET` | `/api/komoditas.php` | Daftar komoditas (filter, search, pagination) | Publik | Query: `kategori`, `search`, `page`, `per_page` | `{ "status": "success", "data": [...], "pagination": {...} }` | `200`, `500` |
| `GET` | `/api/komoditas.php?id={id}` | Detail satu komoditas | Publik | Query: `id` (integer > 0) | `{ "status": "success", "data": { id, nama, kategori, harga, kondisi } }` | `200`, `400`, `404` |
| `POST` | `/api/komoditas.php` | Menambah komoditas baru | `admin`, `petugas` | JSON: `nama`, `kategori`, `harga`, `kondisi` | `{ "status": "success", "data": { id, ... } }` | `201`, `400`, `401`, `403`, `422` |
| `PUT / PATCH` | `/api/komoditas.php?id={id}` | Memperbarui data komoditas | `admin`, `petugas` | Query: `id` + JSON field yang diubah | `{ "status": "success", "data": { id, ... } }` | `200`, `400`, `401`, `403`, `404`, `422` |
| `DELETE` | `/api/komoditas.php?id={id}` | Menghapus data komoditas | `admin`, `petugas` | Query: `id` (integer > 0) | `{ "status": "success", "message": "Komoditas berhasil dihapus." }` | `200`, `400`, `401`, `403`, `404` |

---

## Format Standar Respons Error
Seluruh endpoint menggunakan struktur error JSON konsisten tanpa pernah membocorkan `password_hash`, detail SQL, maupun stack trace PHP pada mode production (`display_errors=Off`):

```json
{
  "status": "error",
  "error": {
    "code": 403,
    "message": "Akses ditolak. Anda tidak memiliki izin untuk melakukan tindakan ini.",
    "fields": {
      "required_roles": ["admin", "petugas"],
      "current_role": "viewer"
    }
  }
}
```
