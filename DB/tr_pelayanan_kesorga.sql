-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 06 Feb 2023 pada 08.56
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
-- Struktur dari tabel `tr_pelayanan_kesorga`
--

CREATE TABLE `tr_pelayanan_kesorga` (
  `id` int(11) NOT NULL,
  `puskesmas_id` int(11) DEFAULT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` int(4) DEFAULT NULL,
  `cidera_olahraga` int(11) DEFAULT NULL,
  `edukasi_bbtt` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL COMMENT 'User_id',
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `deleted_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tr_pelayanan_kesorga`
--

INSERT INTO `tr_pelayanan_kesorga` (`id`, `puskesmas_id`, `bulan`, `tahun`, `cidera_olahraga`, `edukasi_bbtt`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2512, 1, 2023, 12, 12, 7496, 2023, 2023, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tr_pelayanan_kesorga`
--
ALTER TABLE `tr_pelayanan_kesorga`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tr_pelayanan_kesorga`
--
ALTER TABLE `tr_pelayanan_kesorga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
