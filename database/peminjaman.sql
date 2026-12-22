-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 25, 2026 at 06:27 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_peminjaman` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` bigint UNSIGNED NOT NULL,
  `IC` bigint UNSIGNED NOT NULL,
  `mulai_pinjam` datetime NOT NULL,
  `batas_kembali` datetime NOT NULL,
  `waktu_pengembalian` datetime DEFAULT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `keperluan` text COLLATE utf8mb4_unicode_ci,
  `foto_identitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_barang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_penyerahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_barang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `denda` bigint UNSIGNED NOT NULL DEFAULT '0',
  `catatan_pengembalian` text COLLATE utf8mb4_unicode_ci,
  `foto_pengembalian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','approved','borrowed','overdue','returned','rejected','canceled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `kode_peminjaman`, `nim`, `IC`, `mulai_pinjam`, `batas_kembali`, `waktu_pengembalian`, `jumlah`, `keperluan`, `foto_identitas`, `foto_barang`, `foto_penyerahan`, `kondisi_barang`, `denda`, `catatan_pengembalian`, `foto_pengembalian`, `status`, `created_at`, `updated_at`) VALUES
(40, 'PJM-1001', 1, 1, '2026-11-25 18:09:00', '2026-11-26 21:09:00', NULL, 1, 'wadsawdsaw', 'identitas/rOoQkYWRNlYPClCzaPERJ1ILxYttAR1F6bd4c2L4.jpg', 'barang/HPtIsehiDRpvBRuWCnirsVHX8KQngSiTfSF3tQCd.jpg', NULL, NULL, 0, NULL, NULL, 'approved', '2026-11-25 11:09:40', '2026-11-25 11:10:18'),
(41, 'PJM-1002', 1, 1, '2026-11-28 18:10:00', '2026-11-29 21:10:00', NULL, 1, 'sfd', 'identitas/xivquJE9jedVvXF9lkfVrrPledPPBN17QDV5JrN8.jpg', 'barang/ZLEttcKjkOyo2C6pbn8Yf7iiJRgXpAg72HnAL8pf.jpg', NULL, NULL, 0, NULL, NULL, 'rejected', '2026-11-25 11:10:59', '2026-11-25 11:11:03'),
(42, 'PJM-1003', 5, 2, '2026-11-25 18:11:00', '2026-11-25 21:11:00', NULL, 1, 'awdsadwsa', 'identitas/AbIhRbTfOiMbEj4ZcX2GkQQNlDBontUiRmMSS981.jpg', 'barang/KXUxY8ejJnpFseOumjcXtiLKIZQXhQrr9lKcugbE.jpg', NULL, NULL, 0, NULL, NULL, 'pending', '2026-11-25 11:11:23', '2026-11-25 11:11:23'),
(43, 'PJM-1004', 3, 15, '2026-11-25 18:11:00', '2026-11-25 21:11:00', NULL, 20, 'awdsadwsa', 'identitas/HDO8YVo78MrrH8HSyzHDChvtKrTd5g9Dmt4FHYcz.jpg', 'barang/NRs3ejEos4mcdp8wd8ICD25r7HNOloT73fO9c16b.jpg', 'penyerahan/txAQ3tvdJxa44l6UV7EnaVfyNqECyRchCEfVR9c0.jpg', NULL, 0, NULL, NULL, 'borrowed', '2026-11-25 11:11:49', '2026-11-25 11:12:26'),
(44, 'PJM-1005', 6, 9, '2026-11-27 18:12:00', '2026-11-30 21:12:00', '2026-12-01 18:13:00', 20, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Scelerisque purus semper eget duis. Quis blandit turpis cursus in hac habitasse platea. Pellentesque eu tincidunt tortor aliquam nulla facilisi.  Sed cras ornare arcu dui vivamus arcu felis. Cursus euismod quis viverra nibh cras pulvinar mattis nunc. Vulputate sapien nec sagi', 'identitas/EOQuMWELcm4TQlHNzMPMkIMZJtOUTnRIgloIJvG6.jpg', 'barang/utvN6Qugxoc4cOn40OLYcAwCyavlr60Pe6PyjQfQ.jpg', 'penyerahan/2k08B7uVFdp74AVP8ruP6mOro0VKmuueoYjq8uab.jpg', 'rusak berat', 2000000, 'Rudsak', 'pengembalian/7wGLdkJcrAPX6dIG4uPHO42YOMY8P4SKwISXWaHD.jpg', 'returned', '2026-11-25 11:12:59', '2026-11-25 11:13:52'),
(45, 'PJM-1006', 4, 10, '2026-11-16 18:13:00', '2026-11-23 21:13:00', NULL, 13, 'awdsadwsa', 'identitas/GWi9Kpsn32W1E2Awu7oDuVgxT5Av9lkdrAJZQdON.jpg', 'barang/QhMenn73I3sV6VjYs4mPMBFpSKV56GEvr38pdNMf.jpg', 'penyerahan/Eoom0zdtEWWBaKOZHV3CJhd6YbQ9QoheIJRG6ihz.jpg', NULL, 0, NULL, NULL, 'overdue', '2026-11-25 11:14:45', '2026-11-25 11:14:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `peminjaman_kode_peminjaman_unique` (`kode_peminjaman`),
  ADD KEY `peminjaman_nim_foreign` (`nim`),
  ADD KEY `peminjaman_ic_foreign` (`IC`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ic_foreign` FOREIGN KEY (`IC`) REFERENCES `item` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
