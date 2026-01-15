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

-- Dumping structure for table axo_sitko.tb_dashboard_kesja
CREATE TABLE IF NOT EXISTS `tb_dashboard_kesja` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `puskesmas_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bulan` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `scope` varchar(20) DEFAULT NULL,
  `indikator_1` int(11) DEFAULT NULL COMMENT 'Perencanaan',
  `indikator_2` int(11) DEFAULT NULL COMMENT 'Pengelola program kesehatan kerja',
  `indikator_3` int(11) DEFAULT NULL COMMENT 'Jabfung pembimbing kesehatan kerja',
  `indikator_4` int(11) DEFAULT NULL COMMENT 'SOP',
  `indikator_5` int(11) DEFAULT NULL COMMENT 'Peta identifikasi bahaya dan risiko di Puskesmas',
  `indikator_6` int(11) DEFAULT NULL COMMENT 'Jalur dan tanda evakuasi',
  `indikator_7` int(11) DEFAULT NULL COMMENT 'Ketersediaan APAR',
  `indikator_8` int(11) DEFAULT NULL COMMENT 'Pelayanan Penyakit Akibat Kerja',
  `indikator_9` int(11) DEFAULT NULL COMMENT 'Deteksi dini Penyakit Tidak Menular dan pencegahan Penyakit Menular pada petugas',
  `indikator_10` int(11) DEFAULT NULL COMMENT 'Pembentukan Pos UKK',
  `indikator_11` int(11) DEFAULT NULL COMMENT 'Pembinaan Pos UKK',
  `indikator_12` int(11) DEFAULT NULL COMMENT 'Pendataan Perusahaan',
  `indikator_13` int(11) DEFAULT NULL COMMENT 'Pembinaan Perusahaan',
  `level` text,
  `jumlah` int(11) DEFAULT NULL,
  `create_date` datetime DEFAULT NULL,
  `update_date` datetime DEFAULT NULL,
  `delete_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table axo_sitko.tb_dashboard_kesja: ~0 rows (approximately)
/*!40000 ALTER TABLE `tb_dashboard_kesja` DISABLE KEYS */;
/*!40000 ALTER TABLE `tb_dashboard_kesja` ENABLE KEYS */;

-- Dumping structure for table axo_sitko.tb_dashboard_kesjaor
CREATE TABLE IF NOT EXISTS `tb_dashboard_kesjaor` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `puskesmas_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `scope` varchar(20) NOT NULL,
  `indikator_1` int(11) DEFAULT NULL COMMENT 'Perencanaan',
  `indikator_2` int(11) DEFAULT NULL COMMENT 'Kegiatan Peningkatan Aktifitas Fisik di Puskesmas',
  `indikator_3` int(11) DEFAULT NULL COMMENT 'Pembinaan Kebugaran Jasmani',
  `indikator_4` int(11) DEFAULT NULL COMMENT 'Pembinaan Kelompok Olahraga',
  `indikator_5` int(11) DEFAULT NULL COMMENT 'Pelayanan Kesehatan Olahraga',
  `level` text,
  `jumlah` int(11) DEFAULT NULL,
  `create_date` datetime DEFAULT NULL,
  `update_date` datetime DEFAULT NULL,
  `delete_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table axo_sitko.tb_dashboard_kesjaor: ~0 rows (approximately)
/*!40000 ALTER TABLE `tb_dashboard_kesjaor` DISABLE KEYS */;
/*!40000 ALTER TABLE `tb_dashboard_kesjaor` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
