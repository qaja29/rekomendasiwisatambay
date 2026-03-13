-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 26, 2026 at 03:26 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mbay`
--

-- --------------------------------------------------------

--
-- Table structure for table `alternatif`
--

CREATE TABLE `alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `bobot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alternatif`
--

INSERT INTO `alternatif` (`id_alternatif`, `id_lokasi`, `id_kriteria`, `bobot`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 1, 3, 6),
(4, 1, 4, 3),
(5, 1, 5, 3),
(6, 2, 1, 1),
(7, 2, 2, 4),
(8, 2, 3, 6),
(9, 2, 4, 5),
(10, 2, 5, 3),
(11, 3, 1, 3),
(12, 3, 2, 2),
(13, 3, 3, 3),
(14, 3, 4, 4),
(15, 3, 5, 1),
(16, 4, 1, 4),
(17, 4, 2, 4),
(18, 4, 3, 3),
(19, 4, 4, 1),
(20, 4, 5, 3),
(21, 5, 1, 3),
(22, 5, 2, 4),
(23, 5, 3, 4),
(24, 5, 4, 5),
(25, 5, 5, 2),
(26, 6, 1, 3),
(27, 6, 2, 1),
(28, 6, 3, 6),
(29, 6, 4, 2),
(30, 6, 5, 1),
(31, 7, 1, 2),
(32, 7, 2, 1),
(33, 7, 3, 5),
(34, 7, 4, 2),
(35, 7, 5, 1),
(36, 8, 1, 1),
(37, 8, 2, 2),
(38, 8, 3, 5),
(39, 8, 4, 3),
(40, 8, 5, 3),
(41, 9, 1, 2),
(42, 9, 2, 1),
(43, 9, 3, 2),
(44, 9, 4, 4),
(45, 9, 5, 3),
(46, 10, 1, 1),
(47, 10, 2, 3),
(48, 10, 3, 2),
(49, 10, 4, 1),
(50, 10, 5, 2);

-- --------------------------------------------------------

--
-- Table structure for table `hasil_ranking`
--

