-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.46 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table pinjemin.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.cache: ~0 rows (approximately)

-- Dumping structure for table pinjemin.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.cache_locks: ~0 rows (approximately)

-- Dumping structure for table pinjemin.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.categories: ~5 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
	(1, 'Elektronik', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(2, 'Multimedia', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(3, 'Ruangan', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(4, 'Audio', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(5, 'Perlengkapan', '2026-12-16 20:09:33', '2026-12-16 20:09:33');

-- Dumping structure for table pinjemin.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table pinjemin.item
CREATE TABLE IF NOT EXISTS `item` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `IC` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `type` enum('barang','ruangan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'barang',
  `category_id` bigint unsigned DEFAULT NULL,
  `location` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_total` int unsigned NOT NULL DEFAULT '1',
  `stock_available` int unsigned NOT NULL DEFAULT '1',
  `condition_status` enum('baik','perawatan','rusak') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `specifications` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `photo_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `item_ic_unique` (`IC`),
  KEY `item_category_id_foreign` (`category_id`),
  CONSTRAINT `item_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.item: ~26 rows (approximately)
INSERT INTO `item` (`id`, `IC`, `nama`, `jumlah`, `type`, `category_id`, `location`, `stock_total`, `stock_available`, `condition_status`, `specifications`, `photo_path`, `created_at`, `updated_at`) VALUES
	(1, 'AST-001', 'Ruang Seminar B-301', 1, 'ruangan', 3, 'Gedung B Lantai 3', 1, 1, 'baik', 'Kapasitas 60 orang, 2 AC, proyektor gantung, whiteboard, sound system', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(2, 'AST-002', 'Ruang Seminar B-302', 1, 'ruangan', 3, 'Gedung B Lantai 3', 1, 1, 'baik', 'Kapasitas 50 orang, 2 AC, smart TV 65 inch, whiteboard', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(3, 'AST-003', 'Ruang Seminar A-201', 1, 'ruangan', 3, 'Gedung A Lantai 2', 1, 1, 'baik', 'Kapasitas 40 orang, 1 AC, proyektor, meja diskusi', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(4, 'AST-004', 'Ruang Seminar C-309', 1, 'ruangan', 3, 'Gedung C Lantai 3', 1, 1, 'baik', 'Kapasitas 80 orang, 2 AC, panggung mini, proyektor, sound system', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(5, 'AST-005', 'Ruang Seminar A-305', 1, 'ruangan', 3, 'Gedung A Lantai 3', 1, 1, 'baik', 'Kapasitas 45 orang, 2 AC, proyektor, whiteboard', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(6, 'AST-006', 'Ruang Seminar B-305', 1, 'ruangan', 3, 'Gedung B Lantai 3', 1, 1, 'baik', 'Kapasitas 50 orang, 2 AC, proyektor, sound system standar', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(7, 'AST-007', 'Ruang Seminar C-312', 1, 'ruangan', 3, 'Gedung C Lantai 3', 1, 1, 'baik', 'Kapasitas 60 orang, 2 AC, proyektor, mic wireless 2 unit', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(8, 'AST-008', 'Folding Table', 10, 'barang', 5, 'Gudang Umum', 10, 10, 'baik', 'Ukuran 120 x 60 cm, rangka besi lipat, permukaan kayu lapis', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(9, 'AST-009', 'Folding Chair', 20, 'barang', 5, 'Gudang Umum', 20, 20, 'baik', 'Kursi lipat rangka baja ringan dengan bantalan duduk busa', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(10, 'AST-010', 'Bola Lampu Visalux', 18, 'barang', 5, 'Gudang Sarpras', 18, 18, 'baik', 'LED 18W, fitting E27, cahaya putih (Cool Daylight)', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(11, 'AST-011', 'Proyektor Acer', 9, 'barang', 1, 'Gudang Multimedia', 9, 9, 'baik', '4000 ANSI Lumens, XGA/WXGA, input HDMI & VGA, termasuk remote', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(12, 'AST-012', 'Proyektor Infocus', 8, 'barang', 1, 'Gudang Multimedia', 8, 8, 'baik', '3800 ANSI Lumens, input HDMI & VGA, termasuk tas & kabel power', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(13, 'AST-013', 'Speaker Aktif JBL', 12, 'barang', 4, 'Gudang Multimedia', 12, 12, 'baik', '12 inch, output 1000W peak, support Bluetooth & XLR/TRS', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(14, 'AST-014', 'Laptop Asus Vivobook', 14, 'barang', 1, 'Laboratorium Komputer', 14, 14, 'baik', 'Intel Core i5, RAM 16GB, SSD 512GB, layar 14 inch FHD, Windows 11', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(15, 'AST-015', 'Microphone Wireless Shure', 23, 'barang', 4, 'Gudang Multimedia', 23, 23, 'baik', 'UHF wireless handheld, jangkauan 30m, termasuk receiver', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(16, 'AST-016', 'Tripod Kamera', 8, 'barang', 2, 'Laboratorium Multimedia', 8, 8, 'baik', 'Tinggi maksimal 170 cm, bahan aluminium alloy, quick release plate', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(17, 'AST-017', 'Mouse Gaming Logitech', 55, 'barang', 1, 'Laboratorium Komputer', 55, 55, 'baik', 'Wired USB, sensor optik 8000 DPI, 6 tombol terprogram', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(18, 'AST-018', 'Keyboard Mechanical Razer', 30, 'barang', 1, 'Laboratorium Komputer', 30, 30, 'baik', 'Wired USB, green tactile switch, backlit RGB, layout full-size', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(19, 'AST-019', 'Headset Gaming HyperX', 40, 'barang', 4, 'Laboratorium Komputer', 40, 40, 'baik', 'Over-ear, jack 3.5mm, mikrofon noise-cancelling detachable', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(20, 'AST-020', 'Monitor LED Samsung', 25, 'barang', 1, 'Laboratorium Komputer', 25, 25, 'baik', '24 inch Full HD (1920x1080), IPS panel, 75Hz, input HDMI & VGA', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(21, 'AST-021', 'Printer Laser HP', 15, 'barang', 1, 'Ruang Administrasi', 15, 15, 'baik', 'LaserJet monokrom, kecepatan cetak 22 ppm, konektivitas USB & Wi-Fi', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(22, 'AST-022', 'Scanner Canon', 10, 'barang', 1, 'Ruang Administrasi', 10, 10, 'baik', 'Flatbed A4, resolusi optik 2400 x 4800 dpi, koneksi USB', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(23, 'AST-023', 'Ruang Rapat D-101', 1, 'ruangan', 3, 'Gedung D Lantai 1', 1, 1, 'baik', 'Kapasitas 20 orang, meja konferensi oval, 1 AC, smart TV 55 inch', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(24, 'AST-024', 'Kamera DSLR Canon EOS', 6, 'barang', 2, 'Laboratorium Multimedia', 6, 6, 'baik', 'Sensor 24.1 MP APS-C, lensa kit 18-55mm, rekam video Full HD, termasuk tas', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(25, 'AST-025', 'Kabel HDMI 10m', 25, 'barang', 1, 'Gudang Multimedia', 25, 25, 'baik', 'Panjang 10 meter, dukungan resolusi 4K, konektor gold-plated', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(26, 'AST-026', 'Papan Tulis Portable', 5, 'barang', 5, 'Gudang Umum', 5, 5, 'baik', 'Ukuran 120 x 90 cm, dua sisi (double-sided), roda berrem', NULL, '2026-12-16 20:09:33', '2026-12-16 20:09:33');

-- Dumping structure for table pinjemin.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.jobs: ~0 rows (approximately)

-- Dumping structure for table pinjemin.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.job_batches: ~0 rows (approximately)

-- Dumping structure for table pinjemin.laporan
CREATE TABLE IF NOT EXISTS `laporan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_laporan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_awal` timestamp NOT NULL,
  `tanggal_akhir` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.laporan: ~5 rows (approximately)
INSERT INTO `laporan` (`id`, `nama_laporan`, `tanggal_awal`, `tanggal_akhir`, `created_at`, `updated_at`) VALUES
	(1, 'Laporan M1 11 2026', '2026-10-31 17:00:00', '2026-11-06 17:00:00', '2026-12-16 20:09:33', NULL),
	(2, 'Laporan M2 11 2026', '2026-11-07 17:00:00', '2026-11-13 17:00:00', '2026-12-16 20:09:33', NULL),
	(3, 'Laporan M3 11 2026', '2026-11-14 17:00:00', '2026-11-20 17:00:00', '2026-12-16 20:09:33', NULL),
	(4, 'Laporan M4 11 2026', '2026-11-21 17:00:00', '2026-11-29 17:00:00', '2026-12-16 20:09:33', NULL),
	(5, 'Laporan M1 12 2026', '2026-11-30 17:00:00', '2026-12-06 17:00:00', '2026-12-16 20:09:33', NULL);

-- Dumping structure for table pinjemin.mahasiswa
CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mahasiswa',
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mahasiswa_nim_unique` (`nim`),
  UNIQUE KEY `mahasiswa_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.mahasiswa: ~18 rows (approximately)
INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `telepon`, `email`, `prodi`, `role`, `status`, `created_at`, `updated_at`) VALUES
	(1, '2201001', 'Ayu Lestari', '081234560001', 'ayu.lestari@mahasiswa.ac.id', 'Teknik Informatika', 'admin', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(2, '2201002', 'Budi Santoso', '081234560002', 'budi.santoso@mahasiswa.ac.id', 'Teknik Informatika', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(3, '2331001', 'Citra Maharani', '081234560003', 'citra.m@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(4, '2441001', 'Dimas Pratama', '081234560004', 'dimas.p@mahasiswa.ac.id', 'Teknik Elektro', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(5, '2531037', 'Felix Reagan', '081234560005', 'felix.r@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(6, '2231043', 'Vicky Emeleo Putra', '081234560006', 'vicky.ep@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(7, '2411112', 'Bima Sakti', '081234560007', 'bima.sakti@mahasiswa.ac.id', 'Akuntansi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(8, '2541043', 'Romeo Juliet', '081234560008', 'romeo.j@mahasiswa.ac.id', 'Teknik Elektro', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(9, '2551092', 'Jennifer Clain', '081234560009', 'jennifer.c@mahasiswa.ac.id', 'Biologi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(10, '2531012', 'Boron Cross', '081234560010', 'boron.c@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(11, '2241043', 'James Baker', '081234560011', 'james.b@mahasiswa.ac.id', 'Teknik Elektro', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(12, '2341042', 'Siti Mayudah', '081234560012', 'siti.m@mahasiswa.ac.id', 'Teknik Elektro', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(13, '2531221', 'William Jono', '081234560013', 'william.j@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(14, '2531122', 'Mutiyah Layadi', '081234560014', 'mutiyah.l@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(15, '2531031', 'Willyanto Tan', '081234560015', 'willyanto.t@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(16, '2531134', 'Carly Wijaya', '081234560016', 'carly.w@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(17, '2531043', 'Janssen Halim', '081234560017', 'janssen.h@mahasiswa.ac.id', 'Sistem Informasi', 'mahasiswa', 'aktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33'),
	(18, '2421008', 'Nadia Kusuma', '081234560018', 'nadia.k@mahasiswa.ac.id', 'Manajemen', 'mahasiswa', 'nonaktif', '2026-12-16 20:09:33', '2026-12-16 20:09:33');

-- Dumping structure for table pinjemin.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.migrations: ~11 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_23_164638_create_mahasiswa_table', 1),
	(5, '2026_11_24_081040_create_peminjaman_table', 1),
	(6, '2026_11_25_033221_create_categories_table', 1),
	(7, '2026_11_25_063458_add_foto_penyerahan_to_peminjaman_table', 1),
	(8, '2026_11_25_065833_add_return_fields_to_peminjaman_table', 1),
	(9, '2026_11_30_145434_create_items_table', 1),
	(10, '2026_11_30_145435_add_item_foreign_key_to_peminjaman_table', 1),
	(11, '2026_12_01_165640_create_laporan_table', 1);

-- Dumping structure for table pinjemin.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table pinjemin.peminjaman
CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_peminjaman` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` bigint unsigned NOT NULL,
  `IC` bigint unsigned NOT NULL,
  `mulai_pinjam` datetime NOT NULL,
  `batas_kembali` datetime NOT NULL,
  `waktu_pengembalian` datetime DEFAULT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `keperluan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto_identitas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_penyerahan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `denda` bigint unsigned NOT NULL DEFAULT '0',
  `catatan_pengembalian` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto_pengembalian` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','approved','borrowed','overdue','returned','rejected','canceled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peminjaman_kode_peminjaman_unique` (`kode_peminjaman`),
  KEY `peminjaman_nim_foreign` (`nim`),
  KEY `peminjaman_ic_foreign` (`IC`),
  CONSTRAINT `peminjaman_ic_foreign` FOREIGN KEY (`IC`) REFERENCES `item` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peminjaman_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.peminjaman: ~9 rows (approximately)
INSERT INTO `peminjaman` (`id`, `kode_peminjaman`, `nim`, `IC`, `mulai_pinjam`, `batas_kembali`, `waktu_pengembalian`, `jumlah`, `keperluan`, `foto_identitas`, `foto_barang`, `foto_penyerahan`, `kondisi_barang`, `denda`, `catatan_pengembalian`, `foto_pengembalian`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'PJM-1001', 1, 1, '2026-11-25 18:09:00', '2026-11-26 21:09:00', NULL, 1, 'Workshop pengenalan UI/UX dan desain produk mahasiswa', NULL, NULL, NULL, NULL, 0, NULL, NULL, 'approved', '2026-11-25 04:09:40', '2026-11-25 04:10:18'),
	(2, 'PJM-1002', 1, 1, '2026-11-28 18:10:00', '2026-11-29 21:10:00', NULL, 1, 'Rapat persiapan kegiatan organisasi kemahasiswaan', NULL, NULL, NULL, NULL, 0, NULL, NULL, 'rejected', '2026-11-25 04:10:59', '2026-11-25 04:11:03'),
	(3, 'PJM-1003', 5, 2, '2026-11-25 18:11:00', '2026-11-25 21:11:00', NULL, 1, 'Diskusi kelompok dan persiapan presentasi mata kuliah', NULL, NULL, NULL, NULL, 0, NULL, NULL, 'pending', '2026-11-25 04:11:23', '2026-11-25 04:11:23'),
	(4, 'PJM-1004', 3, 15, '2026-11-25 18:11:00', '2026-11-25 21:11:00', NULL, 20, 'Perlengkapan audio untuk acara seminar nasional kampus', NULL, NULL, NULL, NULL, 0, NULL, NULL, 'overdue', '2026-11-25 04:11:49', '2026-12-16 20:09:53'),
	(5, 'PJM-1005', 6, 9, '2026-11-27 18:12:00', '2026-11-30 21:12:00', '2026-12-01 18:13:00', 20, 'Tambahan kursi peserta untuk kegiatan pameran dan bazar kampus di area lobby utama gedung.', NULL, NULL, NULL, 'rusak berat', 2000000, 'Beberapa unit kursi mengalami kerusakan parah pada rangka dan engsel.', NULL, 'returned', '2026-11-25 04:12:59', '2026-11-25 04:13:52'),
	(6, 'PJM-1006', 4, 10, '2026-11-16 18:13:00', '2026-11-23 21:13:00', NULL, 13, 'Pencahayaan tambahan untuk dekorasi panggung acara malam keakraban', NULL, NULL, NULL, NULL, 0, NULL, NULL, 'overdue', '2026-11-25 04:14:45', '2026-11-25 04:14:56'),
	(7, 'PJM-1007', 2, 11, '2026-12-02 09:00:00', '2026-12-02 15:00:00', '2026-12-02 14:45:00', 2, 'Presentasi seminar kelas', NULL, NULL, NULL, 'baik', 0, 'Dikembalikan lengkap dan berfungsi normal', NULL, 'returned', '2026-12-02 01:30:00', '2026-12-02 07:45:00'),
	(8, 'PJM-1008', 5, 14, '2026-12-05 10:00:00', '2026-12-07 17:00:00', NULL, 3, 'Praktikum pengembangan aplikasi web', NULL, NULL, NULL, NULL, 0, NULL, NULL, 'overdue', '2026-12-05 01:15:00', '2026-12-16 20:09:53'),
	(9, 'PJM-1009', 3, 3, '2026-12-10 13:00:00', '2026-12-10 17:00:00', NULL, 1, 'Rapat koordinasi proyek kelompok', NULL, NULL, NULL, NULL, 0, NULL, NULL, 'pending', '2026-12-09 09:20:00', '2026-12-09 09:20:00');

-- Dumping structure for table pinjemin.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('ApzqyNTilDba2PEGSdPRenOxkOaMy9Srf7fAyu9g', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI4SGVnejJHcWJpYTRkZkxyTDJsTHhDM2FnelRPNHhEd3o4UGJsSmVZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9QZW5nYWp1YW4iLCJyb3V0ZSI6InBlbmdhanVhbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1797476993);

-- Dumping structure for table pinjemin.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table pinjemin.users: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
