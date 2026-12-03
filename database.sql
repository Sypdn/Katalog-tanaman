CREATE DATABASE IF NOT EXISTS katalog_aku_hati
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE katalog_aku_hati;

CREATE TABLE IF NOT EXISTS admin (
  id_admin INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama_admin VARCHAR(120) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tanaman (
  id_tanaman INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT UNSIGNED NOT NULL,
  nama_tanaman VARCHAR(120) NOT NULL,
  icon VARCHAR(20) DEFAULT '🌱',
  jenis_koleksi ENUM('aku-hati','referensi') NOT NULL DEFAULT 'referensi',
  catatan_keterkaitan TEXT NULL,
  deskripsi TEXT NULL,
  manfaat LONGTEXT NULL,
  cara_menanam LONGTEXT NULL,
  perawatan LONGTEXT NULL,
  informasi_bibit TEXT NULL,
  catatan_dokumentasi TEXT NULL,
  gambar VARCHAR(255) NULL,
  status ENUM('aktif','arsip') NOT NULL DEFAULT 'aktif',
  tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_tanaman_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_tanaman_nama (nama_tanaman),
  INDEX idx_tanaman_status (status),
  INDEX idx_tanaman_koleksi (jenis_koleksi)
) ENGINE=InnoDB;

INSERT IGNORE INTO kategori (nama_kategori) VALUES
('Sayuran'),('Buah'),('Tanaman hias'),('Tanaman obat');

CREATE TABLE IF NOT EXISTS admin_login_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  identity_hash CHAR(64) NOT NULL,
  ip_hash CHAR(64) NOT NULL,
  attempted_at DATETIME NOT NULL,
  INDEX idx_login_identity_time (identity_hash, attempted_at),
  INDEX idx_login_ip_time (ip_hash, attempted_at)
) ENGINE=InnoDB;
