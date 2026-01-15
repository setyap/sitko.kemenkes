-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 19 Jan 2023 pada 09.18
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
-- Struktur dari tabel `tr_entry_bulanan`
--

CREATE TABLE `tr_entry_bulanan` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kabupaten` int(11) NOT NULL,
  `id_puskesmas` int(11) NOT NULL,
  `bulan` int(2) NOT NULL,
  `tahun` int(4) NOT NULL,
  `variabel_1` int(11) DEFAULT NULL COMMENT '[KESJA] Pelayanan Penyakit Akibat Kerja',
  `variabel_2` int(11) DEFAULT NULL COMMENT '[KESJA] Deteksi dini Penyakit Tidak Menular dan pencegahan Penyakit Menular pada petugas',
  `variabel_3` int(11) DEFAULT NULL COMMENT '[KESJA] Pembentukan Pos UKK',
  `variabel_4` int(11) DEFAULT NULL COMMENT '[KESJA] Pendataan Perusahaan',
  `variabel_5` int(11) DEFAULT NULL COMMENT '[KESJAOR] Kegiatan Peningkatan Aktifitas Fisik di Puskesmas',
  `variabel_6` int(11) DEFAULT NULL COMMENT '[KESJAOR] Pembinaan Kebugaran Jasmani',
  `variabel_7` int(11) DEFAULT NULL COMMENT '[KESJAOR] Pembinaan Kelompok Olahraga',
  `variabel_8` int(11) DEFAULT NULL COMMENT '[KESJAOR] Pelayanan Kesehatan Olahraga',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `delete_by` int(11) DEFAULT NULL,
  `delete_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tr_entry_bulanan`
--

INSERT INTO `tr_entry_bulanan` (`id`, `id_provinsi`, `id_kabupaten`, `id_puskesmas`, `bulan`, `tahun`, `variabel_1`, `variabel_2`, `variabel_3`, `variabel_4`, `variabel_5`, `variabel_6`, `variabel_7`, `variabel_8`, `created_by`, `created_at`, `updated_by`, `updated_at`, `delete_by`, `delete_at`) VALUES
(1, 11, 159, 2512, 3, 2022, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:41:14', 7496, '2023-01-19 10:41:40', NULL, NULL),
(2, 11, 159, 2512, 4, 2022, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:45:49', NULL, NULL, NULL, NULL),
(3, 11, 159, 2512, 1, 2022, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:46:22', NULL, NULL, NULL, NULL),
(4, 11, 159, 2512, 11, 2022, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:46:28', NULL, NULL, NULL, NULL),
(5, 11, 159, 2512, 7, 2022, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:46:34', NULL, NULL, NULL, NULL),
(6, 11, 159, 2512, 1, 2020, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:46:52', NULL, NULL, NULL, NULL),
(7, 11, 159, 2512, 9, 2020, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:46:57', NULL, NULL, NULL, NULL),
(8, 11, 159, 2512, 11, 2020, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:47:04', NULL, NULL, NULL, NULL),
(9, 11, 159, 2512, 5, 2020, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 10:47:12', NULL, NULL, NULL, NULL),
(10, 11, 159, 2512, 4, 2023, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 14:52:36', NULL, NULL, NULL, NULL),
(11, 11, 159, 2512, 2, 2023, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 7496, '2023-01-19 14:52:48', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_entry_tahunan`
--

CREATE TABLE `tr_entry_tahunan` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kabupaten` int(11) NOT NULL,
  `id_puskesmas` int(11) NOT NULL,
  `tahun` int(4) NOT NULL,
  `variabel_1` int(11) DEFAULT NULL COMMENT '[KESJA] Perencanaan',
  `variabel_2` int(11) DEFAULT NULL COMMENT '[KESJA] Pengelola program kesehatan kerja',
  `variabel_3` int(11) DEFAULT NULL COMMENT '[KESJA] Jabfung pembimbing kesehatan kerja',
  `variabel_4` int(11) DEFAULT NULL COMMENT '[KESJA] SOP',
  `variabel_5` int(11) DEFAULT NULL COMMENT '[KESJA] Peta identifikasi bahaya dan risiko di Puskesmas',
  `variabel_6` int(11) DEFAULT NULL COMMENT '[KESJA] Jalur dan tanda evakuasi',
  `variabel_7` int(11) DEFAULT NULL COMMENT '[KESJA] Ketersediaan APAR',
  `variabel_8` int(11) DEFAULT NULL COMMENT '[KESJAOR] Perencanaan',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `delete_by` int(11) DEFAULT NULL,
  `delete_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tr_entry_tahunan`
--

INSERT INTO `tr_entry_tahunan` (`id`, `id_provinsi`, `id_kabupaten`, `id_puskesmas`, `tahun`, `variabel_1`, `variabel_2`, `variabel_3`, `variabel_4`, `variabel_5`, `variabel_6`, `variabel_7`, `variabel_8`, `created_by`, `created_at`, `updated_by`, `updated_at`, `delete_by`, `delete_at`) VALUES
(1, 11, 159, 2512, 2022, 1, 1, NULL, NULL, NULL, NULL, NULL, 1, 7496, '2023-01-18 19:20:53', 7496, '2023-01-18 21:00:41', NULL, NULL),
(2, 11, 159, 2512, 2023, 1, 1, 1, 1, 1, 1, 1, 1, 7496, '2023-01-18 19:21:15', 7496, '2023-01-19 09:56:53', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_entry_tahunan_dtl`
--

CREATE TABLE `tr_entry_tahunan_dtl` (
  `id` int(11) NOT NULL,
  `id_entry` int(11) NOT NULL,
  `variabel` varchar(50) NOT NULL,
  `data_serr` text NOT NULL,
  `type` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tr_entry_tahunan_dtl`
--

INSERT INTO `tr_entry_tahunan_dtl` (`id`, `id_entry`, `variabel`, `data_serr`, `type`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 2, 'variabel_2', '0', 1, 7496, '2023-01-18 20:13:28', 7496, '2023-01-18 21:29:14'),
(2, 1, 'variabel_2', '1', 1, 7496, '2023-01-18 21:00:41', NULL, NULL),
(3, 2, 'variabel_3', '1', 2, 7496, '2023-01-18 21:02:14', 7496, '2023-01-18 21:47:01');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tr_entry_bulanan`
--
ALTER TABLE `tr_entry_bulanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tr_entry_tahunan`
--
ALTER TABLE `tr_entry_tahunan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tr_entry_tahunan_dtl`
--
ALTER TABLE `tr_entry_tahunan_dtl`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tr_entry_bulanan`
--
ALTER TABLE `tr_entry_bulanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `tr_entry_tahunan`
--
ALTER TABLE `tr_entry_tahunan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tr_entry_tahunan_dtl`
--
ALTER TABLE `tr_entry_tahunan_dtl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
