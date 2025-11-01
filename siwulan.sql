-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Bulan Mei 2025 pada 10.33
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siwulan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `akap`
--

CREATE TABLE `akap` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_shuttle` varchar(255) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `tarif` decimal(8,2) NOT NULL,
  `kelas_bus` varchar(255) NOT NULL,
  `waktu_kedatangan` text NOT NULL,
  `waktu_keberangkatan` text NOT NULL,
  `kontak_po` varchar(255) NOT NULL,
  `nama_po` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `akap`
--

INSERT INTO `akap` (`id`, `bus_shuttle`, `tujuan`, `tarif`, `kelas_bus`, `waktu_kedatangan`, `waktu_keberangkatan`, `kontak_po`, `nama_po`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'Harta Sanjaya', 'Purboyo', 130000.00, '', '16.00', '16.30', '081318383431', 'Irsyad', '', NULL, NULL),
(2, 'Harta Sanjaya', 'Purboyo', 130000.00, '', '18.00', '18.30', '081318383431', 'Irsyad', '', NULL, NULL),
(3, 'Harta Sanjaya', 'Purboyo', 130000.00, '', '20.30', '21.00', '081318383431', 'Irsyad', '', NULL, NULL),
(4, 'Harta Sanjaya', 'Purboyo', 130000.00, '', '01.00', '01.30', '081318383431', 'Irsyad', '', NULL, NULL),
(5, 'Safari Jaya Mandiri', 'Sidoarjo', 250000.00, '', '18.30', '18.50', '081312743252', 'Saeful', '', NULL, NULL),
(6, 'Safari Jaya Mandiri', 'Sidoarjo', 250000.00, '', '22.00', '22.50', '081312743252', 'Saeful', '', NULL, NULL),
(7, 'Safari Jaya Mandiri', 'Sidoarjo', 250000.00, '', '23.15', '23.30', '081312743252', 'Saeful', '', NULL, NULL),
(8, 'Safari Jaya Mandiri', 'Sidoarjo', 250000.00, '', '00.30', '00.45', '081312743252', 'Saeful', '', NULL, NULL),
(9, 'Safari Jaya Mandiri', 'Sidoarjo', 250000.00, '', '01.00', '01.20', '081312743252', 'Saeful', '', NULL, NULL),
(10, 'Santoso', 'Wonosari', 190000.00, '', '20.00', '20.30', '081288430133', 'Ari', '', NULL, NULL),
(11, 'Santoso', 'Wonosari', 190000.00, '', '21.00', '21.30', '081288430133', 'Ari', '', NULL, NULL),
(12, 'BatuMukti', 'Jambi', 800000.00, '', '21.30', '21.40', '081288430133', 'Ari', '', NULL, NULL),
(13, 'Citra Adi Lancar', 'Jogjakarta', 180000.00, '', '18.30', '19.30', '08122389715', 'Paulus', '', NULL, NULL),
(14, 'Citra Adi Lancar', 'Jogjakarta', 180000.00, '', '05.00', '07.30', '08122389715', 'Paulus', '', NULL, NULL),
(15, 'Medali Mas', 'Malang', 270000.00, 'VIP', '08.30', '09.00', '081220725712', 'Ucok', NULL, NULL, '2025-04-21 06:38:58'),
(16, 'Medali Mas', 'Malang', 310000.00, 'Executive', '14.30', '15.00', '081220725712', 'Ucok', '', NULL, NULL),
(17, 'Medali Mas', 'Malang', 310000.00, '', '15.30', '16.00', '081220725712', 'Ucok', '', NULL, NULL),
(18, 'Nusantara', 'Semarang', 110000.00, '', '19.30', '06.30', '08112396611', 'Nani', '', NULL, NULL),
(19, 'Nusantara', 'Kudus', 125000.00, '', '10.15', '11.00', '08112396611', 'Nani', '', NULL, NULL),
(20, 'Nusantara', 'Kudus', 125000.00, '', '15.00', '15.50', '08112396611', 'Nani', '', NULL, NULL),
(21, 'Bhinneka', 'Merak', 160000.00, '', '05.00', '21.00', '081312446555', 'Ade', 'Kedatangan Dan Keberangkatan Per-1Jam', NULL, NULL),
(22, 'Tiara Mas', 'Surabaya', 300000.00, '', '22.15', '22.30', '082318052312', 'Sadikun', '', NULL, NULL),
(23, 'Tiara Mas', 'Denpasar', 350000.00, '', '22.15', '22.30', '082318052312', 'Sadikun', '', NULL, NULL),
(24, 'Tiara Mas', 'Bima', 750000.00, '', '22.15', '22.30', '082318052312', 'Sadikun', '', NULL, NULL),
(25, 'Debe Trans', 'Denpasar', 450000.00, '', '15.30', '16.00', '081574119054', 'Sadam', '', NULL, NULL),
(26, 'Debe Trans', 'Denpasar', 450000.00, '', '16.30', '17.00', '081574119054', 'Sadam', '', NULL, NULL),
(27, 'Madu Kismo', 'Denpasar', 350000.00, '', '16.00', '16.15', '085314669653', 'Hitler', '', NULL, NULL),
(28, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '06.00', '06.15', '087829661128', 'Sodikin', '', NULL, NULL),
(29, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '07.30', '08.00', '087829661128', 'Sodikin', '', NULL, NULL),
(30, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '09.30', '10.00', '087829661128', 'Sodikin', '', NULL, NULL),
(31, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '11.30', '12.00', '087829661128', 'Sodikin', '', NULL, NULL),
(32, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '13.30', '14.00', '087829661128', 'Sodikin', '', NULL, NULL),
(33, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '15.00', '15.30', '087829661128', 'Sodikin', '', NULL, NULL),
(34, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '16.00', '16.30', '087829661128', 'Sodikin', '', NULL, NULL),
(35, 'Sugeng Rahayu', 'Surabaya', 260000.00, '', '17.30', '18.00', '087829661128', 'Sodikin', '', NULL, NULL),
(36, 'Sari Gede', 'Cilacap', 100000.00, '', '20.00', '06.30', '087829661128', 'Sodikin', '', NULL, NULL),
(37, 'Sari Gede', 'Cilacap', 100000.00, '', '08.30', '09.00', '087829661128', 'Sodikin', '', NULL, NULL),
(38, 'Sari Gede', 'Cilacap', 100000.00, '', '13.20', '14.00', '087829661128', 'Sodikin', '', NULL, NULL),
(39, 'Eka Cepat', 'Surabaya', 250000.00, '', '10.00', '10.30', '0821366690094', 'Umar', '', NULL, NULL),
(40, 'Eka Cepat', 'Surabaya', 250000.00, '', '14.00', '14.20', '0821366690094', 'Umar', '', NULL, NULL),
(41, 'Eka Cepat', 'Surabaya', 250000.00, '', '17.00', '17.30', '0821366690094', 'Umar', '', NULL, NULL),
(42, 'Eka Cepat', 'Surabaya', 250000.00, '', '19.00', '19.20', '0821366690094', 'Umar', '', NULL, NULL),
(43, 'Handoyo', 'Malang', 310000.00, '', '07.00', '16.00', '08122091209', 'Adji', '', NULL, NULL),
(44, 'Gunung Harta', 'Bali', 350000.00, '', '18.30', '18.45', '', '', '', NULL, NULL),
(45, 'ALS', 'Medan', 750000.00, '', '08.00', '09.30', '081312743252', 'Saeful', '', NULL, NULL),
(46, 'ALS', 'Medan', 750000.00, '', '17.00', '17.30', '081312743252', 'Saeful', '', NULL, NULL),
(47, 'ALS', 'Medan', 750000.00, '', '01.00', '01.30', '081312743252', 'Saeful', '', NULL, NULL),
(48, 'ALS', 'Medan', 750000.00, '', '22.00', '22.30', '081312743252', 'Saeful', '', NULL, NULL),
(49, 'SAN', 'Dumai', 650000.00, 'Bisnis', '18.00', '19.00', '081312743252', 'Saeful', '', NULL, NULL),
(50, 'SAN', 'Pekanbaru', 550000.00, 'Bisnis', '20.00', '20.30', '081312743252', 'Saeful', '', NULL, NULL),
(51, 'SAN', 'Bengkulu', 660000.00, 'Executive', '22.00', '22.30', '081312743252', 'Saeful', '', NULL, NULL),
(52, 'SAN', 'UjungBatu', 650000.00, 'Bisnis', '23.00', '23.45', '081312743252', 'Saeful', '', NULL, NULL),
(53, 'Coyo', 'Semarang', 100000.00, '', '20.00', '05.00', '089604644494', 'Opik', '', NULL, NULL),
(54, 'Coyo', 'Semarang', 100000.00, '', '21.00', '06.00', '089604644494', 'Opik', '', NULL, NULL),
(55, 'Coyo', 'Semarang', 100000.00, '', '23.00', '07.00', '089604644494', 'Opik', '', NULL, NULL),
(56, 'Coyo', 'Semarang', 100000.00, '', '00.00', '09.30', '089604644494', 'Opik', '', NULL, NULL),
(57, 'Coyo', 'Semarang', 100000.00, '', '01.00', '10.30', '089604644494', 'Opik', '', NULL, NULL),
(58, 'Coyo', 'Semarang', 100000.00, '', '12.00', '12.50', '089604644494', 'Opik', '', NULL, NULL),
(59, 'Aries Muda\r\n', 'Cilacap', 100000.00, '', '07.00', '20.30', '087829661128', 'Sodikin', 'Kedatangan Dan Keberangkatan Per-1Jam', NULL, NULL),
(60, 'Sahabat\r\n', 'Merak', 140000.00, '', '05.30', '02.30', '0895618079966', 'Sukanta', 'Kedatangan Dan Keberangkatan Per-1Jam', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `akdp`
--

CREATE TABLE `akdp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_shuttle` varchar(255) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `tarif` decimal(8,2) NOT NULL,
  `waktu_kedatangan` text NOT NULL,
  `waktu_keberangkatan` text NOT NULL,
  `kontak_po` varchar(255) NOT NULL,
  `nama_po` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `akdp`
--

INSERT INTO `akdp` (`id`, `bus_shuttle`, `tujuan`, `tarif`, `waktu_kedatangan`, `waktu_keberangkatan`, `kontak_po`, `nama_po`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'Prima Jasa', 'Bekasi', 108000.00, '06.30', '06.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(2, 'Prima Jasa', 'Bekasi', 108000.00, '07.30', '07.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(3, 'Prima Jasa', 'Bekasi', 108000.00, '08.30', '08.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(4, 'Prima Jasa', 'Bekasi', 108000.00, '09.30', '09.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(5, 'Prima Jasa', 'Bekasi', 108000.00, '10.30', '10.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(6, 'Prima Jasa', 'Bekasi', 108000.00, '11.30', '11.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(7, 'Prima Jasa', 'Bekasi', 108000.00, '12.30', '12.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(8, 'Prima Jasa', 'Bekasi', 108000.00, '13.30', '13.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(9, 'Prima Jasa', 'Bekasi', 108000.00, '14.30', '14.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(10, 'Prima Jasa', 'Bekasi', 108000.00, '15.30', '15.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(11, 'Prima Jasa', 'Bekasi', 108000.00, '16.30', '16.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(12, 'Prima Jasa', 'Bekasi', 108000.00, '17.30', '17.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(13, 'Prima Jasa', 'Bekasi', 108000.00, '18.30', '18.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(14, 'Prima Jasa', 'Bekasi', 108000.00, '19.30', '19.40', '082128679873', 'Dori', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL),
(15, 'Bhinneka', 'Bandung', 80000.00, '12.30', '13.30', '081312446555', 'Ade', 'Kedatangan Dan Keberangkatan Per-1 Jam', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `angkot`
--

CREATE TABLE `angkot` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_trayek` varchar(255) NOT NULL,
  `jumlah_angkot` varchar(255) NOT NULL,
  `jalur_trayek` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `angkot`
