-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2026 at 12:24 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_kursus`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `user_id`, `no_hp`, `created_at`, `updated_at`) VALUES
(1, 10, '089763535690', '2026-01-04 08:00:56', '2026-01-04 17:10:13'),
(2, 15, '08909809163', '2026-01-04 21:00:20', '2026-01-04 21:00:20');

-- --------------------------------------------------------

--
-- Table structure for table `arsip_surat`
--

CREATE TABLE `arsip_surat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_surat` varchar(255) NOT NULL,
  `kategori_surat` enum('masuk','keluar') NOT NULL,
  `tanggal_surat` date NOT NULL,
  `pengirim` varchar(255) DEFAULT NULL,
  `penerima` varchar(255) DEFAULT NULL,
  `dari` varchar(255) DEFAULT NULL,
  `kepada` varchar(255) DEFAULT NULL,
  `perihal` varchar(255) NOT NULL,
  `deskripsi_surat` text DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `file_surat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `arsip_surat`
--

INSERT INTO `arsip_surat` (`id`, `no_surat`, `kategori_surat`, `tanggal_surat`, `pengirim`, `penerima`, `dari`, `kepada`, `perihal`, `deskripsi_surat`, `tanggal_diterima`, `file_surat`, `created_at`, `updated_at`) VALUES
(1, '1288/BJM/001B', 'masuk', '2026-01-03', 'PT Ngantukoy', 'BTC', NULL, NULL, 'seminar', NULL, '2026-01-05', 'arsip/a08PZPZyeZfDkWdCjEVeTF0UmHjhwUuu8cDmUPzQ.jpg', '2026-01-04 08:19:27', '2026-01-04 08:19:27');

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `kategori_barang` enum('ATK','elektronik','konsumsi','kebersihan','lainnya') NOT NULL,
  `status_kepemilikan` enum('pinjam','sewa','pribadi') NOT NULL,
  `kondisi` enum('rusak','layak') NOT NULL,
  `tanggal_beli` date NOT NULL,
  `spesifikasi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `transaksi_id`, `nama_barang`, `jumlah`, `kategori_barang`, `status_kepemilikan`, `kondisi`, `tanggal_beli`, `spesifikasi`, `foto`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Laptop 1', 1, 'elektronik', 'sewa', 'layak', '2026-01-03', NULL, NULL, NULL, '2026-01-04 07:27:30', '2026-01-04 07:27:30'),
(2, NULL, 'Laptop 2', 1, 'elektronik', 'pribadi', 'layak', '2026-01-01', NULL, '1767544820_695a97f49e7a5.png', NULL, '2026-01-04 08:40:20', '2026-01-04 08:40:20');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_siswa`
--

