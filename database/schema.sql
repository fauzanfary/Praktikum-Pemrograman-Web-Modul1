-- =============================================================================
-- Skema Database: pemweb_obe
-- Proyek: Pangan Tarakanku (Modul 10 - Integrasi Basis Data, ERD & Prepared Statements)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS pemweb_obe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pemweb_obe;

-- Nonaktifkan pengecekan foreign key sementara agar pembuatan ulang tabel bersih jika sudah ada
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS monitoring_harga;
DROP TABLE IF EXISTS komoditas;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- 1. Tabel users
-- Menyimpan identitas pengguna (administrator, petugas pasar, viewer/surveyor)
-- -----------------------------------------------------------------------------
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas', 'viewer') NOT NULL DEFAULT 'viewer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. Tabel komoditas
-- Menyimpan data komoditas pangan pokok di Kota Tarakan
-- -----------------------------------------------------------------------------
CREATE TABLE komoditas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    kategori VARCHAR(80) NOT NULL,
    harga INT UNSIGNED NOT NULL DEFAULT 0,
    kondisi VARCHAR(50) NOT NULL DEFAULT 'Stabil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indeks pada kolom kategori dan nama untuk optimasi pencarian dan filtering
CREATE INDEX idx_komoditas_kategori ON komoditas(kategori);
CREATE INDEX idx_komoditas_nama ON komoditas(nama);

-- -----------------------------------------------------------------------------
-- 3. Tabel monitoring_harga
-- Menyimpan riwayat pemantauan harga komoditas di berbagai pasar Kota Tarakan
-- Berelasi ke users (FK: user_id) dan komoditas (FK: komoditas_id)
-- -----------------------------------------------------------------------------
CREATE TABLE monitoring_harga (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    komoditas_id BIGINT UNSIGNED NOT NULL,
    harga_pantau INT UNSIGNED NOT NULL,
    lokasi_pasar VARCHAR(100) NOT NULL,
    tanggal_pantau DATE NOT NULL,
    status_verifikasi ENUM('Menunggu', 'Terverifikasi', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_monitoring_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_monitoring_komoditas FOREIGN KEY (komoditas_id) REFERENCES komoditas(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data Dummy (Minimal 3 baris per tabel)
-- -----------------------------------------------------------------------------

-- Data dummy untuk tabel users
INSERT INTO users (nama, email, password_hash, role) VALUES
('Fauzan Administrator', 'admin@tarakanku.go.id', '$2y$12$e8Yx/VqWj.KSmT09fVf/9.2iF2aO8W6GgYk6h12E3c4A5b6C7d8E9', 'admin'),
('Petugas Pasar Gusher', 'petugas.gusher@tarakanku.go.id', '$2y$12$e8Yx/VqWj.KSmT09fVf/9.2iF2aO8W6GgYk6h12E3c4A5b6C7d8E9', 'petugas'),
('Petugas Pasar Tenguyun', 'petugas.tenguyun@tarakanku.go.id', '$2y$12$e8Yx/VqWj.KSmT09fVf/9.2iF2aO8W6GgYk6h12E3c4A5b6C7d8E9', 'petugas');

-- Data dummy untuk tabel komoditas
INSERT INTO komoditas (nama, kategori, harga, kondisi) VALUES
('Beras Medium', 'Bahan Pokok', 14500, 'Harga Naik'),
('Minyak Goreng MINYAKITA', 'Minyak', 15700, 'Harga Turun'),
('Cabai Rawit Merah', 'Bumbu Dapur', 75000, 'Harga Naik'),
('Bawang Merah', 'Bumbu Dapur', 38000, 'Harga Turun'),
('Daging Sapi Murni', 'Daging', 140000, 'Harga Stabil');

-- Data dummy untuk tabel monitoring_harga
INSERT INTO monitoring_harga (user_id, komoditas_id, harga_pantau, lokasi_pasar, tanggal_pantau, status_verifikasi) VALUES
(2, 1, 14500, 'Pasar Gusher Tarakan', '2026-10-27', 'Terverifikasi'),
(2, 2, 15700, 'Pasar Gusher Tarakan', '2026-10-27', 'Terverifikasi'),
(3, 3, 75000, 'Pasar Tenguyun Tarakan', '2026-10-28', 'Menunggu'),
(3, 4, 38000, 'Pasar Tenguyun Tarakan', '2026-10-28', 'Terverifikasi');
