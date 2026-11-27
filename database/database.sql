-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               5.7.33 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             11.2.0.6213
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for absensiqr_db
CREATE DATABASE IF NOT EXISTS `absensiqr_db` /*!40100 DEFAULT CHARACTER SET latin1 */;
USE `absensiqr_db`;

-- Dumping structure for table absensiqr_db.kelas
DROP TABLE IF EXISTS `kelas`;
CREATE TABLE IF NOT EXISTS `kelas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kelas` varchar(20) NOT NULL,
  `nama_kelas` varchar(100) NOT NULL,
  `dosen_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_kelas` (`kode_kelas`),
  KEY `dosen_id` (`dosen_id`),
  CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table absensiqr_db.kelas: ~0 rows (approximately)
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;

-- Dumping structure for table absensiqr_db.presensi
DROP TABLE IF EXISTS `presensi`;
CREATE TABLE IF NOT EXISTS `presensi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `waktu_absen` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Hadir','Izin','Alpa') NOT NULL DEFAULT 'Hadir',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `kelas_id` (`kelas_id`),
  CONSTRAINT `presensi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `presensi_ibfk_2` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table absensiqr_db.presensi: ~0 rows (approximately)
/*!40000 ALTER TABLE `presensi` DISABLE KEYS */;
/*!40000 ALTER TABLE `presensi` ENABLE KEYS */;

-- Dumping structure for table absensiqr_db.presensi_qr
DROP TABLE IF EXISTS `presensi_qr`;
CREATE TABLE IF NOT EXISTS `presensi_qr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sesi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('Hadir','Izin','Sakit') NOT NULL DEFAULT 'Hadir',
  `waktu_absen` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sesi_user` (`sesi_id`,`user_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `presensi_qr_ibfk_1` FOREIGN KEY (`sesi_id`) REFERENCES `sesi_qr` (`id`) ON DELETE CASCADE,
  CONSTRAINT `presensi_qr_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table absensiqr_db.presensi_qr: ~0 rows (approximately)
/*!40000 ALTER TABLE `presensi_qr` DISABLE KEYS */;
INSERT INTO `presensi_qr` (`id`, `sesi_id`, `user_id`, `status`, `waktu_absen`) VALUES
	(1, 2, 1, 'Hadir', '2026-11-26 11:32:49');
/*!40000 ALTER TABLE `presensi_qr` ENABLE KEYS */;

-- Dumping structure for table absensiqr_db.sesi_qr
DROP TABLE IF EXISTS `sesi_qr`;
CREATE TABLE IF NOT EXISTS `sesi_qr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_sesi` varchar(100) NOT NULL,
  `kode_qr` varchar(50) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `berlaku_sampai` datetime NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_qr` (`kode_qr`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `sesi_qr_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table absensiqr_db.sesi_qr: ~2 rows (approximately)
/*!40000 ALTER TABLE `sesi_qr` DISABLE KEYS */;
INSERT INTO `sesi_qr` (`id`, `nama_sesi`, `kode_qr`, `kategori`, `berlaku_sampai`, `created_by`, `created_at`) VALUES
	(2, 'Pemrograman Dasar', '1234', 'Perkuliahan', '2026-11-26 11:41:00', 2, '2026-11-26 11:26:13'),
	(6, '<img src=x onerror=alert(1)>', 'QR-XSS-TEST', 'Perkuliahan', '2026-12-31 23:59:59', 2, '2026-11-26 11:54:40');
/*!40000 ALTER TABLE `sesi_qr` ENABLE KEYS */;

-- Dumping structure for table absensiqr_db.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('Siswa/Mahasiswa','Guru/Dosen') NOT NULL DEFAULT 'Siswa/Mahasiswa',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table absensiqr_db.users: ~2 rows (approximately)
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `username`, `nama`, `email`, `password`, `peran`, `created_at`) VALUES
	(1, '2440304021', 'Nazwa salwa adellia', 'nazwasalwa595@gmail.com', '$2y$12$u0rwHT0vYmwFe/WqykxFkOz282ZzBbK/tLGJ.uau.jL8cyxalLuLK', 'Siswa/Mahasiswa', '2026-11-26 11:18:44'),
	(2, '123456789', 'Nazwa', 'nazwasalwa595@gmail.com', '$2y$12$UIZe4u7cLl7Edb9Etp74IuRfngIVMU0JH1.fpgrDQCDQmjP5YfnQS', 'Guru/Dosen', '2026-11-26 11:22:39');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
