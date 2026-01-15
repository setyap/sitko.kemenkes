-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 20 Jan 2023 pada 03.50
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
-- Struktur dari tabel `bina_kerjas`
--

DROP TABLE IF EXISTS `bina_kerjas`;
CREATE TABLE IF NOT EXISTS `bina_kerjas` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `alamat` text,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `aktivitas` varchar(255) DEFAULT NULL,
  `skala` varchar(255) DEFAULT NULL,
  `jumlah_pekerja` double DEFAULT NULL,
  `jumlah_pekerja_perempuan` double DEFAULT NULL,
  `laksanakan_gp2sp` tinyint(4) DEFAULT NULL,
  `jumlah_bina` double DEFAULT NULL,
  `total_perusahaan` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `puskesmas_id` (`puskesmas_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `capaian`
--

DROP TABLE IF EXISTS `capaian`;
CREATE TABLE IF NOT EXISTS `capaian` (
  `provinsi` varchar(255) DEFAULT NULL,
  `provinsi_id` varchar(255) DEFAULT NULL,
  `2018_1s` int(11) DEFAULT NULL,
  `2018_1a` int(11) DEFAULT NULL,
  `2018_1pct` decimal(9,2) DEFAULT NULL,
  `2018_1date` date DEFAULT NULL,
  `2019_1s` int(11) DEFAULT NULL,
  `2019_1a` int(11) DEFAULT NULL,
  `2019_1pct` decimal(9,2) DEFAULT NULL,
  `2019_1date` date DEFAULT NULL,
  `2018_2s` int(11) DEFAULT NULL,
  `2018_2a` int(11) DEFAULT NULL,
  `2018_2pct` decimal(9,2) DEFAULT NULL,
  `2018_2date` date DEFAULT NULL,
  `2019_2s` int(11) DEFAULT NULL,
  `2019_2a` int(11) DEFAULT NULL,
  `2019_2pct` decimal(9,2) DEFAULT NULL,
  `2019_2date` date DEFAULT NULL,
  `2018_3s` int(11) DEFAULT NULL,
  `2018_3a` int(11) DEFAULT NULL,
  `2018_3pct` decimal(9,2) DEFAULT NULL,
  `2018_3date` date DEFAULT NULL,
  `2019_3s` int(11) DEFAULT NULL,
  `2019_3a` int(11) DEFAULT NULL,
  `2019_3pct` decimal(9,2) DEFAULT NULL,
  `2019_3date` date DEFAULT NULL,
  `2018_4s` int(11) DEFAULT NULL,
  `2018_4a` int(11) DEFAULT NULL,
  `2018_4pct` decimal(9,2) DEFAULT NULL,
  `2018_4date` date DEFAULT NULL,
  `2019_4s` int(11) DEFAULT NULL,
  `2019_4a` int(11) DEFAULT NULL,
  `2019_4pct` decimal(9,2) DEFAULT NULL,
  `2019_4date` datetime DEFAULT NULL,
  `2018_5s` int(11) DEFAULT NULL,
  `2018_5a` int(11) DEFAULT NULL,
  `2018_5pct` decimal(9,2) DEFAULT NULL,
  `2018_5date` date DEFAULT NULL,
  `2019_5s` int(11) DEFAULT NULL,
  `2019_5a` int(11) DEFAULT NULL,
  `2019_5pct` decimal(9,2) DEFAULT NULL,
  `2019_5date` date DEFAULT NULL,
  `2018_6s` int(11) DEFAULT NULL,
  `2018_6a` int(11) DEFAULT NULL,
  `2018_6pct` decimal(9,2) DEFAULT NULL,
  `2018_6date` date DEFAULT NULL,
  `2019_6s` int(11) DEFAULT NULL,
  `2019_6a` int(11) DEFAULT NULL,
  `2019_6pct` decimal(9,2) DEFAULT NULL,
  `2019_6date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chatter_categories`
--

DROP TABLE IF EXISTS `chatter_categories`;
CREATE TABLE IF NOT EXISTS `chatter_categories` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT '1',
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chatter_discussion`
--

DROP TABLE IF EXISTS `chatter_discussion`;
CREATE TABLE IF NOT EXISTS `chatter_discussion` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `chatter_category_id` int(10) UNSIGNED NOT NULL DEFAULT '1',
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `sticky` tinyint(1) NOT NULL DEFAULT '0',
  `views` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `answered` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '#232629',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `last_reply_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `chatter_discussion_slug_unique` (`slug`) USING BTREE,
  KEY `chatter_discussion_chatter_category_id_foreign` (`chatter_category_id`) USING BTREE,
  KEY `chatter_discussion_user_id_foreign` (`user_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chatter_post`
--

DROP TABLE IF EXISTS `chatter_post`;
CREATE TABLE IF NOT EXISTS `chatter_post` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `chatter_discussion_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `markdown` tinyint(1) NOT NULL DEFAULT '0',
  `locked` tinyint(1) NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `chatter_post_chatter_discussion_id_foreign` (`chatter_discussion_id`) USING BTREE,
  KEY `chatter_post_user_id_foreign` (`user_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chatter_user_discussion`
--

DROP TABLE IF EXISTS `chatter_user_discussion`;
CREATE TABLE IF NOT EXISTS `chatter_user_discussion` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `discussion_id` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`user_id`,`discussion_id`) USING BTREE,
  KEY `chatter_user_discussion_user_id_index` (`user_id`) USING BTREE,
  KEY `chatter_user_discussion_discussion_id_index` (`discussion_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `events`
--

DROP TABLE IF EXISTS `events`;
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `g_p2_s_p_s`
--

DROP TABLE IF EXISTS `g_p2_s_p_s`;
CREATE TABLE IF NOT EXISTS `g_p2_s_p_s` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_gp2sp` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_penjab` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `kotkab_id` int(11) NOT NULL,
  `kecamatan_id` int(11) DEFAULT NULL,
  `puskesmas_id` int(11) DEFAULT NULL,
  `alamat` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `telepon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_kerja_perempuan` double DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `g_p2_s_p_s_provinsi_id_index` (`provinsi_id`) USING BTREE,
  KEY `g_p2_s_p_s_kotkab_id_index` (`kotkab_id`) USING BTREE,
  KEY `g_p2_s_p_s_kecamatan_id_index` (`kecamatan_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `haji`
--

DROP TABLE IF EXISTS `haji`;
CREATE TABLE IF NOT EXISTS `haji` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) NOT NULL,
  `tanggal_periksa` datetime NOT NULL,
  `estimasi` varchar(255) DEFAULT NULL,
  `keberangkatan` varchar(255) DEFAULT NULL,
  `nama_jamaah` varchar(255) NOT NULL DEFAULT '',
  `no_porsi` varchar(255) NOT NULL DEFAULT '',
  `provinsi_jamaah` varchar(255) DEFAULT NULL,
  `kotkab_jamaah` varchar(255) DEFAULT NULL,
  `provinsi_Pembinaan` varchar(255) DEFAULT NULL,
  `kotkab_pembinaan` varchar(255) DEFAULT NULL,
  `tempat_pembinaan` varchar(255) DEFAULT NULL,
  `metode_kebugaran_1` varchar(255) DEFAULT NULL,
  `metode_kebugaran_2` varchar(255) DEFAULT NULL,
  `evaluasi_kebugaran_1` varchar(255) DEFAULT NULL,
  `evaluasi_kebugaran_2` varchar(255) DEFAULT NULL,
  `kesimpulan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `provinsi_id` (`provinsi_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `haji_history_uploads`
--

DROP TABLE IF EXISTS `haji_history_uploads`;
CREATE TABLE IF NOT EXISTS `haji_history_uploads` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `tahun_hijri` varchar(4) DEFAULT NULL,
  `file_name` text,
  `description` longtext,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `icdx`
--

DROP TABLE IF EXISTS `icdx`;
CREATE TABLE IF NOT EXISTS `icdx` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_pak` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dx_okupasi` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_icdx` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detil_icdx` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanda` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agen` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lama_pajanan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faktor_individu` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faktor_luar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori_dx` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan_g_p2_s_p_s`
--

DROP TABLE IF EXISTS `kegiatan_g_p2_s_p_s`;
CREATE TABLE IF NOT EXISTS `kegiatan_g_p2_s_p_s` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `gp2sp_id` int(11) NOT NULL,
  `kegiatan_gp2sp` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `kegiatan_g_p2_s_ps_gp2sp_id_index` (`gp2sp_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan_pkms`
--

DROP TABLE IF EXISTS `kegiatan_pkms`;
CREATE TABLE IF NOT EXISTS `kegiatan_pkms` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `jenis_kegiatan` enum('Internal','Eksternal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `kegiatan_u_k_ks_ukk_id_index` (`puskesmas_id`) USING BTREE,
  KEY `kegiatan_u_k_ks_jenis_kegiatan_index` (`jenis_kegiatan`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan_ukks`
--

DROP TABLE IF EXISTS `kegiatan_ukks`;
CREATE TABLE IF NOT EXISTS `kegiatan_ukks` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ukk_id` int(11) NOT NULL,
  `jenis_kegiatan` enum('Promotif','Preventif','Kuratif') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `kegiatan_u_k_ks_ukk_id_index` (`ukk_id`) USING BTREE,
  KEY `kegiatan_u_k_ks_jenis_kegiatan_index` (`jenis_kegiatan`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_bina_intervensis`
--

DROP TABLE IF EXISTS `kotkab_bina_intervensis`;
CREATE TABLE IF NOT EXISTS `kotkab_bina_intervensis` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_bina_k3s`
--

DROP TABLE IF EXISTS `kotkab_bina_k3s`;
CREATE TABLE IF NOT EXISTS `kotkab_bina_k3s` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `nama_tempat` varchar(255) DEFAULT NULL,
  `jenis_tempat` varchar(255) DEFAULT NULL,
  `alamat` text,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `terakreditasi` varchar(255) DEFAULT NULL,
  `advokasi` tinyint(1) DEFAULT NULL,
  `koordinasi` tinyint(1) DEFAULT NULL,
  `sosialisasi` tinyint(1) DEFAULT NULL,
  `pembinaan` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_bina_tempat_kerjas`
--

DROP TABLE IF EXISTS `kotkab_bina_tempat_kerjas`;
CREATE TABLE IF NOT EXISTS `kotkab_bina_tempat_kerjas` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `nama_tempat` varchar(255) DEFAULT NULL,
  `jenis_tempat` varchar(255) DEFAULT NULL,
  `alamat` text,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `risiko` varchar(255) DEFAULT NULL,
  `jumlah_pria` double DEFAULT NULL,
  `jumlah_wanita` double DEFAULT NULL,
  `advokasi_gp2sp` tinyint(1) DEFAULT NULL,
  `advokasi_k3` tinyint(1) DEFAULT NULL,
  `advokasi_pekerja` tinyint(1) DEFAULT NULL,
  `koordinasi_gp2sp` tinyint(1) DEFAULT NULL,
  `koordinasi_k3` tinyint(1) DEFAULT NULL,
  `koordinasi_pekerja` tinyint(1) DEFAULT NULL,
  `bina_gp2sp` tinyint(1) DEFAULT NULL,
  `bina_k3` tinyint(1) DEFAULT NULL,
  `bina_pekerja` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_kerja_individus`
--

DROP TABLE IF EXISTS `kotkab_kerja_individus`;
CREATE TABLE IF NOT EXISTS `kotkab_kerja_individus` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `sk` varchar(255) DEFAULT NULL,
  `jenjang` varchar(255) DEFAULT '',
  `nilai_pak` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_kerja_intervensis`
--

DROP TABLE IF EXISTS `kotkab_kerja_intervensis`;
CREATE TABLE IF NOT EXISTS `kotkab_kerja_intervensis` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `link` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_kerja_jabfungs`
--

DROP TABLE IF EXISTS `kotkab_kerja_jabfungs`;
CREATE TABLE IF NOT EXISTS `kotkab_kerja_jabfungs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(255) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `pengelola_pkk` tinyint(4) DEFAULT NULL,
  `petugas_terlatih` tinyint(4) DEFAULT NULL,
  `jabfung` varchar(255) DEFAULT NULL,
  `jenjang_pertama` double DEFAULT NULL,
  `jenjang_muda` double DEFAULT NULL,
  `jenjang_madya` double DEFAULT NULL,
  `formasi_jabfung` double DEFAULT NULL,
  `pengelola_jabfung` tinyint(4) DEFAULT NULL,
  `petugas_terlatih_kesehatankerja` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_kerja_sks`
--

DROP TABLE IF EXISTS `kotkab_kerja_sks`;
CREATE TABLE IF NOT EXISTS `kotkab_kerja_sks` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `nomor` varchar(255) DEFAULT '',
  `perihal` varchar(255) DEFAULT NULL,
  `link` text,
  `implementasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_kerja_sks_bak`
--

DROP TABLE IF EXISTS `kotkab_kerja_sks_bak`;
CREATE TABLE IF NOT EXISTS `kotkab_kerja_sks_bak` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `nomor` varchar(255) DEFAULT '',
  `perihal` varchar(255) DEFAULT NULL,
  `link` text,
  `implementasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_olahraga_pembinaans`
--

DROP TABLE IF EXISTS `kotkab_olahraga_pembinaans`;
CREATE TABLE IF NOT EXISTS `kotkab_olahraga_pembinaans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `nama_instansi` varchar(255) DEFAULT NULL,
  `jumlah_diukur` double DEFAULT NULL,
  `total_pegawai` double DEFAULT NULL,
  `bugar_kurang_sekali` double DEFAULT NULL,
  `bugar_kurang` double DEFAULT NULL,
  `bugar_cukup` double DEFAULT NULL,
  `bugar_baik` double DEFAULT NULL,
  `bugar_baik_sekali` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_olahraga_sks`
--

DROP TABLE IF EXISTS `kotkab_olahraga_sks`;
CREATE TABLE IF NOT EXISTS `kotkab_olahraga_sks` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `bulan` int(2) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `nomor` varchar(255) DEFAULT '',
  `perihal` varchar(255) DEFAULT NULL,
  `link` text,
  `implementasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kotkab_periksa_pengemudis`
--

DROP TABLE IF EXISTS `kotkab_periksa_pengemudis`;
CREATE TABLE IF NOT EXISTS `kotkab_periksa_pengemudis` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kotkab_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `jenis_kendaraan` varchar(255) DEFAULT NULL,
  `jenis_kegiatan` varchar(255) DEFAULT NULL,
  `jumlah_periksa` double DEFAULT NULL,
  `tempat_periksa` varchar(255) DEFAULT NULL,
  `pengemudi_total` double DEFAULT NULL,
  `pengemudi_tl` double DEFAULT NULL,
  `pengemudi_lc` double DEFAULT NULL,
  `pengemudi_l` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `listkeg_gp2sps`
--

DROP TABLE IF EXISTS `listkeg_gp2sps`;
CREATE TABLE IF NOT EXISTS `listkeg_gp2sps` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `listkeg_gp2sps_jenis_kegiatan_index` (`jenis_kegiatan`) USING BTREE,
  KEY `listkeg_gp2sps_nama_kegiatan_index` (`nama_kegiatan`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `listkeg_pkms`
--

DROP TABLE IF EXISTS `listkeg_pkms`;
CREATE TABLE IF NOT EXISTS `listkeg_pkms` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `listkeg_pkms_jenis_kegiatan_index` (`jenis_kegiatan`) USING BTREE,
  KEY `listkeg_pkms_nama_kegiatan_index` (`nama_kegiatan`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `list_kegiatan_ukks`
--

DROP TABLE IF EXISTS `list_kegiatan_ukks`;
CREATE TABLE IF NOT EXISTS `list_kegiatan_ukks` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `listkeg_ukks_jenis_kegiatan_index` (`jenis_kegiatan`) USING BTREE,
  KEY `listkeg_ukks_nama_kegiatan_index` (`nama_kegiatan`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_indikator_output`
--

DROP TABLE IF EXISTS `master_indikator_output`;
CREATE TABLE IF NOT EXISTS `master_indikator_output` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kegiatan` varchar(100) DEFAULT NULL,
  `indikator_output` varchar(100) DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_indikator`
--

DROP TABLE IF EXISTS `m_indikator`;
CREATE TABLE IF NOT EXISTS `m_indikator` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_parent` int(11) DEFAULT NULL,
  `nm_indikator` varchar(255) DEFAULT NULL,
  `nm_do` varchar(255) DEFAULT NULL,
  `tipe_scope` int(11) DEFAULT NULL COMMENT '1=pkm, 2=kabkota, 3=provinsi',
  `tipe_kes` int(11) DEFAULT NULL COMMENT 'tipe kesehatan, 1=kesja, 2=kesjor',
  `tipe_periode` int(11) DEFAULT NULL COMMENT '1=tahunan, 2=bulanan',
  `is_header` int(11) DEFAULT NULL COMMENT '1=true, 0/null = false',
  `sort_no` int(11) DEFAULT NULL,
  `date_create` datetime DEFAULT NULL,
  `date_update` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_indikator_setting`
--

DROP TABLE IF EXISTS `m_indikator_setting`;
CREATE TABLE IF NOT EXISTS `m_indikator_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_indikator` int(11) DEFAULT NULL COMMENT 'id from m_indikator, hanya yg bukan header yg dimasukkan',
  `is_required` int(11) DEFAULT NULL COMMENT '1=wajib, 0=tidak wajib',
  `level_no` int(11) DEFAULT NULL COMMENT '1, 2, 3',
  `date_create` datetime DEFAULT NULL,
  `date_update` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_puskesmas`
--

DROP TABLE IF EXISTS `m_puskesmas`;
CREATE TABLE IF NOT EXISTS `m_puskesmas` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_fasyankes` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_fasyankes` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_fasyankes` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_provinsi` int(2) DEFAULT NULL,
  `kd_provinsi` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kabupaten` int(11) DEFAULT NULL,
  `kode_kabupaten` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kecamatan` int(11) DEFAULT NULL,
  `kd_kecamatan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `puskesmasses_kd_fasyankes_unique` (`kode_fasyankes`) USING BTREE,
  KEY `puskesmasses_nama_fasyankes_index` (`nama_fasyankes`) USING BTREE,
  KEY `puskesmasses_kd_provinsi_index` (`kd_provinsi`) USING BTREE,
  KEY `puskesmasses_kd_kabupaten_index` (`kode_kabupaten`) USING BTREE,
  KEY `id_kabupaten` (`id_kabupaten`) USING BTREE,
  KEY `id` (`id`) USING BTREE,
  KEY `id_kecamatan` (`id_kecamatan`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `olahraga_pembinaans`
--

DROP TABLE IF EXISTS `olahraga_pembinaans`;
CREATE TABLE IF NOT EXISTS `olahraga_pembinaans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `nama_instansi` varchar(255) DEFAULT NULL,
  `jumlah_diukur` double DEFAULT NULL,
  `total_pegawai` double DEFAULT NULL,
  `bugar_sangat_kurang` double DEFAULT NULL,
  `bugar_kurang` double DEFAULT NULL,
  `bugar_cukup` double DEFAULT NULL,
  `bugar_baik` double DEFAULT NULL,
  `bugar_baik_sekali` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaans`
--

DROP TABLE IF EXISTS `pemeriksaans`;
CREATE TABLE IF NOT EXISTS `pemeriksaans` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tanggal_periksa` date NOT NULL,
  `merokok` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kurang_sayurbuah` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kurang_aktifitas` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `konsumsi_alkohol` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT 'Ya, Tidak',
  `vaksin_hepatitis` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kebugaran` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sistol` int(11) DEFAULT NULL,
  `diastol` int(11) DEFAULT NULL,
  `tinggi_badan` double(8,2) DEFAULT NULL,
  `berat_badan` double(8,2) DEFAULT NULL,
  `imt` double(8,2) DEFAULT NULL,
  `exp1_debu` enum('Tidak Pernah','Kadang','Sering') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exp2_biologi` enum('Tidak Pernah','Kadang','Sering') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exp3_fisik` enum('Tidak Pernah','Kadang','Sering') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exp4_ergonomis` enum('Tidak Pernah','Kadang','Sering') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exp5_polusi` enum('Tidak Pernah','Kadang','Sering') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peserta_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `periksa_haji` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `pemeriksaans_tanggal_periksa_index` (`tanggal_periksa`) USING BTREE,
  KEY `pemeriksaans_merokok_index` (`merokok`) USING BTREE,
  KEY `pemeriksaans_kurang_sayurbuah_index` (`kurang_sayurbuah`) USING BTREE,
  KEY `pemeriksaans_kurang_aktifitas_index` (`kurang_aktifitas`) USING BTREE,
  KEY `pemeriksaans_konsumsi_alkohol_index` (`konsumsi_alkohol`) USING BTREE,
  KEY `pemeriksaans_vaksin_hepatitis_index` (`vaksin_hepatitis`) USING BTREE,
  KEY `pemeriksaans_kebugaran_index` (`kebugaran`) USING BTREE,
  KEY `pemeriksaans_sistol_index` (`sistol`) USING BTREE,
  KEY `pemeriksaans_diastol_index` (`diastol`) USING BTREE,
  KEY `pemeriksaans_tinggi_badan_index` (`tinggi_badan`) USING BTREE,
  KEY `pemeriksaans_berat_badan_index` (`berat_badan`) USING BTREE,
  KEY `pemeriksaans_imt_index` (`imt`) USING BTREE,
  KEY `pemeriksaans_exp1_debu_index` (`exp1_debu`) USING BTREE,
  KEY `pemeriksaans_exp2_biologi_index` (`exp2_biologi`) USING BTREE,
  KEY `pemeriksaans_exp3_fisik_index` (`exp3_fisik`) USING BTREE,
  KEY `pemeriksaans_exp4_ergonomis_index` (`exp4_ergonomis`) USING BTREE,
  KEY `pemeriksaans_exp5_polusi_index` (`exp5_polusi`) USING BTREE,
  KEY `pemeriksaans_peserta_id_index` (`peserta_id`) USING BTREE,
  KEY `pemeriksaans_user_id_index` (`user_id`) USING BTREE,
  KEY `pemeriksaans_periksa_haji_index` (`periksa_haji`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pencapaian`
--

DROP TABLE IF EXISTS `pencapaian`;
CREATE TABLE IF NOT EXISTS `pencapaian` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `indikator_id` int(10) UNSIGNED NOT NULL,
  `tahun_pertama` int(11) DEFAULT NULL,
  `tahun_terakhir` int(11) DEFAULT NULL,
  `tahunI` bigint(20) DEFAULT NULL,
  `tahunII` bigint(20) DEFAULT NULL,
  `tahunIII` bigint(20) DEFAULT NULL,
  `tahunIV` bigint(20) DEFAULT NULL,
  `tahunV` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesertas`
--

DROP TABLE IF EXISTS `pesertas`;
CREATE TABLE IF NOT EXISTS `pesertas` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_pekerjaan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT 'Bekerja, Tidak Bekerja',
  `sektor_pekerjaan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT 'Informal, Formal',
  `jenis_pekerjaan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT 'PNS/TNI/Polri/BUMN/BUMD, Pegawai Swasta, Wiraswasta, Petani/buruh tani, Nelayan',
  `provinsi_id` int(11) NOT NULL,
  `kotkab_id` int(11) NOT NULL,
  `kecamatan_id` int(11) NOT NULL,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `telepon` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `pesertas_tanggal_lahir_index` (`tanggal_lahir`) USING BTREE,
  KEY `pesertas_jenis_kelamin_index` (`jenis_kelamin`) USING BTREE,
  KEY `pesertas_status_pekerjaan_index` (`status_pekerjaan`) USING BTREE,
  KEY `pesertas_sektor_pekerjaan_index` (`sektor_pekerjaan`) USING BTREE,
  KEY `pesertas_jenis_pekerjaan_index` (`jenis_pekerjaan`) USING BTREE,
  KEY `pesertas_provinsi_id_index` (`provinsi_id`) USING BTREE,
  KEY `pesertas_kotkab_id_index` (`kotkab_id`) USING BTREE,
  KEY `pesertas_kecamatan_id_index` (`kecamatan_id`) USING BTREE,
  KEY `pesertas_puskesmas_id_index` (`puskesmas_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_kerja_eksternals`
--

DROP TABLE IF EXISTS `pkm_kerja_eksternals`;
CREATE TABLE IF NOT EXISTS `pkm_kerja_eksternals` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` varchar(2) DEFAULT NULL,
  `icdx_id` int(11) DEFAULT NULL,
  `tipe` enum('pak','kak') DEFAULT NULL,
  `jumlah` double DEFAULT NULL,
  `jumlah_terduga` double DEFAULT NULL,
  `jumlah_rujuk` double DEFAULT NULL,
  `jumlah_kematian` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `puskesmas_id` (`puskesmas_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_kerja_internals`
--

DROP TABLE IF EXISTS `pkm_kerja_internals`;
CREATE TABLE IF NOT EXISTS `pkm_kerja_internals` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `perencanaan` enum('ya','tidak') DEFAULT NULL,
  `k3_sop` tinyint(4) DEFAULT NULL,
  `k3_apd_m` varchar(255) DEFAULT NULL,
  `k3_apd` tinyint(4) DEFAULT NULL,
  `k3_jalur` tinyint(4) DEFAULT NULL,
  `k3_peta_risiko` tinyint(4) DEFAULT NULL,
  `k3_simulasi_apar` tinyint(4) DEFAULT NULL,
  `k3_sedia_apar` tinyint(4) DEFAULT NULL,
  `k3_jabfung_pkk` tinyint(4) DEFAULT NULL,
  `k3_pengelola_kk` tinyint(4) DEFAULT NULL,
  `imunisasi` tinyint(4) DEFAULT NULL,
  `k3_pengelola_terlatih` tinyint(4) DEFAULT NULL,
  `layanan_pak` tinyint(4) DEFAULT NULL,
  `layanan_pak_petugas` tinyint(4) DEFAULT NULL,
  `kebijakan_pak` tinyint(4) DEFAULT NULL,
  `dokter_terlatih_pak` tinyint(4) DEFAULT NULL,
  `deteksi_ptm` tinyint(4) DEFAULT NULL,
  `jumlah_pak` double DEFAULT NULL,
  `jumlah_terduga_pak` double DEFAULT NULL,
  `jumlah_rujuk` double DEFAULT NULL,
  `jabfung_pkk` enum('ya','tidak') DEFAULT NULL,
  `jenjang_pertama` double DEFAULT NULL,
  `jenjang_muda` double DEFAULT NULL,
  `jenjang_madya` double DEFAULT NULL,
  `pekerja_dilayani` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_kerja_internal_pak`
--

DROP TABLE IF EXISTS `pkm_kerja_internal_pak`;
CREATE TABLE IF NOT EXISTS `pkm_kerja_internal_pak` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pkm_kerja_internal_id` int(11) DEFAULT NULL,
  `icdx_id` int(11) DEFAULT NULL,
  `tipe` enum('pak','kak') DEFAULT NULL,
  `jumlah` double DEFAULT NULL,
  `jumlah_terduga` double DEFAULT NULL,
  `jumlah_rujuk` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_olahraga_eksternals`
--

DROP TABLE IF EXISTS `pkm_olahraga_eksternals`;
CREATE TABLE IF NOT EXISTS `pkm_olahraga_eksternals` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `puskesmas_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `senam_hamil_kelompok` double DEFAULT NULL,
  `senam_hamil_total` double DEFAULT NULL,
  `senam_lansia_kelompok` double DEFAULT NULL,
  `senam_lansia_total` double DEFAULT NULL,
  `sekolah_jumlah` double DEFAULT NULL,
  `smp_jumlah` double DEFAULT NULL,
  `sma_jumlah` double DEFAULT NULL,
  `sekolah_total_siswa` double DEFAULT NULL,
  `smp_total_siswa` double DEFAULT NULL,
  `sma_total_siswa` double DEFAULT NULL,
  `sekolah_bugar_sangat_kurang` double DEFAULT NULL,
  `sekolah_bugar_kurang` double DEFAULT NULL,
  `sekolah_bugar_cukup` double DEFAULT NULL,
  `sekolah_bugar_baik` double DEFAULT NULL,
  `sekolah_bugar_sangat_baik` double DEFAULT NULL,
  `sekolah_bugar_total` double DEFAULT NULL,
  `smp_bugar_sangat_kurang` double DEFAULT NULL,
  `smp_bugar_kurang` double DEFAULT NULL,
  `smp_bugar_cukup` double DEFAULT NULL,
  `smp_bugar_baik` double DEFAULT NULL,
  `smp_bugar_sangat_baik` double DEFAULT NULL,
  `smp_bugar_total` double DEFAULT NULL,
  `sma_bugar_sangat_kurang` double DEFAULT NULL,
  `sma_bugar_kurang` double DEFAULT NULL,
  `sma_bugar_cukup` double DEFAULT NULL,
  `sma_bugar_baik` double DEFAULT NULL,
  `sma_bugar_sangat_baik` double DEFAULT NULL,
  `sma_bugar_total` double DEFAULT NULL,
  `masyarakat_bina_kelompok` double DEFAULT NULL,
  `masyarakat_jenis_kelompok` varchar(255) DEFAULT NULL,
  `masyarakat_total_kelompok` double DEFAULT NULL,
  `masyarakat_total_anggota` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_olahraga_internals`
--

DROP TABLE IF EXISTS `pkm_olahraga_internals`;
CREATE TABLE IF NOT EXISTS `pkm_olahraga_internals` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `perencanaan` enum('ya','tidak') DEFAULT NULL,
  `peregangan_type` varchar(255) DEFAULT NULL,
  `peregangan_jumlah_peserta` double DEFAULT NULL,
  `peregangan_total_pegawai` double DEFAULT NULL,
  `senam_type` varchar(255) DEFAULT NULL,
  `senam_jumlah_peserta` double DEFAULT NULL,
  `senam_total_pegawai` double DEFAULT NULL,
  `bina_ukur_satukali` double DEFAULT NULL,
  `bina_ukur_duakali` double DEFAULT NULL,
  `bina_ukur_tigakali` double DEFAULT NULL,
  `bina_ukur_empatkali` double DEFAULT NULL,
  `bina_total_pegawai` double DEFAULT NULL,
  `bugar_kurang_sekali` double DEFAULT NULL,
  `bugar_kurang` double DEFAULT NULL,
  `bugar_cukup` double DEFAULT NULL,
  `bugar_baik` double DEFAULT NULL,
  `bugar_sangat_baik` double DEFAULT NULL,
  `bugar_total` double DEFAULT NULL,
  `bugar_kurang_sekali_2x` double DEFAULT NULL,
  `bugar_kurang_2x` double DEFAULT NULL,
  `bugar_cukup_2x` double DEFAULT NULL,
  `bugar_baik_2x` double DEFAULT NULL,
  `bugar_sangat_baik_2x` double DEFAULT NULL,
  `bugar_total_2x` double DEFAULT NULL,
  `bugar_kurang_sekali_3x` double DEFAULT NULL,
  `bugar_kurang_3x` double DEFAULT NULL,
  `bugar_cukup_3x` double DEFAULT NULL,
  `bugar_baik_3x` double DEFAULT NULL,
  `bugar_sangat_baik_3x` double DEFAULT NULL,
  `bugar_total_3x` double DEFAULT NULL,
  `bugar_kurang_sekali_4x` double DEFAULT NULL,
  `bugar_kurang_4x` double DEFAULT NULL,
  `bugar_cukup_4x` double DEFAULT NULL,
  `bugar_baik_4x` double DEFAULT NULL,
  `bugar_sangat_baik_4x` double DEFAULT NULL,
  `bugar_total_4x` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_pembinaan_asn`
--

DROP TABLE IF EXISTS `pkm_pembinaan_asn`;
CREATE TABLE IF NOT EXISTS `pkm_pembinaan_asn` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `jenis_instansi` varchar(255) DEFAULT NULL,
  `lokasi_kegiatan` text,
  `latitude` decimal(9,0) DEFAULT NULL,
  `longitude` decimal(9,0) DEFAULT NULL,
  `jumlah_ukur` double DEFAULT NULL,
  `total_pegawai` double DEFAULT NULL,
  `bugar_pegawai_sangat_kurang` double DEFAULT NULL,
  `bugar_pegawai_kurang` double DEFAULT NULL,
  `bugar_pegawai_cukup` double DEFAULT NULL,
  `bugar_pegawai_baik` double DEFAULT NULL,
  `bugar_pegawai_sangat_baik` double DEFAULT NULL,
  `bugar_pegawai_total` double DEFAULT NULL,
  `ukur_satu_kali` double DEFAULT NULL,
  `ukur_dua_kali` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_pembinaan_hajis`
--

DROP TABLE IF EXISTS `pkm_pembinaan_hajis`;
CREATE TABLE IF NOT EXISTS `pkm_pembinaan_hajis` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `lokasi_kegiatan` text,
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `jumlah_calon_haji` double DEFAULT NULL,
  `jumlah_ukur_calon_haji` double DEFAULT NULL,
  `bugar_haji_sangat_kurang` double DEFAULT NULL,
  `bugar_haji_kurang` double DEFAULT NULL,
  `bugar_haji_cukup` double DEFAULT NULL,
  `bugar_haji_baik` double DEFAULT NULL,
  `bugar_haji_sangat_baik` double DEFAULT NULL,
  `bugar_haji_total` double DEFAULT NULL,
  `ukur_satu_kali` double DEFAULT NULL,
  `ukur_dua_kali` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `puskesmas_id` (`puskesmas_id`) USING BTREE,
  KEY `id` (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_pembinaan_masyarakats`
--

DROP TABLE IF EXISTS `pkm_pembinaan_masyarakats`;
CREATE TABLE IF NOT EXISTS `pkm_pembinaan_masyarakats` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `bulan` tinyint(4) DEFAULT NULL,
  `jumlah_kelompok_bina` double DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `total_kelompok` double DEFAULT NULL,
  `total_anggota` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `puskesmas_id` (`puskesmas_id`) USING BTREE,
  KEY `id` (`id`) USING BTREE,
  KEY `puskesmas_id_2` (`puskesmas_id`) USING BTREE,
  KEY `tahun` (`tahun`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_periksa_pengemudis`
--

DROP TABLE IF EXISTS `pkm_periksa_pengemudis`;
CREATE TABLE IF NOT EXISTS `pkm_periksa_pengemudis` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` varchar(4) DEFAULT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `jenis_kegiatan` varchar(255) DEFAULT NULL,
  `jumlah_periksa` double DEFAULT NULL,
  `pengemudi_total` double DEFAULT NULL,
  `pengemudi_tl` double DEFAULT NULL,
  `pengemudi_lc` double DEFAULT NULL,
  `pengemudi_l` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkm_profiles`
--

DROP TABLE IF EXISTS `pkm_profiles`;
CREATE TABLE IF NOT EXISTS `pkm_profiles` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) DEFAULT NULL,
  `membina_calon_haji` tinyint(1) DEFAULT NULL,
  `memiliki_peta_wilayah` tinyint(1) DEFAULT NULL,
  `peta_wilayah_risiko_pk` tinyint(1) DEFAULT NULL,
  `jumlah_petugas` double DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_kerja_kebijakans`
--

DROP TABLE IF EXISTS `prov_kerja_kebijakans`;
CREATE TABLE IF NOT EXISTS `prov_kerja_kebijakans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) DEFAULT NULL,
  `link` text,
  `implementasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_kerja_sdms`
--

DROP TABLE IF EXISTS `prov_kerja_sdms`;
CREATE TABLE IF NOT EXISTS `prov_kerja_sdms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `pengelola_jabfung` tinyint(1) DEFAULT NULL,
  `petugas_terlatih` tinyint(1) DEFAULT NULL,
  `jabfung` tinyint(1) DEFAULT NULL,
  `jenjang_pertama` double DEFAULT NULL,
  `jenjang_muda` double DEFAULT NULL,
  `jenjang_madya` double DEFAULT NULL,
  `formasi_jabfung` double DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_olahraga_kebijakans`
--

DROP TABLE IF EXISTS `prov_olahraga_kebijakans`;
CREATE TABLE IF NOT EXISTS `prov_olahraga_kebijakans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) DEFAULT NULL,
  `link` text,
  `implementasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_olahraga_pembinaans`
--

DROP TABLE IF EXISTS `prov_olahraga_pembinaans`;
CREATE TABLE IF NOT EXISTS `prov_olahraga_pembinaans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `nama_instansi` varchar(255) DEFAULT NULL,
  `jumlah_diukur` double DEFAULT NULL,
  `total_pegawai` double DEFAULT NULL,
  `bugar_sangat_kurang` double DEFAULT NULL,
  `bugar_kurang` double DEFAULT NULL,
  `bugar_cukup` double DEFAULT NULL,
  `bugar_baik` double DEFAULT NULL,
  `bugar_baik_sekali` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_olahraga_tenaga_latihs`
--

DROP TABLE IF EXISTS `prov_olahraga_tenaga_latihs`;
CREATE TABLE IF NOT EXISTS `prov_olahraga_tenaga_latihs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_pelatihan` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `lokasi` text,
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `jumlah_peserta` double DEFAULT NULL,
  `link` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_olahraga_tenaga_orientasis`
--

DROP TABLE IF EXISTS `prov_olahraga_tenaga_orientasis`;
CREATE TABLE IF NOT EXISTS `prov_olahraga_tenaga_orientasis` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_pelatihan` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `lokasi` text,
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `jumlah_peserta` double DEFAULT NULL,
  `link` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_periksa_pengemudis`
--

DROP TABLE IF EXISTS `prov_periksa_pengemudis`;
CREATE TABLE IF NOT EXISTS `prov_periksa_pengemudis` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL,
  `jenis_kendaraan` varchar(255) DEFAULT NULL,
  `jenis_kegiatan` varchar(255) DEFAULT NULL,
  `jumlah_periksa` double DEFAULT NULL,
  `pengemudi_total` double DEFAULT NULL,
  `pengemudi_tl` double DEFAULT NULL,
  `pengemudi_lc` double DEFAULT NULL,
  `pengemudi_l` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prov_program_kesehatan`
--

DROP TABLE IF EXISTS `prov_program_kesehatan`;
CREATE TABLE IF NOT EXISTS `prov_program_kesehatan` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `sumber_dana` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` varchar(255) DEFAULT '',
  `jumlah` double DEFAULT NULL,
  `distribusi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pusa_kajians`
--

DROP TABLE IF EXISTS `pusa_kajians`;
CREATE TABLE IF NOT EXISTS `pusa_kajians` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `kategori` enum('kerja','olahraga') DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `implementasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pusa_kerja_kebijakans`
--

DROP TABLE IF EXISTS `pusa_kerja_kebijakans`;
CREATE TABLE IF NOT EXISTS `pusa_kerja_kebijakans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `kategori` enum('kerja','olahraga') DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` varchar(255) DEFAULT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) DEFAULT NULL,
  `link` text,
  `implementasi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pusa_pengadaans`
--

DROP TABLE IF EXISTS `pusa_pengadaans`;
CREATE TABLE IF NOT EXISTS `pusa_pengadaans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `kategori` enum('kerja','olahraga') DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `asal_dana` varchar(255) DEFAULT NULL,
  `nama_item` varchar(255) DEFAULT NULL,
  `jumlah` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pusa_tenaga_latihs`
--

DROP TABLE IF EXISTS `pusa_tenaga_latihs`;
CREATE TABLE IF NOT EXISTS `pusa_tenaga_latihs` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `kategori` enum('kerja','olahraga') DEFAULT NULL,
  `tipe` enum('pelatih','peserta') DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `nama_kegiatan` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `jumlah` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_permission`
--

DROP TABLE IF EXISTS `role_permission`;
CREATE TABLE IF NOT EXISTS `role_permission` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_user`
--

DROP TABLE IF EXISTS `role_user`;
CREATE TABLE IF NOT EXISTS `role_user` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `target_capaian`
--

DROP TABLE IF EXISTS `target_capaian`;
CREATE TABLE IF NOT EXISTS `target_capaian` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` year(4) DEFAULT NULL,
  `jml_target_kesja` int(11) DEFAULT NULL,
  `jml_target_kesjor` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `target_indikator_output`
--

DROP TABLE IF EXISTS `target_indikator_output`;
CREATE TABLE IF NOT EXISTS `target_indikator_output` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `indikator_id` int(10) UNSIGNED NOT NULL,
  `tahun_pertama` int(11) DEFAULT NULL,
  `tahun_terakhir` int(11) DEFAULT NULL,
  `tahunI` bigint(20) DEFAULT NULL,
  `tahunII` bigint(20) DEFAULT NULL,
  `tahunIII` bigint(20) DEFAULT NULL,
  `tahunIV` bigint(20) DEFAULT NULL,
  `tahunV` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `target_kk_ko`
--

DROP TABLE IF EXISTS `target_kk_ko`;
CREATE TABLE IF NOT EXISTS `target_kk_ko` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_prov` int(11) NOT NULL,
  `kd_prov` int(11) NOT NULL,
  `tahun` varchar(4) NOT NULL,
  `tempat_kerja_kk` float NOT NULL,
  `instansi_kj` float NOT NULL,
  `jamaah_haji_kj` float NOT NULL,
  `masyarakat_fisik` float NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_dashboard_kesja`
--

DROP TABLE IF EXISTS `tb_dashboard_kesja`;
CREATE TABLE IF NOT EXISTS `tb_dashboard_kesja` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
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
  `delete_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_dashboard_kesjaor`
--

DROP TABLE IF EXISTS `tb_dashboard_kesjaor`;
CREATE TABLE IF NOT EXISTS `tb_dashboard_kesjaor` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `puskesmas_id` int(11) NOT NULL,
  `bulan` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `scope` varchar(20) NOT NULL,
  `pkm_indikator_1` int(11) DEFAULT NULL COMMENT 'Perencanaan',
  `pkm_indikator_2` int(11) DEFAULT NULL COMMENT 'Kegiatan Peningkatan Aktifitas Fisik di Puskesmas',
  `pkm_indikator_3` int(11) DEFAULT NULL COMMENT 'Pembinaan Kebugaran Jasmani',
  `pkm_indikator_4` int(11) DEFAULT NULL COMMENT 'Pembinaan Kelompok Olahraga',
  `pkm_indikator_5` int(11) DEFAULT NULL COMMENT 'Pelayanan Kesehatan Olahraga',
  `level` text,
  `jumlah` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL COMMENT 'Create user(id_user)',
  `create_date` datetime DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL COMMENT 'Update user(id_user)',
  `update_date` datetime DEFAULT NULL,
  `delete_by` int(11) DEFAULT NULL COMMENT 'Delete User (id_user)',
  `delete_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kotkab_kerjas`
--

DROP TABLE IF EXISTS `tb_kotkab_kerjas`;
CREATE TABLE IF NOT EXISTS `tb_kotkab_kerjas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kotkab_id` int(11) DEFAULT NULL,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `minimal_puskesmas_melaksanakan_KK` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `adanya_SE_SK` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `implementasi_SE_SK` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `pendataan_kesehatan_formal` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `pembinaan_kesehatan_formal` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `pendataan_k3` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `pembinaan_k3` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `tersedia_jabfung` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `tersedia_hasil_analisis` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `verifikasi` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kotkab_olahragas`
--

DROP TABLE IF EXISTS `tb_kotkab_olahragas`;
CREATE TABLE IF NOT EXISTS `tb_kotkab_olahragas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kotkab_id` int(11) NOT NULL,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `puskesmas_melaksanakan_KO` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `adanya_SE_SK` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `pembinaan_kebugaran_jasmani` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `verifikasi` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kriteria_provs`
--

DROP TABLE IF EXISTS `tb_kriteria_provs`;
CREATE TABLE IF NOT EXISTS `tb_kriteria_provs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `minimal_kotkab_kesehatan_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `minimal_kotkab_kesehatan_olahraga` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `adanya_sk` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `jabfung` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `total` int(11) NOT NULL DEFAULT '0',
  `level` enum('0','1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `verifikasi` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_leveling_kk`
--

DROP TABLE IF EXISTS `tb_leveling_kk`;
CREATE TABLE IF NOT EXISTS `tb_leveling_kk` (
  `id` int(11) NOT NULL,
  `nama_fasyankes` varchar(191) NOT NULL,
  `id_provinsi` int(2) NOT NULL,
  `kd_provinsi` varchar(191) NOT NULL,
  `id_kotkab` int(4) NOT NULL,
  `kd_kabupaten` varchar(191) NOT NULL,
  `level 1` bigint(20) DEFAULT NULL,
  `level 2` bigint(26) DEFAULT NULL,
  `level 3` bigint(28) DEFAULT NULL,
  `Level` varchar(14) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_leveling_ko`
--

DROP TABLE IF EXISTS `tb_leveling_ko`;
CREATE TABLE IF NOT EXISTS `tb_leveling_ko` (
  `id` int(11) NOT NULL,
  `nama_fasyankes` varchar(191) NOT NULL,
  `id_provinsi` int(2) NOT NULL,
  `kd_provinsi` varchar(191) NOT NULL,
  `id_kotkab` int(4) NOT NULL,
  `kd_kabupaten` varchar(191) NOT NULL,
  `level 1` bigint(20) DEFAULT NULL,
  `level 2` bigint(26) DEFAULT NULL,
  `level 3` bigint(28) DEFAULT NULL,
  `Level` varchar(14) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pkm_kerjas`
--

DROP TABLE IF EXISTS `tb_pkm_kerjas`;
CREATE TABLE IF NOT EXISTS `tb_pkm_kerjas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `perencanaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Pengelola_program_kesehatan_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabfung` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SOP` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_identifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jalur_tanda_evakuasi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ketersediaan_apar` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `simulasi_apar` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelayanan_penyakit_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelayanan_penyakit_kerja_petugas` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deteksi_dini_penyakit` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembentukan_ukk` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_ukk` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pendataan_perusahaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_perusahaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_wilayah_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_distribusi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `verifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`) USING BTREE,
  KEY `puskesmas_id` (`puskesmas_id`) USING BTREE,
  KEY `kabupaten_id` (`kabupaten_id`) USING BTREE,
  KEY `tahun` (`tahun`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pkm_kerjas_bak20201214`
--

DROP TABLE IF EXISTS `tb_pkm_kerjas_bak20201214`;
CREATE TABLE IF NOT EXISTS `tb_pkm_kerjas_bak20201214` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `perencanaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Pengelola_program_kesehatan_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabfung` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SOP` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_identifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jalur_tanda_evakuasi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ketersediaan_apar` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `simulasi_apar` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelayanan_penyakit_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelayanan_penyakit_kerja_petugas` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deteksi_dini_penyakit` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembentukan_ukk` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_ukk` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pendataan_perusahaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_perusahaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_wilayah_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_distribusi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `verifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pkm_kerjas_last`
--

DROP TABLE IF EXISTS `tb_pkm_kerjas_last`;
CREATE TABLE IF NOT EXISTS `tb_pkm_kerjas_last` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `perencanaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Pengelola_program_kesehatan_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabfung` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SOP` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_identifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jalur_tanda_evakuasi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ketersediaan_apar` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `simulasi_apar` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelayanan_penyakit_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pelayanan_penyakit_kerja_petugas` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deteksi_dini_penyakit` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembentukan_ukk` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_ukk` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pendataan_perusahaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_perusahaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_wilayah_kerja` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peta_distribusi` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `verifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pkm_olahragas`
--

DROP TABLE IF EXISTS `tb_pkm_olahragas`;
CREATE TABLE IF NOT EXISTS `tb_pkm_olahragas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `perencanaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peregangan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `senam_bersama` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_pegawai` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `analisis_kebugaran` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latihan_fisik_bumil` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latihan_fisik_lansia` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_sekolah` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_haji` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kelompok_masyarakat` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_asn` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `verifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `puskesmas_id` (`puskesmas_id`) USING BTREE,
  KEY `kabupaten_id` (`kabupaten_id`) USING BTREE,
  KEY `id` (`id`) USING BTREE,
  KEY `tahun` (`tahun`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pkm_olahragas_bak20201214`
--

DROP TABLE IF EXISTS `tb_pkm_olahragas_bak20201214`;
CREATE TABLE IF NOT EXISTS `tb_pkm_olahragas_bak20201214` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `perencanaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peregangan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `senam_bersama` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_pegawai` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `analisis_kebugaran` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latihan_fisik_bumil` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latihan_fisik_lansia` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_sekolah` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_haji` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kelompok_masyarakat` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_asn` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `verifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pkm_olahragas_last`
--

DROP TABLE IF EXISTS `tb_pkm_olahragas_last`;
CREATE TABLE IF NOT EXISTS `tb_pkm_olahragas_last` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `perencanaan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peregangan` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `senam_bersama` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_pegawai` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `analisis_kebugaran` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latihan_fisik_bumil` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latihan_fisik_lansia` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_sekolah` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_haji` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kelompok_masyarakat` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembinaan_kebjas_asn` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `verifikasi` enum('1','0') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_prov_kerjas`
--

DROP TABLE IF EXISTS `tb_prov_kerjas`;
CREATE TABLE IF NOT EXISTS `tb_prov_kerjas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `Level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verifikasi` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_prov_olahragas`
--

DROP TABLE IF EXISTS `tb_prov_olahragas`;
CREATE TABLE IF NOT EXISTS `tb_prov_olahragas` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `bulan` int(11) DEFAULT NULL,
  `total` int(11) NOT NULL DEFAULT '0',
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verifikasi` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_reff_dashboard_kesja`
--

DROP TABLE IF EXISTS `tb_reff_dashboard_kesja`;
CREATE TABLE IF NOT EXISTS `tb_reff_dashboard_kesja` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_dashboard` int(11) NOT NULL COMMENT 'from tb_dashboard_kesja',
  `id_indikator` varchar(225) NOT NULL COMMENT 'indikator PKM/kotkab',
  `data_serr` text NOT NULL COMMENT 'detail data dashboard',
  `type` int(11) NOT NULL COMMENT '1=radio button, 2=checkbox',
  `create_by` int(11) DEFAULT NULL COMMENT 'id from users',
  `create_date` datetime DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL COMMENT 'id from users',
  `update_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_entry_bulanan`
--

DROP TABLE IF EXISTS `tr_entry_bulanan`;
CREATE TABLE IF NOT EXISTS `tr_entry_bulanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `delete_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_entry_tahunan`
--

DROP TABLE IF EXISTS `tr_entry_tahunan`;
CREATE TABLE IF NOT EXISTS `tr_entry_tahunan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `delete_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_entry_tahunan_dtl`
--

DROP TABLE IF EXISTS `tr_entry_tahunan_dtl`;
CREATE TABLE IF NOT EXISTS `tr_entry_tahunan_dtl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_entry` int(11) NOT NULL,
  `variabel` varchar(50) NOT NULL,
  `data_serr` text NOT NULL,
  `type` int(11) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_leveling_kk_kotkab`
--

DROP TABLE IF EXISTS `t_leveling_kk_kotkab`;
CREATE TABLE IF NOT EXISTS `t_leveling_kk_kotkab` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_kabko` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `kd_provinsi` int(2) NOT NULL,
  `kd_kotkab` int(4) NOT NULL,
  `Level` varchar(50) NOT NULL,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `id_kabko` (`id_kabko`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_leveling_kk_kotkab_v2`
--

DROP TABLE IF EXISTS `t_leveling_kk_kotkab_v2`;
CREATE TABLE IF NOT EXISTS `t_leveling_kk_kotkab_v2` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_kabko` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `kd_provinsi` int(2) NOT NULL,
  `kd_kotkab` int(4) NOT NULL,
  `Level` varchar(50) NOT NULL,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `id_kabko` (`id_kabko`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_leveling_ko_kotkab`
--

DROP TABLE IF EXISTS `t_leveling_ko_kotkab`;
CREATE TABLE IF NOT EXISTS `t_leveling_ko_kotkab` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_kabko` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `kd_provinsi` int(2) NOT NULL,
  `kd_kotkab` int(4) NOT NULL,
  `Level` varchar(50) NOT NULL,
  `update_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `id_kabko` (`id_kabko`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ukks`
--

DROP TABLE IF EXISTS `ukks`;
CREATE TABLE IF NOT EXISTS `ukks` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `puskesmas_id` int(11) NOT NULL,
  `nama_ukk` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `kecamatan_id` int(11) NOT NULL,
  `nama_penjab` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `telepon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sektor_jenis_usaha` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_anggota` double DEFAULT NULL,
  `jumlah_kader` double DEFAULT NULL,
  `aktivitas_ukk` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Pembinaan Pos UKK',
  `tanggal_pembentukan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'tahun pembentukkan',
  `jumlah_dilayani` double DEFAULT NULL,
  `jumlah_sasaran` double DEFAULT NULL,
  `potensi_risiko` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `u_k_k_s_puskesmas_id_index` (`puskesmas_id`) USING BTREE,
  KEY `u_k_k_s_provinsi_id_index` (`provinsi_id`) USING BTREE,
  KEY `u_k_k_s_kotkab_id_index` (`kabupaten_id`) USING BTREE,
  KEY `u_k_k_s_kecamatan_id_index` (`kecamatan_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `upaya_kesehatan_kerjas`
--

DROP TABLE IF EXISTS `upaya_kesehatan_kerjas`;
CREATE TABLE IF NOT EXISTS `upaya_kesehatan_kerjas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipe` enum('puskesmas','perusahaan','asn','rs') DEFAULT NULL,
  `tipe_id` varchar(255) DEFAULT NULL,
  `puskesmas_id` int(11) DEFAULT NULL,
  `pelaksanaan5r` tinyint(4) DEFAULT NULL,
  `pengetahuan_kesehatan` tinyint(4) DEFAULT NULL,
  `kespro` tinyint(4) DEFAULT NULL,
  `ruang_asi` tinyint(4) DEFAULT NULL,
  `peregangan` tinyint(4) DEFAULT NULL,
  `periksa_bugar` tinyint(4) DEFAULT NULL,
  `olahraga` tinyint(4) DEFAULT NULL,
  `periksa_berkala` tinyint(4) DEFAULT NULL,
  `k3` tinyint(4) DEFAULT NULL,
  `cegah_ptm` tinyint(4) DEFAULT NULL,
  `kesling` tinyint(4) DEFAULT NULL,
  `perilaku_sehat` tinyint(4) DEFAULT NULL,
  `gizi_pekerja` tinyint(4) DEFAULT NULL,
  `identifikasi_bahaya` tinyint(4) DEFAULT NULL,
  `cegah_pm` tinyint(4) DEFAULT NULL,
  `penyediaan_apd` tinyint(4) DEFAULT NULL,
  `dll` tinyint(4) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` text COLLATE utf8mb4_unicode_ci,
  `scope` enum('nasional','provinsi','kotkab','puskesmas','ukk','gp2sp') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wilayah_id` int(11) DEFAULT NULL,
  `provinsi_id` int(11) DEFAULT NULL,
  `kabupaten_id` int(11) DEFAULT NULL,
  `kecamatan_id` int(11) DEFAULT NULL,
  `puskesmas_id` int(11) DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token_expired` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_import` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `users_email_unique` (`email`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users_bak`
--

DROP TABLE IF EXISTS `users_bak`;
CREATE TABLE IF NOT EXISTS `users_bak` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` text COLLATE utf8mb4_unicode_ci,
  `scope` enum('nasional','provinsi','kotkab','puskesmas','ukk','gp2sp') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wilayah_id` int(11) DEFAULT NULL,
  `provinsi_id` int(11) DEFAULT NULL,
  `kabupaten_id` int(11) DEFAULT NULL,
  `kecamatan_id` int(11) DEFAULT NULL,
  `puskesmas_id` int(11) DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token_expired` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `users_email_unique` (`email`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_kotkab_kesja`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_kotkab_kesja`;
CREATE TABLE IF NOT EXISTS `view_kotkab_kesja` (
`id` bigint(20) unsigned
,`puskesmas_id` int(11)
,`kotkab_id` int(11)
,`provinsi_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`minimal_puskesmas_melaksanakan_KK` enum('1','0')
,`adanya_SE_SK` enum('1','0')
,`implementasi_SE_SK` enum('1','0')
,`pendataan_kesehatan_formal` enum('1','0')
,`pembinaan_kesehatan_formal` enum('1','0')
,`pendataan_k3` enum('1','0')
,`pembinaan_k3` enum('1','0')
,`tersedia_jabfung` enum('1','0')
,`tersedia_hasil_analisis` enum('1','0')
,`total` int(11)
,`level` varchar(255)
,`verifikasi` int(11)
,`created_at` timestamp
,`updated_at` timestamp
,`tgl_last` datetime
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_kotkab_kesja1_`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_kotkab_kesja1_`;
CREATE TABLE IF NOT EXISTS `view_kotkab_kesja1_` (
`id` bigint(20) unsigned
,`puskesmas_id` int(11)
,`kotkab_id` int(11)
,`provinsi_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`minimal_puskesmas_melaksanakan_KK` enum('1','0')
,`adanya_SE_SK` enum('1','0')
,`implementasi_SE_SK` enum('1','0')
,`pendataan_kesehatan_formal` enum('1','0')
,`pembinaan_kesehatan_formal` enum('1','0')
,`pendataan_k3` enum('1','0')
,`pembinaan_k3` enum('1','0')
,`tersedia_jabfung` enum('1','0')
,`tersedia_hasil_analisis` enum('1','0')
,`total` int(11)
,`level` varchar(255)
,`verifikasi` int(11)
,`created_at` timestamp
,`updated_at` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_kotkab_kesja2`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_kotkab_kesja2`;
CREATE TABLE IF NOT EXISTS `view_kotkab_kesja2` (
`id` bigint(20) unsigned
,`provinsi_id` int(11)
,`kotkab_id` int(11)
,`puskesmas_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`total` int(11)
,`level` varchar(255)
,`verifikasi` int(11)
,`minimal_puskesmas_melaksanakan_KK` enum('1','0')
,`adanya_SE_SK` enum('1','0')
,`implementasi_SE_SK` enum('1','0')
,`pendataan_kesehatan_formal` enum('1','0')
,`pembinaan_kesehatan_formal` enum('1','0')
,`pendataan_k3` enum('1','0')
,`pembinaan_k3` enum('1','0')
,`tersedia_jabfung` enum('1','0')
,`tersedia_hasil_analisis` enum('1','0')
,`created_at` timestamp
,`updated_at` timestamp
,`tgl_last` datetime
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_kotkab_kesjor`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_kotkab_kesjor`;
CREATE TABLE IF NOT EXISTS `view_kotkab_kesjor` (
`id` bigint(20) unsigned
,`puskesmas_id` int(11)
,`kotkab_id` int(11)
,`provinsi_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`puskesmas_melaksanakan_KO` enum('1','0')
,`adanya_SE_SK` enum('1','0')
,`pembinaan_kebugaran_jasmani` enum('1','0')
,`total` int(11)
,`level` varchar(255)
,`verifikasi` int(11)
,`created_at` timestamp
,`updated_at` timestamp
,`tgl_last` datetime
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_kotkab_kesjor1_`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_kotkab_kesjor1_`;
CREATE TABLE IF NOT EXISTS `view_kotkab_kesjor1_` (
`id` bigint(20) unsigned
,`puskesmas_id` int(11)
,`kotkab_id` int(11)
,`provinsi_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`puskesmas_melaksanakan_KO` enum('1','0')
,`adanya_SE_SK` enum('1','0')
,`pembinaan_kebugaran_jasmani` enum('1','0')
,`total` int(11)
,`level` varchar(255)
,`verifikasi` int(11)
,`created_at` timestamp
,`updated_at` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_kotkab_kesjor2`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_kotkab_kesjor2`;
CREATE TABLE IF NOT EXISTS `view_kotkab_kesjor2` (
`id` bigint(20) unsigned
,`provinsi_id` int(11)
,`kotkab_id` int(11)
,`puskesmas_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`total` int(11)
,`level` varchar(255)
,`verifikasi` int(11)
,`puskesmas_melaksanakan_KO` enum('1','0')
,`adanya_SE_SK` enum('1','0')
,`pembinaan_kebugaran_jasmani` enum('1','0')
,`created_at` timestamp
,`updated_at` timestamp
,`tgl_last` datetime
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_pkm_kesja`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_pkm_kesja`;
CREATE TABLE IF NOT EXISTS `view_pkm_kesja` (
`id` bigint(20) unsigned
,`puskesmas_id` int(11)
,`kabupaten_id` int(11)
,`provinsi_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`perencanaan` varchar(1)
,`Pengelola_program_kesehatan_kerja` varchar(1)
,`jabfung` varchar(1)
,`SOP` varchar(1)
,`peta_identifikasi` varchar(1)
,`jalur_tanda_evakuasi` varchar(1)
,`ketersediaan_apar` varchar(1)
,`simulasi_apar` varchar(1)
,`pelayanan_penyakit_kerja` varchar(1)
,`pelayanan_penyakit_kerja_petugas` varchar(1)
,`deteksi_dini_penyakit` varchar(1)
,`pembentukan_ukk` varchar(1)
,`pembinaan_ukk` varchar(1)
,`pendataan_perusahaan` varchar(1)
,`pembinaan_perusahaan` varchar(1)
,`peta_wilayah_kerja` varchar(1)
,`peta_distribusi` varchar(1)
,`total` int(11)
,`level` varchar(255)
,`verifikasi` enum('1','0')
,`created_at` timestamp
,`updated_at` timestamp
,`tgl_last` datetime
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `view_pkm_kesjor`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `view_pkm_kesjor`;
CREATE TABLE IF NOT EXISTS `view_pkm_kesjor` (
`id` bigint(20) unsigned
,`puskesmas_id` int(11)
,`kabupaten_id` int(11)
,`provinsi_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`perencanaan` enum('1','0')
,`peregangan` enum('1','0')
,`senam_bersama` enum('1','0')
,`pembinaan_kebjas_pegawai` enum('1','0')
,`analisis_kebugaran` enum('1','0')
,`latihan_fisik_bumil` enum('1','0')
,`latihan_fisik_lansia` enum('1','0')
,`pembinaan_kebjas_sekolah` enum('1','0')
,`pembinaan_kebjas_haji` enum('1','0')
,`pembinaan_kelompok_masyarakat` enum('1','0')
,`pembinaan_kebjas_asn` enum('1','0')
,`total` int(11)
,`level` varchar(255)
,`verifikasi` enum('1','0')
,`created_at` timestamp
,`updated_at` timestamp
,`tgl_last` datetime
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_bina_perusahaan`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_bina_perusahaan`;
CREATE TABLE IF NOT EXISTS `v_bina_perusahaan` (
`kotkab_id` int(11)
,`tahun` year(4)
,`bulan` int(2)
,`jenis_tempat` varchar(255)
,`risiko` varchar(255)
,`jumlah` bigint(21)
,`jumlah_pria` double
,`jumlah_wanita` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_instansi`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_instansi`;
CREATE TABLE IF NOT EXISTS `v_instansi` (
`id_provinsi` int(11)
,`id_kabupaten` int(11)
,`tahun` varchar(20)
,`bulan` bigint(20)
,`Jenis` varchar(255)
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kabkot_haji`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kabkot_haji`;
CREATE TABLE IF NOT EXISTS `v_kabkot_haji` (
`kabupaten_id` int(11)
,`puskesmas_id` int(10) unsigned
,`nama` varchar(191)
,`jumlah_haji` double
,`tahun` varchar(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kabkot_kelompok`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kabkot_kelompok`;
CREATE TABLE IF NOT EXISTS `v_kabkot_kelompok` (
`kabupaten_id` int(11)
,`puskesmas_id` int(10) unsigned
,`nama` varchar(191)
,`jumlah_kelompok` bigint(21)
,`tahun` varchar(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kabkot_level_kesja`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kabkot_level_kesja`;
CREATE TABLE IF NOT EXISTS `v_kabkot_level_kesja` (
`kabupaten_id` int(11)
,`puskesmas_id` int(10) unsigned
,`nama` varchar(191)
,`level` varchar(255)
,`tahun` bigint(11)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kabkot_level_kesjor`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kabkot_level_kesjor`;
CREATE TABLE IF NOT EXISTS `v_kabkot_level_kesjor` (
`kabupaten_id` int(11)
,`puskesmas_id` int(10) unsigned
,`nama` varchar(191)
,`level` varchar(255)
,`tahun` bigint(11)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kabkot_perusahaan`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kabkot_perusahaan`;
CREATE TABLE IF NOT EXISTS `v_kabkot_perusahaan` (
`kabupaten_id` int(11)
,`puskesmas_id` int(10) unsigned
,`nama` varchar(191)
,`perusahaan` bigint(21)
,`tahun` int(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kabkot_pos_ukk`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kabkot_pos_ukk`;
CREATE TABLE IF NOT EXISTS `v_kabkot_pos_ukk` (
`kabupaten_id` int(11)
,`puskesmas_id` int(10) unsigned
,`nama_puskesmas` varchar(191)
,`ukk` bigint(21)
,`tahun` int(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kotkab_bina_jemaah_haji`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kotkab_bina_jemaah_haji`;
CREATE TABLE IF NOT EXISTS `v_kotkab_bina_jemaah_haji` (
`id_provinsi` int(2)
,`id_kabupaten` int(11)
,`id_kecamatan` int(11)
,`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` tinyint(4)
,`jumlah` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kotkab_bina_kelompok`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kotkab_bina_kelompok`;
CREATE TABLE IF NOT EXISTS `v_kotkab_bina_kelompok` (
`id_provinsi` int(2)
,`id_kabupaten` int(11)
,`id_kecamatan` int(11)
,`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` tinyint(4)
,`jenis_kelompok` varchar(255)
,`jumlah` double
,`total_kelompok` double
,`total_anggota` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kotkab_bina_perusahaan_count`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kotkab_bina_perusahaan_count`;
CREATE TABLE IF NOT EXISTS `v_kotkab_bina_perusahaan_count` (
`kotkab_id` int(11)
,`tahun` year(4)
,`bulan` int(2)
,`jenis_tempat` varchar(255)
,`jumlah` bigint(21)
,`risiko` varchar(255)
,`jumlah_pria` double
,`jumlah_wanita` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kotkab_jabfung`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kotkab_jabfung`;
CREATE TABLE IF NOT EXISTS `v_kotkab_jabfung` (
`kotkab_id` int(11)
,`tahun` varchar(255)
,`bulan` tinyint(4)
,`pengelola_pkk` tinyint(4)
,`petugas_terlatih` tinyint(4)
,`jabfung` varchar(255)
,`jenjang_pertama` double
,`jenjang_muda` double
,`jenjang_madya` double
,`formasi_jabfung` double
,`pengelola_jabfung` tinyint(4)
,`petugas_terlatih_kesehatankerja` tinyint(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kotkab_kesja_count`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kotkab_kesja_count`;
CREATE TABLE IF NOT EXISTS `v_kotkab_kesja_count` (
`puskesmas_id` int(11)
,`kotkab_id` int(11)
,`provinsi_id` int(11)
,`kode_provinsi` int(11)
,`kode_kabupaten` int(11)
,`tahun` int(11)
,`level` varchar(255)
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kotkab_kesja_pak_kak`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kotkab_kesja_pak_kak`;
CREATE TABLE IF NOT EXISTS `v_kotkab_kesja_pak_kak` (
`kode_kabupaten` int(11)
,`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` varchar(2)
,`icdx_id` int(11)
,`tipe` enum('pak','kak')
,`jumlah` double
,`jumlah_terduga` double
,`jumlah_rujuk` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_kotkab_kesjor_count`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_kotkab_kesjor_count`;
CREATE TABLE IF NOT EXISTS `v_kotkab_kesjor_count` (
`puskesmas_id` int(11)
,`kotkab_id` int(11)
,`provinsi_id` int(11)
,`kode_provinsi` int(11)
,`kode_kabupaten` int(11)
,`tahun` int(11)
,`level` varchar(255)
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_level_pkm`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_level_pkm`;
CREATE TABLE IF NOT EXISTS `v_level_pkm` (
`id` bigint(20) unsigned
,`puskesmas_id` int(11)
,`kabupaten_id` int(11)
,`provinsi_id` int(11)
,`user_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_kesja_count`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_kesja_count`;
CREATE TABLE IF NOT EXISTS `v_pkm_kesja_count` (
`puskesmas_id` int(11)
,`kabupaten_id` int(11)
,`provinsi_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`total_variabel` int(11)
,`level` varchar(255)
,`verifikasi` enum('1','0')
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_kesja_eksternal`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_kesja_eksternal`;
CREATE TABLE IF NOT EXISTS `v_pkm_kesja_eksternal` (
`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` varchar(2)
,`icdx_id` int(11)
,`tipe` enum('pak','kak')
,`jumlah_jenis` bigint(21)
,`jumlah` double
,`jumlah_terduga` double
,`jumlah_rujuk` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_kesja_jabfung`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_kesja_jabfung`;
CREATE TABLE IF NOT EXISTS `v_pkm_kesja_jabfung` (
`id` int(11) unsigned
,`id_kabupaten` int(11)
,`id_provinsi` int(2)
,`id_kecamatan` int(11)
,`puskesmas_id` int(11)
,`user_id` int(11)
,`tahun` varchar(4)
,`bulan` tinyint(4)
,`jabfung_int` int(1)
,`jabfung_pkk` varchar(5)
,`jenjang_pertama` double
,`jenjang_muda` double
,`jenjang_madya` double
,`created_at` timestamp
,`updated_at` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_kesja_pak_kak`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_kesja_pak_kak`;
CREATE TABLE IF NOT EXISTS `v_pkm_kesja_pak_kak` (
`id_kabupaten` int(11)
,`kode_kabupaten` varchar(191)
,`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` varchar(2)
,`icdx_id` int(11)
,`tipe` enum('pak','kak')
,`jumlah` double
,`jumlah_terduga` double
,`jumlah_rujuk` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_kesjor_count`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_kesjor_count`;
CREATE TABLE IF NOT EXISTS `v_pkm_kesjor_count` (
`puskesmas_id` int(11)
,`kabupaten_id` int(11)
,`provinsi_id` int(11)
,`tahun` int(11)
,`bulan` int(11)
,`total_variabel` int(11)
,`level` varchar(255)
,`verifikasi` enum('1','0')
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_pembinaan_haji`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_pembinaan_haji`;
CREATE TABLE IF NOT EXISTS `v_pkm_pembinaan_haji` (
`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` tinyint(4)
,`jumlah_calon` double
,`jumlah_ukur_calon` double
,`bugar_sangat_kurang` double
,`bugar_kurang` double
,`bugar_cukup` double
,`bugar_baik` double
,`bugar_sangat_baik` double
,`bugar_total` double
,`ukur_1` double
,`ukur_2` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_pembinaan_kelompok`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_pembinaan_kelompok`;
CREATE TABLE IF NOT EXISTS `v_pkm_pembinaan_kelompok` (
`puskesmas_id` int(11)
,`tahun` int(4) unsigned
,`bulan` tinyint(4)
,`jenis_kelompok` varchar(255)
,`jumlah_jenis_kelompok` bigint(21)
,`jumlah_kelompok_bina` double
,`total_kelompok` double
,`total_anggota` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_pembinaan_pegawai`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_pembinaan_pegawai`;
CREATE TABLE IF NOT EXISTS `v_pkm_pembinaan_pegawai` (
`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` tinyint(4)
,`perencanaan` enum('ya','tidak')
,`senam_type` varchar(255)
,`peregangan_type` varchar(255)
,`peregangan_jumlah_peserta` double
,`peregangan_total_pegawai` double
,`senam_jumlah_peserta` double
,`senam_total_pegawai` double
,`bina_ukur_1` double
,`bina_ukur_2` double
,`bina_ukur_3` double
,`bina_ukur_4` double
,`bina_total_pegawai` double
,`bugar_kurang_sekali_1` double
,`bugar_kurang_1` double
,`bugar_cukup_1` double
,`bugar_baik_1` double
,`bugar_sangat_baik_1` double
,`bugar_total_1` double
,`bugar_kurang_sekali_2` double
,`bugar_kurang_2` double
,`bugar_cukup_2` double
,`bugar_baik_2` double
,`bugar_sangat_baik_2` double
,`bugar_total_2` double
,`bugar_kurang_sekali_3` double
,`bugar_kurang_3` double
,`bugar_cukup_3` double
,`bugar_baik_3` double
,`bugar_sangat_baik_3` double
,`bugar_total_3` double
,`bugar_kurang_sekali_4` double
,`bugar_kurang_4` double
,`bugar_cukup_4` double
,`bugar_baik_4` double
,`bugar_sangat_baik_4` double
,`bugar_total_4` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pkm_pembinaan_sekolah`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pkm_pembinaan_sekolah`;
CREATE TABLE IF NOT EXISTS `v_pkm_pembinaan_sekolah` (
`puskesmas_id` int(11)
,`tahun` varchar(4)
,`bulan` tinyint(4)
,`sekolah_jumlah` double
,`smp_jumlah` double
,`sma_jumlah` double
,`sd_total_siswa` double
,`smp_total_siswa` double
,`sma_total_siswa` double
,`sd_bugar_sangat_kurang` double
,`sd_bugar_kurang` double
,`sd_bugar_cukup` double
,`sd_bugar_baik` double
,`sd_bugar_sangat_baik` double
,`sd_bugar_total` double
,`smp_bugar_sangat_kurang` double
,`smp_bugar_kurang` double
,`smp_bugar_cukup` double
,`smp_bugar_baik` double
,`smp_bugar_sangat_baik` double
,`smp_bugar_total` double
,`sma_bugar_sangat_kurang` double
,`sma_bugar_kurang` double
,`sma_bugar_cukup` double
,`sma_bugar_baik` double
,`sma_bugar_sangat_baik` double
,`sma_bugar_total` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_prov_gp2sp`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_prov_gp2sp`;
CREATE TABLE IF NOT EXISTS `v_prov_gp2sp` (
`provinsi_id` int(11)
,`kotkab_id` int(11)
,`nama` varchar(50)
,`jumlah` bigint(21)
,`tahun` int(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_prov_jabfung`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_prov_jabfung`;
CREATE TABLE IF NOT EXISTS `v_prov_jabfung` (
`provinsi_id` int(11)
,`kotkab_id` int(11)
,`nama` varchar(50)
,`jumlah` bigint(21)
,`tahun` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_prov_level_kesja`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_prov_level_kesja`;
CREATE TABLE IF NOT EXISTS `v_prov_level_kesja` (
`provinsi_id` int(11)
,`kotkab_id` int(11)
,`nama` varchar(50)
,`level` varchar(255)
,`tahun` bigint(11)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_prov_level_kesjor`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_prov_level_kesjor`;
CREATE TABLE IF NOT EXISTS `v_prov_level_kesjor` (
`provinsi_id` int(11)
,`kotkab_id` int(11)
,`nama` varchar(50)
,`level` varchar(255)
,`tahun` bigint(11)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_prov_perusahaan`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_prov_perusahaan`;
CREATE TABLE IF NOT EXISTS `v_prov_perusahaan` (
`provinsi_id` int(11)
,`kotkab_id` int(11)
,`nama` varchar(50)
,`jumlah` bigint(21)
,`tahun` int(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_prov_pos_ukk`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_prov_pos_ukk`;
CREATE TABLE IF NOT EXISTS `v_prov_pos_ukk` (
`provinsi_id` int(11)
,`kotkab_id` int(11)
,`nama` varchar(50)
,`jumlah` bigint(21)
,`tahun` int(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_prov_puskesmas`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_prov_puskesmas`;
CREATE TABLE IF NOT EXISTS `v_prov_puskesmas` (
`provinsi_id` int(11)
,`kotkab_id` int(11)
,`nama` varchar(50)
,`jumlah_pkm` bigint(21)
,`tahun` bigint(11)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pusat_total_perusahaan`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pusat_total_perusahaan`;
CREATE TABLE IF NOT EXISTS `v_pusat_total_perusahaan` (
`Id` int(11)
,`Provinsi` varchar(50)
,`Nama Perusahaan` varchar(255)
,`Tahun` bigint(20)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pusat_ukk`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_pusat_ukk`;
CREATE TABLE IF NOT EXISTS `v_pusat_ukk` (
`Provinsi` varchar(50)
,`Nama Pos UKK` varchar(191)
,`Tahun` int(4)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_ukk`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_ukk`;
CREATE TABLE IF NOT EXISTS `v_ukk` (
`puskesmas_id` int(11)
,`provinsi_id` int(11)
,`kabupaten_id` int(11)
,`kecamatan_id` int(11)
,`sektor_jenis_usaha` varchar(255)
,`tahun_pembentukan` varchar(191)
,`tahun` int(4)
,`aktivitas_ukk` varchar(10)
,`potensi_risiko` varchar(255)
,`jumlah_anggota` double
,`jumlah_kader` double
,`jumlah_dilayani` double
,`jumlah_sasaran` double
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_ukk_group`
-- (Lihat di bawah untuk tampilan aktual)
--
DROP VIEW IF EXISTS `v_ukk_group`;
CREATE TABLE IF NOT EXISTS `v_ukk_group` (
`puskesmas_id` int(11)
,`provinsi_id` int(11)
,`kabupaten_id` int(11)
,`kecamatan_id` int(11)
,`sektor_jenis_usaha` varchar(255)
,`jumlah_jenis` bigint(21)
,`tahun_pembentukan` varchar(191)
,`tahun` int(4)
,`aktivitas_ukk` varchar(10)
,`potensi_risiko` varchar(255)
,`jumlah_anggota` double
,`jumlah_kader` double
,`jumlah_dilayani` double
,`jumlah_sasaran` double
);

-- --------------------------------------------------------

--
-- Struktur dari tabel `wilayahs`
--

DROP TABLE IF EXISTS `wilayahs`;
CREATE TABLE IF NOT EXISTS `wilayahs` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `wilayahs_kode_index` (`kode`) USING BTREE,
  KEY `wilayahs_nama_index` (`nama`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wil_kabupaten`
--

DROP TABLE IF EXISTS `wil_kabupaten`;
CREATE TABLE IF NOT EXISTS `wil_kabupaten` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `provinsi_id` int(11) DEFAULT NULL,
  `kode_provinsi` int(11) DEFAULT NULL,
  `kode_kabupaten` int(11) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id_provinsi` (`provinsi_id`) USING BTREE,
  KEY `kd_provinsi` (`kode_provinsi`) USING BTREE,
  KEY `kd_kotkab` (`kode_kabupaten`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wil_kecamatan`
--

DROP TABLE IF EXISTS `wil_kecamatan`;
CREATE TABLE IF NOT EXISTS `wil_kecamatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_provinsi` int(11) DEFAULT NULL,
  `kode_provinsi` int(2) DEFAULT NULL,
  `kabupaten_id` int(11) DEFAULT NULL,
  `kode_kabupaten` int(11) DEFAULT NULL,
  `kode_kecamatan` int(11) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `populasi_pria` double DEFAULT NULL,
  `populasi_wanita` double DEFAULT NULL,
  `populasi_produktif` double DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wil_kecamatan_bak20210125`
--

DROP TABLE IF EXISTS `wil_kecamatan_bak20210125`;
CREATE TABLE IF NOT EXISTS `wil_kecamatan_bak20210125` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_provinsi` int(11) DEFAULT NULL,
  `kode_provinsi` int(2) DEFAULT NULL,
  `kabupaten_id` int(11) DEFAULT NULL,
  `kode_kabupaten` int(11) DEFAULT NULL,
  `kode_kecamatan` int(11) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `populasi_pria` double DEFAULT NULL,
  `populasi_wanita` double DEFAULT NULL,
  `populasi_produktif` double DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wil_kelurahan`
--

DROP TABLE IF EXISTS `wil_kelurahan`;
CREATE TABLE IF NOT EXISTS `wil_kelurahan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_provinsi` int(11) DEFAULT NULL,
  `kd_provinsi` int(2) DEFAULT NULL,
  `id_kotkab` int(11) DEFAULT NULL,
  `kd_kotkab` int(4) DEFAULT NULL,
  `id_kecamatan` int(11) DEFAULT NULL,
  `kd_kecamatan` int(6) DEFAULT NULL,
  `kd_kelurahan` bigint(11) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wil_provinsi`
--

DROP TABLE IF EXISTS `wil_provinsi`;
CREATE TABLE IF NOT EXISTS `wil_provinsi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_provinsi` int(11) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `z_kk_indikator1`
--

DROP TABLE IF EXISTS `z_kk_indikator1`;
CREATE TABLE IF NOT EXISTS `z_kk_indikator1` (
  `id_kotkab` int(10) NOT NULL AUTO_INCREMENT,
  `indikator1` int(10) NOT NULL,
  PRIMARY KEY (`id_kotkab`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `z_ko_indikator1a`
--

DROP TABLE IF EXISTS `z_ko_indikator1a`;
CREATE TABLE IF NOT EXISTS `z_ko_indikator1a` (
  `id_kotkab` int(4) DEFAULT NULL,
  `indikator1a` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `z_leveling_kk_kotkab`
--

DROP TABLE IF EXISTS `z_leveling_kk_kotkab`;
CREATE TABLE IF NOT EXISTS `z_leveling_kk_kotkab` (
  `id_kotkab` int(4) DEFAULT NULL,
  `id_provinsi` int(4) DEFAULT NULL,
  `Persentase` decimal(27,4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_kotkab_kesja`
--
DROP TABLE IF EXISTS `view_kotkab_kesja`;

DROP VIEW IF EXISTS `view_kotkab_kesja`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_kotkab_kesja`  AS   (select `a`.`id` AS `id`,`a`.`puskesmas_id` AS `puskesmas_id`,`a`.`kotkab_id` AS `kotkab_id`,`a`.`provinsi_id` AS `provinsi_id`,`a`.`user_id` AS `user_id`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,`a`.`minimal_puskesmas_melaksanakan_KK` AS `minimal_puskesmas_melaksanakan_KK`,`a`.`adanya_SE_SK` AS `adanya_SE_SK`,`a`.`implementasi_SE_SK` AS `implementasi_SE_SK`,`a`.`pendataan_kesehatan_formal` AS `pendataan_kesehatan_formal`,`a`.`pembinaan_kesehatan_formal` AS `pembinaan_kesehatan_formal`,`a`.`pendataan_k3` AS `pendataan_k3`,`a`.`pembinaan_k3` AS `pembinaan_k3`,`a`.`tersedia_jabfung` AS `tersedia_jabfung`,`a`.`tersedia_hasil_analisis` AS `tersedia_hasil_analisis`,`a`.`total` AS `total`,`a`.`level` AS `level`,`a`.`verifikasi` AS `verifikasi`,`a`.`created_at` AS `created_at`,`a`.`updated_at` AS `updated_at`,max(ifnull(`a`.`updated_at`,`a`.`created_at`)) AS `tgl_last` from `tb_kotkab_kerjas` `a` group by `a`.`kotkab_id`,`a`.`provinsi_id`,`a`.`tahun`,`a`.`bulan` order by `tgl_last` desc)  ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_kotkab_kesja1_`
--
DROP TABLE IF EXISTS `view_kotkab_kesja1_`;

DROP VIEW IF EXISTS `view_kotkab_kesja1_`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_kotkab_kesja1_`  AS SELECT `a`.`id` AS `id`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`kotkab_id` AS `kotkab_id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`user_id` AS `user_id`, `a`.`tahun` AS `tahun`, max(`a`.`bulan`) AS `bulan`, `a`.`minimal_puskesmas_melaksanakan_KK` AS `minimal_puskesmas_melaksanakan_KK`, `a`.`adanya_SE_SK` AS `adanya_SE_SK`, `a`.`implementasi_SE_SK` AS `implementasi_SE_SK`, `a`.`pendataan_kesehatan_formal` AS `pendataan_kesehatan_formal`, `a`.`pembinaan_kesehatan_formal` AS `pembinaan_kesehatan_formal`, `a`.`pendataan_k3` AS `pendataan_k3`, `a`.`pembinaan_k3` AS `pembinaan_k3`, `a`.`tersedia_jabfung` AS `tersedia_jabfung`, `a`.`tersedia_hasil_analisis` AS `tersedia_hasil_analisis`, `a`.`total` AS `total`, `a`.`level` AS `level`, `a`.`verifikasi` AS `verifikasi`, `a`.`created_at` AS `created_at`, `a`.`updated_at` AS `updated_at` FROM `tb_kotkab_kerjas` AS `a` WHERE (`a`.`bulan` is not null) GROUP BY `a`.`kotkab_id`, `a`.`tahun` ORDER BY `a`.`updated_at` DESC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_kotkab_kesja2`
--
DROP TABLE IF EXISTS `view_kotkab_kesja2`;

DROP VIEW IF EXISTS `view_kotkab_kesja2`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_kotkab_kesja2`  AS   (select `a`.`id` AS `id`,`a`.`provinsi_id` AS `provinsi_id`,`a`.`kotkab_id` AS `kotkab_id`,`a`.`puskesmas_id` AS `puskesmas_id`,`a`.`user_id` AS `user_id`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,`a`.`total` AS `total`,`a`.`level` AS `level`,`a`.`verifikasi` AS `verifikasi`,`a`.`minimal_puskesmas_melaksanakan_KK` AS `minimal_puskesmas_melaksanakan_KK`,`a`.`adanya_SE_SK` AS `adanya_SE_SK`,`a`.`implementasi_SE_SK` AS `implementasi_SE_SK`,`a`.`pendataan_kesehatan_formal` AS `pendataan_kesehatan_formal`,`a`.`pembinaan_kesehatan_formal` AS `pembinaan_kesehatan_formal`,`a`.`pendataan_k3` AS `pendataan_k3`,`a`.`pembinaan_k3` AS `pembinaan_k3`,`a`.`tersedia_jabfung` AS `tersedia_jabfung`,`a`.`tersedia_hasil_analisis` AS `tersedia_hasil_analisis`,`a`.`created_at` AS `created_at`,`a`.`updated_at` AS `updated_at`,`b`.`tgl_last` AS `tgl_last` from (`tb_kotkab_kerjas` `a` join `view_kotkab_kesja` `b` on(((`a`.`kotkab_id` = `b`.`kotkab_id`) and (`a`.`provinsi_id` = `b`.`provinsi_id`) and (`a`.`tahun` = `b`.`tahun`) and ((`a`.`updated_at` = `b`.`tgl_last`) or (`a`.`created_at` = `b`.`tgl_last`))))) order by `a`.`tahun` desc,`a`.`bulan`,`a`.`provinsi_id`,`a`.`kotkab_id`,`a`.`puskesmas_id`)  ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_kotkab_kesjor`
--
DROP TABLE IF EXISTS `view_kotkab_kesjor`;

DROP VIEW IF EXISTS `view_kotkab_kesjor`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_kotkab_kesjor`  AS   (select `a`.`id` AS `id`,`a`.`puskesmas_id` AS `puskesmas_id`,`a`.`kotkab_id` AS `kotkab_id`,`a`.`provinsi_id` AS `provinsi_id`,`a`.`user_id` AS `user_id`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,`a`.`puskesmas_melaksanakan_KO` AS `puskesmas_melaksanakan_KO`,`a`.`adanya_SE_SK` AS `adanya_SE_SK`,`a`.`pembinaan_kebugaran_jasmani` AS `pembinaan_kebugaran_jasmani`,`a`.`total` AS `total`,`a`.`level` AS `level`,`a`.`verifikasi` AS `verifikasi`,`a`.`created_at` AS `created_at`,`a`.`updated_at` AS `updated_at`,max(ifnull(`a`.`updated_at`,`a`.`created_at`)) AS `tgl_last` from `tb_kotkab_olahragas` `a` group by `a`.`puskesmas_id`,`a`.`kotkab_id`,`a`.`provinsi_id`,`a`.`tahun`,`a`.`bulan` order by `tgl_last` desc)  ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_kotkab_kesjor1_`
--
DROP TABLE IF EXISTS `view_kotkab_kesjor1_`;

DROP VIEW IF EXISTS `view_kotkab_kesjor1_`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_kotkab_kesjor1_`  AS SELECT `a`.`id` AS `id`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`kotkab_id` AS `kotkab_id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`user_id` AS `user_id`, `a`.`tahun` AS `tahun`, max(`a`.`bulan`) AS `bulan`, `a`.`puskesmas_melaksanakan_KO` AS `puskesmas_melaksanakan_KO`, `a`.`adanya_SE_SK` AS `adanya_SE_SK`, `a`.`pembinaan_kebugaran_jasmani` AS `pembinaan_kebugaran_jasmani`, `a`.`total` AS `total`, `a`.`level` AS `level`, `a`.`verifikasi` AS `verifikasi`, `a`.`created_at` AS `created_at`, `a`.`updated_at` AS `updated_at` FROM `tb_kotkab_olahragas` AS `a` WHERE (`a`.`bulan` is not null) GROUP BY `a`.`kotkab_id`, `a`.`tahun` ORDER BY `a`.`updated_at` DESC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_kotkab_kesjor2`
--
DROP TABLE IF EXISTS `view_kotkab_kesjor2`;

DROP VIEW IF EXISTS `view_kotkab_kesjor2`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_kotkab_kesjor2`  AS SELECT `a`.`id` AS `id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`kotkab_id` AS `kotkab_id`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`user_id` AS `user_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`total` AS `total`, `a`.`level` AS `level`, `a`.`verifikasi` AS `verifikasi`, `a`.`puskesmas_melaksanakan_KO` AS `puskesmas_melaksanakan_KO`, `a`.`adanya_SE_SK` AS `adanya_SE_SK`, `a`.`pembinaan_kebugaran_jasmani` AS `pembinaan_kebugaran_jasmani`, `a`.`created_at` AS `created_at`, `a`.`updated_at` AS `updated_at`, `b`.`tgl_last` AS `tgl_last` FROM (`tb_kotkab_olahragas` `a` join `view_kotkab_kesjor` `b` on(((`a`.`puskesmas_id` = `b`.`puskesmas_id`) and (`a`.`kotkab_id` = `b`.`kotkab_id`) and (`a`.`provinsi_id` = `b`.`provinsi_id`) and (`a`.`tahun` = `b`.`tahun`) and ((`a`.`updated_at` = `b`.`tgl_last`) or (`a`.`created_at` = `b`.`tgl_last`))))) ORDER BY `a`.`tahun` DESC, `a`.`bulan` ASC, `a`.`provinsi_id` ASC, `a`.`kotkab_id` ASC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_pkm_kesja`
--
DROP TABLE IF EXISTS `view_pkm_kesja`;

DROP VIEW IF EXISTS `view_pkm_kesja`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_pkm_kesja`  AS   (select `a`.`id` AS `id`,`a`.`puskesmas_id` AS `puskesmas_id`,`a`.`kabupaten_id` AS `kabupaten_id`,`a`.`provinsi_id` AS `provinsi_id`,`a`.`user_id` AS `user_id`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,if((isnull(`a`.`perencanaan`) or (`a`.`perencanaan` = '')),0,`a`.`perencanaan`) AS `perencanaan`,if((isnull(`a`.`Pengelola_program_kesehatan_kerja`) or (`a`.`Pengelola_program_kesehatan_kerja` = '')),0,`a`.`Pengelola_program_kesehatan_kerja`) AS `Pengelola_program_kesehatan_kerja`,if((isnull(`a`.`jabfung`) or (`a`.`jabfung` = '')),0,`a`.`jabfung`) AS `jabfung`,if((isnull(`a`.`SOP`) or (`a`.`SOP` = '')),0,`a`.`SOP`) AS `SOP`,if((isnull(`a`.`peta_identifikasi`) or (`a`.`peta_identifikasi` = '')),0,`a`.`peta_identifikasi`) AS `peta_identifikasi`,if((isnull(`a`.`jalur_tanda_evakuasi`) or (`a`.`jalur_tanda_evakuasi` = '')),0,`a`.`jalur_tanda_evakuasi`) AS `jalur_tanda_evakuasi`,if((isnull(`a`.`ketersediaan_apar`) or (`a`.`ketersediaan_apar` = '')),0,`a`.`ketersediaan_apar`) AS `ketersediaan_apar`,if((isnull(`a`.`simulasi_apar`) or (`a`.`simulasi_apar` = '')),0,`a`.`simulasi_apar`) AS `simulasi_apar`,if((isnull(`a`.`pelayanan_penyakit_kerja`) or (`a`.`pelayanan_penyakit_kerja` = '')),0,`a`.`pelayanan_penyakit_kerja`) AS `pelayanan_penyakit_kerja`,if((isnull(`a`.`pelayanan_penyakit_kerja_petugas`) or (`a`.`pelayanan_penyakit_kerja_petugas` = '')),0,`a`.`pelayanan_penyakit_kerja_petugas`) AS `pelayanan_penyakit_kerja_petugas`,if((isnull(`a`.`deteksi_dini_penyakit`) or (`a`.`deteksi_dini_penyakit` = '')),0,`a`.`deteksi_dini_penyakit`) AS `deteksi_dini_penyakit`,if((isnull(`a`.`pembentukan_ukk`) or (`a`.`pembentukan_ukk` = '')),0,`a`.`pembentukan_ukk`) AS `pembentukan_ukk`,if((isnull(`a`.`pembinaan_ukk`) or (`a`.`pembinaan_ukk` = '')),0,`a`.`pembinaan_ukk`) AS `pembinaan_ukk`,if((isnull(`a`.`pendataan_perusahaan`) or (`a`.`pendataan_perusahaan` = '')),0,`a`.`pendataan_perusahaan`) AS `pendataan_perusahaan`,if((isnull(`a`.`pembinaan_perusahaan`) or (`a`.`pembinaan_perusahaan` = '')),0,`a`.`pembinaan_perusahaan`) AS `pembinaan_perusahaan`,if((isnull(`a`.`peta_wilayah_kerja`) or (`a`.`peta_wilayah_kerja` = '')),0,`a`.`peta_wilayah_kerja`) AS `peta_wilayah_kerja`,if((isnull(`a`.`peta_distribusi`) or (`a`.`peta_distribusi` = '')),0,`a`.`peta_distribusi`) AS `peta_distribusi`,`a`.`total` AS `total`,`a`.`level` AS `level`,`a`.`verifikasi` AS `verifikasi`,`a`.`created_at` AS `created_at`,`a`.`updated_at` AS `updated_at`,max(ifnull(`a`.`updated_at`,`a`.`created_at`)) AS `tgl_last` from `tb_pkm_kerjas` `a` group by `a`.`puskesmas_id`,`a`.`kabupaten_id`,`a`.`provinsi_id`,`a`.`tahun`,`a`.`bulan` order by `tgl_last` desc)  ;

-- --------------------------------------------------------

--
-- Struktur untuk view `view_pkm_kesjor`
--
DROP TABLE IF EXISTS `view_pkm_kesjor`;

DROP VIEW IF EXISTS `view_pkm_kesjor`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_pkm_kesjor`  AS   (select `a`.`id` AS `id`,`a`.`puskesmas_id` AS `puskesmas_id`,`a`.`kabupaten_id` AS `kabupaten_id`,`a`.`provinsi_id` AS `provinsi_id`,`a`.`user_id` AS `user_id`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,`a`.`perencanaan` AS `perencanaan`,`a`.`peregangan` AS `peregangan`,`a`.`senam_bersama` AS `senam_bersama`,`a`.`pembinaan_kebjas_pegawai` AS `pembinaan_kebjas_pegawai`,`a`.`analisis_kebugaran` AS `analisis_kebugaran`,`a`.`latihan_fisik_bumil` AS `latihan_fisik_bumil`,`a`.`latihan_fisik_lansia` AS `latihan_fisik_lansia`,`a`.`pembinaan_kebjas_sekolah` AS `pembinaan_kebjas_sekolah`,`a`.`pembinaan_kebjas_haji` AS `pembinaan_kebjas_haji`,`a`.`pembinaan_kelompok_masyarakat` AS `pembinaan_kelompok_masyarakat`,`a`.`pembinaan_kebjas_asn` AS `pembinaan_kebjas_asn`,`a`.`total` AS `total`,`a`.`level` AS `level`,`a`.`verifikasi` AS `verifikasi`,`a`.`created_at` AS `created_at`,`a`.`updated_at` AS `updated_at`,max(ifnull(`a`.`updated_at`,`a`.`created_at`)) AS `tgl_last` from `tb_pkm_olahragas` `a` group by `a`.`puskesmas_id`,`a`.`kabupaten_id`,`a`.`provinsi_id`,`a`.`tahun`,`a`.`bulan` order by `tgl_last` desc)  ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_bina_perusahaan`
--
DROP TABLE IF EXISTS `v_bina_perusahaan`;

DROP VIEW IF EXISTS `v_bina_perusahaan`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_bina_perusahaan`  AS SELECT `a`.`kotkab_id` AS `kotkab_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`jenis_tempat` AS `jenis_tempat`, `a`.`risiko` AS `risiko`, count(`a`.`kotkab_id`) AS `jumlah`, sum(`a`.`jumlah_pria`) AS `jumlah_pria`, sum(`a`.`jumlah_wanita`) AS `jumlah_wanita` FROM `kotkab_bina_tempat_kerjas` AS `a` GROUP BY `a`.`kotkab_id` ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `a`.`kotkab_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_instansi`
--
DROP TABLE IF EXISTS `v_instansi`;

DROP VIEW IF EXISTS `v_instansi`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_instansi`  AS   (select `b`.`id_provinsi` AS `id_provinsi`,`b`.`id_kabupaten` AS `id_kabupaten`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,`a`.`jenis_instansi` AS `Jenis`,count(`a`.`jenis_instansi`) AS `jumlah` from (`pkm_pembinaan_asn` `a` join `m_puskesmas` `b` on((`b`.`id` = `a`.`puskesmas_id`))) group by `a`.`jenis_instansi`,`b`.`id_provinsi`,`b`.`id_kabupaten`,`a`.`tahun`,`a`.`bulan`) union all (select `b`.`provinsi_id` AS `provinsi_id`,`a`.`kotkab_id` AS `id_kabupaten`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,`a`.`nama_instansi` AS `Jenis`,count(`a`.`nama_instansi`) AS `jumlah` from (`kotkab_olahraga_pembinaans` `a` join `wil_kabupaten` `b` on((`b`.`id` = `a`.`kotkab_id`))) group by `a`.`nama_instansi`,`b`.`provinsi_id`,`a`.`kotkab_id`,`a`.`tahun`,`a`.`bulan`) union all (select `a`.`provinsi_id` AS `provinsi_id`,`b`.`id` AS `id_kabupaten`,year(`a`.`tanggal`) AS `tahun`,month(`a`.`tanggal`) AS `bulan`,`a`.`nama_instansi` AS `Jenis`,count(`a`.`nama_instansi`) AS `jumlah` from (`prov_olahraga_pembinaans` `a` join `wil_kabupaten` `b` on((`a`.`provinsi_id` = `b`.`provinsi_id`))) group by `a`.`nama_instansi`,`b`.`provinsi_id`,`b`.`id`,year(`a`.`tanggal`),month(`a`.`tanggal`)) order by `tahun` desc,`bulan` desc,`id_provinsi`,`id_kabupaten`  ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kabkot_haji`
--
DROP TABLE IF EXISTS `v_kabkot_haji`;

DROP VIEW IF EXISTS `v_kabkot_haji`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kabkot_haji`  AS SELECT `puskesmas`.`id_kabupaten` AS `kabupaten_id`, `puskesmas`.`id` AS `puskesmas_id`, `puskesmas`.`nama_fasyankes` AS `nama`, ifnull(sum(`haji`.`jumlah_ukur_calon_haji`),0) AS `jumlah_haji`, `haji`.`tahun` AS `tahun` FROM (`m_puskesmas` `puskesmas` left join `pkm_pembinaan_hajis` `haji` on((`puskesmas`.`id` = `haji`.`puskesmas_id`))) WHERE (isnull(`puskesmas`.`deleted_at`) AND isnull(`haji`.`deleted_at`) AND (`haji`.`created_at` is not null)) GROUP BY `puskesmas`.`id`, `haji`.`tahun` ORDER BY `puskesmas`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kabkot_kelompok`
--
DROP TABLE IF EXISTS `v_kabkot_kelompok`;

DROP VIEW IF EXISTS `v_kabkot_kelompok`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kabkot_kelompok`  AS SELECT `puskesmas`.`id_kabupaten` AS `kabupaten_id`, `puskesmas`.`id` AS `puskesmas_id`, `puskesmas`.`nama_fasyankes` AS `nama`, ifnull(count(`kelompok`.`id`),0) AS `jumlah_kelompok`, `kelompok`.`tahun` AS `tahun` FROM (`m_puskesmas` `puskesmas` left join `pkm_pembinaan_masyarakats` `kelompok` on((`puskesmas`.`id` = `kelompok`.`puskesmas_id`))) WHERE (isnull(`puskesmas`.`deleted_at`) AND isnull(`kelompok`.`deleted_at`) AND (`kelompok`.`created_at` is not null)) GROUP BY `puskesmas`.`id`, `kelompok`.`tahun` ORDER BY `puskesmas`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kabkot_level_kesja`
--
DROP TABLE IF EXISTS `v_kabkot_level_kesja`;

DROP VIEW IF EXISTS `v_kabkot_level_kesja`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kabkot_level_kesja`  AS SELECT `puskesmas`.`id_kabupaten` AS `kabupaten_id`, `puskesmas`.`id` AS `puskesmas_id`, `puskesmas`.`nama_fasyankes` AS `nama`, ifnull(`kk`.`level`,0) AS `level`, ifnull(`kk`.`tahun`,2021) AS `tahun` FROM (`m_puskesmas` `puskesmas` left join `tb_pkm_kerjas` `kk` on((`puskesmas`.`id` = `kk`.`puskesmas_id`))) WHERE (isnull(`puskesmas`.`deleted_at`) AND isnull(`kk`.`deleted_at`)) ORDER BY `puskesmas`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kabkot_level_kesjor`
--
DROP TABLE IF EXISTS `v_kabkot_level_kesjor`;

DROP VIEW IF EXISTS `v_kabkot_level_kesjor`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kabkot_level_kesjor`  AS SELECT `puskesmas`.`id_kabupaten` AS `kabupaten_id`, `puskesmas`.`id` AS `puskesmas_id`, `puskesmas`.`nama_fasyankes` AS `nama`, ifnull(`ko`.`level`,0) AS `level`, ifnull(`ko`.`tahun`,2021) AS `tahun` FROM (`m_puskesmas` `puskesmas` left join `tb_pkm_olahragas` `ko` on((`puskesmas`.`id` = `ko`.`puskesmas_id`))) WHERE (isnull(`puskesmas`.`deleted_at`) AND isnull(`ko`.`deleted_at`)) ORDER BY `puskesmas`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kabkot_perusahaan`
--
DROP TABLE IF EXISTS `v_kabkot_perusahaan`;

DROP VIEW IF EXISTS `v_kabkot_perusahaan`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kabkot_perusahaan`  AS SELECT `puskesmas`.`id_kabupaten` AS `kabupaten_id`, `puskesmas`.`id` AS `puskesmas_id`, `puskesmas`.`nama_fasyankes` AS `nama`, ifnull(count(`perusahaan`.`id`),0) AS `perusahaan`, year(`perusahaan`.`created_at`) AS `tahun` FROM (`m_puskesmas` `puskesmas` left join `bina_kerjas` `perusahaan` on((`puskesmas`.`id` = `perusahaan`.`puskesmas_id`))) WHERE (isnull(`puskesmas`.`deleted_at`) AND isnull(`perusahaan`.`deleted_at`) AND (`perusahaan`.`created_at` is not null)) GROUP BY `puskesmas`.`id` ORDER BY `puskesmas`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kabkot_pos_ukk`
--
DROP TABLE IF EXISTS `v_kabkot_pos_ukk`;

DROP VIEW IF EXISTS `v_kabkot_pos_ukk`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kabkot_pos_ukk`  AS SELECT `puskesmas`.`id_kabupaten` AS `kabupaten_id`, `puskesmas`.`id` AS `puskesmas_id`, `puskesmas`.`nama_fasyankes` AS `nama_puskesmas`, ifnull(count(`ukk`.`id`),0) AS `ukk`, year(`ukk`.`created_at`) AS `tahun` FROM (`m_puskesmas` `puskesmas` left join `ukks` `ukk` on((`puskesmas`.`id` = `ukk`.`puskesmas_id`))) WHERE (isnull(`puskesmas`.`deleted_at`) AND isnull(`ukk`.`deleted_at`) AND (`ukk`.`created_at` is not null)) GROUP BY `puskesmas`.`id` ORDER BY `puskesmas`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kotkab_bina_jemaah_haji`
--
DROP TABLE IF EXISTS `v_kotkab_bina_jemaah_haji`;

DROP VIEW IF EXISTS `v_kotkab_bina_jemaah_haji`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kotkab_bina_jemaah_haji`  AS SELECT `b`.`id_provinsi` AS `id_provinsi`, `b`.`id_kabupaten` AS `id_kabupaten`, `b`.`id_kecamatan` AS `id_kecamatan`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, sum(`a`.`jumlah_ukur_calon_haji`) AS `jumlah` FROM (`pkm_pembinaan_hajis` `a` join `m_puskesmas` `b` on((`b`.`id` = `a`.`puskesmas_id`))) GROUP BY `b`.`id_kabupaten`, `a`.`tahun`, `a`.`bulan` ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `b`.`id_provinsi` ASC, `b`.`id_kabupaten` ASC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kotkab_bina_kelompok`
--
DROP TABLE IF EXISTS `v_kotkab_bina_kelompok`;

DROP VIEW IF EXISTS `v_kotkab_bina_kelompok`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kotkab_bina_kelompok`  AS SELECT `b`.`id_provinsi` AS `id_provinsi`, `b`.`id_kabupaten` AS `id_kabupaten`, `b`.`id_kecamatan` AS `id_kecamatan`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`jenis` AS `jenis_kelompok`, sum(`a`.`jumlah_kelompok_bina`) AS `jumlah`, sum(`a`.`total_kelompok`) AS `total_kelompok`, sum(`a`.`total_anggota`) AS `total_anggota` FROM (`pkm_pembinaan_masyarakats` `a` join `m_puskesmas` `b` on((`b`.`id` = `a`.`puskesmas_id`))) GROUP BY `b`.`id_kabupaten`, `a`.`tahun`, `a`.`bulan` ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `b`.`id_provinsi` ASC, `b`.`id_kabupaten` ASC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kotkab_bina_perusahaan_count`
--
DROP TABLE IF EXISTS `v_kotkab_bina_perusahaan_count`;

DROP VIEW IF EXISTS `v_kotkab_bina_perusahaan_count`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kotkab_bina_perusahaan_count`  AS SELECT `a`.`kotkab_id` AS `kotkab_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`jenis_tempat` AS `jenis_tempat`, count(`a`.`kotkab_id`) AS `jumlah`, `a`.`risiko` AS `risiko`, sum(`a`.`jumlah_pria`) AS `jumlah_pria`, sum(`a`.`jumlah_wanita`) AS `jumlah_wanita` FROM `kotkab_bina_tempat_kerjas` AS `a` GROUP BY `a`.`kotkab_id` ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `a`.`kotkab_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kotkab_jabfung`
--
DROP TABLE IF EXISTS `v_kotkab_jabfung`;

DROP VIEW IF EXISTS `v_kotkab_jabfung`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kotkab_jabfung`  AS   (select `a`.`kotkab_id` AS `kotkab_id`,`a`.`tahun` AS `tahun`,`a`.`bulan` AS `bulan`,`a`.`pengelola_pkk` AS `pengelola_pkk`,`a`.`petugas_terlatih` AS `petugas_terlatih`,`a`.`jabfung` AS `jabfung`,`a`.`jenjang_pertama` AS `jenjang_pertama`,`a`.`jenjang_muda` AS `jenjang_muda`,`a`.`jenjang_madya` AS `jenjang_madya`,`a`.`formasi_jabfung` AS `formasi_jabfung`,`a`.`pengelola_jabfung` AS `pengelola_jabfung`,`a`.`petugas_terlatih_kesehatankerja` AS `petugas_terlatih_kesehatankerja` from `kotkab_kerja_jabfungs` `a` order by `a`.`tahun` desc,`a`.`bulan` desc,`a`.`kotkab_id`)  ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kotkab_kesja_count`
--
DROP TABLE IF EXISTS `v_kotkab_kesja_count`;

DROP VIEW IF EXISTS `v_kotkab_kesja_count`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kotkab_kesja_count`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`kotkab_id` AS `kotkab_id`, `a`.`provinsi_id` AS `provinsi_id`, `b`.`kode_provinsi` AS `kode_provinsi`, `b`.`kode_kabupaten` AS `kode_kabupaten`, `a`.`tahun` AS `tahun`, `a`.`level` AS `level`, count(`a`.`id`) AS `jumlah` FROM (`tb_kotkab_kerjas` `a` left join `wil_kabupaten` `b` on((`a`.`kotkab_id` = `b`.`id`))) WHERE (`a`.`level` <> 0) GROUP BY `a`.`kotkab_id`, `a`.`tahun` ORDER BY `a`.`tahun` DESC, `a`.`provinsi_id` ASC, `a`.`kotkab_id` ASC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kotkab_kesja_pak_kak`
--
DROP TABLE IF EXISTS `v_kotkab_kesja_pak_kak`;

DROP VIEW IF EXISTS `v_kotkab_kesja_pak_kak`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kotkab_kesja_pak_kak`  AS SELECT `c`.`kode_kabupaten` AS `kode_kabupaten`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`icdx_id` AS `icdx_id`, `a`.`tipe` AS `tipe`, ifnull(`a`.`jumlah`,0) AS `jumlah`, ifnull(`a`.`jumlah_terduga`,0) AS `jumlah_terduga`, ifnull(`a`.`jumlah_rujuk`,0) AS `jumlah_rujuk` FROM ((`pkm_kerja_eksternals` `a` join `m_puskesmas` `b` on((`a`.`puskesmas_id` = `b`.`id`))) join `wil_kabupaten` `c` on((`b`.`id_kabupaten` = `c`.`id`))) ORDER BY `c`.`kode_kabupaten` ASC, `a`.`tahun` DESC, `a`.`bulan` ASC, `a`.`tipe` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_kotkab_kesjor_count`
--
DROP TABLE IF EXISTS `v_kotkab_kesjor_count`;

DROP VIEW IF EXISTS `v_kotkab_kesjor_count`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_kotkab_kesjor_count`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`kotkab_id` AS `kotkab_id`, `a`.`provinsi_id` AS `provinsi_id`, `b`.`kode_provinsi` AS `kode_provinsi`, `b`.`kode_kabupaten` AS `kode_kabupaten`, `a`.`tahun` AS `tahun`, `a`.`level` AS `level`, count(`a`.`id`) AS `jumlah` FROM (`tb_kotkab_olahragas` `a` left join `wil_kabupaten` `b` on((`a`.`kotkab_id` = `b`.`id`))) WHERE (`a`.`level` <> 0) GROUP BY `a`.`kotkab_id`, `a`.`tahun` ORDER BY `a`.`tahun` DESC, `a`.`provinsi_id` ASC, `a`.`kotkab_id` ASC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_level_pkm`
--
DROP TABLE IF EXISTS `v_level_pkm`;

DROP VIEW IF EXISTS `v_level_pkm`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_level_pkm`  AS SELECT `a`.`id` AS `id`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`kabupaten_id` AS `kabupaten_id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`user_id` AS `user_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan` FROM `tb_pkm_kerjas` AS `a` WHERE (`a`.`puskesmas_id` = '1') ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_kesja_count`
--
DROP TABLE IF EXISTS `v_pkm_kesja_count`;

DROP VIEW IF EXISTS `v_pkm_kesja_count`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_kesja_count`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`kabupaten_id` AS `kabupaten_id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`total` AS `total_variabel`, `a`.`level` AS `level`, `a`.`verifikasi` AS `verifikasi`, count(`a`.`kabupaten_id`) AS `jumlah` FROM `tb_pkm_kerjas` AS `a` WHERE (`a`.`level` <> 0) GROUP BY `a`.`kabupaten_id` ORDER BY `a`.`tahun` DESC, `a`.`provinsi_id` ASC, `a`.`kabupaten_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_kesja_eksternal`
--
DROP TABLE IF EXISTS `v_pkm_kesja_eksternal`;

DROP VIEW IF EXISTS `v_pkm_kesja_eksternal`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_kesja_eksternal`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`icdx_id` AS `icdx_id`, `a`.`tipe` AS `tipe`, count(`a`.`icdx_id`) AS `jumlah_jenis`, ifnull(sum(`a`.`jumlah`),0) AS `jumlah`, ifnull(sum(`a`.`jumlah_terduga`),0) AS `jumlah_terduga`, ifnull(sum(`a`.`jumlah_rujuk`),0) AS `jumlah_rujuk` FROM `pkm_kerja_eksternals` AS `a` GROUP BY `a`.`puskesmas_id`, `a`.`tahun`, `a`.`icdx_id`, `a`.`tipe` ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `a`.`tipe` ASC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_kesja_jabfung`
--
DROP TABLE IF EXISTS `v_pkm_kesja_jabfung`;

DROP VIEW IF EXISTS `v_pkm_kesja_jabfung`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_kesja_jabfung`  AS SELECT `a`.`id` AS `id`, `b`.`id_kabupaten` AS `id_kabupaten`, `b`.`id_provinsi` AS `id_provinsi`, `b`.`id_kecamatan` AS `id_kecamatan`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`user_id` AS `user_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, (case `a`.`jabfung_pkk` when 'ya' then 1 else 0 end) AS `jabfung_int`, ifnull(`a`.`jabfung_pkk`,'tidak') AS `jabfung_pkk`, ifnull(`a`.`jenjang_pertama`,0) AS `jenjang_pertama`, ifnull(`a`.`jenjang_muda`,0) AS `jenjang_muda`, ifnull(`a`.`jenjang_madya`,0) AS `jenjang_madya`, `a`.`created_at` AS `created_at`, `a`.`updated_at` AS `updated_at` FROM (`pkm_kerja_internals` `a` join `m_puskesmas` `b` on((`a`.`puskesmas_id` = `b`.`id`))) WHERE isnull(`a`.`deleted_at`) ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_kesja_pak_kak`
--
DROP TABLE IF EXISTS `v_pkm_kesja_pak_kak`;

DROP VIEW IF EXISTS `v_pkm_kesja_pak_kak`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_kesja_pak_kak`  AS SELECT `b`.`id_kabupaten` AS `id_kabupaten`, `b`.`kode_kabupaten` AS `kode_kabupaten`, `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`icdx_id` AS `icdx_id`, `a`.`tipe` AS `tipe`, ifnull(`a`.`jumlah`,0) AS `jumlah`, ifnull(`a`.`jumlah_terduga`,0) AS `jumlah_terduga`, ifnull(`a`.`jumlah_rujuk`,0) AS `jumlah_rujuk` FROM (`pkm_kerja_eksternals` `a` join `m_puskesmas` `b` on((`a`.`puskesmas_id` = `b`.`id`))) ORDER BY `a`.`puskesmas_id` ASC, `a`.`tahun` DESC, `a`.`bulan` ASC, `a`.`tipe` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_kesjor_count`
--
DROP TABLE IF EXISTS `v_pkm_kesjor_count`;

DROP VIEW IF EXISTS `v_pkm_kesjor_count`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_kesjor_count`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`kabupaten_id` AS `kabupaten_id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`total` AS `total_variabel`, `a`.`level` AS `level`, `a`.`verifikasi` AS `verifikasi`, count(`a`.`kabupaten_id`) AS `jumlah` FROM `tb_pkm_olahragas` AS `a` WHERE (`a`.`level` <> 0) GROUP BY `a`.`kabupaten_id` ORDER BY `a`.`tahun` DESC, `a`.`provinsi_id` ASC, `a`.`kabupaten_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_pembinaan_haji`
--
DROP TABLE IF EXISTS `v_pkm_pembinaan_haji`;

DROP VIEW IF EXISTS `v_pkm_pembinaan_haji`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_pembinaan_haji`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, ifnull(`a`.`jumlah_calon_haji`,0) AS `jumlah_calon`, ifnull(`a`.`jumlah_ukur_calon_haji`,0) AS `jumlah_ukur_calon`, ifnull(`a`.`bugar_haji_sangat_kurang`,0) AS `bugar_sangat_kurang`, ifnull(`a`.`bugar_haji_kurang`,0) AS `bugar_kurang`, ifnull(`a`.`bugar_haji_cukup`,0) AS `bugar_cukup`, ifnull(`a`.`bugar_haji_baik`,0) AS `bugar_baik`, ifnull(`a`.`bugar_haji_sangat_baik`,0) AS `bugar_sangat_baik`, ifnull(`a`.`bugar_haji_total`,0) AS `bugar_total`, ifnull(`a`.`ukur_satu_kali`,0) AS `ukur_1`, ifnull(`a`.`ukur_dua_kali`,0) AS `ukur_2` FROM `pkm_pembinaan_hajis` AS `a` ORDER BY `a`.`tahun` DESC, `a`.`bulan` ASC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_pembinaan_kelompok`
--
DROP TABLE IF EXISTS `v_pkm_pembinaan_kelompok`;

DROP VIEW IF EXISTS `v_pkm_pembinaan_kelompok`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_pembinaan_kelompok`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, cast(`a`.`tahun` as unsigned) AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`jenis` AS `jenis_kelompok`, count(`a`.`jenis`) AS `jumlah_jenis_kelompok`, sum(`a`.`jumlah_kelompok_bina`) AS `jumlah_kelompok_bina`, sum(`a`.`total_kelompok`) AS `total_kelompok`, sum(`a`.`total_anggota`) AS `total_anggota` FROM `pkm_pembinaan_masyarakats` AS `a` GROUP BY `a`.`puskesmas_id`, `a`.`tahun`, `a`.`bulan`, `a`.`jenis` ORDER BY cast(`a`.`tahun` as unsigned) DESC, `a`.`bulan` DESC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_pembinaan_pegawai`
--
DROP TABLE IF EXISTS `v_pkm_pembinaan_pegawai`;

DROP VIEW IF EXISTS `v_pkm_pembinaan_pegawai`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_pembinaan_pegawai`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, `a`.`perencanaan` AS `perencanaan`, `a`.`senam_type` AS `senam_type`, `a`.`peregangan_type` AS `peregangan_type`, ifnull(`a`.`peregangan_jumlah_peserta`,0) AS `peregangan_jumlah_peserta`, ifnull(`a`.`peregangan_total_pegawai`,0) AS `peregangan_total_pegawai`, ifnull(`a`.`senam_jumlah_peserta`,0) AS `senam_jumlah_peserta`, ifnull(`a`.`senam_total_pegawai`,0) AS `senam_total_pegawai`, ifnull(`a`.`bina_ukur_satukali`,0) AS `bina_ukur_1`, ifnull(`a`.`bina_ukur_duakali`,0) AS `bina_ukur_2`, ifnull(`a`.`bina_ukur_tigakali`,0) AS `bina_ukur_3`, ifnull(`a`.`bina_ukur_empatkali`,0) AS `bina_ukur_4`, ifnull(`a`.`bina_total_pegawai`,0) AS `bina_total_pegawai`, ifnull(`a`.`bugar_kurang_sekali`,0) AS `bugar_kurang_sekali_1`, ifnull(`a`.`bugar_kurang`,0) AS `bugar_kurang_1`, ifnull(`a`.`bugar_cukup`,0) AS `bugar_cukup_1`, ifnull(`a`.`bugar_baik`,0) AS `bugar_baik_1`, ifnull(`a`.`bugar_sangat_baik`,0) AS `bugar_sangat_baik_1`, ifnull(`a`.`bugar_total`,0) AS `bugar_total_1`, ifnull(`a`.`bugar_kurang_sekali_2x`,0) AS `bugar_kurang_sekali_2`, ifnull(`a`.`bugar_kurang_2x`,0) AS `bugar_kurang_2`, ifnull(`a`.`bugar_cukup_2x`,0) AS `bugar_cukup_2`, ifnull(`a`.`bugar_baik_2x`,0) AS `bugar_baik_2`, ifnull(`a`.`bugar_sangat_baik_2x`,0) AS `bugar_sangat_baik_2`, ifnull(`a`.`bugar_total_2x`,0) AS `bugar_total_2`, ifnull(`a`.`bugar_kurang_sekali_3x`,0) AS `bugar_kurang_sekali_3`, ifnull(`a`.`bugar_kurang_3x`,0) AS `bugar_kurang_3`, ifnull(`a`.`bugar_cukup_3x`,0) AS `bugar_cukup_3`, ifnull(`a`.`bugar_baik_3x`,0) AS `bugar_baik_3`, ifnull(`a`.`bugar_sangat_baik_3x`,0) AS `bugar_sangat_baik_3`, ifnull(`a`.`bugar_total_3x`,0) AS `bugar_total_3`, ifnull(`a`.`bugar_kurang_sekali_4x`,0) AS `bugar_kurang_sekali_4`, ifnull(`a`.`bugar_kurang_4x`,0) AS `bugar_kurang_4`, ifnull(`a`.`bugar_cukup_4x`,0) AS `bugar_cukup_4`, ifnull(`a`.`bugar_baik_4x`,0) AS `bugar_baik_4`, ifnull(`a`.`bugar_sangat_baik_4x`,0) AS `bugar_sangat_baik_4`, ifnull(`a`.`bugar_total_4x`,0) AS `bugar_total_4` FROM `pkm_olahraga_internals` AS `a` ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pkm_pembinaan_sekolah`
--
DROP TABLE IF EXISTS `v_pkm_pembinaan_sekolah`;

DROP VIEW IF EXISTS `v_pkm_pembinaan_sekolah`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pkm_pembinaan_sekolah`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`tahun` AS `tahun`, `a`.`bulan` AS `bulan`, ifnull(`a`.`sekolah_jumlah`,0) AS `sekolah_jumlah`, ifnull(`a`.`smp_jumlah`,0) AS `smp_jumlah`, ifnull(`a`.`sma_jumlah`,0) AS `sma_jumlah`, ifnull(`a`.`sekolah_total_siswa`,0) AS `sd_total_siswa`, ifnull(`a`.`smp_total_siswa`,0) AS `smp_total_siswa`, ifnull(`a`.`sma_total_siswa`,0) AS `sma_total_siswa`, ifnull(`a`.`sekolah_bugar_sangat_kurang`,0) AS `sd_bugar_sangat_kurang`, ifnull(`a`.`sekolah_bugar_kurang`,0) AS `sd_bugar_kurang`, ifnull(`a`.`sekolah_bugar_cukup`,0) AS `sd_bugar_cukup`, ifnull(`a`.`sekolah_bugar_baik`,0) AS `sd_bugar_baik`, ifnull(`a`.`sekolah_bugar_sangat_baik`,0) AS `sd_bugar_sangat_baik`, ifnull(`a`.`sekolah_bugar_total`,0) AS `sd_bugar_total`, ifnull(`a`.`smp_bugar_sangat_kurang`,0) AS `smp_bugar_sangat_kurang`, ifnull(`a`.`smp_bugar_kurang`,0) AS `smp_bugar_kurang`, ifnull(`a`.`smp_bugar_cukup`,0) AS `smp_bugar_cukup`, ifnull(`a`.`smp_bugar_baik`,0) AS `smp_bugar_baik`, ifnull(`a`.`smp_bugar_sangat_baik`,0) AS `smp_bugar_sangat_baik`, ifnull(`a`.`smp_bugar_total`,0) AS `smp_bugar_total`, ifnull(`a`.`sma_bugar_sangat_kurang`,0) AS `sma_bugar_sangat_kurang`, ifnull(`a`.`sma_bugar_kurang`,0) AS `sma_bugar_kurang`, ifnull(`a`.`sma_bugar_cukup`,0) AS `sma_bugar_cukup`, ifnull(`a`.`sma_bugar_baik`,0) AS `sma_bugar_baik`, ifnull(`a`.`sma_bugar_sangat_baik`,0) AS `sma_bugar_sangat_baik`, ifnull(`a`.`sma_bugar_total`,0) AS `sma_bugar_total` FROM `pkm_olahraga_eksternals` AS `a` WHERE (`a`.`puskesmas_id` is not null) ORDER BY `a`.`tahun` DESC, `a`.`bulan` DESC, `a`.`puskesmas_id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_prov_gp2sp`
--
DROP TABLE IF EXISTS `v_prov_gp2sp`;

DROP VIEW IF EXISTS `v_prov_gp2sp`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prov_gp2sp`  AS SELECT `kotkab`.`provinsi_id` AS `provinsi_id`, `kotkab`.`id` AS `kotkab_id`, `kotkab`.`nama` AS `nama`, ifnull(count(`gp2sp`.`id`),0) AS `jumlah`, year(`gp2sp`.`created_at`) AS `tahun` FROM (`wil_kabupaten` `kotkab` left join `g_p2_s_p_s` `gp2sp` on((`kotkab`.`id` = `gp2sp`.`kotkab_id`))) GROUP BY `kotkab`.`id`, year(`gp2sp`.`created_at`) ORDER BY `kotkab`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_prov_jabfung`
--
DROP TABLE IF EXISTS `v_prov_jabfung`;

DROP VIEW IF EXISTS `v_prov_jabfung`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prov_jabfung`  AS SELECT `kotkab`.`provinsi_id` AS `provinsi_id`, `kotkab`.`id` AS `kotkab_id`, `kotkab`.`nama` AS `nama`, ifnull(count(`j`.`kotkab_id`),0) AS `jumlah`, `j`.`tahun` AS `tahun` FROM (`wil_kabupaten` `kotkab` left join `kotkab_kerja_jabfungs` `j` on((`kotkab`.`id` = `j`.`kotkab_id`))) GROUP BY `kotkab`.`id` ORDER BY `kotkab`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_prov_level_kesja`
--
DROP TABLE IF EXISTS `v_prov_level_kesja`;

DROP VIEW IF EXISTS `v_prov_level_kesja`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prov_level_kesja`  AS SELECT `kotkab`.`provinsi_id` AS `provinsi_id`, `kotkab`.`id` AS `kotkab_id`, `kotkab`.`nama` AS `nama`, ifnull(`kk`.`level`,0) AS `level`, ifnull(`kk`.`tahun`,2021) AS `tahun` FROM (`wil_kabupaten` `kotkab` left join `tb_kotkab_kerjas` `kk` on((`kotkab`.`id` = `kk`.`kotkab_id`))) ORDER BY `kotkab`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_prov_level_kesjor`
--
DROP TABLE IF EXISTS `v_prov_level_kesjor`;

DROP VIEW IF EXISTS `v_prov_level_kesjor`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prov_level_kesjor`  AS SELECT `kotkab`.`provinsi_id` AS `provinsi_id`, `kotkab`.`id` AS `kotkab_id`, `kotkab`.`nama` AS `nama`, ifnull(`ko`.`level`,0) AS `level`, ifnull(`ko`.`tahun`,2021) AS `tahun` FROM (`wil_kabupaten` `kotkab` left join `tb_kotkab_olahragas` `ko` on((`kotkab`.`id` = `ko`.`kotkab_id`))) ORDER BY `kotkab`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_prov_perusahaan`
--
DROP TABLE IF EXISTS `v_prov_perusahaan`;

DROP VIEW IF EXISTS `v_prov_perusahaan`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prov_perusahaan`  AS SELECT `kotkab`.`provinsi_id` AS `provinsi_id`, `kotkab`.`id` AS `kotkab_id`, `kotkab`.`nama` AS `nama`, ifnull(count(`perusahaan`.`kotkab_id`),0) AS `jumlah`, year(`perusahaan`.`created_at`) AS `tahun` FROM (`wil_kabupaten` `kotkab` left join `kotkab_bina_tempat_kerjas` `perusahaan` on((`kotkab`.`id` = `perusahaan`.`kotkab_id`))) GROUP BY `kotkab`.`id`, `perusahaan`.`tahun` ORDER BY `kotkab`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_prov_pos_ukk`
--
DROP TABLE IF EXISTS `v_prov_pos_ukk`;

DROP VIEW IF EXISTS `v_prov_pos_ukk`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prov_pos_ukk`  AS SELECT `kotkab`.`provinsi_id` AS `provinsi_id`, `kotkab`.`id` AS `kotkab_id`, `kotkab`.`nama` AS `nama`, ifnull(count(`ukk`.`kabupaten_id`),0) AS `jumlah`, year(`ukk`.`created_at`) AS `tahun` FROM (`wil_kabupaten` `kotkab` left join `ukks` `ukk` on((`kotkab`.`id` = `ukk`.`kabupaten_id`))) GROUP BY `kotkab`.`id`, year(`ukk`.`created_at`) ORDER BY `kotkab`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_prov_puskesmas`
--
DROP TABLE IF EXISTS `v_prov_puskesmas`;

DROP VIEW IF EXISTS `v_prov_puskesmas`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prov_puskesmas`  AS SELECT `kotkab`.`provinsi_id` AS `provinsi_id`, `kotkab`.`id` AS `kotkab_id`, `kotkab`.`nama` AS `nama`, ifnull(count(`pkm_kk`.`kabupaten_id`),0) AS `jumlah_pkm`, ifnull(`pkm_kk`.`tahun`,2021) AS `tahun` FROM (`wil_kabupaten` `kotkab` left join `tb_pkm_kerjas` `pkm_kk` on((`kotkab`.`id` = `pkm_kk`.`kabupaten_id`))) WHERE (`pkm_kk`.`level` <> 0) GROUP BY `kotkab`.`id`, `pkm_kk`.`tahun` ORDER BY `kotkab`.`id` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pusat_total_perusahaan`
--
DROP TABLE IF EXISTS `v_pusat_total_perusahaan`;

DROP VIEW IF EXISTS `v_pusat_total_perusahaan`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pusat_total_perusahaan`  AS SELECT `provinsi`.`id` AS `Id`, `provinsi`.`nama` AS `Provinsi`, `bk`.`nama` AS `Nama Perusahaan`, year(`bk`.`created_at`) AS `Tahun` FROM (((`bina_kerjas` `bk` join `m_puskesmas` `pkm` on((`bk`.`puskesmas_id` = `pkm`.`id`))) join `wil_kabupaten` `kabkot` on((`pkm`.`id_kabupaten` = `kabkot`.`id`))) join `wil_provinsi` `provinsi` on((`kabkot`.`provinsi_id` = `provinsi`.`id`))) WHERE (isnull(`bk`.`deleted_at`) AND (`bk`.`created_at` is not null) AND (`bk`.`nama` is not null)) ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pusat_ukk`
--
DROP TABLE IF EXISTS `v_pusat_ukk`;

DROP VIEW IF EXISTS `v_pusat_ukk`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pusat_ukk`  AS SELECT `provinsi`.`nama` AS `Provinsi`, `ukk`.`nama_ukk` AS `Nama Pos UKK`, year(`ukk`.`created_at`) AS `Tahun` FROM ((`ukks` `ukk` left join `wil_kabupaten` `kabkot` on((`ukk`.`kabupaten_id` = `kabkot`.`id`))) left join `wil_provinsi` `provinsi` on((`ukk`.`provinsi_id` = `provinsi`.`id`))) WHERE (isnull(`ukk`.`deleted_at`) AND (`ukk`.`created_at` is not null)) ORDER BY `provinsi`.`id` ASC, year(`ukk`.`created_at`) ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_ukk`
--
DROP TABLE IF EXISTS `v_ukk`;

DROP VIEW IF EXISTS `v_ukk`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_ukk`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`kabupaten_id` AS `kabupaten_id`, `a`.`kecamatan_id` AS `kecamatan_id`, `a`.`sektor_jenis_usaha` AS `sektor_jenis_usaha`, if(length((`a`.`tanggal_pembentukan` > 4)),substr(`a`.`tanggal_pembentukan`,1,4),`a`.`tanggal_pembentukan`) AS `tahun_pembentukan`, year(`a`.`created_at`) AS `tahun`, `a`.`aktivitas_ukk` AS `aktivitas_ukk`, `a`.`potensi_risiko` AS `potensi_risiko`, ifnull(`a`.`jumlah_anggota`,0) AS `jumlah_anggota`, ifnull(`a`.`jumlah_kader`,0) AS `jumlah_kader`, ifnull(`a`.`jumlah_dilayani`,0) AS `jumlah_dilayani`, ifnull(`a`.`jumlah_sasaran`,0) AS `jumlah_sasaran` FROM `ukks` AS `a` ORDER BY year(`a`.`created_at`) DESC, `a`.`provinsi_id` ASC, `a`.`kabupaten_id` ASC, `a`.`kecamatan_id` ASC, `a`.`puskesmas_id` ASC, `a`.`sektor_jenis_usaha` ASC, `a`.`potensi_risiko` ASC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_ukk_group`
--
DROP TABLE IF EXISTS `v_ukk_group`;

DROP VIEW IF EXISTS `v_ukk_group`;
CREATE OR REPLACE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_ukk_group`  AS SELECT `a`.`puskesmas_id` AS `puskesmas_id`, `a`.`provinsi_id` AS `provinsi_id`, `a`.`kabupaten_id` AS `kabupaten_id`, `a`.`kecamatan_id` AS `kecamatan_id`, `a`.`sektor_jenis_usaha` AS `sektor_jenis_usaha`, count(`a`.`sektor_jenis_usaha`) AS `jumlah_jenis`, if(length((`a`.`tanggal_pembentukan` > 4)),substr(`a`.`tanggal_pembentukan`,1,4),`a`.`tanggal_pembentukan`) AS `tahun_pembentukan`, year(`a`.`created_at`) AS `tahun`, `a`.`aktivitas_ukk` AS `aktivitas_ukk`, `a`.`potensi_risiko` AS `potensi_risiko`, ifnull(sum(`a`.`jumlah_anggota`),0) AS `jumlah_anggota`, ifnull(sum(`a`.`jumlah_kader`),0) AS `jumlah_kader`, ifnull(sum(`a`.`jumlah_dilayani`),0) AS `jumlah_dilayani`, ifnull(sum(`a`.`jumlah_sasaran`),0) AS `jumlah_sasaran` FROM `ukks` AS `a` GROUP BY `a`.`puskesmas_id`, if(length((`a`.`tanggal_pembentukan` > 4)),substr(`a`.`tanggal_pembentukan`,1,4),`a`.`tanggal_pembentukan`), `a`.`sektor_jenis_usaha` ORDER BY if(length((`a`.`tanggal_pembentukan` > 4)),substr(`a`.`tanggal_pembentukan`,1,4),`a`.`tanggal_pembentukan`) DESC, `a`.`provinsi_id` ASC, `a`.`kabupaten_id` ASC, `a`.`kecamatan_id` ASC, `a`.`puskesmas_id` ASC, `a`.`sektor_jenis_usaha` ASC, `a`.`potensi_risiko` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users` ADD FULLTEXT KEY `fullNameIndex` (`first_name`,`last_name`);

--
-- Indeks untuk tabel `users_bak`
--
ALTER TABLE `users_bak` ADD FULLTEXT KEY `fullNameIndex` (`first_name`,`last_name`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `chatter_discussion`
--
ALTER TABLE `chatter_discussion`
  ADD CONSTRAINT `chatter_discussion_chatter_category_id_foreign` FOREIGN KEY (`chatter_category_id`) REFERENCES `chatter_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chatter_discussion_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `chatter_post`
--
ALTER TABLE `chatter_post`
  ADD CONSTRAINT `chatter_post_chatter_discussion_id_foreign` FOREIGN KEY (`chatter_discussion_id`) REFERENCES `chatter_discussion` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chatter_post_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `chatter_user_discussion`
--
ALTER TABLE `chatter_user_discussion`
  ADD CONSTRAINT `chatter_user_discussion_discussion_id_foreign` FOREIGN KEY (`discussion_id`) REFERENCES `chatter_discussion` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chatter_user_discussion_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
