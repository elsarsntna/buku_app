-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_databuku
CREATE DATABASE IF NOT EXISTS `db_databuku` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_databuku`;

-- Dumping structure for table db_databuku.books
CREATE TABLE IF NOT EXISTS `books` (
  `id` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) NOT NULL,
  `penulis` varchar(150) NOT NULL,
  `penerbit` varchar(150) DEFAULT NULL,
  `tahun_terbit` year DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '1',
  `deskripsi` text,
  `cover` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_databuku.books: ~0 rows (approximately)
INSERT INTO `books` (`id`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `isbn`, `kategori`, `stok`, `deskripsi`, `cover`) VALUES
	(1, 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia (KPG)', '2017', '978-602-424-694-5', 'Fiksi Sejarah', 1, 'Novel ini berlatar pada era menjelang reformasi Indonesia (tahun 1991–2000) dan terbagi menjadi dua sudut pandang utama:\r\n\r\nBagian Pertama (Biru Laut): Mengisahkan Biru Laut, seorang mahasiswa Sastra Inggris UGM sekaligus aktivis Winatra yang memperjuangkan keadilan dan demokrasi di bawah tekanan rezim Orde Baru, hingga akhirnya ia dan rekan-rekannya diculik.\r\n\r\nBagian Kedua (Asmara Jati): Mengambil sudut pandang adik perempuan Laut, Asmara Jati, beserta keluarga dan teman-teman yang ditinggalkan. Bagian ini menyoroti trauma, ketidakpastian, dan perjuangan panjang mereka dalam mencari kejelasan nasib orang-orang terkasih yang dihilangkan secara paksa.', '6b14f8cf15653.jpg');

-- Dumping structure for table db_databuku.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_databuku.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `nama`, `username`, `password`) VALUES
	(1, 'Admin', 'admin', '$2y$10$o/7bNK6hVrbNViJdLhqKIelyF1//Pg6KJ5M3xnN/zatnhlCNZuH/6'),
	(2, 'Elsa Rusantiana', 'elsa', '$2y$10$wasoMtA9dO.huQsax45hbun9ODVmzW8KN83miZaSX9Tw7KJSKC6F2');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
