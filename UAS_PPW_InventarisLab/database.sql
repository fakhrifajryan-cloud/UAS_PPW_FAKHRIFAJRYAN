-- =========================================================
-- Database: lab_inventaris
-- Sistem Inventaris Laboratorium Komputer STTI NIIT
-- =========================================================

CREATE DATABASE IF NOT EXISTS lab_inventaris CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab_inventaris;

CREATE TABLE IF NOT EXISTS inventaris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_inventaris VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    kategori_barang VARCHAR(50) NOT NULL,
    jumlah_barang INT NOT NULL DEFAULT 0,
    kondisi_barang ENUM('Baik', 'Rusak') NOT NULL DEFAULT 'Baik',
    lokasi_penyimpanan VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Data contoh (boleh dihapus/ganti sesuai kebutuhan)
INSERT INTO inventaris (kode_inventaris, nama_barang, kategori_barang, jumlah_barang, kondisi_barang, lokasi_penyimpanan) VALUES
('INV-001', 'Komputer Dell OptiPlex', 'Komputer', 15, 'Baik', 'Lab Komputer 1'),
('INV-002', 'Monitor LG 19 inch', 'Monitor', 15, 'Baik', 'Lab Komputer 1'),
('INV-003', 'Keyboard Logitech', 'Keyboard', 12, 'Baik', 'Lab Komputer 1'),
('INV-004', 'Mouse Logitech', 'Mouse', 10, 'Rusak', 'Lab Komputer 2'),
('INV-005', 'Proyektor Epson', 'Proyektor', 2, 'Baik', 'Ruang Kelas A'),
('INV-006', 'Printer Canon Pixma', 'Printer', 1, 'Rusak', 'Ruang Admin');
