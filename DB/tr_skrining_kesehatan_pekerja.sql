-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 16 Feb 2023 pada 10.01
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
-- Struktur dari tabel `tr_skrining_kesehatan_pekerja`
--

CREATE TABLE `tr_skrining_kesehatan_pekerja` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) DEFAULT NULL,
  `id_kabupaten` int(11) DEFAULT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` int(4) DEFAULT NULL,
  `nama_institusi` varchar(255) DEFAULT NULL,
  `jumlah_skrining` int(11) DEFAULT '0',
  `ttbb_sangat_kurus` int(11) DEFAULT '0',
  `ttbb_kurus` int(11) DEFAULT '0',
  `ttbb_normal` int(11) DEFAULT '0',
  `ttbb_gemuk` int(11) DEFAULT '0',
  `ttbb_obesitas` int(11) DEFAULT '0',
  `tekdar_normal` int(11) DEFAULT '0',
  `tekdar_prehipertensi` int(11) DEFAULT '0',
  `tekdar_hipertensi_1` int(11) DEFAULT '0',
  `tekdar_hipertensi_2` int(11) DEFAULT '0',
  `tekdar_hipertensi_sistolik` int(11) DEFAULT '0',
  `guldar_diabetes` int(11) DEFAULT '0',
  `guldar_prediabetes` int(11) DEFAULT '0',
  `guldar_normal` int(11) DEFAULT '0',
  `kebjas` int(11) DEFAULT '0',
  `kadar_kolesterol` int(11) DEFAULT '0',
  `kanker_leher` int(11) DEFAULT '0',
  `payudara_klinis` int(11) DEFAULT '0',
  `ketajaman_penglihatan` int(11) DEFAULT '0',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tr_skrining_kesehatan_pekerja`
--

INSERT INTO `tr_skrining_kesehatan_pekerja` (`id`, `id_provinsi`, `id_kabupaten`, `bulan`, `tahun`, `nama_institusi`, `jumlah_skrining`, `ttbb_sangat_kurus`, `ttbb_kurus`, `ttbb_normal`, `ttbb_gemuk`, `ttbb_obesitas`, `tekdar_normal`, `tekdar_prehipertensi`, `tekdar_hipertensi_1`, `tekdar_hipertensi_2`, `tekdar_hipertensi_sistolik`, `guldar_diabetes`, `guldar_prediabetes`, `guldar_normal`, `kebjas`, `kadar_kolesterol`, `kanker_leher`, `payudara_klinis`, `ketajaman_penglihatan`, `created_by`, `created_at`, `updated_by`, `updated_at`, `deleted_by`, `deleted_at`) VALUES
(1, 11, 156, 2, 2023, 'Puskesmas Lenteng Agung', 0, 21, 0, 22, 0, 0, 0, 0, 2, 12, 1, 0, 0, 64, 0, 0, 0, 0, 25, NULL, '2023-02-15 05:08:35', NULL, '2023-02-16 16:51:12', 2352, '2023-02-16 16:51:12'),
(2, 11, 156, 2, 2023, 'Posyandu Kelapa Gading', 0, 0, 0, 0, 23, 45, 0, 11, 0, 123, 0, 21, 56, 0, 0, 12, 0, 25, 0, NULL, '2023-02-15 07:21:04', NULL, '2023-02-15 07:21:04', NULL, NULL),
(3, 11, 156, 2, 2023, 'Puskesmas Gunung Sahari Utara', 168, 5, 4, 3, 2, 1, 1, 2, 3, 4, 12, 1, 2, 3, 57, 2, 57, 4, 5, NULL, '2023-02-15 07:40:55', 2352, '2023-02-16 16:45:21', NULL, NULL),
(4, 11, 156, 2, 2023, 'Puskesmas Menteng Atas', 54, 1, 1, 1, 1, 1, 2, 2, 2, 2, 2, 3, 3, 3, 4, 5, 6, 7, 8, 2352, '2023-02-16 16:08:41', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tr_skrining_kesehatan_pekerja`
--
ALTER TABLE `tr_skrining_kesehatan_pekerja`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tr_skrining_kesehatan_pekerja`
--
ALTER TABLE `tr_skrining_kesehatan_pekerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
