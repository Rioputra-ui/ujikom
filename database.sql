-- =============================================================
-- Database Schema: SIMASET (Sistem Manajemen Multi-Tabel Sederhana)
-- Sesuai SRS Bab 5: Model Data
-- =============================================================

CREATE DATABASE IF NOT EXISTS `simaset`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `simaset`;

-- 1. Tabel pengguna
CREATE TABLE IF NOT EXISTS `pengguna` (
    `id_pengguna` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uk_pengguna_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel produk
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT NOT NULL AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT NOT NULL,
    `stok` INT NOT NULL,
    PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data sampel awal (opsional - aman dijalankan ulang dengan INSERT IGNORE)
INSERT IGNORE INTO `pengguna` (`id_pengguna`, `nama`, `email`) VALUES


INSERT IGNORE INTO `produk` (`id_produk`, `nama_produk`, `harga`, `stok`) VALUES

