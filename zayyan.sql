-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 03:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zayyan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama`, `email`, `created_at`, `updated_at`) VALUES
(2210201, 'faizah', '$2y$10$b5Fntvc/Nh9RgIz3FpLdmOLSSszFuMebobOxkuATTlvBCybt9xua6', 'faizah', 'faizah@gmail.com', '2025-12-05 23:34:13', '2025-12-10 09:41:45'),
(2210202, 'admin', '$2y$10$qwHUr6Lc67cUUjN.pE8Eiej.UikbShP0a6W6frUZ8D9S9bCdZrbi.', 'admin', 'admin@gmail.com', '2025-12-05 23:50:12', '2025-12-05 23:50:12'),
(2210203, 'ina', '$2y$10$At8eG2Ax2Rhge6InSMgDx.ncPQYEcuWyvcsVuiU3Cut0HpsrP62Vq', 'ina', 'ina@gmail.com', '2025-12-10 09:05:06', '2025-12-10 09:44:02');

-- --------------------------------------------------------

--
-- Table structure for table `cerita`
--

CREATE TABLE `cerita` (
  `id_cerita` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi_cerita` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cerita`
--

INSERT INTO `cerita` (`id_cerita`, `judul`, `deskripsi_cerita`, `gambar`, `created_at`, `updated_at`) VALUES
(12341, 'Zayyan Art Jewelry Ikut Pameran UMKM Jember', 'vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu v vdjsvsvsi ubjdvndjs hidvi sviknks hueihs hfusivh uhvisu', 'cerita_1765328685_8519.jpg', '2025-12-05 23:32:41', '2025-12-10 08:04:45'),
(12342, 'pameran', 'yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe vvvvyucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe vyucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe yucdjsvsnctncmuifehdnwuu udjmg funkd jfdjncj hfudfnjf fndjhe .', '1765327149_bg.jpg', '2025-12-10 07:39:09', '2025-12-10 07:39:09'),
(12344, 'pameran umkm jember raya ', 'pameran umkm jember raya diikuti oleh seluruh blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla blablablabla', 'cerita_1766072297_6771.png', '2025-12-18 22:12:13', '2025-12-18 22:38:17'),
(12345, 'adwadjnsak', 'jjsx msnxka', 'cerita_1766072338_5363.png', '2025-12-18 22:25:14', '2025-12-18 22:38:58');

-- --------------------------------------------------------

--
-- Table structure for table `contact_click`
--

CREATE TABLE `contact_click` (
  `id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_click`
--

INSERT INTO `contact_click` (`id`, `platform`, `created_at`) VALUES
(1, 'whatsapp', '2025-12-19 12:47:10'),
(2, 'instagram', '2025-12-19 12:47:36'),
(3, 'whatsapp', '2025-12-19 12:55:33'),
(4, 'whatsapp', '2025-12-19 12:57:41'),
(5, 'whatsapp', '2025-12-19 13:31:20'),
(6, 'whatsapp', '2025-12-19 13:36:25'),
(7, 'whatsapp', '2025-12-19 13:37:39'),
(8, 'whatsapp', '2025-12-19 13:59:58');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` int(11) NOT NULL,
  `gambar` varchar(225) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `gambar`, `created_at`) VALUES
