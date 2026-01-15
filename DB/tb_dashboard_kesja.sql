-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 10 Jan 2023 pada 06.09
-- Versi server: 5.7.33
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `axo_sitko`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_dashboard_kesja`
--

CREATE TABLE `tb_dashboard_kesja` (
  `id` bigint(20) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `puskesmas_id` int(11) NOT NULL,
  `bulan` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `scope` varchar(20) DEFAULT NULL,
  `pkm_indikator_1` int(11) DEFAULT NULL COMMENT 'Perencanaan',
  `pkm_indikator_2` int(11) DEFAULT NULL COMMENT 'Pengelola program kesehatan kerja',
  `pkm_indikator_3` int(11) DEFAULT NULL COMMENT 'Jabfung pembimbing kesehatan kerja',
  `pkm_indikator_4` int(11) DEFAULT NULL COMMENT 'SOP',
  `pkm_indikator_5` int(11) DEFAULT NULL COMMENT 'Peta identifikasi bahaya dan risiko di Puskesmas',
  `pkm_indikator_6` int(11) DEFAULT NULL COMMENT 'Jalur dan tanda evakuasi',
  `pkm_indikator_7` int(11) DEFAULT NULL COMMENT 'Ketersediaan APAR',
  `pkm_indikator_8` int(11) DEFAULT NULL COMMENT 'Pelayanan Penyakit Akibat Kerja',
  `pkm_indikator_9` int(11) DEFAULT NULL COMMENT 'Deteksi dini Penyakit Tidak Menular dan pencegahan Penyakit Menular pada petugas',
  `pkm_indikator_10` int(11) DEFAULT NULL COMMENT 'Pembentukan Pos UKK',
  `pkm_indikator_11` int(11) DEFAULT NULL COMMENT 'Pembinaan Pos UKK',
  `pkm_indikator_12` int(11) DEFAULT NULL COMMENT 'Pendataan Perusahaan',
  `pkm_indikator_13` int(11) DEFAULT NULL COMMENT 'Pembinaan Perusahaan',
  `level` text COMMENT 'leveling',
  `jumlah` int(11) DEFAULT NULL COMMENT 'Jumlah indikator ada',
  `create_by` int(11) DEFAULT NULL COMMENT 'Create user(id_user)',
  `create_date` datetime DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL COMMENT 'Update user(id_user)',
  `update_date` datetime DEFAULT NULL,
  `delete_by` int(11) DEFAULT NULL COMMENT 'Delete User (id_user)',
  `delete_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_dashboard_kesja`
--

INSERT INTO `tb_dashboard_kesja` (`id`, `provinsi_id`, `kabupaten_id`, `puskesmas_id`, `bulan`, `tahun`, `scope`, `pkm_indikator_1`, `pkm_indikator_2`, `pkm_indikator_3`, `pkm_indikator_4`, `pkm_indikator_5`, `pkm_indikator_6`, `pkm_indikator_7`, `pkm_indikator_8`, `pkm_indikator_9`, `pkm_indikator_10`, `pkm_indikator_11`, `pkm_indikator_12`, `pkm_indikator_13`, `level`, `jumlah`, `create_by`, `create_date`, `update_by`, `update_date`, `delete_by`, `delete_date`) VALUES
(6, 11, 159, 2512, 2, 2022, 'puskesmas', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2023-01-10 05:25:09', 0, '2023-01-10 06:01:22', 0, NULL),
(7, 11, 159, 2512, 1, 2022, 'puskesmas', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-10 06:06:10', NULL, '2023-01-10 06:06:10', NULL, NULL),
(8, 11, 159, 2512, 3, 2022, 'puskesmas', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-10 06:06:30', NULL, '2023-01-10 06:06:30', NULL, NULL),
(9, 11, 159, 2512, 4, 2022, 'puskesmas', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-10 06:06:39', NULL, '2023-01-10 06:06:39', NULL, NULL),
(10, 11, 159, 2512, 5, 2022, 'puskesmas', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-10 06:06:45', NULL, '2023-01-10 06:06:45', NULL, NULL),
(11, 11, 159, 2512, 6, 2022, 'puskesmas', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-10 06:09:30', NULL, '2023-01-10 06:09:30', NULL, NULL),
(12, 11, 159, 2512, 7, 2022, 'puskesmas', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-10 06:09:39', NULL, '2023-01-10 06:09:39', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_dashboard_kesja`
--
ALTER TABLE `tb_dashboard_kesja`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_dashboard_kesja`
--
ALTER TABLE `tb_dashboard_kesja`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