--

INSERT INTO `angkot` (`id`, `kode_trayek`, `jumlah_angkot`, `jalur_trayek`, `created_at`, `updated_at`) VALUES
(1, 'D1', '112', 'Term. Dk.Semar – Jl. Elang – Jl. Rajawali – Jl. Ahmad Yani – Jl. Kesunean – Jl. Yos Sudarso - Jl. Cemara - Jl.Kartini – Jl. Wahidin – Jl. Slamet Riyadi Jl. Diponegoro – Jl. Samadikun – Jl. Sisingamangaraja – Jl. Kantor – Jl. Syarif Abdurakhman – Jl. Kesun', NULL, NULL),
(2, 'D2', '131', 'Term. Dukuh Semar – Jl. P.Drajat – Jl. Kesambi - Jl. Nyimas Gandasari – Jl.Pekiringan – Jl. Pekalipan – Jl. Pulasaren – Jl. Merdeka – Jl. Benteng – Jl. Sisingamangaraja - Jl.Samadikun – Jl. Diponegoro – Jl. Slamet Riyadi – Jl. Wahidin – Jl. Tuparev – Jl. ', NULL, NULL),
(3, 'D3', '65', 'Term. Dukuh Semar - Jl.Elang – Jl. Rajawali – Jl. A.Yani – Jl. Kanggraksan – Jl. Kalitanjung – Jl. Pelandakan – Jl. Majasem – Jl. Perjuangan – Jl. Brigjen Dharsono – Jl. Pemuda-Jl. Dr.Cipto M Jl. RA Kartini-Jl. Karanggetas-Jl. Pekiringan-Jl. Petratean-Jl.', NULL, NULL),
(4, 'D4', '127', 'Term. Dukuh Semar-Jl. Elang-Jl. Rajawali-Jl. A. Yani-Jl. Kanggraksan-Jl. Kalitanjung-Jl. Evakuasi-Jl. Brigjen Dharsono-Jl. Tuparev-Jl. Dr. Wahidin-Jl. Dr. Slamet Riyadi-Jl. Diponegoro-Jl. Samadikun-Jl. Sisingamangaraja-Jl. Syarif Abdurrahman-Jl. Pasuketan', NULL, NULL),
(5, 'D5', '134', 'Term. Dukuh Semar - Jl. Elang - Jl. Rajawali - Perumnas Selatan - Jl. Rajawali - Jl. Kutagara - Jl. Jagasatru - Jl. Pekawatan - Jl. Pulasaren - Jl. Merdeka - Jl. Kebumen - Jl. Pasuketan - Jl. Pekiringan - Jl. Petratean - Jl. Pulasaren - Jl. Lawanggada - J', NULL, NULL),
(6, 'D6', '198', 'Term. Dukuh Semar - Jl. Pangeran Drajat - Jl. Kesambi - Jl. Nyi Mas Gandasari - Jl. Tentara Pelajar - Jl. Dr. Cipto MK - Jl. Dr. Wahidin - Jl. Slamet Riyadi - Jl.Siliwangi - Jl. Karanggetas - Jl. Pekiringan-Jl. Pekalipan - Jl. Lawanggada - Jl. Kesambi - J', NULL, NULL),
(7, 'D7', '40', 'Term. Dukuh Semar - Jl. Pangeran Drajat - Jl. Kutagara - Jl. Jagasatru - Jl. Lawanggada - Jl. Nyi Mas Gandasari - Jl. Pangeran Suryanegara - Jl. Sukalila Selatan - Jl. Siliwangi - Jl. RA Kartini - Jl. Dr. Wahidin - Jl.Raya Pilang – Jl. Kedawung - Jl. Tupa', NULL, NULL),
(8, 'D8', '89', 'Term. Dukuh Semar - Jl. Pangeran Drajat - Jl. Dr. Cipto MK - Jl. Tuparev – Jl. Kedawung - Jl. Raya Pilang - Jl. Dr. Wahidin - Jl. RA Kartini - Jl. Siliwangi - Jl. Karanggetas - Jl. Pekiringan - Jl. Petratean-Jl. Jagasatru - Jl. Kutagara - Jl. Pangeran Dra', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `article_tags`
--

CREATE TABLE `article_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `news_article_id` bigint(20) UNSIGNED NOT NULL,
  `news_tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `article_tags`
--

INSERT INTO `article_tags` (`id`, `news_article_id`, `news_tag_id`, `created_at`, `updated_at`) VALUES
(1, 5, 1, NULL, NULL),
(2, 5, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `halte_brt`
--

CREATE TABLE `halte_brt` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lokasi_pemberhentian_bus` varchar(100) NOT NULL,
  `nama_jalan` varchar(100) NOT NULL,
  `titik_bus_stop_halte` text DEFAULT NULL,
  `jenis_prasarana` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `halte_brt`
--

INSERT INTO `halte_brt` (`id`, `lokasi_pemberhentian_bus`, `nama_jalan`, `titik_bus_stop_halte`, `jenis_prasarana`, `created_at`, `updated_at`) VALUES
(1, 'Terminal Harjamukti 1', 'Jl. Ahmad Yani', 'Pintu masuk kedatangan penumpang terminal', 'BUS STOP', NULL, NULL),
(2, 'Hotel Sapadia', 'Jl. Angkasa Raya', 'Sevelah pintu masuk Hotel Sapadia', 'BUS STOP', NULL, NULL),
(3, 'Gedung Baznas', 'Jl Kanggraksan', 'Bengkel sebelum gedung BAZNAS', 'BUS STOP', NULL, NULL),
(4, 'Pasar Harjamukti (Mega Baja)', 'Jl. Jendral Sudirman', 'Depan Pool BRT/Tiang listrik sebelum mega baja', 'BUS STOP', NULL, NULL),
(5, 'SD Penggung Utara', 'Jl. Angkasa Raya', 'Sebelum pintu gerbang SD Penggung Utara', 'BUS STOP', NULL, NULL),
(6, 'Perum Buana Kalijaga', 'Jl. Pramuka', 'Depan toko Dyna Jaya Utama', 'BUS STOP', NULL, NULL),
(7, 'Wisata Kalijaga Monyet', 'Jl. Pramuka', 'Sebelah Tiang listrik depan wisata Kalijaga Monyet Sebelah ayam bakar bang Jalee', 'BUS STOP', NULL, NULL),
(8, 'SD Pesantren', 'Jl. Pramuka', 'Sebelah tiang plang tukang gigi', 'BUS STOP', NULL, NULL),
(9, 'KUA Kec. Harjamukti', 'Jl. Pramuka', 'Depan KUA Kec Harjamukti', 'BUS STOP', NULL, NULL),
(10, 'Lapangan Kebon Pelok', 'Jl. Pramuka', 'Depan Lapangan Kebon Pelok', 'BUS STOP', NULL, NULL),
(11, 'SD Argapura', 'Jl. Pramuka', 'Sebelah pohon jati sebelum gang', 'BUS STOP', NULL, NULL),
(12, 'Kelurahan Argasunya', 'Jl. Angkasa', 'Sebelah tiang listrik dekat warung nasi', 'BUS STOP', NULL, NULL),
(13, 'Simpang 3 Kopi Luhur-Benda', 'Jl. Angkasa Raya', 'di depan toko sodik', 'BUS STOP', NULL, NULL),
(14, 'Andalus City', 'Jl. Angkasa', 'Sebelah tiang listrik setelah pintu keluar andalus city', 'BUS STOP', NULL, NULL),
(15, 'Pasar Harjamukti', 'Jl. Jendral Sudirman', 'Dekat pohon sebelum pintu masuk pasar Harjamukti', 'BUS STOP', NULL, NULL),
(16, 'Masjid Pasar Harjamukti', 'Jl. Jendral Sudirman', 'Depan Masjid Harjamukti', 'BUS STOP', NULL, NULL),
(17, 'Apotek Pratama 2', 'Jl. Kalitanjung', 'Depan Apotek Pratama Kalitanjung', 'BUS STOP', NULL, NULL),
(18, 'RS. Medimas', 'Jl. Evakuasi', 'Sebelah tiang listrik sebelum mintu masuk RS Medimas', 'BUS STOP', NULL, NULL),
(19, 'STTC', 'Jl. Evakuasi', 'Sebelah tiang listrik kios Fotocopy depan Kampus STTC', 'BUS STOP', NULL, NULL),
(20, 'ASS Mall', 'Jl. Brigjen Darsono', 'Depan ASS Mall', 'BUS STOP', NULL, NULL),
(21, '(H) Monumen Juang (Seb Living Plaza)', 'Jl. Brigjen Darsono', 'Depan Masjid Ar-Rasyiduun/Sebrang Living Plaza', 'HALTE', NULL, NULL),
(22, 'BBWS Cimanuk Cisanggarung', 'Jl. Pemuda Raya', 'Sebelah Tiang Listrik sebelum pintu masuk BBWS Cimanuk', 'BUS STOP', NULL, NULL),
(23, 'SMK Veteran', 'Jl. Pemuda Raya', 'Di sebelah warung sebrang SMK Veteran', 'BUS STOP', NULL, NULL),
(24, 'Disnaker', 'Jl.DR Cipto Mangunkusumo', 'Di depan Disnaker Kota Cirebon', 'BUS STOP', NULL, NULL),
(25, 'SMKN 2', 'Jl.DR Cipto Mangunkusumo', 'Sebelah Halte SMKN 2', 'BUS STOP', NULL, NULL),
(26, 'CSB Mall', 'Jl.DR Cipto Mangunkusumo', 'Di depan CSB celukan tempat parkir khusus ojek online', 'BUS STOP', NULL, NULL),
(27, 'SMA 2', 'Jl.DR Cipto Mangunkusumo', 'Sebelah Halte SMA 2 Kota Cirebon', 'BUS STOP', NULL, NULL),
(28, 'Grage Mall', 'Jl. Tentara Pelajar', 'Di sebelah rambu larangan parkir sebelum pintu masuk depan grage', 'BUS STOP', NULL, NULL),
(29, 'Depan Bubursop Mang Kapi', 'Jl. Tentara Pelajar', 'Di sebelah tiang toko Selis', 'BUS STOP', NULL, NULL),
(30, 'Plang Toko Oleh Oleh Pangestu', 'Jl. Sukalila Selatan', 'Di pertigaan Jl Sukalila selatan dan KS Tubun', 'BUS STOP', NULL, NULL),
(31, 'PGC', 'Jl. Siliwangi', 'Setelah pintu masuk/keluar PGC', 'BUS STOP', NULL, NULL),
(32, 'SD Kebonbaru', 'Jl. Veteran', 'Sebelah warung SD Kebon baru/Depan Alfamart Kebon Baru', 'BUS STOP', NULL, NULL),
(33, '(H) Dinas Perikanan dan Kelautan', 'Jl. Singsingamangaraja', 'Depan UPT Dinas Perikanan dan Kelautan', 'HALTE', NULL, NULL),
(34, 'Rs. Pelabuhan', 'Jl. Singsingamangaraja', 'Sebelum pintu masuk RS Pelabuhan', 'BUS STOP', NULL, NULL),
(35, 'Taman Kebumen', 'Jl. Kebumen', 'Depan Taman Kebumen', 'BUS STOP', NULL, NULL),
(36, 'SMPN 10', 'Jl. Merdeka', 'Sebelum lampu merah perempatan', 'BUS STOP', NULL, NULL),
(37, 'Sekolah Advent', 'Jl. Ariodinoto', 'Sebelah tiang listrik Depan Sekolah Advent', 'BUS STOP', NULL, NULL),
(38, 'Keraton Kacirebonan', 'Jl. Pulasaren', 'Depan Keraton Kacirebon setelah pintu masuk', 'BUS STOP', NULL, NULL),
(39, 'Tiki Jagasatru', 'Jl. Kutagara', 'Sebelah tiang listrik depan tiki jagasatru', 'BUS STOP', NULL, NULL),
(40, 'Indomaret Kutagara', 'Jl. Kutagara', 'Sebelah tiang listrik seberang Indomart Kutagara', 'BUS STOP', NULL, NULL),
(41, 'Perum Pegambiran Recidence/Pintu Belakang GCM', 'Jl. Pangeran Drajat', 'Di sebelah pos security perum pegambiran recidence', 'BUS STOP', NULL, NULL),
(42, 'Libra Jaya', 'Jl. Rajawali Raya', 'Seelah tiang listrik seberang Toko Libra Jaya', 'BUS STOP', NULL, NULL),
(43, 'RM Sehati', 'Jl. Ahmad Yani', 'Sebelum pintu masuk RM Sehati', 'BUS STOP', NULL, NULL),
(44, '(H) SMP 8', 'Jl. Ahmad Yani', 'Depan sebelah pintu masuk SMP 8', 'HALTE', NULL, NULL),
(45, 'Terminal Harjamukti 2', 'Jl. Ahmad Yani', 'Pintu masuk kedatangan penumpang terminal', 'BUS STOP', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_brt`
--

CREATE TABLE `jadwal_brt` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `halte_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_bus` int(11) NOT NULL,
  `nomor_rute` int(11) NOT NULL,
  `waktu` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jadwal_brt`
--

INSERT INTO `jadwal_brt` (`id`, `halte_id`, `nomor_bus`, `nomor_rute`, `waktu`, `created_at`, `updated_at`) VALUES
(793, 13, 1, 1, '06:00:00', NULL, NULL),
(794, 14, 1, 1, '06:12:00', NULL, NULL),
(795, 15, 1, 1, '06:17:00', NULL, NULL),
(796, 16, 1, 1, '06:18:00', NULL, NULL),
(797, 17, 1, 1, '06:19:00', NULL, NULL),
(798, 18, 1, 1, '06:22:00', NULL, NULL),
(799, 19, 1, 1, '06:24:00', NULL, NULL),
(800, 20, 1, 1, '06:25:00', NULL, NULL),
(801, 21, 1, 1, '06:26:00', NULL, NULL),
(802, 22, 1, 1, '06:28:00', NULL, NULL),
(803, 23, 1, 1, '06:32:00', NULL, NULL),
(804, 24, 1, 1, '06:34:00', NULL, NULL),
(805, 25, 1, 1, '06:35:00', NULL, NULL),
(806, 26, 1, 1, '06:37:00', NULL, NULL),
(807, 27, 1, 1, '06:39:00', NULL, NULL),
(808, 28, 1, 1, '06:41:00', NULL, NULL),
(809, 29, 1, 1, '06:42:00', NULL, NULL),
(810, 30, 1, 1, '06:44:00', NULL, NULL),
(811, 31, 1, 1, '06:45:00', NULL, NULL),
(812, 32, 1, 1, '06:49:00', NULL, NULL),
(813, 33, 1, 1, '06:51:00', NULL, NULL),
(814, 34, 1, 1, '06:52:00', NULL, NULL),
(815, 35, 1, 1, '06:55:00', NULL, NULL),
(816, 36, 1, 1, '06:57:00', NULL, NULL),
(817, 37, 1, 1, '06:58:00', NULL, NULL),
(818, 38, 1, 1, '07:00:00', NULL, NULL),
(819, 39, 1, 1, '07:01:00', NULL, NULL),
(820, 40, 1, 1, '07:03:00', NULL, NULL),
(821, 41, 1, 1, '07:05:00', NULL, NULL),
(822, 42, 1, 1, '07:07:00', NULL, NULL),
(823, 43, 1, 1, '07:09:00', NULL, NULL),
(824, 44, 1, 1, '07:13:00', NULL, NULL),
(825, 45, 1, 1, '07:15:00', NULL, NULL),
(826, 7, 2, 1, '06:00:00', NULL, NULL),
(827, 8, 2, 1, '06:02:00', NULL, NULL),
(828, 9, 2, 1, '06:03:00', NULL, NULL),
(829, 10, 2, 1, '06:05:00', NULL, NULL),
(830, 11, 2, 1, '06:06:00', NULL, NULL),
(831, 12, 2, 1, '06:09:00', NULL, NULL),
(832, 13, 2, 1, '06:16:00', NULL, NULL),
(833, 14, 2, 1, '06:28:00', NULL, NULL),
(834, 15, 2, 1, '06:33:00', NULL, NULL),
(835, 16, 2, 1, '06:34:00', NULL, NULL),
(836, 17, 2, 1, '06:35:00', NULL, NULL),
(837, 18, 2, 1, '06:38:00', NULL, NULL),
(838, 19, 2, 1, '06:40:00', NULL, NULL),
(839, 20, 2, 1, '06:41:00', NULL, NULL),
(840, 21, 2, 1, '06:42:00', NULL, NULL),
(841, 22, 2, 1, '06:44:00', NULL, NULL),
(842, 23, 2, 1, '06:48:00', NULL, NULL),
(843, 24, 2, 1, '06:50:00', NULL, NULL),
(844, 25, 2, 1, '06:51:00', NULL, NULL),
(845, 26, 2, 1, '06:53:00', NULL, NULL),
(846, 27, 2, 1, '06:55:00', NULL, NULL),
(847, 28, 2, 1, '06:57:00', NULL, NULL),
(848, 29, 2, 1, '06:58:00', NULL, NULL),
(849, 30, 2, 1, '07:00:00', NULL, NULL),
(850, 31, 2, 1, '07:01:00', NULL, NULL),
(851, 32, 2, 1, '07:05:00', NULL, NULL),
(852, 33, 2, 1, '07:07:00', NULL, NULL),
(853, 34, 2, 1, '07:08:00', NULL, NULL),
(854, 35, 2, 1, '07:11:00', NULL, NULL),
(855, 36, 2, 1, '07:13:00', NULL, NULL),
(856, 37, 2, 1, '07:14:00', NULL, NULL),
(857, 38, 2, 1, '07:16:00', NULL, NULL),
(858, 39, 2, 1, '07:17:00', NULL, NULL),
(859, 40, 2, 1, '07:19:00', NULL, NULL),
(860, 41, 2, 1, '07:21:00', NULL, NULL),
(861, 42, 2, 1, '07:23:00', NULL, NULL),
(862, 43, 2, 1, '07:25:00', NULL, NULL),
(863, 44, 2, 1, '07:29:00', NULL, NULL),
(864, 45, 2, 1, '07:31:00', NULL, NULL),
(865, 1, 3, 1, '06:00:00', NULL, NULL),
(866, 2, 3, 1, '06:03:00', NULL, NULL),
(867, 3, 3, 1, '06:06:00', NULL, NULL),
(868, 4, 3, 1, '06:08:00', NULL, NULL),
(869, 5, 3, 1, '06:11:00', NULL, NULL),
(870, 6, 3, 1, '06:13:00', NULL, NULL),
(871, 7, 3, 1, '06:14:00', NULL, NULL),
(872, 8, 3, 1, '06:16:00', NULL, NULL),
(873, 9, 3, 1, '06:17:00', NULL, NULL),
(874, 10, 3, 1, '06:19:00', NULL, NULL),
(875, 11, 3, 1, '06:20:00', NULL, NULL),
(876, 12, 3, 1, '06:23:00', NULL, NULL),
(877, 13, 3, 1, '06:30:00', NULL, NULL),
(878, 14, 3, 1, '06:42:00', NULL, NULL),
(879, 15, 3, 1, '06:47:00', NULL, NULL),
(880, 16, 3, 1, '06:48:00', NULL, NULL),
(881, 17, 3, 1, '06:49:00', NULL, NULL),
(882, 18, 3, 1, '06:52:00', NULL, NULL),
(883, 19, 3, 1, '06:54:00', NULL, NULL),
(884, 20, 3, 1, '06:55:00', NULL, NULL),
(885, 21, 3, 1, '06:56:00', NULL, NULL),
(886, 22, 3, 1, '06:58:00', NULL, NULL),
(887, 23, 3, 1, '07:02:00', NULL, NULL),
(888, 24, 3, 1, '07:04:00', NULL, NULL),
(889, 25, 3, 1, '07:05:00', NULL, NULL),
(890, 26, 3, 1, '07:07:00', NULL, NULL),
(891, 27, 3, 1, '07:09:00', NULL, NULL),
(892, 28, 3, 1, '07:11:00', NULL, NULL),
(893, 29, 3, 1, '07:12:00', NULL, NULL),
(894, 30, 3, 1, '07:14:00', NULL, NULL),
(895, 31, 3, 1, '07:15:00', NULL, NULL),
(896, 32, 3, 1, '07:19:00', NULL, NULL),
(897, 33, 3, 1, '07:21:00', NULL, NULL),
(898, 34, 3, 1, '07:22:00', NULL, NULL),
(899, 35, 3, 1, '07:25:00', NULL, NULL),
(900, 36, 3, 1, '07:27:00', NULL, NULL),
(901, 37, 3, 1, '07:28:00', NULL, NULL),
(902, 38, 3, 1, '07:30:00', NULL, NULL),
(903, 39, 3, 1, '07:31:00', NULL, NULL),
(904, 40, 3, 1, '07:33:00', NULL, NULL),
(905, 41, 3, 1, '07:35:00', NULL, NULL),
(906, 42, 3, 1, '07:37:00', NULL, NULL),
(907, 43, 3, 1, '07:39:00', NULL, NULL),
(908, 44, 3, 1, '07:43:00', NULL, NULL),
(909, 45, 3, 1, '07:45:00', NULL, NULL),
(910, 1, 1, 2, '07:30:00', NULL, NULL),
(911, 2, 1, 2, '07:33:00', NULL, NULL),
(912, 3, 1, 2, '07:36:00', NULL, NULL),
(913, 4, 1, 2, '07:38:00', NULL, NULL),
(914, 5, 1, 2, '07:41:00', NULL, NULL),
(915, 6, 1, 2, '07:43:00', NULL, NULL),
(916, 7, 1, 2, '07:44:00', NULL, NULL),
(917, 8, 1, 2, '07:46:00', NULL, NULL),
(918, 9, 1, 2, '07:47:00', NULL, NULL),
(919, 10, 1, 2, '07:49:00', NULL, NULL),
(920, 11, 1, 2, '07:50:00', NULL, NULL),
(921, 12, 1, 2, '07:53:00', NULL, NULL),
(922, 13, 1, 2, '08:00:00', NULL, NULL),
(923, 14, 1, 2, '08:12:00', NULL, NULL),
(924, 15, 1, 2, '08:17:00', NULL, NULL),
(925, 16, 1, 2, '08:18:00', NULL, NULL),
(926, 17, 1, 2, '08:19:00', NULL, NULL),
(927, 18, 1, 2, '08:22:00', NULL, NULL),
(928, 19, 1, 2, '08:24:00', NULL, NULL),
(929, 20, 1, 2, '08:25:00', NULL, NULL),
(930, 21, 1, 2, '08:26:00', NULL, NULL),
(931, 22, 1, 2, '08:28:00', NULL, NULL),
(932, 23, 1, 2, '08:32:00', NULL, NULL),
(933, 24, 1, 2, '08:34:00', NULL, NULL),
(934, 25, 1, 2, '08:35:00', NULL, NULL),
(935, 26, 1, 2, '08:37:00', NULL, NULL),
(936, 27, 1, 2, '08:39:00', NULL, NULL),
(937, 28, 1, 2, '08:41:00', NULL, NULL),
(938, 29, 1, 2, '08:42:00', NULL, NULL),
(939, 30, 1, 2, '08:44:00', NULL, NULL),
(940, 31, 1, 2, '08:45:00', NULL, NULL),
(941, 32, 1, 2, '08:49:00', NULL, NULL),
(942, 33, 1, 2, '08:51:00', NULL, NULL),
(943, 34, 1, 2, '08:52:00', NULL, NULL),
(944, 35, 1, 2, '08:55:00', NULL, NULL),
(945, 36, 1, 2, '08:57:00', NULL, NULL),
(946, 37, 1, 2, '08:58:00', NULL, NULL),
(947, 38, 1, 2, '09:00:00', NULL, NULL),
(948, 39, 1, 2, '09:01:00', NULL, NULL),
(949, 40, 1, 2, '09:03:00', NULL, NULL),
(950, 41, 1, 2, '09:05:00', NULL, NULL),
(951, 42, 1, 2, '09:07:00', NULL, NULL),
(952, 43, 1, 2, '09:09:00', NULL, NULL),
(953, 44, 1, 2, '09:13:00', NULL, NULL),
(954, 45, 1, 2, '09:15:00', NULL, NULL),
(955, 1, 2, 2, '07:45:00', NULL, NULL),
(956, 2, 2, 2, '07:48:00', NULL, NULL),
(957, 3, 2, 2, '07:51:00', NULL, NULL),
(958, 4, 2, 2, '07:53:00', NULL, NULL),
(959, 5, 2, 2, '07:56:00', NULL, NULL),
(960, 6, 2, 2, '07:58:00', NULL, NULL),
(961, 7, 2, 2, '07:59:00', NULL, NULL),
(962, 8, 2, 2, '08:01:00', NULL, NULL),
(963, 9, 2, 2, '08:02:00', NULL, NULL),
(964, 10, 2, 2, '08:04:00', NULL, NULL),
(965, 11, 2, 2, '08:05:00', NULL, NULL),
(966, 12, 2, 2, '08:08:00', NULL, NULL),
(967, 13, 2, 2, '08:15:00', NULL, NULL),
(968, 14, 2, 2, '08:27:00', NULL, NULL),
(969, 15, 2, 2, '08:32:00', NULL, NULL),
(970, 16, 2, 2, '08:33:00', NULL, NULL),
(971, 17, 2, 2, '08:34:00', NULL, NULL),
(972, 18, 2, 2, '08:37:00', NULL, NULL),
(973, 19, 2, 2, '08:39:00', NULL, NULL),
(974, 20, 2, 2, '08:40:00', NULL, NULL),
(975, 21, 2, 2, '08:41:00', NULL, NULL),
(976, 22, 2, 2, '08:43:00', NULL, NULL),
(977, 23, 2, 2, '08:47:00', NULL, NULL),
(978, 24, 2, 2, '08:49:00', NULL, NULL),
(979, 25, 2, 2, '08:50:00', NULL, NULL),
(980, 26, 2, 2, '08:52:00', NULL, NULL),
(981, 27, 2, 2, '08:54:00', NULL, NULL),
(982, 28, 2, 2, '08:56:00', NULL, NULL),
(983, 29, 2, 2, '08:57:00', NULL, NULL),
(984, 30, 2, 2, '08:59:00', NULL, NULL),
(985, 31, 2, 2, '09:00:00', NULL, NULL),
(986, 32, 2, 2, '09:04:00', NULL, NULL),
(987, 33, 2, 2, '09:06:00', NULL, NULL),
(988, 34, 2, 2, '09:07:00', NULL, NULL),
(989, 35, 2, 2, '09:10:00', NULL, NULL),
(990, 36, 2, 2, '09:12:00', NULL, NULL),
(991, 37, 2, 2, '09:13:00', NULL, NULL),
(992, 38, 2, 2, '09:15:00', NULL, NULL),
(993, 39, 2, 2, '09:16:00', NULL, NULL),
(994, 40, 2, 2, '09:18:00', NULL, NULL),
(995, 41, 2, 2, '09:20:00', NULL, NULL),
(996, 42, 2, 2, '09:22:00', NULL, NULL),
(997, 43, 2, 2, '09:24:00', NULL, NULL),
(998, 44, 2, 2, '09:28:00', NULL, NULL),
(999, 45, 2, 2, '09:30:00', NULL, NULL),
(1000, 1, 3, 2, '08:00:00', NULL, NULL),
(1001, 2, 3, 2, '08:03:00', NULL, NULL),
(1002, 3, 3, 2, '08:06:00', NULL, NULL),
(1003, 4, 3, 2, '08:08:00', NULL, NULL),
(1004, 5, 3, 2, '08:11:00', NULL, NULL),
(1005, 6, 3, 2, '08:13:00', NULL, NULL),
(1006, 7, 3, 2, '08:14:00', NULL, NULL),
(1007, 8, 3, 2, '08:16:00', NULL, NULL),
(1008, 9, 3, 2, '08:17:00', NULL, NULL),
(1009, 10, 3, 2, '08:19:00', NULL, NULL),
(1010, 11, 3, 2, '08:20:00', NULL, NULL),
(1011, 12, 3, 2, '08:23:00', NULL, NULL),
(1012, 13, 3, 2, '08:30:00', NULL, NULL),
(1013, 14, 3, 2, '08:42:00', NULL, NULL),
(1014, 15, 3, 2, '08:47:00', NULL, NULL),
(1015, 16, 3, 2, '08:48:00', NULL, NULL),
(1016, 17, 3, 2, '08:49:00', NULL, NULL),
(1017, 18, 3, 2, '08:52:00', NULL, NULL),
(1018, 19, 3, 2, '08:54:00', NULL, NULL),
(1019, 20, 3, 2, '08:55:00', NULL, NULL),
(1020, 21, 3, 2, '08:56:00', NULL, NULL),
(1021, 22, 3, 2, '08:58:00', NULL, NULL),
(1022, 23, 3, 2, '09:02:00', NULL, NULL),
(1023, 24, 3, 2, '09:04:00', NULL, NULL),
(1024, 25, 3, 2, '09:05:00', NULL, NULL),
(1025, 26, 3, 2, '09:07:00', NULL, NULL),
(1026, 27, 3, 2, '09:09:00', NULL, NULL),
(1027, 28, 3, 2, '09:11:00', NULL, NULL),
(1028, 29, 3, 2, '09:12:00', NULL, NULL),
(1029, 30, 3, 2, '09:14:00', NULL, NULL),
(1030, 31, 3, 2, '09:15:00', NULL, NULL),
(1031, 32, 3, 2, '09:19:00', NULL, NULL),
(1032, 33, 3, 2, '09:21:00', NULL, NULL),
(1033, 34, 3, 2, '09:22:00', NULL, NULL),
(1034, 35, 3, 2, '09:25:00', NULL, NULL),
(1035, 36, 3, 2, '09:27:00', NULL, NULL),
(1036, 37, 3, 2, '09:28:00', NULL, NULL),
(1037, 38, 3, 2, '09:30:00', NULL, NULL),
(1038, 39, 3, 2, '09:31:00', NULL, NULL),
(1039, 40, 3, 2, '09:33:00', NULL, NULL),
(1040, 41, 3, 2, '09:35:00', NULL, NULL),
(1041, 42, 3, 2, '09:37:00', NULL, NULL),
(1042, 43, 3, 2, '09:39:00', NULL, NULL),
(1043, 44, 3, 2, '09:43:00', NULL, NULL),
(1044, 45, 3, 2, '09:45:00', NULL, NULL),
(1045, 1, 1, 3, '09:30:00', NULL, NULL),
(1046, 2, 1, 3, '09:33:00', NULL, NULL),
(1047, 3, 1, 3, '09:36:00', NULL, NULL),
(1048, 4, 1, 3, '09:38:00', NULL, NULL),
(1049, 5, 1, 3, '09:41:00', NULL, NULL),
(1050, 6, 1, 3, '09:43:00', NULL, NULL),
(1051, 7, 1, 3, '09:44:00', NULL, NULL),
(1052, 8, 1, 3, '09:46:00', NULL, NULL),
(1053, 9, 1, 3, '09:47:00', NULL, NULL),
(1054, 10, 1, 3, '09:49:00', NULL, NULL),
(1055, 11, 1, 3, '09:50:00', NULL, NULL),
(1056, 12, 1, 3, '09:53:00', NULL, NULL),
(1057, 13, 1, 3, '10:00:00', NULL, NULL),
(1058, 14, 1, 3, '10:12:00', NULL, NULL),
(1059, 15, 1, 3, '10:17:00', NULL, NULL),
(1060, 16, 1, 3, '10:18:00', NULL, NULL),
(1061, 17, 1, 3, '10:19:00', NULL, NULL),
(1062, 18, 1, 3, '10:22:00', NULL, NULL),
(1063, 19, 1, 3, '10:24:00', NULL, NULL),
(1064, 20, 1, 3, '10:25:00', NULL, NULL),
(1065, 21, 1, 3, '10:26:00', NULL, NULL),
(1066, 22, 1, 3, '10:28:00', NULL, NULL),
(1067, 23, 1, 3, '10:32:00', NULL, NULL),
(1068, 24, 1, 3, '10:34:00', NULL, NULL),
(1069, 25, 1, 3, '10:35:00', NULL, NULL),
(1070, 26, 1, 3, '10:37:00', NULL, NULL),
(1071, 27, 1, 3, '10:39:00', NULL, NULL),
(1072, 28, 1, 3, '10:41:00', NULL, NULL),
(1073, 29, 1, 3, '10:42:00', NULL, NULL),
(1074, 30, 1, 3, '10:44:00', NULL, NULL),
(1075, 31, 1, 3, '10:45:00', NULL, NULL),
(1076, 32, 1, 3, '10:49:00', NULL, NULL),
(1077, 33, 1, 3, '10:51:00', NULL, NULL),
(1078, 34, 1, 3, '10:52:00', NULL, NULL),
(1079, 35, 1, 3, '10:55:00', NULL, NULL),
(1080, 36, 1, 3, '10:57:00', NULL, NULL),
(1081, 37, 1, 3, '10:58:00', NULL, NULL),
(1082, 38, 1, 3, '11:00:00', NULL, NULL),
(1083, 39, 1, 3, '11:01:00', NULL, NULL),
(1084, 40, 1, 3, '11:03:00', NULL, NULL),
(1085, 41, 1, 3, '11:05:00', NULL, NULL),
(1086, 42, 1, 3, '11:07:00', NULL, NULL),
(1087, 43, 1, 3, '11:09:00', NULL, NULL),
(1088, 44, 1, 3, '11:13:00', NULL, NULL),
(1089, 45, 1, 3, '11:15:00', NULL, NULL),
(1090, 1, 2, 3, '09:45:00', NULL, NULL),
(1091, 2, 2, 3, '09:48:00', NULL, NULL),
(1092, 3, 2, 3, '09:51:00', NULL, NULL),
(1093, 4, 2, 3, '09:53:00', NULL, NULL),
(1094, 5, 2, 3, '09:56:00', NULL, NULL),
(1095, 6, 2, 3, '09:58:00', NULL, NULL),
(1096, 7, 2, 3, '09:59:00', NULL, NULL),
(1097, 8, 2, 3, '10:01:00', NULL, NULL),
(1098, 9, 2, 3, '10:02:00', NULL, NULL),
(1099, 10, 2, 3, '10:04:00', NULL, NULL),
(1100, 11, 2, 3, '10:05:00', NULL, NULL),
(1101, 12, 2, 3, '10:08:00', NULL, NULL),
(1102, 13, 2, 3, '10:15:00', NULL, NULL),
(1103, 14, 2, 3, '10:27:00', NULL, NULL),
(1104, 15, 2, 3, '10:32:00', NULL, NULL),
(1105, 16, 2, 3, '10:33:00', NULL, NULL),
(1106, 17, 2, 3, '10:34:00', NULL, NULL),
(1107, 18, 2, 3, '10:37:00', NULL, NULL),
(1108, 19, 2, 3, '10:39:00', NULL, NULL),
(1109, 20, 2, 3, '10:40:00', NULL, NULL),
(1110, 21, 2, 3, '10:41:00', NULL, NULL),
(1111, 22, 2, 3, '10:43:00', NULL, NULL),
(1112, 23, 2, 3, '10:47:00', NULL, NULL),
(1113, 24, 2, 3, '10:49:00', NULL, NULL),
(1114, 25, 2, 3, '10:50:00', NULL, NULL),
(1115, 26, 2, 3, '10:52:00', NULL, NULL),
(1116, 27, 2, 3, '10:54:00', NULL, NULL),
(1117, 28, 2, 3, '10:56:00', NULL, NULL),
(1118, 29, 2, 3, '10:57:00', NULL, NULL),
(1119, 30, 2, 3, '10:59:00', NULL, NULL),
(1120, 31, 2, 3, '11:00:00', NULL, NULL),
(1121, 32, 2, 3, '11:04:00', NULL, NULL),
(1122, 33, 2, 3, '11:06:00', NULL, NULL),
(1123, 34, 2, 3, '11:07:00', NULL, NULL),
(1124, 35, 2, 3, '11:10:00', NULL, NULL),
(1125, 36, 2, 3, '11:12:00', NULL, NULL),
(1126, 37, 2, 3, '11:13:00', NULL, NULL),
(1127, 38, 2, 3, '11:15:00', NULL, NULL),
(1128, 39, 2, 3, '11:16:00', NULL, NULL),
(1129, 40, 2, 3, '11:18:00', NULL, NULL),
(1130, 41, 2, 3, '11:20:00', NULL, NULL),
(1131, 42, 2, 3, '11:22:00', NULL, NULL),
(1132, 43, 2, 3, '11:24:00', NULL, NULL),
(1133, 44, 2, 3, '11:28:00', NULL, NULL),
(1134, 45, 2, 3, '11:30:00', NULL, NULL),
(1135, 1, 3, 3, '10:00:00', NULL, NULL),
(1136, 2, 3, 3, '10:03:00', NULL, NULL),
(1137, 3, 3, 3, '10:06:00', NULL, NULL),
(1138, 4, 3, 3, '10:08:00', NULL, NULL),
(1139, 5, 3, 3, '10:11:00', NULL, NULL),
(1140, 6, 3, 3, '10:13:00', NULL, NULL),
(1141, 7, 3, 3, '10:14:00', NULL, NULL),
(1142, 8, 3, 3, '10:16:00', NULL, NULL),
(1143, 9, 3, 3, '10:17:00', NULL, NULL),
(1144, 10, 3, 3, '10:19:00', NULL, NULL),
(1145, 11, 3, 3, '10:20:00', NULL, NULL),
(1146, 12, 3, 3, '10:23:00', NULL, NULL),
(1147, 13, 3, 3, '10:30:00', NULL, NULL),
(1148, 14, 3, 3, '10:42:00', NULL, NULL),
(1149, 15, 3, 3, '10:47:00', NULL, NULL),
(1150, 16, 3, 3, '10:48:00', NULL, NULL),
(1151, 17, 3, 3, '10:49:00', NULL, NULL),
(1152, 18, 3, 3, '10:52:00', NULL, NULL),
(1153, 19, 3, 3, '10:54:00', NULL, NULL),
(1154, 20, 3, 3, '10:55:00', NULL, NULL),
(1155, 21, 3, 3, '10:56:00', NULL, NULL),
(1156, 22, 3, 3, '10:58:00', NULL, NULL),
(1157, 23, 3, 3, '11:02:00', NULL, NULL),
(1158, 24, 3, 3, '11:04:00', NULL, NULL),
(1159, 25, 3, 3, '11:05:00', NULL, NULL),
(1160, 26, 3, 3, '11:07:00', NULL, NULL),
(1161, 27, 3, 3, '11:09:00', NULL, NULL),
(1162, 28, 3, 3, '11:11:00', NULL, NULL),
(1163, 29, 3, 3, '11:12:00', NULL, NULL),
(1164, 30, 3, 3, '11:14:00', NULL, NULL),
(1165, 31, 3, 3, '11:15:00', NULL, NULL),
(1166, 32, 3, 3, '11:19:00', NULL, NULL),
(1167, 33, 3, 3, '11:21:00', NULL, NULL),
(1168, 34, 3, 3, '11:22:00', NULL, NULL),
(1169, 35, 3, 3, '11:25:00', NULL, NULL),
(1170, 36, 3, 3, '11:27:00', NULL, NULL),
(1171, 37, 3, 3, '11:28:00', NULL, NULL),
(1172, 38, 3, 3, '11:30:00', NULL, NULL),
(1173, 39, 3, 3, '11:31:00', NULL, NULL),
(1174, 40, 3, 3, '11:33:00', NULL, NULL),
(1175, 41, 3, 3, '11:35:00', NULL, NULL),
(1176, 42, 3, 3, '11:37:00', NULL, NULL),
(1177, 43, 3, 3, '11:39:00', NULL, NULL),
(1178, 44, 3, 3, '11:43:00', NULL, NULL),
(1179, 45, 3, 3, '11:45:00', NULL, NULL),
(1180, 1, 1, 4, '11:30:00', NULL, NULL),
(1181, 2, 1, 4, '11:33:00', NULL, NULL),
(1182, 3, 1, 4, '11:36:00', NULL, NULL),
(1183, 4, 1, 4, '11:38:00', NULL, NULL),
(1184, 5, 1, 4, '11:41:00', NULL, NULL),
(1185, 6, 1, 4, '11:43:00', NULL, NULL),
(1186, 7, 1, 4, '11:44:00', NULL, NULL),
(1187, 8, 1, 4, '11:46:00', NULL, NULL),
(1188, 9, 1, 4, '11:47:00', NULL, NULL),
(1189, 10, 1, 4, '11:49:00', NULL, NULL),
(1190, 11, 1, 4, '11:50:00', NULL, NULL),
(1191, 12, 1, 4, '11:53:00', NULL, NULL),
(1192, 13, 1, 4, '12:00:00', NULL, NULL),
(1193, 14, 1, 4, '12:12:00', NULL, NULL),
(1194, 15, 1, 4, '12:17:00', NULL, NULL),
(1195, 16, 1, 4, '12:18:00', NULL, NULL),
(1196, 17, 1, 4, '12:19:00', NULL, NULL),
(1197, 18, 1, 4, '12:22:00', NULL, NULL),
(1198, 19, 1, 4, '12:24:00', NULL, NULL),
(1199, 20, 1, 4, '12:25:00', NULL, NULL),
(1200, 21, 1, 4, '12:26:00', NULL, NULL),
(1201, 22, 1, 4, '12:28:00', NULL, NULL),
(1202, 23, 1, 4, '12:32:00', NULL, NULL),
(1203, 24, 1, 4, '12:34:00', NULL, NULL),
(1204, 25, 1, 4, '12:35:00', NULL, NULL),
(1205, 26, 1, 4, '12:37:00', NULL, NULL),
(1206, 27, 1, 4, '12:39:00', NULL, NULL),
(1207, 28, 1, 4, '12:41:00', NULL, NULL),
(1208, 29, 1, 4, '12:42:00', NULL, NULL),
(1209, 30, 1, 4, '12:44:00', NULL, NULL),
(1210, 31, 1, 4, '12:45:00', NULL, NULL),
(1211, 32, 1, 4, '12:49:00', NULL, NULL),
(1212, 33, 1, 4, '12:51:00', NULL, NULL),
(1213, 34, 1, 4, '12:52:00', NULL, NULL),
(1214, 35, 1, 4, '12:55:00', NULL, NULL),
(1215, 36, 1, 4, '12:57:00', NULL, NULL),
(1216, 37, 1, 4, '12:58:00', NULL, NULL),
(1217, 38, 1, 4, '13:00:00', NULL, NULL),
(1218, 39, 1, 4, '13:01:00', NULL, NULL),
(1219, 40, 1, 4, '13:03:00', NULL, NULL),
(1220, 41, 1, 4, '13:05:00', NULL, NULL),
(1221, 42, 1, 4, '13:07:00', NULL, NULL),
(1222, 43, 1, 4, '13:09:00', NULL, NULL),
(1223, 44, 1, 4, '13:13:00', NULL, NULL),
(1224, 45, 1, 4, '13:15:00', NULL, NULL),
(1225, 1, 2, 4, '11:45:00', NULL, NULL),
(1226, 2, 2, 4, '11:48:00', NULL, NULL),
(1227, 3, 2, 4, '11:51:00', NULL, NULL),
(1228, 4, 2, 4, '11:53:00', NULL, NULL),
(1229, 5, 2, 4, '11:56:00', NULL, NULL),
(1230, 6, 2, 4, '11:58:00', NULL, NULL),
(1231, 7, 2, 4, '11:59:00', NULL, NULL),
(1232, 8, 2, 4, '12:01:00', NULL, NULL),
(1233, 9, 2, 4, '12:02:00', NULL, NULL),
(1234, 10, 2, 4, '12:04:00', NULL, NULL),
(1235, 11, 2, 4, '12:05:00', NULL, NULL),
(1236, 12, 2, 4, '12:08:00', NULL, NULL),
(1237, 13, 2, 4, '12:15:00', NULL, NULL),
(1238, 14, 2, 4, '12:27:00', NULL, NULL),
(1239, 15, 2, 4, '12:32:00', NULL, NULL),
(1240, 16, 2, 4, '12:33:00', NULL, NULL),
(1241, 17, 2, 4, '12:34:00', NULL, NULL),
(1242, 18, 2, 4, '12:37:00', NULL, NULL),
(1243, 19, 2, 4, '12:39:00', NULL, NULL),
(1244, 20, 2, 4, '12:40:00', NULL, NULL),
(1245, 21, 2, 4, '12:41:00', NULL, NULL),
(1246, 22, 2, 4, '12:43:00', NULL, NULL),
(1247, 23, 2, 4, '12:47:00', NULL, NULL),
(1248, 24, 2, 4, '12:49:00', NULL, NULL),
(1249, 25, 2, 4, '12:50:00', NULL, NULL),
(1250, 26, 2, 4, '12:52:00', NULL, NULL),
(1251, 27, 2, 4, '12:54:00', NULL, NULL),
(1252, 28, 2, 4, '12:56:00', NULL, NULL),
(1253, 29, 2, 4, '12:57:00', NULL, NULL),
(1254, 30, 2, 4, '12:59:00', NULL, NULL),
(1255, 31, 2, 4, '13:00:00', NULL, NULL),
(1256, 32, 2, 4, '13:04:00', NULL, NULL),
(1257, 33, 2, 4, '13:06:00', NULL, NULL),
(1258, 34, 2, 4, '13:07:00', NULL, NULL),
(1259, 35, 2, 4, '13:10:00', NULL, NULL),
(1260, 36, 2, 4, '13:12:00', NULL, NULL),
(1261, 37, 2, 4, '13:13:00', NULL, NULL),
(1262, 38, 2, 4, '13:15:00', NULL, NULL),
(1263, 39, 2, 4, '13:16:00', NULL, NULL),
(1264, 40, 2, 4, '13:18:00', NULL, NULL),
(1265, 41, 2, 4, '13:20:00', NULL, NULL),
(1266, 42, 2, 4, '13:22:00', NULL, NULL),
(1267, 43, 2, 4, '13:24:00', NULL, NULL),
(1268, 44, 2, 4, '13:28:00', NULL, NULL),
(1269, 45, 2, 4, '13:30:00', NULL, NULL),
(1270, 1, 3, 4, '12:00:00', NULL, NULL),
(1271, 2, 3, 4, '12:03:00', NULL, NULL),
(1272, 3, 3, 4, '12:06:00', NULL, NULL),
(1273, 4, 3, 4, '12:08:00', NULL, NULL),
(1274, 5, 3, 4, '12:11:00', NULL, NULL),
(1275, 6, 3, 4, '12:13:00', NULL, NULL),
(1276, 7, 3, 4, '12:14:00', NULL, NULL),
(1277, 8, 3, 4, '12:16:00', NULL, NULL),
(1278, 9, 3, 4, '12:17:00', NULL, NULL),
(1279, 10, 3, 4, '12:19:00', NULL, NULL),
(1280, 11, 3, 4, '12:20:00', NULL, NULL),
(1281, 12, 3, 4, '12:23:00', NULL, NULL),
(1282, 13, 3, 4, '12:30:00', NULL, NULL),
(1283, 14, 3, 4, '12:42:00', NULL, NULL),
(1284, 15, 3, 4, '12:47:00', NULL, NULL),
(1285, 16, 3, 4, '12:48:00', NULL, NULL),
(1286, 17, 3, 4, '12:49:00', NULL, NULL),
(1287, 18, 3, 4, '12:52:00', NULL, NULL),
(1288, 19, 3, 4, '12:54:00', NULL, NULL),
(1289, 20, 3, 4, '12:55:00', NULL, NULL),
(1290, 21, 3, 4, '12:56:00', NULL, NULL),
(1291, 22, 3, 4, '12:58:00', NULL, NULL),
(1292, 23, 3, 4, '13:02:00', NULL, NULL),
(1293, 24, 3, 4, '13:04:00', NULL, NULL),
(1294, 25, 3, 4, '13:05:00', NULL, NULL),
(1295, 26, 3, 4, '13:07:00', NULL, NULL),
(1296, 27, 3, 4, '13:09:00', NULL, NULL),
(1297, 28, 3, 4, '13:11:00', NULL, NULL),
(1298, 29, 3, 4, '13:12:00', NULL, NULL),
(1299, 30, 3, 4, '13:14:00', NULL, NULL),
(1300, 31, 3, 4, '13:15:00', NULL, NULL),
(1301, 32, 3, 4, '13:19:00', NULL, NULL),
(1302, 33, 3, 4, '13:21:00', NULL, NULL),
(1303, 34, 3, 4, '13:22:00', NULL, NULL),
(1304, 35, 3, 4, '13:25:00', NULL, NULL),
(1305, 36, 3, 4, '13:27:00', NULL, NULL),
(1306, 37, 3, 4, '13:28:00', NULL, NULL),
(1307, 38, 3, 4, '13:30:00', NULL, NULL),
(1308, 39, 3, 4, '13:31:00', NULL, NULL),
(1309, 40, 3, 4, '13:33:00', NULL, NULL),
(1310, 41, 3, 4, '13:35:00', NULL, NULL),
(1311, 42, 3, 4, '13:37:00', NULL, NULL),
(1312, 43, 3, 4, '13:39:00', NULL, NULL),
(1313, 44, 3, 4, '13:43:00', NULL, NULL),
(1314, 45, 3, 4, '13:45:00', NULL, NULL),
(1315, 1, 1, 5, '13:30:00', NULL, NULL),
(1316, 2, 1, 5, '13:33:00', NULL, NULL),
(1317, 3, 1, 5, '13:36:00', NULL, NULL),
(1318, 4, 1, 5, '13:38:00', NULL, NULL),
(1319, 5, 1, 5, '13:41:00', NULL, NULL),
(1320, 6, 1, 5, '13:43:00', NULL, NULL),
(1321, 7, 1, 5, '13:44:00', NULL, NULL),
(1322, 8, 1, 5, '13:46:00', NULL, NULL),
(1323, 9, 1, 5, '13:47:00', NULL, NULL),
(1324, 10, 1, 5, '13:49:00', NULL, NULL),
(1325, 11, 1, 5, '13:50:00', NULL, NULL),
(1326, 12, 1, 5, '13:53:00', NULL, NULL),
(1327, 13, 1, 5, '14:00:00', NULL, NULL),
(1328, 14, 1, 5, '14:12:00', NULL, NULL),
(1329, 15, 1, 5, '14:17:00', NULL, NULL),
(1330, 16, 1, 5, '14:18:00', NULL, NULL),
(1331, 17, 1, 5, '14:19:00', NULL, NULL),
(1332, 18, 1, 5, '14:22:00', NULL, NULL),
(1333, 19, 1, 5, '14:24:00', NULL, NULL),
(1334, 20, 1, 5, '14:25:00', NULL, NULL),
(1335, 21, 1, 5, '14:26:00', NULL, NULL),
(1336, 22, 1, 5, '14:28:00', NULL, NULL),
(1337, 23, 1, 5, '14:32:00', NULL, NULL),
(1338, 24, 1, 5, '14:34:00', NULL, NULL),
(1339, 25, 1, 5, '14:35:00', NULL, NULL),
(1340, 26, 1, 5, '14:37:00', NULL, NULL),
(1341, 27, 1, 5, '14:39:00', NULL, NULL),
(1342, 28, 1, 5, '14:41:00', NULL, NULL),
(1343, 29, 1, 5, '14:42:00', NULL, NULL),
(1344, 30, 1, 5, '14:44:00', NULL, NULL),
(1345, 31, 1, 5, '14:45:00', NULL, NULL),
(1346, 32, 1, 5, '14:49:00', NULL, NULL),
(1347, 33, 1, 5, '14:51:00', NULL, NULL),
(1348, 34, 1, 5, '14:52:00', NULL, NULL),
(1349, 35, 1, 5, '14:55:00', NULL, NULL),
(1350, 36, 1, 5, '14:57:00', NULL, NULL),
(1351, 37, 1, 5, '14:58:00', NULL, NULL),
(1352, 38, 1, 5, '15:00:00', NULL, NULL),
(1353, 39, 1, 5, '15:01:00', NULL, NULL),
(1354, 40, 1, 5, '15:03:00', NULL, NULL),
(1355, 41, 1, 5, '15:05:00', NULL, NULL),
(1356, 42, 1, 5, '15:07:00', NULL, NULL),
(1357, 43, 1, 5, '15:09:00', NULL, NULL),
(1358, 44, 1, 5, '15:13:00', NULL, NULL),
(1359, 45, 1, 5, '15:15:00', NULL, NULL),
(1360, 1, 2, 5, '13:45:00', NULL, NULL),
(1361, 2, 2, 5, '13:48:00', NULL, NULL),
(1362, 3, 2, 5, '13:51:00', NULL, NULL),
(1363, 4, 2, 5, '13:53:00', NULL, NULL),
(1364, 5, 2, 5, '13:56:00', NULL, NULL),
(1365, 6, 2, 5, '13:58:00', NULL, NULL),
(1366, 7, 2, 5, '13:59:00', NULL, NULL),
(1367, 8, 2, 5, '14:01:00', NULL, NULL),
(1368, 9, 2, 5, '14:02:00', NULL, NULL),
(1369, 10, 2, 5, '14:04:00', NULL, NULL),
(1370, 11, 2, 5, '14:05:00', NULL, NULL),
(1371, 12, 2, 5, '14:08:00', NULL, NULL),
(1372, 13, 2, 5, '14:15:00', NULL, NULL),
(1373, 14, 2, 5, '14:27:00', NULL, NULL),
(1374, 15, 2, 5, '14:32:00', NULL, NULL),
(1375, 16, 2, 5, '14:33:00', NULL, NULL),
(1376, 17, 2, 5, '14:34:00', NULL, NULL),
(1377, 18, 2, 5, '14:37:00', NULL, NULL),
(1378, 19, 2, 5, '14:39:00', NULL, NULL),
(1379, 20, 2, 5, '14:40:00', NULL, NULL),
(1380, 21, 2, 5, '14:41:00', NULL, NULL),
(1381, 22, 2, 5, '14:43:00', NULL, NULL),
(1382, 23, 2, 5, '14:47:00', NULL, NULL),
(1383, 24, 2, 5, '14:49:00', NULL, NULL),
(1384, 25, 2, 5, '14:50:00', NULL, NULL),
(1385, 26, 2, 5, '14:52:00', NULL, NULL),
(1386, 27, 2, 5, '14:54:00', NULL, NULL),
(1387, 28, 2, 5, '14:56:00', NULL, NULL),
(1388, 29, 2, 5, '14:57:00', NULL, NULL),
(1389, 30, 2, 5, '14:59:00', NULL, NULL),
(1390, 31, 2, 5, '15:00:00', NULL, NULL),
(1391, 32, 2, 5, '15:04:00', NULL, NULL),
(1392, 33, 2, 5, '15:06:00', NULL, NULL),
(1393, 34, 2, 5, '15:07:00', NULL, NULL),
(1394, 35, 2, 5, '15:10:00', NULL, NULL),
(1395, 36, 2, 5, '15:12:00', NULL, NULL),
(1396, 37, 2, 5, '15:13:00', NULL, NULL),
(1397, 38, 2, 5, '15:15:00', NULL, NULL),
(1398, 39, 2, 5, '15:16:00', NULL, NULL),
(1399, 40, 2, 5, '15:18:00', NULL, NULL),
(1400, 41, 2, 5, '15:20:00', NULL, NULL),
(1401, 42, 2, 5, '15:22:00', NULL, NULL),
(1402, 43, 2, 5, '15:24:00', NULL, NULL),
(1403, 44, 2, 5, '15:28:00', NULL, NULL),
(1404, 45, 2, 5, '15:30:00', NULL, NULL),
(1405, 1, 3, 5, '14:00:00', NULL, NULL),
(1406, 2, 3, 5, '14:03:00', NULL, NULL),
(1407, 3, 3, 5, '14:06:00', NULL, NULL),
(1408, 4, 3, 5, '14:08:00', NULL, NULL),
(1409, 5, 3, 5, '14:11:00', NULL, NULL),
(1410, 6, 3, 5, '14:13:00', NULL, NULL),
(1411, 7, 3, 5, '14:14:00', NULL, NULL),
(1412, 8, 3, 5, '14:16:00', NULL, NULL),
(1413, 9, 3, 5, '14:17:00', NULL, NULL),
(1414, 10, 3, 5, '14:19:00', NULL, NULL),
(1415, 11, 3, 5, '14:20:00', NULL, NULL),
(1416, 12, 3, 5, '14:23:00', NULL, NULL),
(1417, 13, 3, 5, '14:30:00', NULL, NULL),
(1418, 14, 3, 5, '14:42:00', NULL, NULL),
(1419, 15, 3, 5, '14:47:00', NULL, NULL),
(1420, 16, 3, 5, '14:48:00', NULL, NULL),
(1421, 17, 3, 5, '14:49:00', NULL, NULL),
(1422, 18, 3, 5, '14:52:00', NULL, NULL),
(1423, 19, 3, 5, '14:54:00', NULL, NULL),
(1424, 20, 3, 5, '14:55:00', NULL, NULL),
(1425, 21, 3, 5, '14:56:00', NULL, NULL),
(1426, 22, 3, 5, '14:58:00', NULL, NULL),
(1427, 23, 3, 5, '15:02:00', NULL, NULL),
(1428, 24, 3, 5, '15:04:00', NULL, NULL),
(1429, 25, 3, 5, '15:05:00', NULL, NULL),
(1430, 26, 3, 5, '15:07:00', NULL, NULL),
(1431, 27, 3, 5, '15:09:00', NULL, NULL),
(1432, 28, 3, 5, '15:11:00', NULL, NULL),
(1433, 29, 3, 5, '15:12:00', NULL, NULL),
(1434, 30, 3, 5, '15:14:00', NULL, NULL),
(1435, 31, 3, 5, '15:15:00', NULL, NULL),
(1436, 32, 3, 5, '15:19:00', NULL, NULL),
(1437, 33, 3, 5, '15:21:00', NULL, NULL),
(1438, 34, 3, 5, '15:22:00', NULL, NULL),
(1439, 35, 3, 5, '15:25:00', NULL, NULL),
(1440, 36, 3, 5, '15:27:00', NULL, NULL),
(1441, 37, 3, 5, '15:28:00', NULL, NULL),
(1442, 38, 3, 5, '15:30:00', NULL, NULL),
(1443, 39, 3, 5, '15:31:00', NULL, NULL),
(1444, 40, 3, 5, '15:33:00', NULL, NULL),
(1445, 41, 3, 5, '15:35:00', NULL, NULL),
(1446, 42, 3, 5, '15:37:00', NULL, NULL),
(1447, 43, 3, 5, '15:39:00', NULL, NULL),
(1448, 44, 3, 5, '15:43:00', NULL, NULL),
(1449, 45, 3, 5, '15:45:00', NULL, NULL),
(1450, 1, 1, 6, '15:30:00', NULL, NULL),
(1451, 2, 1, 6, '15:33:00', NULL, NULL),
(1452, 3, 1, 6, '15:36:00', NULL, NULL),
(1453, 4, 1, 6, '15:38:00', NULL, NULL),
(1454, 5, 1, 6, '15:41:00', NULL, NULL),
(1455, 6, 1, 6, '15:43:00', NULL, NULL),
(1456, 7, 1, 6, '15:44:00', NULL, NULL),
(1457, 8, 1, 6, '15:46:00', NULL, NULL),
(1458, 9, 1, 6, '15:47:00', NULL, NULL),
(1459, 10, 1, 6, '15:49:00', NULL, NULL),
(1460, 11, 1, 6, '15:50:00', NULL, NULL),
(1461, 12, 1, 6, '15:53:00', NULL, NULL),
(1462, 13, 1, 6, '16:00:00', NULL, NULL),
(1463, 14, 1, 6, '16:12:00', NULL, NULL),
(1464, 15, 1, 6, '16:17:00', NULL, NULL),
(1465, 16, 1, 6, '16:18:00', NULL, NULL),
(1466, 17, 1, 6, '16:19:00', NULL, NULL),
(1467, 18, 1, 6, '16:22:00', NULL, NULL),
(1468, 19, 1, 6, '16:24:00', NULL, NULL),
(1469, 20, 1, 6, '16:25:00', NULL, NULL),
(1470, 21, 1, 6, '16:26:00', NULL, NULL),
(1471, 22, 1, 6, '16:28:00', NULL, NULL),
(1472, 23, 1, 6, '16:32:00', NULL, NULL),
(1473, 24, 1, 6, '16:34:00', NULL, NULL),
(1474, 25, 1, 6, '16:35:00', NULL, NULL),
(1475, 26, 1, 6, '16:37:00', NULL, NULL),
(1476, 27, 1, 6, '16:39:00', NULL, NULL),
(1477, 28, 1, 6, '16:41:00', NULL, NULL),
(1478, 29, 1, 6, '16:42:00', NULL, NULL),
(1479, 30, 1, 6, '16:44:00', NULL, NULL),
(1480, 31, 1, 6, '16:45:00', NULL, NULL),
(1481, 32, 1, 6, '16:49:00', NULL, NULL),
(1482, 33, 1, 6, '16:51:00', NULL, NULL),
(1483, 34, 1, 6, '16:52:00', NULL, NULL),
(1484, 35, 1, 6, '16:55:00', NULL, NULL),
(1485, 36, 1, 6, '16:57:00', NULL, NULL),
(1486, 37, 1, 6, '16:58:00', NULL, NULL),
(1487, 38, 1, 6, '17:00:00', NULL, NULL),
(1488, 39, 1, 6, '17:01:00', NULL, NULL),
(1489, 40, 1, 6, '17:03:00', NULL, NULL),
(1490, 41, 1, 6, '17:05:00', NULL, NULL),
(1491, 42, 1, 6, '17:07:00', NULL, NULL),
(1492, 43, 1, 6, '17:09:00', NULL, NULL),
(1493, 44, 1, 6, '17:13:00', NULL, NULL),
(1494, 45, 1, 6, '17:15:00', NULL, NULL),
(1495, 1, 2, 6, '15:45:00', NULL, NULL),
(1496, 2, 2, 6, '15:48:00', NULL, NULL),
(1497, 3, 2, 6, '15:51:00', NULL, NULL),
(1498, 4, 2, 6, '15:53:00', NULL, NULL),
(1499, 5, 2, 6, '15:56:00', NULL, NULL),
(1500, 6, 2, 6, '15:58:00', NULL, NULL),
(1501, 7, 2, 6, '15:59:00', NULL, NULL),
(1502, 8, 2, 6, '16:01:00', NULL, NULL),
(1503, 9, 2, 6, '16:02:00', NULL, NULL),
(1504, 10, 2, 6, '16:04:00', NULL, NULL),
(1505, 11, 2, 6, '16:05:00', NULL, NULL),
(1506, 12, 2, 6, '16:08:00', NULL, NULL),
(1507, 13, 2, 6, '16:15:00', NULL, NULL),
(1508, 14, 2, 6, '16:27:00', NULL, NULL),
(1509, 15, 2, 6, '16:32:00', NULL, NULL),
(1510, 16, 2, 6, '16:33:00', NULL, NULL),
(1511, 17, 2, 6, '16:34:00', NULL, NULL),
(1512, 18, 2, 6, '16:37:00', NULL, NULL),
(1513, 19, 2, 6, '16:39:00', NULL, NULL),
(1514, 20, 2, 6, '16:40:00', NULL, NULL),
(1515, 21, 2, 6, '16:41:00', NULL, NULL),
(1516, 22, 2, 6, '16:43:00', NULL, NULL),
(1517, 23, 2, 6, '16:47:00', NULL, NULL),
(1518, 24, 2, 6, '16:49:00', NULL, NULL),
(1519, 25, 2, 6, '16:50:00', NULL, NULL),
(1520, 26, 2, 6, '16:52:00', NULL, NULL),
(1521, 27, 2, 6, '16:54:00', NULL, NULL),
(1522, 28, 2, 6, '16:56:00', NULL, NULL),
(1523, 29, 2, 6, '16:57:00', NULL, NULL),
(1524, 30, 2, 6, '16:59:00', NULL, NULL),
(1525, 31, 2, 6, '17:00:00', NULL, NULL),
(1526, 32, 2, 6, '17:04:00', NULL, NULL),
(1527, 33, 2, 6, '17:06:00', NULL, NULL),
(1528, 34, 2, 6, '17:07:00', NULL, NULL),
(1529, 35, 2, 6, '17:10:00', NULL, NULL),
(1530, 36, 2, 6, '17:12:00', NULL, NULL),
(1531, 37, 2, 6, '17:13:00', NULL, NULL),
(1532, 38, 2, 6, '17:15:00', NULL, NULL),
(1533, 39, 2, 6, '17:16:00', NULL, NULL),
(1534, 40, 2, 6, '17:18:00', NULL, NULL),
(1535, 41, 2, 6, '17:20:00', NULL, NULL),
(1536, 42, 2, 6, '17:22:00', NULL, NULL),
(1537, 43, 2, 6, '17:24:00', NULL, NULL),
(1538, 44, 2, 6, '17:28:00', NULL, NULL),
(1539, 45, 2, 6, '17:30:00', NULL, NULL),
(1540, 1, 3, 6, '16:00:00', NULL, NULL),
(1541, 2, 3, 6, '16:03:00', NULL, NULL),
(1542, 3, 3, 6, '16:06:00', NULL, NULL),
(1543, 4, 3, 6, '16:08:00', NULL, NULL),
(1544, 5, 3, 6, '16:11:00', NULL, NULL),
(1545, 6, 3, 6, '16:13:00', NULL, NULL),
(1546, 7, 3, 6, '16:14:00', NULL, NULL),
(1547, 8, 3, 6, '16:16:00', NULL, NULL),
(1548, 9, 3, 6, '16:17:00', NULL, NULL),
(1549, 10, 3, 6, '16:19:00', NULL, NULL),
(1550, 11, 3, 6, '16:20:00', NULL, NULL),
(1551, 12, 3, 6, '16:23:00', NULL, NULL),
(1552, 13, 3, 6, '16:30:00', NULL, NULL),
(1553, 14, 3, 6, '16:42:00', NULL, NULL),
(1554, 15, 3, 6, '16:47:00', NULL, NULL),
(1555, 16, 3, 6, '16:48:00', NULL, NULL),
(1556, 17, 3, 6, '16:49:00', NULL, NULL),
(1557, 18, 3, 6, '16:52:00', NULL, NULL),
(1558, 19, 3, 6, '16:54:00', NULL, NULL),
(1559, 20, 3, 6, '16:55:00', NULL, NULL),
(1560, 21, 3, 6, '16:56:00', NULL, NULL),
(1561, 22, 3, 6, '16:58:00', NULL, NULL),
(1562, 23, 3, 6, '17:02:00', NULL, NULL),
(1563, 24, 3, 6, '17:04:00', NULL, NULL),
(1564, 25, 3, 6, '17:05:00', NULL, NULL),
(1565, 26, 3, 6, '17:07:00', NULL, NULL),
(1566, 27, 3, 6, '17:09:00', NULL, NULL),
(1567, 28, 3, 6, '17:11:00', NULL, NULL),
(1568, 29, 3, 6, '17:12:00', NULL, NULL),
(1569, 30, 3, 6, '17:14:00', NULL, NULL),
(1570, 31, 3, 6, '17:15:00', NULL, NULL),
(1571, 32, 3, 6, '17:19:00', NULL, NULL),
(1572, 33, 3, 6, '17:21:00', NULL, NULL),
(1573, 34, 3, 6, '17:22:00', NULL, NULL),
(1574, 35, 3, 6, '17:25:00', NULL, NULL),
(1575, 36, 3, 6, '17:27:00', NULL, NULL),
(1576, 37, 3, 6, '17:28:00', NULL, NULL),
(1577, 38, 3, 6, '17:30:00', NULL, NULL),
(1578, 39, 3, 6, '17:31:00', NULL, NULL),
(1579, 40, 3, 6, '17:33:00', NULL, NULL),
(1580, 41, 3, 6, '17:35:00', NULL, NULL),
(1581, 42, 3, 6, '17:37:00', NULL, NULL),
(1582, 43, 3, 6, '17:39:00', NULL, NULL),
(1583, 44, 3, 6, '17:43:00', NULL, NULL),
(1584, 45, 3, 6, '17:45:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_angkutan`
--

CREATE TABLE `jenis_angkutan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_jenis` varchar(255) NOT NULL,
  `nama_jenis` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis_angkutan`
--

INSERT INTO `jenis_angkutan` (`id`, `kode_jenis`, `nama_jenis`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'AKAP', 'Antar Kota Antar Provinsi', 'Layanan angkutan yang melayani rute antar kota yang berbeda provinsi', NULL, NULL),
(2, 'AKDP', 'Antar Kota Dalam Provinsi', 'Layanan angkutan yang melayani rute antar kota dalam satu provinsi', NULL, NULL),
(3, 'ANGKOT', 'Angkutan Kota', 'Layanan angkutan umum dengan rute tetap dalam wilayah kota Cirebon', NULL, NULL),
(4, 'BRT', 'Bus Rapid Transit', 'Sistem transportasi bus dengan jalur khusus untuk meningkatkan kecepatan dan efisiensi', NULL, NULL),
(5, 'SHUTTLE', 'Shuttle', 'Layanan antar-jemput dengan jadwal tetap menggunakan kendaraan berkapasitas sedang yang menghubungkan kota-kota tertentu', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_04_16_130410_create_jenis_angkutan_table', 1),
(6, '2025_04_16_130656_create_akap_tujuan_table', 1),
(7, '2025_04_16_131509_create_akap_jam_table', 1),
(8, '2025_04_16_132412_create_akdp_tujuan_table', 1),
(9, '2025_04_16_132456_create_akdp_jam_table', 1),
(10, '2025_04_16_132925_create_nama_jalan_table', 1),
(11, '2025_04_16_132953_create_brt_checkpoint_table', 1),
(12, '2025_04_16_133544_create_brt_rit_table', 1),
(13, '2025_04_16_135011_create_angkotan_table', 1),
(14, '2025_04_16_135229_create_shuttle_tujuan_table', 1),
(15, '2025_04_16_135329_create_shuttle_jam_table', 1),
(16, '2025_04_21_072111_create_akap_table', 2),
(17, '2025_04_21_072603_create_akap_table', 3),
(18, '2025_04_21_125849_create_akdp_table', 4),
(19, '2025_04_21_235345_create_angkot_table', 5),
(20, '2025_04_22_004535_create_halte_brt_table', 6),
(21, '2025_04_22_004603_create_jadwal_brt_table', 6),
(22, '2025_04_22_011530_create_shuttles_table', 7),
(23, '2025_04_22_011857_create_shuttles_table', 8),
(24, '2025_04_22_012013_create_shuttles_table', 9),
(25, '2025_05_23_125845_create_news_categories_table', 10),
(26, '2025_05_23_125846_create_news_articles_table', 10),
(27, '2025_05_23_125847_create_news_tags_table', 10),
(28, '2025_05_23_125849_create_article_tags_table', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `news_articles`
--

CREATE TABLE `news_articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `views_count` int(11) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `news_articles`
--

INSERT INTO `news_articles` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category_id`, `user_id`, `status`, `is_featured`, `views_count`, `published_at`, `created_at`, `updated_at`) VALUES
(5, 'Bus Rapid Transit Cirebon', 'bus-rapid-transit-cirebon', 'Bus Rapid Transit Cirebon adalah layanan bus untuk melayani dalam kota', 'Bus Raya Terpadu atau Angkutan Massal Berbasis Jalan adalah sistem transit massal berbasis bus yang memberikan mobilitas cepat, nyaman dan berbiaya rendah dalam pelayanannya sebagai angkutan dalam perkotaan.', 'news-images/5t8cXX4GlulrAP20Vf6xKra0767Pf853vZcx6efq.jpg', 6, 1, 'draft', 0, 0, NULL, '2025-05-24 00:35:18', '2025-05-24 00:35:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `news_categories`
--

CREATE TABLE `news_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#007bff',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `news_categories`
--

INSERT INTO `news_categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'BRT', 'brt', 'BRT adalah transportasi untuk layanan dalam kota', '#007bff', 1, '2025-05-24 00:33:59', '2025-05-24 00:33:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `news_tags`
--

CREATE TABLE `news_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `news_tags`
--

INSERT INTO `news_tags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Dishub', 'dishub', '2025-05-24 00:32:37', '2025-05-24 00:32:37'),
(2, 'Cirebon', 'cirebon', '2025-05-24 00:32:54', '2025-05-24 00:32:54'),
(3, 'SIWULAN', 'siwulan', '2025-05-24 00:33:00', '2025-05-24 00:33:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `shuttles`
--

CREATE TABLE `shuttles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_shuttle` varchar(255) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `waktu_keberangkatan` varchar(255) NOT NULL,
  `harga_tiket` int(11) NOT NULL,
  `kontak_po` varchar(255) DEFAULT NULL,
  `ket` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shuttles`
--

INSERT INTO `shuttles` (`id`, `nama_shuttle`, `tujuan`, `waktu_keberangkatan`, `harga_tiket`, `kontak_po`, `ket`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'Bhineka', 'Cirebon - Pasteur via Cisumdawu', '05.00 - 21.00', 120000, '082120416800', '*setiap 1 jam sekali', 'Jl. Pilang Raya No.587, Pilangsari, Kec. Kedawung, Kabupaten Cirebon', NULL, NULL),
(2, 'Bhineka', 'Cirebon - Cikini', '04.00 - 06.00 - 09.00 - 11.00 - 13.00 - 15.00 - 17.00 - 19.00 - 20.15 - 22.00', 185000, '082120416800', '', 'Jl. Pilang Raya No.587, Pilangsari, Kec. Kedawung, Kabupaten Cirebon', NULL, NULL),
(3, 'Bhineka', 'Cirebon - Cawang', '05.00 - 10.00 - 14.00 - 16.00 - 21.00', 185000, '082120416800', '*Jadwal sewaktu-waktu dapat berubah*', 'Jl. Pilang Raya No.587, Pilangsari, Kec. Kedawung, Kabupaten Cirebon', NULL, NULL),
(4, 'Sahabat', 'Cirebon - Cikini', '04.00 - 06.00 - 09.00 - 11.00 - 13.00 - 15.00 - 17.00 - 19.00 - 20.15 - 22.00', 95000, '', '', 'Jl. Ahmad Yani No.61, Kecapi, Kec. Harjamukti, Kota Cirebon', NULL, NULL),
(5, 'Sahabat', 'Cirebon - Cawang', '05.00 - 10.00 - 14.00 - 16.00 - 21.00', 110000, '', '', 'Jl. Ahmad Yani No.61, Kecapi, Kec. Harjamukti, Kota Cirebon', NULL, NULL),
(6, 'Connex', 'Cirebon - Semarang', '05.00 - 08.00 - 13.30 - 15.30 - 18.00 - 21.30', 165000, '08170888666', '', 'Jl. DR. Cipto Mangunkusumo No.105, Pekiringan, Kec. Kesambi, Kota Cirebon', NULL, NULL),
(7, 'Connex', 'Cirebon - Bandung', '05.00 - 11.30 - 15.00 - 17.30', 115000, '08170888666', '', 'Jl. DR. Cipto Mangunkusumo No.105, Pekiringan, Kec. Kesambi, Kota Cirebon', NULL, NULL),
(8, 'Connex', 'Cirebon - salatiga', '08.00 - 15.30 - 21.30', 230000, '08170888666', '', 'Jl. DR. Cipto Mangunkusumo No.105, Pekiringan, Kec. Kesambi, Kota Cirebon', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'admin@gmail.com', 'admin', NULL, '$2y$12$HPmrUCUixojTokrGxLhVl.Wxa4mX2uW/hZb4ArafRGWZyNU9dWah6', NULL, NULL, '2025-05-24 01:20:51'),
(2, 'User', 'user', 'user@gmail.com', 'user', NULL, '$2y$12$E1fHDqzlDvzr0E2hoNWUyOaWE2nyryUlgZJlo2qf3ql08XsbVATCS', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `akap`
--
ALTER TABLE `akap`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `akdp`
--
ALTER TABLE `akdp`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `angkot`
--
ALTER TABLE `angkot`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `article_tags`
--
ALTER TABLE `article_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article_tags_news_article_id_news_tag_id_unique` (`news_article_id`,`news_tag_id`),
  ADD KEY `article_tags_news_tag_id_foreign` (`news_tag_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `halte_brt`
--
ALTER TABLE `halte_brt`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lokasi_pemberhentian_bus` (`lokasi_pemberhentian_bus`);

--
-- Indeks untuk tabel `jadwal_brt`
--
ALTER TABLE `jadwal_brt`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jadwal_brt_halte_id_nomor_bus_nomor_rute_unique` (`halte_id`,`nomor_bus`,`nomor_rute`);

--
-- Indeks untuk tabel `jenis_angkutan`
--
ALTER TABLE `jenis_angkutan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `news_articles`
--
ALTER TABLE `news_articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_articles_slug_unique` (`slug`),
  ADD KEY `news_articles_category_id_foreign` (`category_id`),
  ADD KEY `news_articles_user_id_foreign` (`user_id`),
  ADD KEY `news_articles_status_published_at_index` (`status`,`published_at`),
  ADD KEY `news_articles_is_featured_index` (`is_featured`);

--
-- Indeks untuk tabel `news_categories`
--
ALTER TABLE `news_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `news_tags`
--
ALTER TABLE `news_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_tags_slug_unique` (`slug`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `shuttles`
--
ALTER TABLE `shuttles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `akap`
--
ALTER TABLE `akap`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT untuk tabel `akdp`
--
ALTER TABLE `akdp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `angkot`
--
ALTER TABLE `angkot`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `article_tags`
--
ALTER TABLE `article_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `halte_brt`
--
ALTER TABLE `halte_brt`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `jadwal_brt`
--
ALTER TABLE `jadwal_brt`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1596;

--
-- AUTO_INCREMENT untuk tabel `jenis_angkutan`
--
ALTER TABLE `jenis_angkutan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `news_articles`
--
ALTER TABLE `news_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `news_categories`
--
ALTER TABLE `news_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `news_tags`
--
ALTER TABLE `news_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `shuttles`
--
ALTER TABLE `shuttles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `article_tags`
--
ALTER TABLE `article_tags`
  ADD CONSTRAINT `article_tags_news_article_id_foreign` FOREIGN KEY (`news_article_id`) REFERENCES `news_articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_tags_news_tag_id_foreign` FOREIGN KEY (`news_tag_id`) REFERENCES `news_tags` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal_brt`
--
ALTER TABLE `jadwal_brt`
  ADD CONSTRAINT `jadwal_brt_halte_id_foreign` FOREIGN KEY (`halte_id`) REFERENCES `halte_brt` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `news_articles`
--
ALTER TABLE `news_articles`
  ADD CONSTRAINT `news_articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `news_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `news_articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
