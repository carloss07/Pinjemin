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
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `id` bigint UNSIGNED NOT NULL,
  `IC` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`id`, `IC`, `nama`, `jumlah`, `created_at`, `updated_at`) VALUES
(1, 'ICR-2301', 'Ruang Seminar B-301', 1, NULL, NULL),
(2, 'ICR-2302', 'Ruang Seminar B-302', 1, NULL, NULL),
(3, 'ICR-1201', 'Ruang Seminar A-201', 1, NULL, NULL),
(4, 'ICR-3309', 'Ruang Seminar C-309', 1, NULL, NULL),
(5, 'ICR-1305', 'Ruang Seminar A-305', 1, NULL, NULL),
(6, 'ICR-2305', 'Ruang Seminar B-305', 1, NULL, NULL),
(7, 'ICR-3312', 'Ruang Seminar C-312', 1, NULL, NULL),
(8, 'ICI-0001', 'Folding Table', 10, NULL, NULL),
(9, 'ICI-0002', 'Folding Chair', 20, NULL, NULL),
(10, 'ICI-0003', 'Bola Lampu Visalux', 18, NULL, NULL),
(11, 'ICI-0004', 'Proyektor Acer', 9, NULL, NULL),
(12, 'ICI-0005', 'Proyektor Infocus', 8, NULL, NULL),
(13, 'ICI-0006', 'Speaker Aktif JBL', 12, NULL, NULL),
(14, 'ICI-0007', 'Laptop Asus Vivobook', 14, NULL, NULL),
(15, 'ICI-0008', 'Microphone Wireless Shure', 23, NULL, NULL),
(16, 'ICI-0009', 'Tripod Kamera', 8, NULL, NULL),
(17, 'ICI-0010', 'Mouse Gaming Logitech', 55, NULL, NULL),
(18, 'ICI-0011', 'Keyboard Mechanical Razer', 30, NULL, NULL),
(19, 'ICI-0012', 'Headset Gaming HyperX', 40, NULL, NULL),
(20, 'ICI-0013', 'Monitor LED Samsung', 25, NULL, NULL),
(21, 'ICI-0014', 'Printer Laser HP', 15, NULL, NULL),
(22, 'ICI-0015', 'Scanner Canon', 10, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `item_ic_unique` (`IC`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