CREATE TABLE `hasil_ranking` (
  `id_hasil` int(11) NOT NULL,
  `id_cek` int(11) DEFAULT NULL,
  `id_lokasi` int(11) DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  `outdegree` int(11) DEFAULT NULL,
  `indegree` int(11) DEFAULT NULL,
  `net` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_ranking`
--

INSERT INTO `hasil_ranking` (`id_hasil`, `id_cek`, `id_lokasi`, `rank`, `outdegree`, `indegree`, `net`, `created_at`) VALUES
(1, 1769061378, 4, 1, 4, 1, 3, '2026-01-22 05:56:18'),
(2, 1769061378, 2, 2, 3, 1, 2, '2026-01-22 05:56:18'),
(3, 1769061378, 1, 3, 3, 2, 1, '2026-01-22 05:56:18'),
(4, 1769061378, 3, 4, 3, 2, 1, '2026-01-22 05:56:18'),
(5, 1769061378, 9, 5, 3, 2, 1, '2026-01-22 05:56:18'),
(6, 1769061378, 7, 6, 1, 0, 1, '2026-01-22 05:56:18'),
(7, 1769061378, 8, 7, 1, 3, -2, '2026-01-22 05:56:18'),
(8, 1769061378, 5, 8, 0, 2, -2, '2026-01-22 05:56:18'),
(9, 1769061378, 10, 9, 0, 2, -2, '2026-01-22 05:56:18'),
(10, 1769061378, 6, 10, 0, 3, -3, '2026-01-22 05:56:18'),
(11, 1769062053, 4, 1, 4, 1, 3, '2026-01-22 06:07:33'),
(12, 1769062053, 2, 2, 3, 1, 2, '2026-01-22 06:07:33'),
(13, 1769062053, 1, 3, 3, 2, 1, '2026-01-22 06:07:33'),
(14, 1769062053, 3, 4, 3, 2, 1, '2026-01-22 06:07:33'),
(15, 1769062053, 9, 5, 3, 2, 1, '2026-01-22 06:07:33'),
(16, 1769062053, 7, 6, 1, 0, 1, '2026-01-22 06:07:33'),
(17, 1769062053, 8, 7, 1, 3, -2, '2026-01-22 06:07:33'),
(18, 1769062053, 5, 8, 0, 2, -2, '2026-01-22 06:07:33'),
(19, 1769062053, 10, 9, 0, 2, -2, '2026-01-22 06:07:33'),
(20, 1769062053, 6, 10, 0, 3, -3, '2026-01-22 06:07:33'),
(21, 1769088041, 2, 1, 4, 1, 3, '2026-01-22 13:20:44'),
(22, 1769088041, 4, 2, 4, 1, 3, '2026-01-22 13:20:44'),
(23, 1769088041, 1, 3, 3, 2, 1, '2026-01-22 13:20:44'),
(24, 1769088041, 3, 4, 3, 2, 1, '2026-01-22 13:20:44'),
(25, 1769088041, 7, 5, 2, 0, 2, '2026-01-22 13:20:44'),
(26, 1769088041, 9, 6, 2, 2, 0, '2026-01-22 13:20:44'),
(27, 1769088041, 8, 7, 1, 3, -2, '2026-01-22 13:20:44'),
(28, 1769088041, 6, 8, 1, 4, -3, '2026-01-22 13:20:44'),
(29, 1769088041, 5, 9, 0, 2, -2, '2026-01-22 13:20:44'),
(30, 1769088041, 10, 10, 0, 3, -3, '2026-01-22 13:20:44'),
(31, 1769179613, 3, 1, 3, 1, 2, '2026-01-23 14:46:53'),
(32, 1769179613, 1, 2, 3, 2, 1, '2026-01-23 14:46:53'),
(33, 1769179613, 9, 3, 3, 2, 1, '2026-01-23 14:46:53'),
(34, 1769179613, 4, 4, 2, 0, 2, '2026-01-23 14:46:53'),
(35, 1769179613, 2, 5, 1, 0, 1, '2026-01-23 14:46:53'),
(36, 1769179613, 7, 6, 1, 0, 1, '2026-01-23 14:46:53'),
(37, 1769179613, 8, 7, 1, 2, -1, '2026-01-23 14:46:53'),
(38, 1769179613, 5, 8, 0, 1, -1, '2026-01-23 14:46:53'),
(39, 1769179613, 10, 9, 0, 2, -2, '2026-01-23 14:46:53'),
(40, 1769179613, 6, 10, 0, 4, -4, '2026-01-23 14:46:53'),
(41, 1769366191, 2, 1, 4, 1, 3, '2026-01-25 18:36:31'),
(42, 1769366191, 4, 2, 4, 1, 3, '2026-01-25 18:36:31'),
(43, 1769366191, 1, 3, 3, 2, 1, '2026-01-25 18:36:31'),
(44, 1769366191, 3, 4, 3, 2, 1, '2026-01-25 18:36:31'),
(45, 1769366191, 9, 5, 3, 2, 1, '2026-01-25 18:36:31'),
(46, 1769366191, 7, 6, 1, 0, 1, '2026-01-25 18:36:31'),
(47, 1769366191, 8, 7, 1, 3, -2, '2026-01-25 18:36:31'),
(48, 1769366191, 5, 8, 0, 2, -2, '2026-01-25 18:36:31'),
(49, 1769366191, 10, 9, 0, 2, -2, '2026-01-25 18:36:31'),
(50, 1769366191, 6, 10, 0, 4, -4, '2026-01-25 18:36:31');

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `nama_kriteria` text NOT NULL,
  `code_kriteria` varchar(5) NOT NULL,
  `jenis` enum('cost','benefit') NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `nama_kriteria`, `code_kriteria`, `jenis`, `keterangan`) VALUES
(1, 'Biaya Masuk', 'C1', 'cost', 'Biaya masuk atau parkir'),
(2, 'Jarak Lokasi', 'C2', 'cost', 'Jarak Lokasi Dari Pusat Kota'),
(3, 'Fasilitas', 'C3', 'benefit', 'Fasilitas yang disediakan'),
(4, 'Akses', 'C4', 'benefit', 'akses jalan ke lokasi wisata'),
(5, 'Jumlah Pengunjung', 'C5', 'benefit', 'Jumlah Pengunjung/tahun');

-- --------------------------------------------------------

--
-- Table structure for table `kriteria_lokasi`
--

CREATE TABLE `kriteria_lokasi` (
  `id_kl` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `Biaya Masuk` text NOT NULL,
  `Jarak Lokasi` text NOT NULL,
  `Fasilitas` text NOT NULL,
  `Akses` text NOT NULL,
  `Jumlah Pengunjung` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria_lokasi`
--

INSERT INTO `kriteria_lokasi` (`id_kl`, `id_lokasi`, `Biaya Masuk`, `Jarak Lokasi`, `Fasilitas`, `Akses`, `Jumlah Pengunjung`) VALUES
(1, 1, '<5000', '83', 'Pos Jaga, Lopo, Tempat Parkir', 'Aspal', '2882'),
(2, 2, 'free', '12', 'Tidak ada ', 'Aspal', '237'),
(3, 3, 'free', '12', 'Tidak ada ', 'Pengerasan', '577'),
(4, 4, 'free', '10', 'Tidak ada ', 'Jalan Tanah', '229'),
(5, 5, 'free', '15', 'Tidak ada ', 'Pengerasan', '1587'),
(6, 6, '<5000', '10', 'Kantin, Pos Jaga, Lopo, Tempat Parkir', 'Pengerasan', '927'),
(7, 7, 'free', '50', 'Tidak ada ', 'Perahu Motor', '293'),
(8, 8, 'free', '49', 'Tidak ada ', 'Jalan Tanah', '50'),
(9, 9, 'free', '16', 'Tidak ada ', 'Aspal', '27'),
(10, 10, 'free', '56', 'Tidak ada ', 'Aspal', '149');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id_lokasi` int(11) NOT NULL,
  `nama_lokasi` text NOT NULL,
  `jenis_lokasi` enum('Alam','Budaya','Buatan','Minat Khusus') NOT NULL,
  `jenis_lokasi2` enum('Alam','Budaya','Buatan','Minat Khusus') DEFAULT NULL,
  `desa` varchar(50) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `titik_lokasi` text NOT NULL,
  `gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id_lokasi`, `nama_lokasi`, `jenis_lokasi`, `jenis_lokasi2`, `desa`, `kecamatan`, `titik_lokasi`, `gambar`) VALUES
(1, 'Pantai Ena Gera', 'Alam', NULL, 'Wolotelu', 'Mauponggo', '-8.890939577297715, 121.20465670760485', '1'),
(2, 'Pantai Batu Mau Embo', 'Alam', NULL, 'Tonggo', 'Nangaroro', '-8.837882657877781, 121.36918071048355', '2'),
(3, 'Pantai Dan Air Panas Maropokot', 'Alam', 'Minat Khusus', 'Marapokot', 'Aesesa', '-8.525132963217187, 121.32784216772413', '3'),
(4, 'Pantai Tonggurambang', 'Alam', NULL, 'Tonggurambang', 'Aesesa', '-8.498476399654962, 121.31358466589042', '4'),
(5, 'Pantai Dan Air Panas Nangadhero', 'Alam', 'Minat Khusus', 'Nangadhero', 'Aesesa', '-8.536872772312911, 121.33468678164216', '5'),
(6, 'Pantai Kota Jogo', 'Alam', NULL, 'Anakoli', 'Wolowae', '-8.576346531911149, 121.4099638237137', '6'),
(7, 'Pulau Kinde', 'Alam', NULL, 'Tendakinde', 'Wolowae', '-8.565836937577675, 121.50123976773507', '7'),
(8, 'Gunung Ebulobo', 'Alam', NULL, 'Mulakoli', 'Boawae', '-8.819151551273075, 121.17999992177117', '8'),
(9, 'Bukit Wewerowet', 'Alam', NULL, 'Nggolonio', 'Aesesa', '-8.4790825331122, 121.23543645095144', '9'),
(10, 'Desa Wisata Pajoreja', 'Alam', NULL, 'Ululoga', 'Mauponggo', '-8.844917368746932, 121.19594605281117', '10');

-- --------------------------------------------------------

--
-- Table structure for table `subkriteria`
--

CREATE TABLE `subkriteria` (
  `id_subkriteria` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nama_subkriteria` text NOT NULL,
  `bobot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subkriteria`
--

INSERT INTO `subkriteria` (`id_subkriteria`, `id_kriteria`, `nama_subkriteria`, `bobot`) VALUES
(1, 1, 'free', 4),
(2, 1, '< Rp. 5.000', 3),
(3, 1, 'Rp. 5.000 - Rp. 10.000', 2),
(4, 1, '> Rp. 10.000', 1),
(5, 2, '<10 Km', 5),
(6, 2, '10-<15 Km', 4),
(7, 2, '15-<25 Km', 3),
(8, 2, '25-50 Km', 2),
(9, 2, '>50 Km', 1),
(10, 3, 'Lengkap', 4),
(11, 3, 'Cukup', 3),
(12, 3, 'Kurang', 2),
(13, 3, 'Tidak Ada', 1),
(14, 4, 'Sangat mudah', 5),
(15, 4, 'Mudah', 4),
(16, 4, 'Cukup sulit', 3),
(17, 4, 'Sulit', 2),
(18, 4, 'Sangat sulit', 1),
(19, 5, 'Tinggi (300->500 Orang)', 3),
(20, 5, 'Sedang (100 -<300 Orang)', 2),
(21, 5, 'Rendah (<100 Orang)', 1),
(22, 3, 'Sangat Lengkap', 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indexes for table `hasil_ranking`
--
ALTER TABLE `hasil_ranking`
  ADD PRIMARY KEY (`id_hasil`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `kriteria_lokasi`
--
ALTER TABLE `kriteria_lokasi`
  ADD PRIMARY KEY (`id_kl`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indexes for table `subkriteria`
--
ALTER TABLE `subkriteria`
  ADD PRIMARY KEY (`id_subkriteria`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `hasil_ranking`
--
ALTER TABLE `hasil_ranking`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kriteria_lokasi`
--
ALTER TABLE `kriteria_lokasi`
  MODIFY `id_kl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subkriteria`
--
ALTER TABLE `subkriteria`
  MODIFY `id_subkriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
