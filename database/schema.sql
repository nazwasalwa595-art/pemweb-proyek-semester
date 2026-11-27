-- Database Schema untuk Proyek AbsensiQR
CREATE DATABASE IF NOT EXISTS `absensiqr_db`;
USE `absensiqr_db`;

-- 1. Tabel Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(20) NOT NULL UNIQUE,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `peran` ENUM('Siswa/Mahasiswa', 'Guru/Dosen') NOT NULL DEFAULT 'Siswa/Mahasiswa',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Kelas
CREATE TABLE IF NOT EXISTS `kelas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_kelas` VARCHAR(20) NOT NULL UNIQUE,
  `nama_kelas` VARCHAR(100) NOT NULL,
  `dosen_id` INT NOT NULL,
  FOREIGN KEY (`dosen_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Presensi
CREATE TABLE IF NOT EXISTS `presensi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `kelas_id` INT NOT NULL,
  `waktu_absen` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('Hadir', 'Izin', 'Alpa') NOT NULL DEFAULT 'Hadir',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Sesi QR (dipakai api/sesi.php)
CREATE TABLE IF NOT EXISTS `sesi_qr` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_sesi` VARCHAR(100) NOT NULL,
  `kode_qr` VARCHAR(50) NOT NULL UNIQUE,
  `kategori` VARCHAR(50) NOT NULL,
  `berlaku_sampai` DATETIME NOT NULL,
  `created_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Presensi per sesi QR (tabel kelas/presensi lama dibiarkan agar tidak merusak apa pun)
CREATE TABLE IF NOT EXISTS `presensi_qr` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sesi_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `status` ENUM('Hadir', 'Izin', 'Sakit') NOT NULL DEFAULT 'Hadir',
  `waktu_absen` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_sesi_user` (`sesi_id`, `user_id`),
  FOREIGN KEY (`sesi_id`) REFERENCES `sesi_qr`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;