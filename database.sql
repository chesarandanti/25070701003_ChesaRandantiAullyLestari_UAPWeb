-- Database SIM-LAB | Chesa Randanti Aully Lestari | 2507071003
CREATE DATABASE IF NOT EXISTS db_uap_simlab CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_uap_simlab;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_alat VARCHAR(20) NOT NULL,
  nama_alat VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  jumlah INT NOT NULL,
  kondisi VARCHAR(30) NOT NULL,
  perlengkapan VARCHAR(150) DEFAULT NULL,
  tanggal_pinjam DATE NOT NULL,
  jam_pinjam TIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES
('LAB-PRJ-01', 'Proyektor Epson EB-X06', 'Proyektor', 1, 'Baik', 'Kabel Power, Tas/Case, Manual Book', '2026-12-08', '09:00:00'),
('LAB-RTR-02', 'Router Mikrotik RB750', 'Jaringan', 2, 'Baik', 'Kabel Power', '2026-12-09', '13:30:00'),
('LAB-MLT-04', 'Multimeter Digital Sanwa', 'Alat Ukur', 1, 'Perlu Kalibrasi', 'Tas/Case, Manual Book', '2026-12-10', '10:15:00');
