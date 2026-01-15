-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 28 Feb 2023 pada 05.26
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
-- Struktur dari tabel `tr_skrining_kesehatan_pasien`
--

CREATE TABLE `tr_skrining_kesehatan_pasien` (
  `id` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kabupaten` int(11) NOT NULL,
  `id_puskesmas` int(11) NOT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` int(4) DEFAULT NULL,
  `nama_pasien` varchar(225) NOT NULL,
  `jenis_kelamin` int(1) NOT NULL COMMENT '1=Laki-laki, 2=Perempuan',
  `usia` int(2) NOT NULL COMMENT 'Usia saat di periksa',
  `nama_tempat_kerja` varchar(225) DEFAULT NULL,
  `jenis_tempat_kerja` int(1) DEFAULT NULL COMMENT '1=Formal, 2=Informal',
  `fisik` int(1) DEFAULT NULL COMMENT '1=Normal, 2=Kelainan',
  `tinggi_badan` int(4) DEFAULT NULL COMMENT 'Satuan Kilogram',
  `berat_badan` int(4) DEFAULT NULL COMMENT 'Satuan Kilogram',
  `index_massa_tubuh` int(1) DEFAULT NULL COMMENT '1= <17 SD, \r\n2= 17 SD - 18.5 SD,\r\n3= 18.5 SD - 25 SD,\r\n4= 25 SD - 27 SD,\r\n5= >27 SD\r\n',
  `lingkar_perut` int(1) DEFAULT NULL COMMENT '1= Normal(L<=90cm, P<=80cm),\r\n2= Beresiko(L>90cm, P>80cm)',
  `tekanan_darah` int(1) DEFAULT NULL COMMENT '1= NORMAL 120/<80 mmHg,\r\n2= Pre HT 120-139/80-89 mmHg,\r\n3= HT Tingkat I 140-159/90-99 mmHg,\r\n4= HT Tingkat II ≥160/100 mmHg,\r\n5= HT Sistolik Terisolasi ≥140/<90\r\n mmHg"\r\n				\r\n				\r\n',
  `gula_darah` int(1) DEFAULT NULL COMMENT '1= GDS Normal <200 mg/dl,\r\n2= Pre DM 140 mg/dl - 199 mg/dl,\r\n3= Diabetes >200 mg/dl \r\n		\r\n		\r\n',
  `gangguan_pendengaran` int(1) DEFAULT NULL COMMENT '1= Tidak ada gangguan,\r\n2= Ada gangguan',
  `gangguan_penglihatan` int(1) DEFAULT NULL COMMENT '1= Tidak ada gangguan,\r\n2= Ada gangguan',
  `ppok_puma` int(1) DEFAULT NULL COMMENT '1= Skore <6,\r\n2= Skore ≥6',
  `pemeriksaan_iva` int(1) DEFAULT NULL COMMENT '1= IVA Negatif/normal,\r\n2= IVA Positif,\r\n3= Curiga kanker',
  `pemeriksaan_sadanis` int(1) DEFAULT NULL COMMENT '1= Normal,\r\n2= Ada benjolan,\r\n3= Curiga Kanker',
  `tbc` int(1) DEFAULT NULL COMMENT '1= Terduga TBC,\r\n2= Bukan terduga TBC',
  `penegakan_diagnosa` int(1) DEFAULT NULL COMMENT '1= TBC Terkonfirmasi Bakteriologis,\r\n2= TBC Terdiagnosis Klinis,\r\n3= TBC Ekstraparu\r\n(*Hasil penegakan diagnosis TBC dilakukan jika ada pemeriksaan penunjang medis laboratorium, jika tidak ada pemeriksaan lab kolom penegakan diagnosis TBC tidak perlu diisi)',
  `kebugaran` int(1) DEFAULT NULL COMMENT '1= Kurang,\r\n2= Cukup,\r\n3= Baik, \r\n4= Baik sekali',
  `kescatin` int(1) DEFAULT NULL COMMENT '1= Laik,\r\n2= Tidak laik',
  `created_by` int(11) DEFAULT NULL COMMENT 'id_user',
  `created_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL COMMENT 'id_user',
  `updated_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL COMMENT 'id_user',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tr_skrining_kesehatan_pasien`
--
ALTER TABLE `tr_skrining_kesehatan_pasien`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tr_skrining_kesehatan_pasien`
--
ALTER TABLE `tr_skrining_kesehatan_pasien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