(101, 'galeri_1765275808_5569.jpg', '2025-12-09 17:23:28'),
(103, 'galeri_1766073516_5905.jpeg', '2025-12-18 22:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `info_usaha`
--

CREATE TABLE `info_usaha` (
  `id` int(11) NOT NULL,
  `nama_usaha` varchar(150) NOT NULL,
  `deskripsi_usaha` text DEFAULT NULL,
  `tentang_kami` text DEFAULT NULL,
  `visi_misi` text DEFAULT NULL,
  `keunggulan` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nomor_wa` char(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `maps_iframe` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info_usaha`
--

INSERT INTO `info_usaha` (`id`, `nama_usaha`, `deskripsi_usaha`, `tentang_kami`, `visi_misi`, `keunggulan`, `alamat`, `nomor_wa`, `email`, `instagram`, `maps_iframe`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'Zayyan Art Jewelry', 'Aksesoris Handmade Unik & Aesthetic yang dibuat dengan detail penuh cinta oleh Zayyan Art Jewelry', 'Zayyan Art Jewelry adalah usaha kerajinan handmade yang menghadirkan aksesoris aesthetic berkualitas tinggi. Setiap produk dibuat dengan detail dan kreativitas untuk memberikan nilai seni pada setiap gaya.', '- Menciptakan aksesoris handmade dengan kualitas terbaik\r\n\r\n- Menghadirkan desain yang elegan dan penuh karakter\r\n\r\n- Memberdayakan perempuan melalui karya kreatif', '100% Handmade dengan bahan-bahan berkualitas dan desain yang eksklusif dan tentunya bisa menyesuikan dengan selera anda.', 'Jl. Imam Bonjol No.45, Kedungpiring, Tegal Besar, Kec. Kaliwates, Kabupaten Jember, Jawa Timur 68131.', '6282337216526', 'zayyanart.j@gmail.com', 'https://www.instagram.com/lokashine_?igsh=MXhhem1vMTF5anl3bA==', '<iframe src=\"https://www.google.com/maps/embed?pb=!4v1765376427116!6m8!1m7!1sJfNVmPISJC5XOaIXpLblsw!2m2!1d-8.188939754494575!2d113.6781414369651!3f290.19156258431667!4f0.30828941352943673!5f0.7820865974627469\" width=\"400\" height=\"200\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'logo_1766144999_8686.png', '2025-12-10 14:36:52', '2025-12-19 11:49:59');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `gambar`, `created_at`, `updated_at`) VALUES
(1231, 'Kalung', 'kategori_1765272228_2521.jpg', '2025-12-05 23:27:28', '2025-12-09 16:23:48'),
(1232, 'Anting', 'kategori_1765272953_9089.jpg', '2025-12-05 23:27:53', '2025-12-09 16:35:53'),
(1233, 'Gelang', 'kategori_1765325838_9380.jpg', '2025-12-09 16:00:51', '2025-12-10 07:17:18'),
(1234, 'Cincin', 'kategori_1765272993_5154.jpg', '2025-12-09 16:04:00', '2025-12-09 16:36:33'),
(1235, 'Bros', 'kategori_1765273011_5125.jpg', '2025-12-09 16:12:13', '2025-12-09 16:36:51');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `bahan` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `nama_produk`, `harga`, `deskripsi`, `gambar`, `bahan`, `created_at`, `updated_at`) VALUES
(20251, 1231, 'Kalung kuning', 120000.00, 'kalung ini blablablabla', 'produk_1765265529_6290.jpg', 'kawat', '2025-12-05 23:28:54', '2025-12-09 14:32:09'),
(20252, 1232, 'Anting Batu Putih', 250000.00, 'Ating dengan batu warna puting yang terlihat tampak elegan', 'produk_1765384035_7325.jpg', 'Batu Putih Permata', '2025-12-09 13:53:08', '2025-12-10 23:32:31');

-- --------------------------------------------------------

--
-- Table structure for table `testimoni`
--

CREATE TABLE `testimoni` (
  `id_testi` int(11) NOT NULL,
  `gambar` varchar(225) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimoni`
--

INSERT INTO `testimoni` (`id_testi`, `gambar`, `created_at`) VALUES
(2021, 'testimoni_1766119898_5048.png', '2025-12-05 23:31:37'),
(2022, '1765330347_testi1.png', '2025-12-10 08:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_logs`
--

CREATE TABLE `visitor_logs` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `visited_page` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitor_logs`
--

INSERT INTO `visitor_logs` (`id`, `ip_address`, `user_agent`, `visited_page`, `created_at`) VALUES
(1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:42:28'),
(2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:44:11'),
(3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:44:40'),
(4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:47:15'),
(5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:47:57'),
(6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:48:14'),
(7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:53:15'),
(8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:54:18'),
(9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:55:22'),
(10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:56:01'),
(11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:56:19'),
(12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 04:57:31'),
(13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:05:23'),
(14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:05:53'),
(15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:06:38'),
(16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:08:47'),
(17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:18:47'),
(18, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:18:53'),
(19, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:20:48'),
(20, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:22:46'),
(21, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:23:44'),
(22, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:23:45'),
(23, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:24:20'),
(24, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:25:06'),
(25, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:25:28'),
(26, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:26:11'),
(27, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:27:13'),
(28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:30:04'),
(29, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:30:28'),
(30, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan_admin/index.php', '2025-12-10 05:31:05'),
(31, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/zayyan_admin/index.php', '2025-12-10 05:35:28'),
(32, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '/zayyan_admin/index.php', '2025-12-10 05:40:52'),
(33, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 12:45:13'),
(34, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 12:45:15'),
(35, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 12:55:18'),
(36, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 12:55:31'),
(37, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 12:57:36'),
(38, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 13:30:59'),
(39, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 13:32:07'),
(40, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 13:33:23'),
(41, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 13:34:02'),
(42, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 13:34:54'),
(43, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php?platform=whatsapp', '2025-12-19 13:35:01'),
(44, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php?platform=whatsapp', '2025-12-19 13:36:25'),
(45, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 13:36:39'),
(46, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 13:37:35'),
(47, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php?platform=whatsapp', '2025-12-19 13:37:39'),
(48, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/', '2025-12-19 13:50:00'),
(49, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 14:01:23'),
(50, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 14:01:32'),
(51, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 14:01:45'),
(52, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '/zayyan/index.php', '2025-12-19 14:01:51');

-- --------------------------------------------------------

--
-- Table structure for table `wa_messages`
--

CREATE TABLE `wa_messages` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `pesan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wa_messages`
--

INSERT INTO `wa_messages` (`id`, `nama`, `pesan`, `created_at`) VALUES
(1, 'faizah', 'halo ', '2025-12-19 20:48:31'),
(2, 'faizah', 'halo ngetes ina', '2025-12-19 20:50:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cerita`
--
ALTER TABLE `cerita`
  ADD PRIMARY KEY (`id_cerita`);

--
-- Indexes for table `contact_click`
--
ALTER TABLE `contact_click`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indexes for table `info_usaha`
--
ALTER TABLE `info_usaha`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `fk_kategori` (`id_kategori`);

--
-- Indexes for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id_testi`);

--
-- Indexes for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wa_messages`
--
ALTER TABLE `wa_messages`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2210205;

--
-- AUTO_INCREMENT for table `cerita`
--
ALTER TABLE `cerita`
  MODIFY `id_cerita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12346;

--
-- AUTO_INCREMENT for table `contact_click`
--
ALTER TABLE `contact_click`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `info_usaha`
--
ALTER TABLE `info_usaha`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1237;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20260;

--
-- AUTO_INCREMENT for table `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id_testi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2024;

--
-- AUTO_INCREMENT for table `visitor_logs`
--
ALTER TABLE `visitor_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `wa_messages`
--
ALTER TABLE `wa_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