CREATE TABLE `detail_siswa` (
  `id_siswa` bigint(20) UNSIGNED NOT NULL,
  `pendaftaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nis` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `instruktur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_ortu` varchar(255) DEFAULT NULL,
  `ijasah` varchar(255) DEFAULT NULL,
  `status` enum('aktif','lulus','alumni','berhenti') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nilai` varchar(255) DEFAULT NULL,
  `nilai_sikap` decimal(5,2) DEFAULT NULL,
  `nilai_tugas` decimal(5,2) DEFAULT NULL,
  `nilai_teori` decimal(5,2) DEFAULT NULL,
  `nilai_praktik` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_siswa`
--

INSERT INTO `detail_siswa` (`id_siswa`, `pendaftaran_id`, `nis`, `user_id`, `instruktur_id`, `nama_ortu`, `ijasah`, `status`, `created_at`, `updated_at`, `nilai`, `nilai_sikap`, `nilai_tugas`, `nilai_teori`, `nilai_praktik`) VALUES
(1, 1, '2026038367', 5, 1, 'bapak jarjit', 'MA', 'aktif', '2026-01-04 07:18:53', '2026-01-04 07:26:51', NULL, NULL, NULL, NULL, NULL),
(2, 2, '2026261017', 11, 2, 'jamal saja', 'S3', 'berhenti', '2026-01-04 08:55:05', '2026-01-04 18:04:32', NULL, NULL, NULL, NULL, NULL),
(3, 3, '2026408478', 12, NULL, 'Unknown', NULL, 'aktif', '2026-01-04 18:02:26', '2026-01-04 18:02:26', NULL, NULL, NULL, NULL, NULL),
(4, 4, '2026229557', 13, 5, 'Unknown', NULL, 'berhenti', '2026-01-04 20:52:43', '2026-01-04 20:56:31', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instrukturs`
--

CREATE TABLE `instrukturs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `status` enum('aktif','cuti','berhenti') NOT NULL DEFAULT 'aktif',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instrukturs`
--

INSERT INTO `instrukturs` (`id`, `user_id`, `nama`, `jenis_kelamin`, `email`, `no_hp`, `status`, `foto`, `created_at`, `updated_at`) VALUES
(1, 6, 'cikgu', 'P', 'tadikamesra@gmai.com', '083432321999', 'aktif', NULL, '2026-01-04 07:20:30', '2026-01-04 07:20:30'),
(2, 7, 'arthur', 'L', 'turtur@gmail.com', '08909809230', 'aktif', NULL, '2026-01-04 07:33:34', '2026-01-04 07:33:34'),
(3, 8, 'gopal', 'L', 'probe@gmail.com', '08909809230', 'aktif', NULL, '2026-01-04 07:44:35', '2026-01-04 07:44:35'),
(4, 9, 'yaya', 'P', 'biskut@gmail.com', '08123322111', 'aktif', NULL, '2026-01-04 07:53:22', '2026-01-04 07:53:22'),
(5, 14, 'ali', 'L', 'alii@gmail.com', '082129919288', 'aktif', NULL, '2026-01-04 20:54:53', '2026-01-04 20:54:53');

-- --------------------------------------------------------

--
-- Table structure for table `instruktur_kursus`
--

CREATE TABLE `instruktur_kursus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `instruktur_id` bigint(20) UNSIGNED NOT NULL,
  `kursus_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instruktur_kursus`
--

INSERT INTO `instruktur_kursus` (`id`, `instruktur_id`, `kursus_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 2, 2, NULL, NULL),
(4, 2, 6, NULL, NULL),
(5, 2, 7, NULL, NULL),
(6, 3, 2, NULL, NULL),
(7, 3, 3, NULL, NULL),
(8, 3, 4, NULL, NULL),
(9, 4, 1, NULL, NULL),
(10, 4, 2, NULL, NULL),
(11, 4, 5, NULL, NULL),
(12, 4, 7, NULL, NULL),
(13, 5, 1, NULL, NULL),
(14, 5, 2, NULL, NULL),
(15, 5, 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_fasilitas`
--

CREATE TABLE `jadwal_fasilitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `pendaftaran_id` bigint(20) UNSIGNED DEFAULT NULL,
  `instruktur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal_fasilitas`
--

INSERT INTO `jadwal_fasilitas` (`id`, `barang_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `judul`, `keterangan`, `pendaftaran_id`, `instruktur_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-01-06', '10:00:00', NULL, 'judul', NULL, 1, 1, '2026-01-04 07:28:03', '2026-01-04 07:28:03');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kursus`
--

CREATE TABLE `kursus` (
  `id_kursus` bigint(20) UNSIGNED NOT NULL,
  `nama_kursus` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kursus`
--

INSERT INTO `kursus` (`id_kursus`, `nama_kursus`, `created_at`, `updated_at`) VALUES
(1, 'Pengenalan Komputer', NULL, NULL),
(2, 'Microsoft Office', NULL, NULL),
(3, 'Aplikasi Perkantoran', NULL, NULL),
(4, 'Desain Grafis', NULL, NULL),
(5, 'Video Editing', NULL, NULL),
(6, 'Aplikasi Akuntansi', NULL, NULL),
(7, 'TKJ (Teknik Komputer dan Jaringan)', NULL, NULL),
(8, 'Desain Arsitektur', NULL, NULL),
(9, 'Aplikasi Statistik', NULL, NULL),
(10, 'Pemrograman (Desktop)', NULL, NULL),
(11, 'Pemrograman (Website)', NULL, NULL),
(12, 'Pemrograman (Mobile)', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_29_062236_update_user_roles', 1),
(5, '2025_09_08_141511_create_pendaftaran_table', 1),
(6, '2025_09_08_143536_create_kursus_table', 1),
(7, '2025_09_11_054650_tabel_barang', 1),
(8, '2025_09_12_053127_create_arsip_surat_table', 1),
(9, '2025_09_12_070407_create_transaksi_table', 1),
(10, '2025_09_12_082903_create_instruktur_table', 1),
(11, '2025_09_13_085616_create_sistem_belajar_table', 1),
(12, '2025_09_13_085638_create_paket_kursus_table', 1),
(13, '2025_09_15_081142_create_sertifikats_table', 1),
(14, '2025_09_16_062132_create_detail_siswa_table', 1),
(15, '2025_09_18_082244_create_instruktur_kursus_table', 1),
(16, '2025_09_19_000001_add_instruktur_id_to_detail_siswa_table', 1),
(17, '2025_09_19_000200_add_paket_kursus_id_to_pendaftaran_table', 1),
(18, '2025_09_19_000300_add_detail_siswa_id_to_sertifikats_table', 1),
(19, '2025_09_19_033500_drop_unique_email_from_users_table', 1),
(20, '2025_09_19_035345_make_nama_ortu_nullable_in_detail_siswa_table', 1),
(21, '2025_09_19_035724_make_ijasah_and_instruktur_nullable_in_detail_siswa_table', 1),
(22, '2025_09_19_081305_add_nilai_to_detail_siswa_table', 1),
(23, '2025_09_19_081657_add_nilai_components_to_detail_siswa_table', 1),
(24, '2025_09_20_000000_add_user_id_to_instruktur_table', 1),
(25, '2025_09_20_031707_update_transaksi_categories', 1),
(26, '2025_09_23_092546_create_admins_table', 1),
(27, '2025_09_29_061637_add_remember_token_to_users_table', 1),
(28, '2025_11_13_073330_add_profile_photo_to_users_table', 1),
(29, '2025_11_24_035644_create_sesi_les_table', 1),
(30, '2025_11_24_035713_create_jadwal_fasilitas_table', 1),
(31, '2025_12_24_000001_add_transaksi_id_to_barang_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `paket_kursus`
--

CREATE TABLE `paket_kursus` (
  `id_pkt` bigint(20) UNSIGNED NOT NULL,
  `kursus_id` bigint(20) UNSIGNED NOT NULL,
  `sistem_belajar_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_paket` varchar(255) NOT NULL,
  `level` enum('basic','advance','professional') DEFAULT NULL,
  `jml_pertemuan` smallint(5) UNSIGNED NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paket_kursus`
--

INSERT INTO `paket_kursus` (`id_pkt`, `kursus_id`, `sistem_belajar_id`, `jenis_paket`, `level`, `jml_pertemuan`, `harga`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Pengenalan Komputer Dasar', NULL, 8, 500000, NULL, NULL),
(2, 1, 2, 'Pengenalan Komputer Dasar', NULL, 6, 450000, NULL, NULL),
(3, 1, 3, 'Pengenalan Komputer Dasar', NULL, 12, 750000, NULL, NULL),
(4, 2, 1, 'Microsoft Office', NULL, 15, 800000, NULL, NULL),
(5, 2, 2, 'Microsoft Office', NULL, 15, 800000, NULL, NULL),
(6, 2, 3, 'Microsoft Office', NULL, 15, 800000, NULL, NULL),
(7, 2, 1, 'Microsoft Word', NULL, 8, 500000, NULL, NULL),
(8, 2, 2, 'Microsoft Word', NULL, 8, 500000, NULL, NULL),
(9, 2, 3, 'Microsoft Word', NULL, 8, 500000, NULL, NULL),
(10, 2, 1, 'Microsoft Powerpoint', NULL, 5, 300000, NULL, NULL),
(11, 2, 2, 'Microsoft Powerpoint', NULL, 5, 300000, NULL, NULL),
(12, 2, 3, 'Microsoft Powerpoint', NULL, 5, 300000, NULL, NULL),
(13, 2, 1, 'Microsoft Excel (1)', NULL, 8, 550000, NULL, NULL),
(14, 2, 2, 'Microsoft Excel (1)', NULL, 8, 550000, NULL, NULL),
(15, 2, 3, 'Microsoft Excel (1)', NULL, 8, 550000, NULL, NULL),
(16, 2, 1, 'Microsoft Excel (2)', NULL, 16, 1000000, NULL, NULL),
(17, 2, 2, 'Microsoft Excel (2)', NULL, 16, 1000000, NULL, NULL),
(18, 2, 3, 'Microsoft Excel (2)', NULL, 16, 1000000, NULL, NULL),
(19, 3, 1, 'Aplikasi Perkantoran', NULL, 24, 1500000, NULL, NULL),
(20, 3, 2, 'Aplikasi Perkantoran', NULL, 24, 1500000, NULL, NULL),
(21, 3, 3, 'Aplikasi Perkantoran', NULL, 24, 1500000, NULL, NULL),
(22, 3, 1, 'Aplikasi Perkantoran Profesional', NULL, 35, 2000000, NULL, NULL),
(23, 3, 2, 'Aplikasi Perkantoran Profesional', NULL, 35, 2000000, NULL, NULL),
(24, 3, 3, 'Aplikasi Perkantoran Profesional', NULL, 35, 2000000, NULL, NULL),
(25, 4, 1, 'Canva', NULL, 5, 300000, NULL, NULL),
(26, 4, 2, 'Canva', NULL, 5, 300000, NULL, NULL),
(27, 4, 3, 'Canva', NULL, 5, 300000, NULL, NULL),
(28, 4, 1, 'Corel Draw', NULL, 12, 1000000, NULL, NULL),
(29, 4, 2, 'Corel Draw', NULL, 12, 1000000, NULL, NULL),
(30, 4, 3, 'Corel Draw', NULL, 12, 1000000, NULL, NULL),
(31, 4, 1, 'Adobe Photoshop', NULL, 12, 1000000, NULL, NULL),
(32, 4, 2, 'Adobe Photoshop', NULL, 12, 1000000, NULL, NULL),
(33, 4, 3, 'Adobe Photoshop', NULL, 12, 1000000, NULL, NULL),
(34, 4, 1, 'Adobe Illustrator', NULL, 12, 1000000, NULL, NULL),
(35, 4, 2, 'Adobe Illustrator', NULL, 12, 1000000, NULL, NULL),
(36, 4, 3, 'Adobe Illustrator', NULL, 12, 1000000, NULL, NULL),
(37, 4, 1, 'Upgrade Skill Praktisi', NULL, 10, 2000000, NULL, NULL),
(38, 4, 2, 'Upgrade Skill Praktisi', NULL, 10, 2000000, NULL, NULL),
(39, 4, 3, 'Upgrade Skill Praktisi', NULL, 10, 2000000, NULL, NULL),
(40, 5, 1, 'Adobe Premier Pro', NULL, 15, 2000000, NULL, NULL),
(41, 5, 2, 'Adobe Premier Pro', NULL, 15, 2000000, NULL, NULL),
(42, 5, 3, 'Adobe Premier Pro', NULL, 15, 2000000, NULL, NULL),
(43, 6, 1, 'Accurate', NULL, 15, 1000000, NULL, NULL),
(44, 6, 2, 'Accurate', NULL, 15, 1000000, NULL, NULL),
(45, 6, 3, 'Accurate', NULL, 15, 1000000, NULL, NULL),
(46, 7, 1, 'Teknik Komputer dan Jaringan', NULL, 15, 2000000, NULL, NULL),
(47, 7, 2, 'Teknik Komputer dan Jaringan', NULL, 15, 2000000, NULL, NULL),
(48, 7, 3, 'Teknik Komputer dan Jaringan', NULL, 15, 2000000, NULL, NULL),
(49, 8, 1, 'AutoCAD', NULL, 8, 1760000, NULL, NULL),
(50, 8, 2, 'AutoCAD', NULL, 8, 1760000, NULL, NULL),
(51, 8, 3, 'AutoCAD', NULL, 8, 1760000, NULL, NULL),
(52, 8, 1, 'AutoCAD + RAB', NULL, 15, 2750000, NULL, NULL),
(53, 8, 2, 'AutoCAD + RAB', NULL, 15, 2750000, NULL, NULL),
(54, 8, 3, 'AutoCAD + RAB', NULL, 15, 2750000, NULL, NULL),
(55, 8, 1, 'Sketchup Basic', NULL, 8, 1650000, NULL, NULL),
(56, 8, 2, 'Sketchup Basic', NULL, 8, 1650000, NULL, NULL),
(57, 8, 3, 'Sketchup Basic', NULL, 8, 1650000, NULL, NULL),
(58, 8, 1, 'Sketchup Standard', NULL, 14, 2750000, NULL, NULL),
(59, 8, 2, 'Sketchup Standard', NULL, 14, 2750000, NULL, NULL),
(60, 8, 3, 'Sketchup Standard', NULL, 14, 2750000, NULL, NULL),
(61, 8, 1, 'Lumion', NULL, 20, 3500000, NULL, NULL),
(62, 8, 2, 'Lumion', NULL, 20, 3500000, NULL, NULL),
(63, 8, 3, 'Lumion', NULL, 20, 3500000, NULL, NULL),
(64, 8, 1, 'AutoCAD + Sketchup', NULL, 15, 3000000, NULL, NULL),
(65, 8, 2, 'AutoCAD + Sketchup', NULL, 15, 3000000, NULL, NULL),
(66, 8, 3, 'AutoCAD + Sketchup', NULL, 15, 3000000, NULL, NULL),
(67, 8, 1, 'AutoCAD + Sketchup &3Ds Max', NULL, 30, 5000000, NULL, NULL),
(68, 8, 2, 'AutoCAD + Sketchup & 3Ds Max', NULL, 30, 5000000, NULL, NULL),
(69, 8, 3, 'AutoCAD + Sketchup & 3Ds Max', NULL, 30, 5000000, NULL, NULL),
(70, 8, 1, 'AutoCAD, Sketchup, 3Ds Max, & Lumion', NULL, 50, 7000000, NULL, NULL),
(71, 8, 2, 'AutoCAD, Sketchup, 3Ds Max, & Lumion', NULL, 50, 7000000, NULL, NULL),
(72, 8, 3, 'AutoCAD, Sketchup, 3Ds Max, & Lumion', NULL, 50, 7000000, NULL, NULL),
(73, 9, 1, 'SPSS Beginner', NULL, 4, 250000, NULL, NULL),
(74, 9, 2, 'SPSS Beginner', NULL, 4, 250000, NULL, NULL),
(75, 9, 3, 'SPSS Beginner', NULL, 4, 250000, NULL, NULL),
(76, 9, 1, 'SPSS Basic', NULL, 10, 600000, NULL, NULL),
(77, 9, 2, 'SPSS Basic', NULL, 10, 600000, NULL, NULL),
(78, 9, 3, 'SPSS Basic', NULL, 10, 600000, NULL, NULL),
(79, 9, 1, 'SPSS Standard', NULL, 15, 850000, NULL, NULL),
(80, 9, 2, 'SPSS Standard', NULL, 15, 850000, NULL, NULL),
(81, 9, 3, 'SPSS Standard', NULL, 15, 850000, NULL, NULL),
(82, 9, 1, 'SPSS professional', NULL, 26, 1400000, NULL, NULL),
(83, 9, 2, 'SPSS professional', NULL, 26, 1400000, NULL, NULL),
(84, 9, 3, 'SPSS professional', NULL, 26, 1400000, NULL, NULL),
(85, 10, 1, 'Delphi', 'basic', 8, 1600000, NULL, NULL),
(86, 10, 2, 'Delphi', 'basic', 8, 1600000, NULL, NULL),
(87, 10, 3, 'Delphi', 'basic', 8, 1600000, NULL, NULL),
(88, 10, 1, 'Delphi', 'advance', 10, 2500000, NULL, NULL),
(89, 10, 2, 'Delphi', 'advance', 10, 2500000, NULL, NULL),
(90, 10, 3, 'Delphi', 'advance', 10, 2500000, NULL, NULL),
(91, 10, 1, 'Delphi', 'professional', 10, 2500000, NULL, NULL),
(92, 10, 2, 'Delphi', 'professional', 10, 2500000, NULL, NULL),
(93, 10, 3, 'Delphi', 'professional', 10, 2500000, NULL, NULL),
(94, 10, 1, 'Java', 'basic', 8, 1600000, NULL, NULL),
(95, 10, 2, 'Java', 'basic', 8, 1600000, NULL, NULL),
(96, 10, 3, 'Java', 'basic', 8, 1600000, NULL, NULL),
(97, 10, 1, 'Java', 'advance', 10, 2500000, NULL, NULL),
(98, 10, 2, 'Java', 'advance', 10, 2500000, NULL, NULL),
(99, 10, 3, 'Java', 'advance', 10, 2500000, NULL, NULL),
(100, 10, 1, 'Electron', 'basic', 8, 20000000, NULL, NULL),
(101, 10, 2, 'Electron', 'basic', 8, 20000000, NULL, NULL),
(102, 10, 3, 'Electron', 'basic', 8, 20000000, NULL, NULL),
(103, 10, 1, 'Electron', 'advance', 10, 30000000, NULL, NULL),
(104, 10, 2, 'Electron', 'advance', 10, 30000000, NULL, NULL),
(105, 10, 3, 'Electron', 'advance', 10, 30000000, NULL, NULL),
(106, 11, 1, 'HTML, CSS, JavaScript & PHP', 'basic', 10, 2500000, NULL, NULL),
(107, 11, 2, 'HTML, CSS, JavaScript & PHP', 'basic', 10, 2500000, NULL, NULL),
(108, 11, 3, 'HTML, CSS, JavaScript & PHP', 'basic', 10, 2500000, NULL, NULL),
(109, 11, 1, 'HTML, CSS, JavaScript & PHP', 'advance', 15, 4500000, NULL, NULL),
(110, 11, 2, 'HTML, CSS, JavaScript & PHP', 'advance', 15, 4500000, NULL, NULL),
(111, 11, 3, 'HTML, CSS, JavaScript & PHP', 'advance', 15, 4500000, NULL, NULL),
(112, 11, 1, 'HTML, CSS, JavaScript & PHP', 'professional', 10, 4000000, NULL, NULL),
(113, 11, 2, 'HTML, CSS, JavaScript & PHP', 'professional', 10, 4000000, NULL, NULL),
(114, 11, 3, 'HTML, CSS, JavaScript & PHP', 'professional', 10, 4000000, NULL, NULL),
(115, 12, 1, 'Flutter', 'basic', 10, 3500000, NULL, NULL),
(116, 12, 2, 'Flutter', 'basic', 10, 3500000, NULL, NULL),
(117, 12, 3, 'Flutter', 'basic', 10, 3500000, NULL, NULL),
(118, 12, 1, 'Flutter', 'advance', 12, 4200000, NULL, NULL),
(119, 12, 2, 'Flutter', 'advance', 12, 4200000, NULL, NULL),
(120, 12, 3, 'Flutter', 'advance', 12, 4200000, NULL, NULL),
(121, 12, 1, 'Flutter', 'professional', 12, 5400000, NULL, NULL),
(122, 12, 2, 'Flutter', 'professional', 12, 5400000, NULL, NULL),
(123, 12, 3, 'Flutter', 'professional', 12, 5400000, NULL, NULL),
(124, 12, 1, 'Ionic', 'basic', 10, 3500000, NULL, NULL),
(125, 12, 2, 'Ionic', 'basic', 10, 3500000, NULL, NULL),
(126, 12, 3, 'Ionic', 'basic', 10, 3500000, NULL, NULL),
(127, 12, 1, 'Ionic', 'advance', 12, 4200000, NULL, NULL),
(128, 12, 2, 'Ionic', 'advance', 12, 4200000, NULL, NULL),
(129, 12, 3, 'Ionic', 'advance', 12, 4200000, NULL, NULL),
(130, 12, 1, 'Ionic', 'professional', 12, 5400000, NULL, NULL),
(131, 12, 2, 'Ionic', 'professional', 12, 5400000, NULL, NULL),
(132, 12, 3, 'Ionic', 'professional', 12, 5400000, NULL, NULL),
(133, 12, 1, 'Vue', 'basic', 10, 3000000, NULL, NULL),
(134, 12, 2, 'Vue', 'basic', 10, 3000000, NULL, NULL),
(135, 12, 3, 'Vue', 'basic', 10, 3000000, NULL, NULL),
(136, 12, 1, 'Vue', 'advance', 12, 4000000, NULL, NULL),
(137, 12, 2, 'Vue', 'advance', 12, 4000000, NULL, NULL),
(138, 12, 3, 'Vue', 'advance', 12, 4000000, NULL, NULL),
(139, 12, 1, 'Vue', 'professional', 12, 5000000, NULL, NULL),
(140, 12, 2, 'Vue', 'professional', 12, 5000000, NULL, NULL),
(141, 12, 3, 'Vue', 'professional', 12, 5000000, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kursus_id` bigint(20) UNSIGNED NOT NULL,
  `paket_kursus_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `jumlah_pertemuan` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `hari` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`hari`)),
  `jam` time NOT NULL,
  `fasilitas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`fasilitas`)),
  `metode_pembayaran` varchar(255) NOT NULL,
  `jumlah_cicilan` int(11) DEFAULT NULL,
  `status_pembayaran` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `kursus_id`, `paket_kursus_id`, `nama`, `email`, `no_hp`, `tanggal_lahir`, `alamat`, `jumlah_pertemuan`, `tanggal_mulai`, `hari`, `jam`, `fasilitas`, `metode_pembayaran`, `jumlah_cicilan`, `status_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'jarjit', 'mail@mail.com', '08909809162', '2018-06-04', 'jl jaya jaya', 8, '2026-01-05', '\"[\\\"Senin\\\",\\\"Rabu\\\",\\\"Kamis\\\"]\"', '10:00:00', '\"\\\"PC Kursus\\\"\"', 'cash', NULL, 'lunas', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(2, 1, 3, 'morris', 'lala@gmail.com', '0890909088', '2026-01-01', 'jl jalan', 12, '2026-01-08', '\"[\\\"Senin\\\",\\\"Selasa\\\",\\\"Rabu\\\"]\"', '10:00:00', '\"\\\"PC Kursus\\\"\"', 'cash', 4, 'cicil', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(3, 1, 1, 'jamaludin', 'malmal@gmail.com', '08909090945', '2026-01-02', 'jl sundai', 8, '2026-01-07', '\"[\\\"Senin\\\",\\\"Selasa\\\",\\\"Rabu\\\"]\"', '13:00:00', '\"\\\"Laptop Kursus\\\"\"', 'cash', 4, 'cicil', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(4, 4, 25, 'jamala', 'ulaa@gmail.com', '0812212121133', '2023-01-06', 'jl sungai andai', 5, '2026-01-06', '\"[\\\"Senin\\\",\\\"Selasa\\\",\\\"Kamis\\\"]\"', '10:00:00', '\"\\\"Laptop Kursus\\\"\"', 'transfer', 2, 'cicil', '2026-01-04 20:52:42', '2026-01-04 20:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `sertifikats`
--

CREATE TABLE `sertifikats` (
  `id_sertifikat` bigint(20) UNSIGNED NOT NULL,
  `detail_siswa_id` bigint(20) UNSIGNED DEFAULT NULL,
  `no_sertif` varchar(255) DEFAULT NULL,
  `status` enum('diproses','selesai','dihubungi','sudah diambil') NOT NULL DEFAULT 'diproses',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sertifikats`
--

INSERT INTO `sertifikats` (`id_sertifikat`, `detail_siswa_id`, `no_sertif`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '001-112/skt/bjm-btc/033492', 'diproses', '2026-01-04 07:30:31', '2026-01-04 07:30:31');

-- --------------------------------------------------------

--
-- Table structure for table `sesi_les`
--

CREATE TABLE `sesi_les` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pendaftaran_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sesi_les`
--

INSERT INTO `sesi_les` (`id`, `pendaftaran_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-01-05', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(2, 1, '2026-01-07', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(3, 1, '2026-01-08', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(4, 1, '2026-01-12', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(5, 1, '2026-01-14', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(6, 1, '2026-01-15', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(7, 1, '2026-01-19', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(8, 1, '2026-01-21', '10:00:00', NULL, 'scheduled', '2026-01-04 07:18:53', '2026-01-04 07:18:53'),
(9, 2, '2026-01-12', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(10, 2, '2026-01-13', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(11, 2, '2026-01-14', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(12, 2, '2026-01-19', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(13, 2, '2026-01-20', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(14, 2, '2026-01-21', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(15, 2, '2026-01-26', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(16, 2, '2026-01-27', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(17, 2, '2026-01-28', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(18, 2, '2026-02-02', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(19, 2, '2026-02-03', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(20, 2, '2026-02-04', '10:00:00', NULL, 'scheduled', '2026-01-04 08:55:05', '2026-01-04 08:55:05'),
(21, 3, '2026-01-07', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(22, 3, '2026-01-12', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(23, 3, '2026-01-13', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(24, 3, '2026-01-14', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(25, 3, '2026-01-19', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(26, 3, '2026-01-20', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(27, 3, '2026-01-21', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(28, 3, '2026-01-26', '13:00:00', NULL, 'scheduled', '2026-01-04 18:02:25', '2026-01-04 18:02:25'),
(29, 4, '2026-01-06', '10:00:00', NULL, 'scheduled', '2026-01-04 20:52:42', '2026-01-04 20:52:42'),
(30, 4, '2026-01-08', '10:00:00', NULL, 'scheduled', '2026-01-04 20:52:42', '2026-01-04 20:52:42'),
(31, 4, '2026-01-12', '10:00:00', NULL, 'scheduled', '2026-01-04 20:52:42', '2026-01-04 20:52:42'),
(32, 4, '2026-01-13', '10:00:00', NULL, 'scheduled', '2026-01-04 20:52:42', '2026-01-04 20:52:42'),
(33, 4, '2026-01-15', '10:00:00', NULL, 'scheduled', '2026-01-04 20:52:42', '2026-01-04 20:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('cRf8I8COMoqRo4ukmj2fToVIOuS98izqbD1JwYGG', 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVjRRNkpBVFl5RHB2QjJ2YTRJT1FleVRHempraE16eUZ6TzR6bVZMcCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEwO30=', 1767589277),
('CZA6tkzhzfQWyQE2fuSEisv71GYqje96GpAmuiEb', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSjh0dEE3Z2RnWGpKT0gxemFXQ3lBU0xYeG9yQXE1NHg3U01LVzVleCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdGFzYW4vdGFtYmFoYWRtaW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0O30=', 1767589220);

-- --------------------------------------------------------

--
-- Table structure for table `sistem_belajar`
--

CREATE TABLE `sistem_belajar` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('regular','semiprivate','private') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sistem_belajar`
--

INSERT INTO `sistem_belajar` (`id`, `jenis`, `created_at`, `updated_at`) VALUES
(1, 'regular', NULL, NULL),
(2, 'semiprivate', NULL, NULL),
(3, 'private', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transaksis`
--

CREATE TABLE `transaksis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL,
  `kategori` enum('pendidikan','sewa','operasional','marketing','utility','lainnya') NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `nominal` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksis`
--

INSERT INTO `transaksis` (`id`, `jenis`, `kategori`, `tanggal`, `deskripsi`, `nominal`, `created_at`, `updated_at`) VALUES
(1, 'pengeluaran', 'lainnya', '2026-01-03', 'Laptop 1', 1300000, '2026-01-04 07:27:30', '2026-01-04 07:27:30'),
(2, 'pemasukan', 'pendidikan', '2026-01-04', 'dapat duid selipan buku', 3000000, '2026-01-04 07:54:46', '2026-01-04 07:54:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa','instruktur','atasan') NOT NULL DEFAULT 'siswa',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `profile_photo`, `email_verified_at`, `password`, `role`, `created_at`, `updated_at`, `remember_token`) VALUES
(1, 'Admin', 'admin@admin.com', NULL, '2026-01-04 07:17:28', '$2y$12$H.AFhUV6xnYwbtmLkpIZOuvmtWzXDQ1jHoUiCUruMRhRP3QbRbdHu', 'admin', NULL, NULL, NULL),
(2, 'Siswa', 'siswa@coba.com', NULL, '2026-01-04 07:17:29', '$2y$12$zKnx410/1m1hSP7p0gfFl.rFlKOrj.UwupUYNBfTPZeQGZsHtXk0W', 'siswa', NULL, NULL, NULL),
(3, 'Instruktur', 'instruktur@coba.com', NULL, '2026-01-04 07:17:29', '$2y$12$UztllmtN87t9SiP8M/YuZeCPYlQxISF1clYDfPifVMDroTslsFeOO', 'instruktur', NULL, NULL, NULL),
(4, 'atasan', 'atasan@coba.com', NULL, '2026-01-04 07:17:30', '$2y$12$bypnDzeGvhMOlW9nhquMre6Q3LiXZpC/gCNAyCjLeIVghi0h62r8K', 'atasan', NULL, NULL, NULL),
(5, 'jarjit', 'mail@mail.com', NULL, NULL, '$2y$12$TJ6P9DvsSiFGsfnp2xmQUefaziTU/2DOYToMXK0JJgUULks0uK4EW', 'siswa', '2026-01-04 07:18:53', '2026-01-04 07:18:53', NULL),
(6, 'cikgu', 'tadikamesra@gmai.com', NULL, '2026-01-04 16:11:28', '$2y$12$A/jkbRIzPf1UguC6DywM2uMAQ0j6KIs3KGa5avd3xFdRGXT19v8AG', 'instruktur', '2026-01-04 07:20:30', '2026-01-04 07:20:30', NULL),
(7, 'arthur', 'turtur@gmail.com', NULL, '2026-01-04 16:11:28', '$2y$12$JD.sxz3hbdsDwx9T1p5/DO/2pXg6h5iS.nmuNmUVEt.JZKrpH56Ry', 'instruktur', '2026-01-04 07:33:34', '2026-01-04 07:33:34', NULL),
(8, 'gopal', 'probe@gmail.com', NULL, '2026-01-04 16:11:28', '$2y$12$lxlwHkf9L68sV5sfPlC18uuVpcq5QpoXqJVcH30dFIwGL1tL3jhze', 'instruktur', '2026-01-04 07:44:35', '2026-01-04 07:44:35', NULL),
(9, 'yaya', 'biskut@gmail.com', NULL, '2026-01-04 16:11:28', '$2y$12$j2rrTm42b/MDuHqD9UvhBO0W7LFNK3536diIu8NsAUmOASFBwPxxG', 'instruktur', '2026-01-04 07:53:22', '2026-01-04 07:53:22', NULL),
(10, 'etmin', 'minmin@gmail.com', NULL, '2026-01-04 16:16:24', '$2y$12$ZoMwHx8uaqfxMI9gNf0byOAPorSomm6DNny.faE6BohHi7E87la1S', 'admin', '2026-01-04 08:00:30', '2026-01-04 08:00:30', NULL),
(11, 'morris', 'lala@gmail.com', NULL, NULL, '$2y$12$Aos0NPzf3yOjcunHsiVEvu8xiuuVtX2OyvV.QwR359s1G7ICz5cJa', 'siswa', '2026-01-04 08:55:05', '2026-01-04 08:55:05', NULL),
(12, 'jamaludin', 'malmal@gmail.com', NULL, NULL, '$2y$12$xIsURWLqsratqCsrI7KyfuiKBV9q0cRvwpOf7hBrknZAkreDJA9be', 'siswa', '2026-01-04 18:02:26', '2026-01-04 18:02:26', NULL),
(13, 'jamala', 'ulaa@gmail.com', NULL, NULL, '$2y$12$I/G43BFbiAkbRY9uH6XT.e9d.pkqC8xm6Ilgi0bt6N7xXhrzBH4IG', 'siswa', '2026-01-04 20:52:43', '2026-01-04 20:52:43', NULL),
(14, 'ali', 'alii@gmail.com', NULL, NULL, '$2y$12$W5cjTqLO2SQMKrtkE6k0AeqjwjQ3wYeW25I9GORR2HtKUewH0BSvq', 'instruktur', '2026-01-04 20:54:53', '2026-01-04 20:54:53', NULL),
(15, 'irfan', 'kawa@gmail.com', NULL, NULL, '$2y$12$3D/h/Eo5ngINX3O5s5WG/O3.v/GnJnQxLKNcXDFJ86.k14isSNtMe', 'admin', '2026-01-04 21:00:20', '2026-01-04 21:00:20', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admins_user_id_foreign` (`user_id`);

--
-- Indexes for table `arsip_surat`
--
ALTER TABLE `arsip_surat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `barang_transaksi_id_foreign` (`transaksi_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `detail_siswa`
--
ALTER TABLE `detail_siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `detail_siswa_nis_unique` (`nis`),
  ADD KEY `detail_siswa_user_id_foreign` (`user_id`),
  ADD KEY `detail_siswa_pendaftaran_id_foreign` (`pendaftaran_id`),
  ADD KEY `detail_siswa_instruktur_id_foreign` (`instruktur_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `instrukturs`
--
ALTER TABLE `instrukturs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `instrukturs_user_id_foreign` (`user_id`);

--
-- Indexes for table `instruktur_kursus`
--
ALTER TABLE `instruktur_kursus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `instruktur_kursus_instruktur_id_kursus_id_unique` (`instruktur_id`,`kursus_id`),
  ADD KEY `instruktur_kursus_kursus_id_foreign` (`kursus_id`);

--
-- Indexes for table `jadwal_fasilitas`
--
ALTER TABLE `jadwal_fasilitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwal_fasilitas_pendaftaran_id_foreign` (`pendaftaran_id`),
  ADD KEY `jadwal_fasilitas_instruktur_id_foreign` (`instruktur_id`),
  ADD KEY `jadwal_fasilitas_barang_id_tanggal_index` (`barang_id`,`tanggal`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kursus`
--
ALTER TABLE `kursus`
  ADD PRIMARY KEY (`id_kursus`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket_kursus`
--
ALTER TABLE `paket_kursus`
  ADD PRIMARY KEY (`id_pkt`),
  ADD KEY `paket_kursus_sistem_belajar_id_foreign` (`sistem_belajar_id`),
  ADD KEY `paket_kursus_kursus_id_sistem_belajar_id_index` (`kursus_id`,`sistem_belajar_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pendaftaran_paket_kursus_id_index` (`paket_kursus_id`);

--
-- Indexes for table `sertifikats`
--
ALTER TABLE `sertifikats`
  ADD PRIMARY KEY (`id_sertifikat`),
  ADD KEY `sertifikats_detail_siswa_id_index` (`detail_siswa_id`);

--
-- Indexes for table `sesi_les`
--
ALTER TABLE `sesi_les`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sesi_les_pendaftaran_id_tanggal_unique` (`pendaftaran_id`,`tanggal`),
  ADD KEY `sesi_les_tanggal_index` (`tanggal`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sistem_belajar`
--
ALTER TABLE `sistem_belajar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksis`
--
ALTER TABLE `transaksis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `arsip_surat`
--
ALTER TABLE `arsip_surat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `detail_siswa`
--
ALTER TABLE `detail_siswa`
  MODIFY `id_siswa` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instrukturs`
--
ALTER TABLE `instrukturs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `instruktur_kursus`
--
ALTER TABLE `instruktur_kursus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `jadwal_fasilitas`
--
ALTER TABLE `jadwal_fasilitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kursus`
--
ALTER TABLE `kursus`
  MODIFY `id_kursus` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `paket_kursus`
--
ALTER TABLE `paket_kursus`
  MODIFY `id_pkt` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sertifikats`
--
ALTER TABLE `sertifikats`
  MODIFY `id_sertifikat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sesi_les`
--
ALTER TABLE `sesi_les`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `sistem_belajar`
--
ALTER TABLE `sistem_belajar`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transaksis`
--
ALTER TABLE `transaksis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksis` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `detail_siswa`
--
ALTER TABLE `detail_siswa`
  ADD CONSTRAINT `detail_siswa_instruktur_id_foreign` FOREIGN KEY (`instruktur_id`) REFERENCES `instrukturs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `detail_siswa_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `detail_siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `instrukturs`
--
ALTER TABLE `instrukturs`
  ADD CONSTRAINT `instrukturs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `instruktur_kursus`
--
ALTER TABLE `instruktur_kursus`
  ADD CONSTRAINT `instruktur_kursus_instruktur_id_foreign` FOREIGN KEY (`instruktur_id`) REFERENCES `instrukturs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `instruktur_kursus_kursus_id_foreign` FOREIGN KEY (`kursus_id`) REFERENCES `kursus` (`id_kursus`) ON DELETE CASCADE;

--
-- Constraints for table `jadwal_fasilitas`
--
ALTER TABLE `jadwal_fasilitas`
  ADD CONSTRAINT `jadwal_fasilitas_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_fasilitas_instruktur_id_foreign` FOREIGN KEY (`instruktur_id`) REFERENCES `instrukturs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jadwal_fasilitas_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `paket_kursus`
--
ALTER TABLE `paket_kursus`
  ADD CONSTRAINT `paket_kursus_kursus_id_foreign` FOREIGN KEY (`kursus_id`) REFERENCES `kursus` (`id_kursus`) ON DELETE CASCADE,
  ADD CONSTRAINT `paket_kursus_sistem_belajar_id_foreign` FOREIGN KEY (`sistem_belajar_id`) REFERENCES `sistem_belajar` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_paket_kursus_id_foreign` FOREIGN KEY (`paket_kursus_id`) REFERENCES `paket_kursus` (`id_pkt`) ON DELETE SET NULL;

--
-- Constraints for table `sertifikats`
--
ALTER TABLE `sertifikats`
  ADD CONSTRAINT `sertifikats_detail_siswa_id_foreign` FOREIGN KEY (`detail_siswa_id`) REFERENCES `detail_siswa` (`id_siswa`) ON DELETE SET NULL;

--
-- Constraints for table `sesi_les`
--
ALTER TABLE `sesi_les`
  ADD CONSTRAINT `sesi_les_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
