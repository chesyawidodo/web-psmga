-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 10:19 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_psm_gita_advayatva`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `hasil_seleksi`
--

CREATE TABLE `hasil_seleksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pendaftaran_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_seleksi` enum('audisi','wawancara') NOT NULL,
  `penilaian_id` bigint(20) UNSIGNED NOT NULL,
  `pengumuman_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_hasil` enum('lulus','tidak_lulus') NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hasil_seleksi`
--

INSERT INTO `hasil_seleksi` (`id`, `pendaftaran_id`, `jenis_seleksi`, `penilaian_id`, `pengumuman_id`, `status_hasil`, `catatan`, `created_at`, `updated_at`) VALUES
(4, 1, 'audisi', 3, NULL, 'lulus', NULL, '2026-12-11 14:51:58', '2026-12-11 14:51:58'),
(5, 2, 'audisi', 5, NULL, 'lulus', NULL, '2026-12-11 15:33:44', '2026-12-11 15:33:44');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_seleksi`
--

CREATE TABLE `jadwal_seleksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis_seleksi` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `status_publikasi` enum('draft','dipublikasikan') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal_seleksi`
--

INSERT INTO `jadwal_seleksi` (`id`, `jenis_seleksi`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `lokasi`, `status_publikasi`, `created_at`, `updated_at`) VALUES
(2, 'Wawancara', '2026-12-05', '10:47:00', '10:48:00', 'Plaza Wardiman', 'dipublikasikan', '2026-12-04 20:48:12', '2026-12-11 15:36:47'),
(3, 'Audisi Vokal', '2026-12-11', '20:30:00', '20:50:00', 'Auber', 'dipublikasikan', '2026-12-11 13:19:37', '2026-12-11 15:36:52');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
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
(4, '2026_12_03_095913_create_pengguna_table', 1),
(5, '2026_12_03_095914_create_pendaftaran_table', 1),
(6, '2026_12_03_095916_create_jadwal_seleksi_table', 1),
(7, '2026_12_03_095917_create_penilaian_table', 1),
(8, '2026_12_03_095919_create_pengumuman_table', 1),
(9, '2026_12_03_095920_create_hasil_seleksi_table', 1);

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
  `pengguna_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_whatsapp` varchar(20) NOT NULL,
  `pilihan_suara` varchar(30) NOT NULL,
  `minat_pengalaman` text DEFAULT NULL,
  `tanggal_daftar` date NOT NULL,
  `status_pendaftaran` enum('menunggu','diverifikasi','perlu_perbaikan','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `pengguna_id`, `nomor_whatsapp`, `pilihan_suara`, `minat_pengalaman`, `tanggal_daftar`, `status_pendaftaran`, `created_at`, `updated_at`, `catatan_admin`) VALUES
(1, 3, '081234567890', 'Alto', 'karena hobby bernyanyi', '2026-12-04', 'diverifikasi', '2026-12-03 19:30:08', '2026-12-04 20:42:57', NULL),
(2, 4, '081234567890', 'Bass', 'pernah mengikuti paduan suara saat SMA', '2026-12-11', 'diverifikasi', '2026-12-11 14:33:20', '2026-12-12 09:07:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `program_studi` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('admin','mahasiswa','penguji') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `nim`, `email`, `program_studi`, `password`, `peran`, `created_at`, `updated_at`) VALUES
(1, 'Admin PSMGA', NULL, 'admin@psmga', NULL, '$2y$12$E.7BusQC5AVPEMHpikAfQOdgZef2QS.IPxJbmC65nXYOLDDSDyVcK', 'admin', '2026-12-03 03:53:30', '2026-12-12 09:05:18'),
(2, 'Pelatih Vokal PSMGA', NULL, 'penguji@psmga', NULL, '$2y$12$vFMskvHiksaonc1Yc7eVi.E.nsnyHQ9UYvD.R7pHRUesbueo3Zhqe', 'penguji', '2026-12-03 03:53:30', '2026-12-12 09:05:19'),
(3, 'Chesya Ramadhani Putri Widodo', '2510512003', 'chesya@mahasiswa', 'Sistem Informasi', '$2y$12$ErkJvkyWoaba8N5ywJi73OYye.0W0PgFaW08rQJfb2khBU90SrPvW', 'mahasiswa', '2026-12-03 18:50:33', '2026-12-12 09:11:18'),
(4, 'Pandu Dwilingga', '2510512001', 'pandu@mahasiswa', 'Sistem Informasi', '$2y$12$Immuf1ba1rESnYhN8bsX.O2hulR76L.TTM/e2LDQUK0wwGdMYUZRW', 'mahasiswa', '2026-12-04 10:43:54', '2026-12-04 10:43:54');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `jenis_pengumuman` enum('jadwal_audisi','jadwal_wawancara','hasil_seleksi','informasi_umum') NOT NULL,
  `isi` text NOT NULL,
  `jadwal_seleksi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_publikasi` datetime NOT NULL,
  `status_publikasi` enum('draft','dipublikasikan') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `jenis_pengumuman`, `isi`, `jadwal_seleksi_id`, `tanggal_publikasi`, `status_publikasi`, `created_at`, `updated_at`) VALUES
(6, 'HASIL SELEKSI', 'hasil_seleksi', 'SELAMAT', NULL, '2026-12-11 23:09:00', 'dipublikasikan', '2026-12-11 16:07:17', '2026-12-11 16:07:17');

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--

CREATE TABLE `penilaian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pendaftaran_id` bigint(20) UNSIGNED NOT NULL,
  `jadwal_seleksi_id` bigint(20) UNSIGNED NOT NULL,
  `penguji_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_penilaian` enum('audisi','wawancara') NOT NULL,
  `teknik_vokal` decimal(5,2) DEFAULT NULL,
  `ketepatan_nada` decimal(5,2) DEFAULT NULL,
  `ekspresi_musikalitas` decimal(5,2) DEFAULT NULL,
  `motivasi_bergabung` decimal(5,2) DEFAULT NULL,
  `komunikasi_sikap` decimal(5,2) DEFAULT NULL,
  `komitmen_waktu` decimal(5,2) DEFAULT NULL,
  `nilai_akhir` decimal(5,2) NOT NULL,
  `catatan_penguji` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penilaian`
--

INSERT INTO `penilaian` (`id`, `pendaftaran_id`, `jadwal_seleksi_id`, `penguji_id`, `jenis_penilaian`, `teknik_vokal`, `ketepatan_nada`, `ekspresi_musikalitas`, `motivasi_bergabung`, `komunikasi_sikap`, `komitmen_waktu`, `nilai_akhir`, `catatan_penguji`, `created_at`, `updated_at`) VALUES
(3, 1, 3, 2, 'audisi', 90.00, 90.00, 90.00, NULL, NULL, NULL, 90.00, 'sangat baik', '2026-12-11 14:44:44', '2026-12-11 14:45:09'),
(4, 1, 2, 2, 'wawancara', NULL, NULL, NULL, 90.00, 90.00, 90.00, 90.00, 'sangat baik', '2026-12-11 14:45:29', '2026-12-11 14:45:29'),
(5, 2, 2, 2, 'audisi', 80.00, 80.00, 80.00, NULL, NULL, NULL, 80.00, NULL, '2026-12-11 15:32:33', '2026-12-12 09:07:05'),
(6, 2, 2, 2, 'wawancara', NULL, NULL, NULL, 80.00, 80.00, 80.00, 80.00, NULL, '2026-12-11 15:32:42', '2026-12-12 09:07:09');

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
('CJ8LJYwdjM6Xjg27TkFZ2iOhMTllWKLBFQdpNAbU', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIxeldxU25EbW53WkFjem01NDVMN21LVTdxVWxpM1VCN1pYa3B1OFdmIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL21haGFzaXN3YVwvcGVuZGFmdGFyYW4iLCJyb3V0ZSI6Im1haGFzaXN3YS5wZW5kYWZ0YXJhbi5jcmVhdGUifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjMsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBkOGI3NDZhOWE2YzZkZDVjY2JmYzU4Y2NiMjMzZDI1ZmZiY2QyYTMzNTZkYWRmNWQ2ZjhhYzgyZDA4MGEwNyJ9', 1797067066);

-- --------------------------------------------------------

--
-- Table structure for table `users`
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
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `hasil_seleksi`
--
ALTER TABLE `hasil_seleksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hasil_seleksi_penilaian_id_unique` (`penilaian_id`),
  ADD KEY `hasil_seleksi_pendaftaran_id_foreign` (`pendaftaran_id`),
  ADD KEY `hasil_seleksi_pengumuman_id_foreign` (`pengumuman_id`);

--
-- Indexes for table `jadwal_seleksi`
--
ALTER TABLE `jadwal_seleksi`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `pendaftaran_pengguna_id_unique` (`pengguna_id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengguna_email_unique` (`email`),
  ADD UNIQUE KEY `pengguna_nim_unique` (`nim`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengumuman_jadwal_seleksi_id_foreign` (`jadwal_seleksi_id`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penilaian_pendaftaran_id_foreign` (`pendaftaran_id`),
  ADD KEY `penilaian_jadwal_seleksi_id_foreign` (`jadwal_seleksi_id`),
  ADD KEY `penilaian_penguji_id_foreign` (`penguji_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hasil_seleksi`
--
ALTER TABLE `hasil_seleksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jadwal_seleksi`
--
ALTER TABLE `jadwal_seleksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hasil_seleksi`
--
ALTER TABLE `hasil_seleksi`
  ADD CONSTRAINT `hasil_seleksi_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_seleksi_pengumuman_id_foreign` FOREIGN KEY (`pengumuman_id`) REFERENCES `pengumuman` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `hasil_seleksi_penilaian_id_foreign` FOREIGN KEY (`penilaian_id`) REFERENCES `penilaian` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_pengguna_id_foreign` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `pengumuman_jadwal_seleksi_id_foreign` FOREIGN KEY (`jadwal_seleksi_id`) REFERENCES `jadwal_seleksi` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD CONSTRAINT `penilaian_jadwal_seleksi_id_foreign` FOREIGN KEY (`jadwal_seleksi_id`) REFERENCES `jadwal_seleksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaian_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaian_penguji_id_foreign` FOREIGN KEY (`penguji_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
