-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2026 pada 22.01
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sinuratanting`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `arpels`
--

CREATE TABLE `arpels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `arpels`
--

INSERT INTO `arpels` (`id`, `title`, `image`, `order`, `created_at`, `updated_at`) VALUES
(6, 'Area Pelayanan & Sektor VTS Merak', 'area-pelayanan/Gt0IuK9lEkVLzFzt5KbfjnMi431odJgvyYl7Tjlc.png', 0, '2026-12-12 09:09:35', '2026-12-12 09:09:35'),
(7, 'Pelabuhan Dalam Area Pelayanan', 'area-pelayanan/lM3nP0xoMDwvf0f61O6cQ2VyJ3aq1zdSmEk5ukSC.png', 1, '2026-12-12 09:09:54', '2026-12-12 09:09:54'),
(8, 'Jangkauan Sensor VTS', 'area-pelayanan/wUM3zFG6BvjwrvrVkG967hhIbco7xV22CvI5gHo6.jpg', 2, '2026-12-12 09:10:23', '2026-12-12 09:10:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_phone` varchar(255) NOT NULL,
  `secondary_phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `label` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `contacts`
--

INSERT INTO `contacts` (`id`, `main_phone`, `secondary_phone`, `email`, `address`, `latitude`, `longitude`, `label`, `created_at`, `updated_at`) VALUES
(8, '+62 859 2939 0393', '+62 811 1001 1183', 'vtsmerak@gmail.com', 'Jl. Mayjend. Soetoyo No.87, Merak, Banten', -5.9312909, 105.9979362, 'Distrik Navigasi Tipe B Tanjung Priok', '2026-11-05 00:54:37', '2026-12-07 07:30:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_dasar_hukums`
--

CREATE TABLE `dokumen_dasar_hukums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `nomor_dokumen` varchar(100) DEFAULT NULL,
  `tahun` smallint(5) UNSIGNED DEFAULT NULL,
  `penerbit` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `link_eksternal` text DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dokumen_dasar_hukums`
--

INSERT INTO `dokumen_dasar_hukums` (`id`, `kategori_id`, `judul`, `nomor_dokumen`, `tahun`, `penerbit`, `deskripsi`, `file`, `link_eksternal`, `urutan`, `created_at`, `updated_at`) VALUES
(4, 1, 'Pelayaran', 'UU No.17/2008', 2008, NULL, NULL, 'dasar-hukum/YZn6c8uLTjQAMp4gUKfUtpANPcmEg0YMrFFLzsW9.pdf', NULL, 1, '2026-12-12 05:00:54', '2026-12-12 05:00:54'),
(5, 1, 'Kenavigasian', 'Nomor 5 Tahun 2020', 2020, NULL, NULL, 'dasar-hukum/Q6BJtWq6gSBTCiM7pePTs5Xt7wJU185SFC6wJcaC.pdf', NULL, 1, '2026-12-12 05:17:57', '2026-12-12 05:17:57'),
(6, 1, 'Telekomunikasi Pelayaran & Tata Kelola Lalulintas di Perairan Indonesia', 'Nomor PM 4 Tahun 2023', 2023, NULL, NULL, 'dasar-hukum/Jr8MZNoxw8SF79mjL6JECmqs686cUGNxWaQxXbra.pdf', NULL, 0, '2026-12-12 05:20:22', '2026-12-12 05:20:50'),
(7, 1, 'Tatacara Berlalu Lintas di Selat Sunda', 'KP-DJPL 188 Tahun 2022', 2022, 'Direktur Jenderal Perhubungan Laut', NULL, 'dasar-hukum/wzzYWq61yNw15tcfnH3uAWXa47TW6Rv0muNoCAfc.pdf', NULL, 0, '2026-12-12 05:22:25', '2026-12-12 05:22:25'),
(8, 1, 'Safety of Navigation, Reg. 12 - Vessel Traffic Services', 'SOLAS Convention Chapter V', NULL, NULL, NULL, 'dasar-hukum/KNIZHmDDCvXk4QdBQvasmTQBZ6fjCuOg8WSMkb75.pdf', NULL, 0, '2026-12-12 05:23:26', '2026-12-12 05:23:26'),
(9, 1, 'Guidelines for Vessel Traffic Services', 'IMO Resolution A.1158 (32)', NULL, NULL, NULL, 'dasar-hukum/OYuV9HALspXzqDQ4UXlDel5yqbDCSMwrThs5RaDo.pdf', NULL, 0, '2026-12-12 05:24:14', '2026-12-12 05:24:14'),
(10, 3, 'IALA VTS Manual', NULL, 2021, NULL, NULL, 'dasar-hukum/VuABRhzjfmw0YW9VXSKEVh5RtbWECPSWbjCgUYBd.pdf', NULL, 0, '2026-12-12 05:25:19', '2026-12-12 05:25:19'),
(11, 5, 'C0103-1', NULL, NULL, NULL, NULL, 'dasar-hukum/zHdJDgl7lswiRAMrVJFuIZZqJDeAxlat1Q28pCFw.pdf', NULL, 0, '2026-12-12 08:45:52', '2026-12-12 08:45:52'),
(12, 5, 'C0103-2', NULL, NULL, NULL, NULL, 'dasar-hukum/gurOgy6RCjY69PdaUwmh3X9er7GBzogpKMYRbTKc.pdf', NULL, 0, '2026-12-12 08:46:07', '2026-12-12 08:46:07'),
(13, 5, 'C0103-3', NULL, NULL, NULL, NULL, 'dasar-hukum/8oQJgvy1K2C43keTzHVeFc7wWUkicy5Vm2hpQdM0.pdf', NULL, 0, '2026-12-12 08:46:23', '2026-12-12 08:46:23'),
(14, 5, 'C0103-4', NULL, NULL, NULL, NULL, 'dasar-hukum/jJ0x5ej0xFcFif659vMDXqnSdON6vbhJ1ocNVWM7.pdf', NULL, 0, '2026-12-12 08:46:37', '2026-12-12 08:46:37'),
(15, 6, 'KP DJPL 188-2022', NULL, NULL, NULL, NULL, 'dasar-hukum/08dUGdF0Uww98axykCHyfn1DS7CpC9jzEsywuFAe.pdf', NULL, 0, '2026-12-12 08:48:47', '2026-12-12 08:48:47'),
(16, 9, 'KEPDIRJENLA KP.294/DJPL/2020 - 5 Mar 2020', NULL, NULL, NULL, NULL, 'dasar-hukum/5Y7qJ2y2nBtOZTf4acgxyNPVYzrc4PI5sxOlZpBl.pdf', NULL, 0, '2026-12-12 08:50:04', '2026-12-12 08:50:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `kategori_dasar_hukums`
--

CREATE TABLE `kategori_dasar_hukums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_kategori` varchar(150) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_dasar_hukums`
--

INSERT INTO `kategori_dasar_hukums` (`id`, `parent_id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Regulasi', '2026-11-05 20:40:40', '2026-11-05 20:50:11'),
(3, 4, 'Manual', '2026-11-05 20:50:22', '2026-11-05 20:53:02'),
(4, NULL, 'Standar', '2026-11-05 20:50:33', '2026-11-05 20:52:50'),
(5, 4, 'Operator, Supervisor & Instructor Competency', '2026-11-05 20:52:35', '2026-11-05 20:52:35'),
(6, 4, 'SOP', '2026-11-05 20:53:35', '2026-11-05 20:53:41'),
(9, 4, 'Standard Maintenance', '2026-12-12 04:59:23', '2026-12-12 04:59:23');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_28_040628_create_contacts_table', 2),
(5, '2026_10_29_030056_create_sosmeds_table', 3),
(6, '2026_10_29_045115_create_visi_misis_table', 4),
(7, '2026_10_29_082619_create_tata_caras_table', 5),
(8, '2026_11_02_032742_create_arpels_table', 6),
(9, '2026_11_02_043858_create_syarats_table', 7),
(10, '2026_11_05_024201_create_strukturs_table', 8),
(11, '2026_11_05_040946_create_pnbps_table', 9),
(12, '2026_11_05_043925_create_sops_table', 10),
(15, '2026_11_05_080020_create_pictures_table', 11),
(16, '2026_11_06_012801_create_kategori_dasar_hukums_table', 12),
(17, '2026_11_06_012818_create_dokumen_dasar_hukums_table', 12),
(18, '2026_11_06_065843_create_videos_table', 13);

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
-- Struktur dari tabel `pictures`
--

CREATE TABLE `pictures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `is_header` varchar(255) NOT NULL,
  `order` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pictures`
--

INSERT INTO `pictures` (`id`, `file_name`, `file`, `is_header`, `order`, `created_at`, `updated_at`) VALUES
(5, 'Logo Dinhub', 'pictures/tZITpv7QGBfJGUE0acHMCL2ZWqueaGbB5x3bkltu.png', '1', '0', '2026-12-07 07:52:13', '2026-12-07 07:52:13'),
(6, 'Logo Navigasi', 'pictures/D470x0gwwA6tmtLh7FUUJwc0E8qvHfBX63UIuqPE.png', '1', '1', '2026-12-07 07:52:35', '2026-12-07 07:52:35'),
(7, 'IALA', 'pictures/6MJkv5y947Bf7IMG30hIcwETXQqvQOjJqCefAfyr.jpg', '0', '2', '2026-12-07 08:12:25', '2026-12-07 08:12:25'),
(8, 'Optimis', 'pictures/Vb09iSkbeCn8Fz2n1PtMk5nuakjuuIoXI4XTwS9B.png', '0', '3', '2026-12-07 08:12:46', '2026-12-07 08:12:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pnbps`
--

CREATE TABLE `pnbps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pnbps`
--

INSERT INTO `pnbps` (`id`, `content`, `image`, `file`, `file_name`, `created_at`, `updated_at`) VALUES
(2, '<p>Kapal Asing dan Kapal Berbendera Indonesia dengan Standar SOLAS 1974 (&gt; GT 300 dan semua kapal penumpang tanpa memandang ukuran GT) dan perubahannya, wajib memasang dan mengaktifkan perangkat AIS Class A.</p><p>AIS Class B wajib dipasang dan diaktifkan pada kapal Berbendera Indonesia dengan ketentuan sebagai berikut:</p><ul><li>Kapal Penumpang dan Kapal Barang non Konvensi dengan ukuran paling rendah GT 35 (tiga puluh lima Gross Tonnage) yang berlayar di wilayah Perairan Indonesia.</li><li>Kapal yang Berlayar antar lintas Negara atau yang melakukan perdagangan lintas batas (barter-trade) atau kegiatan lain yang diatur dalam ketentuan peraturan Perundang-Undangan di bidang kepelabuhanan.</li><li>Kapal penangkap ikan berukuran paling rendah GT 60 (enam puluh Gross Tonnage).</li></ul>', 'pnbp/tz0LbcM37DopBZN509zewcv6abSLh0CqRdazlXDv.jpg', 'pnbp/0QXUqWGZwoRt9pnSIHrJMI46r4gSjQaOUZF9QkHI.pdf', 'SE DJPL 5 TAHUN 2024', '2026-12-12 10:36:11', '2026-12-12 10:36:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('IZ6XZsMDCCys4LXvFNYMko2T8VXTxIL2ZEFKFp8R', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI5VDc4ZFNtaWJRWTYxWlVITnhMTTNJYnAzNXpWd2tPNXIxWHpMcG13IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjcxMGQ5ZTYyMjAwNGMzYTIxYmI4N2UyODhmZWIwMjE3M2RjMmYwOGJlYmM4Yzc1MGQxZGVkNzU0OTJhMTBlMGMiLCJhbGVydCI6W119', 1797109201);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sops`
--

CREATE TABLE `sops` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sops`
--

INSERT INTO `sops` (`id`, `file_name`, `file`, `created_at`, `updated_at`) VALUES
(5, 'SOP Bersama VTS-LPS_Mei 2022', 'sop/3nsr2CL7HWDwy79HvS73YofW2YhPQqDv7Bgm6tFW.pdf', '2026-12-12 10:55:00', '2026-12-12 10:55:00'),
(6, 'SOP Kapal dari Selatan TSS', 'sop/aFdBsSlx0gVerOh8qKRMMV4qmDc4wDCnS3NI1eFc.pdf', '2026-12-12 10:55:19', '2026-12-12 10:55:19'),
(7, 'SOP Kapal dari Utara TSS', 'sop/BwvlNIEd3n1Q5BaC7tv7vjVTM9duiobYSzxzmky8.pdf', '2026-12-12 10:55:34', '2026-12-12 10:55:34'),
(8, 'SOP Kapal Tidak mengikuti Rute TSS', 'sop/BxxpRKxNDKhv03iQsPZdPrnXGoEy5e6aGrfJfb5F.pdf', '2026-12-12 10:55:49', '2026-12-12 10:55:49'),
(9, 'SOP Kapal Trouble di TSS', 'sop/OiHU2evNstecCgXxyZEJepFKQatG8gTQz2jtv8Iz.pdf', '2026-12-12 10:56:03', '2026-12-12 10:56:03'),
(10, 'SOP VTS MERAK 2022', 'sop/l5ebwtkI2iVGEcC67WlvCbQTlyMkoecZuOlQYgTs.pdf', '2026-12-12 10:56:14', '2026-12-12 10:56:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sosmeds`
--

CREATE TABLE `sosmeds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sosmeds`
--

INSERT INTO `sosmeds` (`id`, `name`, `icon`, `link`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'Whatsapp', 'fab fa-whatsapp', 'https://wa.me/6282114829973', 1, '2026-11-05 20:43:21', '2026-12-12 13:59:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `strukturs`
--

CREATE TABLE `strukturs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `strukturs`
--

INSERT INTO `strukturs` (`id`, `image`, `created_at`, `updated_at`) VALUES
(3, 'strukturs/4R1ngnap9myvauVfN8YHjolSR7NjBfRfEdpBsXnH.png', '2026-12-12 04:50:14', '2026-12-12 04:50:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `syarats`
--

CREATE TABLE `syarats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `syarats`
--

INSERT INTO `syarats` (`id`, `content`, `created_at`, `updated_at`) VALUES
(2, '<div>Kapal Asing dan Kapal Berbendera Indonesia dengan Standar SOLAS 1974 (&gt; GT 300 dan semua kapal penumpang tanpa memandang ukuran GT) dan perubahannya, wajib memasang dan mengaktifkan perangkat AIS Class A.</div><div>AIS Class B wajib dipasang dan diaktifkan pada kapal Berbendera Indonesia dengan ketentuan sebagai berikut:</div><ul><li>Kapal Penumpang dan Kapal Barang non Konvensi dengan ukuran paling rendah GT 35 (tiga puluh lima Gross Tonnage) yang berlayar di wilayah Perairan Indonesia.</li><li>Kapal yang Berlayar antar lintas Negara atau yang melakukan perdagangan lintas batas (barter-trade) atau kegiatan lain yang diatur dalam ketentuan peraturan Perundang-Undangan di bidang kepelabuhanan. </li><li>Kapal penangkap ikan berukuran paling rendah GT 60 (enam puluh Gross Tonnage).</li></ul>', '2026-11-05 00:28:23', '2026-12-12 09:47:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tata_caras`
--

CREATE TABLE `tata_caras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tata_caras`
--

INSERT INTO `tata_caras` (`id`, `content`, `created_at`, `updated_at`) VALUES
(5, '<h4 style=\"text-align: center; \" class=\"\">KEDATANGAN KE DAN KELUAR DARI AREA SUNDAREP / MERAK VTS</h4><h6 class=\"\">Sebelum Kedatangan</h6><p>Notifikasi dapat dibuat oleh kapal kepada Merak VTS melalui faksimili atau email:</p><ul><li><p>48 jam sebelum kedatangan; atau</p></li><li><p>Tidak lebih lambat dari waktu keberangkatan dari pelabuhan sebelumnya jika pelayaran kurang dari 48 jam.</p></li></ul><p>Informasi yang diberikan meliputi:</p><ol start=\"1\"><li><p>Nama dan tanda panggil.</p></li><li><p>Posisi.</p></li><li><p>Pelabuhan terakhir.</p></li><li><p>Pelabuhan tujuan.</p></li><li><p>ETA di batas wilayah operasi Merak VTS.</p></li><li><p>Draft terdalam (dalam meter).</p></li><li><p>Panjang keseluruhan (dalam meter).</p></li><li><p>Kargo.</p></li><li><p>Deskripsi kerusakan dan/atau defisiensi.</p></li><li><p>Deskripsi barang berbahaya.</p></li><li><p>Jumlah penumpang, dan bila kapal penumpang jumlah penumpang asing dan lokal.</p></li><li><p>Nama agen.</p></li><li><p>Informasi lainnya yang relevan.</p></li></ol><h6 class=\"\">Konfirmasi Kedatangan</h6><p>Pemberitahuan harus disampaikan melalui VHF pada frekuensi sektor yang sesuai ketika keluar wilayah operasi Merak VTS dan ketika keluar TSS.</p><p>Informasi yang disediakan:</p><ol start=\"1\"><li><p>Nama dan tanda panggil.</p></li><li><p>Posisi.</p></li><li><p>Pelabuhan tujuan atau wilayah labuh jangkar.</p></li><li><p>Informasi lain yang relevan.</p></li></ol><h4 style=\"text-align: center; \" class=\"\">KAPAL YANG TRANSIT DI WILAYAH OPERASI VTS</h4><h6 class=\"\">Semua Kapal yang Melintas (Transit) Wilayah Kerja Merak VTS</h6><p>Semua kapal yang melintas (transit) di wilayah kerja operasi Merak VTS dianjurkan berpartisipasi dalam VTS/SRS dan memenuhi aturan hukum serta ketentuan lokal dan nasional.</p><p>Bila kapal gagal berpartisipasi, lanjutkan pemantauan gerak kapal tersebut untuk menentukan posisi atau pengaruhnya lebih lanjut terhadap pola lalu lintas atau gerak kapal-kapal lainnya.</p><p>Bila kapal tersebut mempengaruhi lalu lintas lainnya, maka staf VTS harus mengupayakan untuk membangun kontak radio, mencari tahu maksud nahkoda, serta memberikan informasi, saran, peringatan, atau instruksi sebagaimana diperlukan untuk menghindari kemungkinan terjadinya situasi yang berbahaya.</p><p>Bila kontak radio dengan kapal yang tidak berpartisipasi tersebut tidak mungkin dilakukan dan bila gerak kapal tersebut menyebabkan risiko terhadap lalu lintas kapal atau keselamatan dan keamanan pelabuhan secara umum, maka gunakan semua sarana yang tersedia untuk menegakkan pemenuhan aturan.</p><p>Melaporkan adanya ketidaksesuaian atau pelanggaran terhadap hukum dan aturan yang berlaku kepada otoritas yang tepat. Membuat Laporan Pelanggaran bila kapal tidak memenuhi ketentuan (Formulir A-7).</p><p>Kapal harus diidentifikasi atau pelanggaran sebanyak mungkin menggunakan metode-metode di bawah ini sebagaimana diperlukan:</p><ol start=\"1\"><li><p>Membandingkan lintasan hasil pantauan radar dan kecepatannya dengan informasi mengenai kapal tersebut.</p></li><li><p>Berdasarkan AIS atau radio VHF.</p></li><li><p>Informasi dari basis data mengenai jadwal pergerakan kapal di pelabuhan atau wilayah labuh jangkar.</p></li><li><p>Laporan dari kapal lain berdasarkan pandangan dan identifikasi visual.</p></li><li><p>Konfirmasi dengan CCTV bila ada.</p></li><li><p>Konfirmasi visual bila dapat terlihat.</p></li></ol><h4 style=\"text-align: center; \" class=\"\">Kapal yang Dipersyaratkan untuk Menggunakan TSS</h4><p>Untuk memenuhi Rule 10 of COLREGS, kapal yang berpartisipasi dalam TSS Selat Sunda harus:</p><ol start=\"1\"><li><p>Berlayar di dalam jalur lalu-lintas yang sesuai dengan arah lalu-lintas umum untuk jalur itu.</p></li><li><p>Sedapat mungkin tetap bebas dari garis pemisah atau zona pemisah lalu-lintas.</p></li><li><p>Jalur lalu-lintas dimasuki atau ditinggalkan pada umumnya dari ujung jalur, tetapi bilamana tindakan memasuki atau meninggalkan jalur itu dilakukan dari salah satu sisi, tindakan itu harus dilakukan sedemikian rupa hingga membentuk sebuah sudut yang sekecil-kecilnya terhadap arah arus lalu-lintas umum.</p></li><li><p>Sedapat mungkin, kapal harus menghindari memotong jalur-jalur lalu lintas, tetapi jika terpaksa melakukannya, harus memotong arah arus lalu lintas umum dengan sudut yang sekecil-kecilnya terhadap arah arus lalu-lintas umum.</p></li><li><p>Zona-zona lalu-lintas dekat pantai tidak boleh digunakan oleh lalu-lintas umum kecuali bagi kapal-kapal yang panjangnya kurang dari 20 (dua puluh) meter dan kapal-kapal layar dalam segala keadaan.</p></li><li><p>Berbeda dengan butir ke-5 (lima) di atas, kapal dapat menggunakan daerah lalu lintas pedalaman ketika menuju atau meninggalkan pelabuhan, struktur atau instalasi lepas pantai, stasiun pandu atau tempat lain yang terletak di dalam daerah lalu lintas pedalaman, atau untuk menghindari bahaya langsung.</p></li><li><p>Kapal selain kapal yang memotong arus lalu lintas atau kapal yang menuju atau meninggalkan jalur lalu lintas dilarang memasuki zona pemisah secara normal atau memotong garis pemisah kecuali dalam kondisi darurat atau menghindari bahaya mendadak atau melakukan penangkapan ikan di dalam zona pemisah.</p></li><li><p>Kapal yang sedang berlayar di daerah-daerah dekat ujung bagan pemisah lalu-lintas harus berlayar dengan sangat hati-hati.</p></li><li><p>Sedapat mungkin, kapal harus menghindarkan dirinya berlabuh jangkar di dalam bagan pemisah lalu-lintas atau di daerah dekat ujung-ujungnya.</p></li><li><p>Kapal yang tidak menggunakan TSS harus menghindarinya dengan menjauhinya dengan ambang batas selebar-lebarnya.</p></li><li><p>Kapal yang sedang menangkap ikan tidak boleh merintangi jalan setiap kapal lain yang sedang mengikuti jalur lalu-lintas.</p></li><li><p>Kapal yang kemampuan olah geraknya terbatas, bilamana sedang melakukan operasi untuk merawat sarana keselamatan pelayaran di dalam bagan pemisah lalu-lintas dibebaskan dari kewajiban untuk memenuhi aturan ini karena pentingnya penyelenggaraan operasi itu.</p></li><li><p>Kapal yang kemampuan olah geraknya terbatas, bilamana sedang melakukan operasi untuk meletakkan, memperbaiki atau mengangkat Sarana Bantu Navigasi Pelayaran (SBNP), pipa, kabel laut dan kegiatan Pencarian dan Pertolongan (SAR) di dalam bagan pemisah lalu-lintas, dibebaskan dari kewajiban untuk memenuhi aturan ini sejauh yang diperlukan untuk melaksanakan operasi.</p></li></ol><h4 style=\"text-align: center; \" class=\"\">Kapal Ferry yang Menyeberangi Selat Sunda</h4><p>Nahkoda kapal disarankan untuk:</p><ol start=\"1\"><li><p>Berlayar dengan kecepatan aman.</p></li><li><p>Mempersiapkan mesin induk untuk siap berolah gerak setiap saat di skema pemisah lalu lintas.</p></li><li><p>Mempergunakan kemudi manual dengan pengawasan yang layak.</p></li><li><p>Selalu menjaga komunikasi radio dengan Merak VTS pada CH 20.</p></li><li><p>Kapal direkomendasikan untuk tidak mendahului kapal lain apabila lalu lintas dan kondisi navigasi tidak mempunyai ruang dan jarak aman yang cukup. Apabila tindakan mendahului tetap dilaksanakan, harus selalu menjaga jarak aman dan Peraturan Pencegahan Tubrukan di Laut 1972 Aturan 13 harus selalu dipatuhi.</p></li></ol><p>Ketentuan haluan dan pelayaran:</p><ul><li>Kapal yang datang dari Laut Jawa menuju ke Samudra Hindia yang melewati TSS Selat Sunda pada saat memasuki TSS dengan posisi kapal melintang Ujung Kanggalan, maka harus membuat haluan 212 sejauh 2,6 mil laut, dan ketika akan melintas area persimpangan maka kapal harus membuat baringan 279 mengarah ke Pulau Rimau Lunik, dan membuat haluan 203 sejauh 2,8 mil laut. Ketika kapal melintang Pulau Panjurit, maka kapal harus membuat haluan 214 sejauh 1,25 mil laut, kemudian berbelok ke haluan 222 sejauh 2,73 mil laut sampai kapal melewati Lampu Penuntun Tanjung Tua di sebelah kanan kapal.</li><li>Kapal yang datang dari Samudra Hindia mengarah ke Laut Jawa dan memasuki TSS Selat Sunda, ketika kapal melintang lampu penuntun Pulau Sangiang dengan titik koordinat (05° 58\' 33\" LS / 105° 51\' 13\" BT) dengan baringan 107, maka harus membuat haluan 023 sejauh 2,73 mil laut, kemudian haluan 032 sejauh 1,25 mil laut. Terdapat bahaya navigasi yaitu Karang Koliot, pada saat melintas harus membuat jarak aman yaitu 0,8 mil laut dari karang tersebut. Ketika kapal memasuki area persimpangan harus membuat haluan 036 sejauh 2,6 mil laut, kemudian haluan 032 sejauh 2,6 mil laut.</li></ul><p>Garis sumbu ALKI muncul di peta laut dalam rangka mendefinisikan jalur laut, tidak mengindikasikan rute atau arah yang direkomendasikan, sebagaimana yang didefinisikan oleh Bagian A dari buku IMO Ship’s Routeing.</p>', '2026-12-12 09:25:44', '2026-12-12 09:33:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Sinuratanting', 'sinuratanting@vtsmerak.com', '2026-10-27 19:09:54', '$2y$12$pX.2oWPjcUeM.RtRqsaHgOZZRnWM9RmkgScGbVT.6B2TgCUL0eEMa', 'IJ2l56MLs5KBuY9LJZX7j3y45X3HW0hRW6jw6mTVHRxYVG1Txx8hS3vNjIrI', '2026-10-27 19:09:54', '2026-12-05 03:41:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_video` varchar(255) NOT NULL,
  `second_video` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `visi_misis`
--

CREATE TABLE `visi_misis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `visi` text NOT NULL,
  `misi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`misi`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `visi_misis`
--

INSERT INTO `visi_misis` (`id`, `visi`, `misi`, `created_at`, `updated_at`) VALUES
(3, 'Terwujudnya keselamatan bernavigasi di Perairan Indonesia.', '[\"Perwujudan ruang dan alur pelayaran yang aman dalam bernavigasi.\",\"Perwujudan keandalan dan kecukupan sarana dan prasarana kenavigasian.\",\"Perwujudan sumber daya manusia yang profesional.\",\"Dukungan teknologi yang tepat guna.\"]', '2026-11-05 00:56:06', '2026-11-05 00:56:06');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `arpels`
--
ALTER TABLE `arpels`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `dokumen_dasar_hukums`
--
ALTER TABLE `dokumen_dasar_hukums`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokumen_dasar_hukums_kategori_id_foreign` (`kategori_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_dasar_hukums`
--
ALTER TABLE `kategori_dasar_hukums`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_dasar_hukums_parent_id_foreign` (`parent_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pictures`
--
ALTER TABLE `pictures`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pnbps`
--
ALTER TABLE `pnbps`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `sops`
--
ALTER TABLE `sops`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sosmeds`
--
ALTER TABLE `sosmeds`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `strukturs`
--
ALTER TABLE `strukturs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `syarats`
--
ALTER TABLE `syarats`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tata_caras`
--
ALTER TABLE `tata_caras`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `visi_misis`
--
ALTER TABLE `visi_misis`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `arpels`
--
ALTER TABLE `arpels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `dokumen_dasar_hukums`
--
ALTER TABLE `dokumen_dasar_hukums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_dasar_hukums`
--
ALTER TABLE `kategori_dasar_hukums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `pictures`
--
ALTER TABLE `pictures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pnbps`
--
ALTER TABLE `pnbps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `sops`
--
ALTER TABLE `sops`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `sosmeds`
--
ALTER TABLE `sosmeds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `strukturs`
--
ALTER TABLE `strukturs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `syarats`
--
ALTER TABLE `syarats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tata_caras`
--
ALTER TABLE `tata_caras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `visi_misis`
--
ALTER TABLE `visi_misis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `dokumen_dasar_hukums`
--
ALTER TABLE `dokumen_dasar_hukums`
  ADD CONSTRAINT `dokumen_dasar_hukums_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_dasar_hukums` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kategori_dasar_hukums`
--
ALTER TABLE `kategori_dasar_hukums`
  ADD CONSTRAINT `kategori_dasar_hukums_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `kategori_dasar_hukums` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
