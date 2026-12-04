-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for bengkel_motor
CREATE DATABASE IF NOT EXISTS `bengkel_motor` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `bengkel_motor`;

-- Dumping structure for table bengkel_motor.motor
CREATE TABLE IF NOT EXISTS `motor` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pelanggan_id` bigint unsigned NOT NULL,
  `no_polisi` varchar(15) COLLATE utf8mb4_bin NOT NULL,
  `merek` varchar(50) COLLATE utf8mb4_bin NOT NULL,
  `tipe` varchar(50) COLLATE utf8mb4_bin NOT NULL,
  `tahun` smallint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `motor_no_polisi_unique` (`no_polisi`),
  KEY `motor_pelanggan_id_foreign` (`pelanggan_id`),
  CONSTRAINT `motor_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- Data exporting was unselected.

-- Dumping structure for table bengkel_motor.pelanggan
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_bin NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `alamat` text COLLATE utf8mb4_bin,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pelanggan_no_hp_unique` (`no_hp`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- Data exporting was unselected.

-- Dumping structure for table bengkel_motor.pembayaran
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `servis_id` bigint unsigned NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` int unsigned NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','qris') COLLATE utf8mb4_bin NOT NULL DEFAULT 'tunai',
  `status` enum('belum_lunas','lunas') COLLATE utf8mb4_bin NOT NULL DEFAULT 'lunas',
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayaran_servis_id_unique` (`servis_id`),
  CONSTRAINT `pembayaran_servis_id_foreign` FOREIGN KEY (`servis_id`) REFERENCES `servis` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- Data exporting was unselected.

-- Dumping structure for table bengkel_motor.servis
CREATE TABLE IF NOT EXISTS `servis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `motor_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `tanggal_servis` date NOT NULL,
  `keluhan` text COLLATE utf8mb4_bin NOT NULL,
  `tindakan` text COLLATE utf8mb4_bin,
  `status` enum('menunggu','dikerjakan','selesai') COLLATE utf8mb4_bin NOT NULL DEFAULT 'menunggu',
  `biaya` int unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `servis_motor_id_foreign` (`motor_id`),
  KEY `servis_user_id_foreign` (`user_id`),
  CONSTRAINT `servis_motor_id_foreign` FOREIGN KEY (`motor_id`) REFERENCES `motor` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `servis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- Data exporting was unselected.

-- Dumping structure for table bengkel_motor.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_bin NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_bin NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

-- Data exporting was unselected.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
