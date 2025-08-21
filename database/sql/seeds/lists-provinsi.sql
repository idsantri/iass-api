-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               10.10.2-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             11.3.0.6295
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table test.lists_provinsi
CREATE TABLE IF NOT EXISTS `lists_provinsi` (
  `id` char(2) NOT NULL,
  `provinsi` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Dumping data for table test.lists_provinsi: ~34 rows (approximately)
DELETE FROM `lists_provinsi`;
/*!40000 ALTER TABLE `lists_provinsi` DISABLE KEYS */;
INSERT INTO `lists_provinsi` (`id`, `provinsi`) VALUES
	('11', 'Aceh'),
	('12', 'Sumatera Utara'),
	('13', 'Sumatera Barat'),
	('14', 'Riau'),
	('15', 'Jambi'),
	('16', 'Sumatera Selatan'),
	('17', 'Bengkulu'),
	('18', 'Lampung'),
	('19', 'Kepulauan Bangka Belitung'),
	('21', 'Kepulauan Riau'),
	('31', 'DKI Jakarta'),
	('32', 'Jawa Barat'),
	('33', 'Jawa Tengah'),
	('34', 'Daerah Istimewa Yogyakarta'),
	('35', 'Jawa Timur'),
	('36', 'Banten'),
	('51', 'Bali'),
	('52', 'Nusa Tenggara Barat'),
	('53', 'Nusa Tenggara Timur'),
	('61', 'Kalimantan Barat'),
	('62', 'Kalimantan Tengah'),
	('63', 'Kalimantan Selatan'),
	('64', 'Kalimantan Timur'),
	('65', 'Kalimantan Utara'),
	('71', 'Sulawesi Utara'),
	('72', 'Sulawesi Tengah'),
	('73', 'Sulawesi Selatan'),
	('74', 'Sulawesi Tenggara'),
	('75', 'Gorontalo'),
	('76', 'Sulawesi Barat'),
	('81', 'Maluku'),
	('82', 'Maluku Utara'),
	('91', 'Papua'),
	('92', 'Papua Barat');
/*!40000 ALTER TABLE `lists_provinsi` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
