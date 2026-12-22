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
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` bigint UNSIGNED NOT NULL,
  `nim` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `angkatan` year NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `prodi`, `angkatan`, `created_at`, `updated_at`) VALUES
(1, '2201001', 'Ayu Lestari', 'Teknik Informatika', '2022', NULL, NULL),
(2, '2201002', 'Budi Santoso', 'Teknik Informatika', '2022', NULL, NULL),
(3, '2331001', 'Citra Maharani', 'Sistem Informasi', '2023', NULL, NULL),
(4, '2441001', 'Dimas Pratama', 'Teknik Elektro', '2024', NULL, NULL),
(5, '2531037', 'Felix Reagan', 'Sistem Informasi', '2025', NULL, NULL),
(6, '2231043', 'Vicky Emeleo Putra', 'Sistem Informasi', '2022', NULL, NULL),
(7, '2411112', 'Bima Sakti', 'Akuntansi', '2024', NULL, NULL),
(8, '2541043', 'Romeo Juliet', 'Teknik Elektro', '2025', NULL, NULL),
(9, '2551092', 'Jennifer Clain', 'Biologi', '2025', NULL, NULL),
(10, '2531012', 'Boron Cross', 'Sistem Informasi', '2025', NULL, NULL),
(11, '2241043', 'James Baker', 'Teknik Elektro', '2022', NULL, NULL),
(12, '2341042', 'Siti Mayudah', 'Teknik Elektro', '2023', NULL, NULL),
(13, '2531221', 'William Jono', 'Sistem Informasi', '2025', NULL, NULL),
(14, '2531122', 'Mutiyah Layadi', 'Sistem Informasi', '2025', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mahasiswa_nim_unique` (`nim`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
