-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Mar 2026 pada 07.22
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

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
-- Struktur dari tabel `alternatif`
--

CREATE TABLE `alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `bobot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alternatif`
--

INSERT INTO `alternatif` (`id_alternatif`, `id_lokasi`, `id_kriteria`, `bobot`) VALUES
(1, 1, 1, 3),
(2, 1, 2, 1),
(3, 1, 3, 3),
(4, 1, 4, 5),
(5, 1, 5, 3),
(6, 2, 1, 1),
(7, 2, 2, 4),
(8, 2, 3, 6),
(9, 2, 4, 5),
(10, 2, 5, 2),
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
(41, 9, 1, 4),
(42, 9, 2, 3),
(43, 9, 3, 1),
(44, 9, 4, 5),
(45, 9, 5, 1),
(46, 10, 1, 1),
(47, 10, 2, 3),
(48, 10, 3, 2),
(49, 10, 4, 1),
(50, 10, 5, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_activation_attempts`
--

CREATE TABLE `auth_activation_attempts` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_groups`
--

CREATE TABLE `auth_groups` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_groups_permissions`
--

CREATE TABLE `auth_groups_permissions` (
  `group_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `permission_id` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_groups_users`
--

CREATE TABLE `auth_groups_users` (
  `group_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_logins`
--

CREATE TABLE `auth_logins` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `auth_logins`
--

INSERT INTO `auth_logins` (`id`, `ip_address`, `email`, `user_id`, `date`, `success`) VALUES
(1, '::1', 'ilkomalens@gmail.com', NULL, '2026-02-08 12:07:51', 0),
(2, '::1', 'ilkomalens@gmail.com', NULL, '2026-02-08 12:51:00', 0),
(3, '::1', 'ilkomalens@gmail.com', NULL, '2026-02-08 12:52:49', 0),
(4, '::1', 'ilkomalens@gmail.com', NULL, '2026-02-08 13:03:57', 0),
(5, '::1', 'mbaywebsite@gmail.com', 1, '2026-02-09 11:23:19', 0),
(6, '::1', 'mbaywebsite@gmail.com', 2, '2026-02-09 11:25:17', 0),
(7, '::1', 'mbaywebsite@gmail.com', 2, '2026-02-09 11:26:05', 1),
(8, '::1', 'mbaywebsite@gmail.com', 2, '2026-02-09 11:50:37', 1),
(9, '::1', 'mbaywebsite@gmail.com', NULL, '2026-02-09 11:51:44', 0),
(10, '::1', 'mbaywebsite@gmail.com', 2, '2026-02-09 11:51:55', 1),
(11, '::1', 'mbaywebsite@gmail.com', 2, '2026-02-09 13:21:23', 1),
(12, '::1', 'mbaywebsite@gmail.com', 2, '2026-02-11 12:27:59', 1),
(13, '::1', 'mbaywebsite@gmail.com', 2, '2026-02-12 11:46:24', 1),
(14, '::1', 'mbaywebsite@gmail.com', 2, '2026-03-03 13:35:10', 1),
(15, '::1', 'admin', NULL, '2026-03-07 12:55:46', 0),
(16, '::1', 'mbaywebsite@gmail.com', NULL, '2026-03-07 12:57:18', 0),
(17, '::1', 'mbaywebsite@gmail.com', 2, '2026-03-07 12:57:28', 1),
(18, '::1', 'admin', NULL, '2026-03-07 13:01:33', 0),
(19, '::1', 'mbaywebsite@gmail.com', 2, '2026-03-07 13:01:43', 1),
(20, '::1', 'mbaywebsite@gmail.com', 2, '2026-03-08 02:53:48', 1),
(21, '::1', 'mbaywebsite@gmail.com', 2, '2026-03-11 04:20:03', 1),
(22, '::1', 'mbaywebsite@gmail.com', 2, '2026-03-11 06:00:11', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_permissions`
--

CREATE TABLE `auth_permissions` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_reset_attempts`
--

CREATE TABLE `auth_reset_attempts` (
  `id` int(11) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_tokens`
--

CREATE TABLE `auth_tokens` (
  `id` int(11) UNSIGNED NOT NULL,
  `selector` varchar(255) NOT NULL,
  `hashedValidator` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `expires` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `auth_users_permissions`
--

CREATE TABLE `auth_users_permissions` (
  `user_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `permission_id` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kriteria_lokasi`
--

CREATE TABLE `data_kriteria_lokasi` (
  `id_data` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_kriteria_lokasi`
--

INSERT INTO `data_kriteria_lokasi` (`id_data`, `id_lokasi`, `id_kriteria`, `nilai`) VALUES
(1, 1, 1, '< Rp. 5.000'),
(2, 1, 2, '83'),
(3, 1, 3, '[\"Pos Jaga\",\"Lopo\\/Penginapan\",\"Tempat Parkir\"]'),
(4, 1, 4, 'Sangat mudah'),
(5, 1, 5, '2882'),
(6, 2, 1, 'free'),
(7, 2, 2, '12'),
(8, 2, 3, '[\"Tidak Ada\"]'),
(9, 2, 4, 'Sangat mudah'),
(10, 2, 5, '237'),
(11, 3, 1, 'free'),
(12, 3, 2, '12'),
(13, 3, 3, '[\"Tidak Ada\"]'),
(14, 3, 4, 'Cukup sulit'),
(15, 3, 5, '577'),
(16, 4, 1, 'free'),
(17, 4, 2, '10'),
(18, 4, 3, '[\"Tidak Ada\"]'),
(19, 4, 4, 'Cukup sulit'),
(20, 4, 5, '229'),
(21, 5, 1, 'free'),
(22, 5, 2, '15'),
(23, 5, 3, '[\"Tidak Ada\"]'),
(24, 5, 4, 'Mudah'),
(25, 5, 5, '1587'),
(26, 6, 1, '< Rp. 5.000'),
(27, 6, 2, '10'),
(28, 6, 3, '[\"Tidak Ada\"]'),
(29, 6, 4, 'Mudah'),
(30, 6, 5, '927'),
(31, 7, 1, 'free'),
(32, 7, 2, '50'),
(33, 7, 3, '[\"Tidak Ada\"]'),
(34, 7, 4, 'Sulit'),
(35, 7, 5, '293'),
(36, 8, 1, 'free'),
(37, 8, 2, '49'),
(38, 8, 3, '[\"Tidak Ada\"]'),
(39, 8, 4, 'Cukup sulit'),
(40, 8, 5, '50'),
(41, 9, 1, 'free'),
(42, 9, 2, '16'),
(43, 9, 3, '[\"Tidak Ada\"]'),
(44, 9, 4, 'Sangat mudah'),
(45, 9, 5, '27'),
(46, 10, 1, 'free'),
(47, 10, 2, '56'),
(48, 10, 3, '[\"Tidak Ada\"]'),
(49, 10, 4, 'Sangat mudah'),
(50, 10, 5, '149');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gambar`
--

CREATE TABLE `gambar` (
  `id_gambar` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `nama_gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gambar`
--

INSERT INTO `gambar` (`id_gambar`, `id_lokasi`, `nama_gambar`) VALUES
(11, 1, 'pantai-ena-gera/1770123325_c9a8e726a0f1a6ba66d2.jpg'),
(12, 2, 'pantai-batu-mau-embo/1770122929_3f0ad20661e5e0426a1c.jpg'),
(13, 3, 'pantai-dan-air-panas-maropokot/1770123072_579ab52ce7744787791b.jpg'),
(14, 4, 'pantai-tonggurambang/1770123671_691d2b995fd8689e53b3.jpg'),
(15, 5, 'pantai-dan-air-panas-nangadhero/1770123217_60615899ecde35bc2862.jpg'),
(16, 6, 'pantai-kota-jogo/1770123553_292fdfb0d88daaaa8523.jpg'),
(17, 7, 'pulau-kinde/1770124023_cba6d014c24b66afdaf8.jpg'),
(18, 8, 'gunung-ebulobo/1770122898_429d9a4aa2f8a0f7fc88.jpeg'),
(19, 9, 'bukit-weworowet/1770124078_a90254b8c872c133a100.jpg'),
(20, 10, 'desa-wisata-pajoreja/1770122871_b281fc3576282297d164.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_ranking`
--

CREATE TABLE `hasil_ranking` (
  `id_hasil` int(11) NOT NULL,
  `id_cek` varchar(50) DEFAULT NULL,
  `id_lokasi` int(11) DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  `outdegree` int(11) DEFAULT NULL,
  `indegree` int(11) DEFAULT NULL,
  `net` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_ranking`
--

INSERT INTO `hasil_ranking` (`id_hasil`, `id_cek`, `id_lokasi`, `rank`, `outdegree`, `indegree`, `net`, `created_at`) VALUES
(1, 'cek_69a6e1a4c50452.56178763', 4, 1, 5, 1, 4, '2026-03-03 13:27:52'),
(2, 'cek_69a6e1a4c50452.56178763', 2, 2, 4, 2, 2, '2026-03-03 13:27:52'),
(3, 'cek_69a6e1a4c50452.56178763', 7, 3, 2, 0, 2, '2026-03-03 13:27:52'),
(4, 'cek_69a6e1a4c50452.56178763', 1, 4, 2, 2, 0, '2026-03-03 13:27:52'),
(5, 'cek_69a6e1a4c50452.56178763', 8, 5, 1, 1, 0, '2026-03-03 13:27:52'),
(6, 'cek_69a6e1a4c50452.56178763', 3, 6, 1, 2, -1, '2026-03-03 13:27:52'),
(7, 'cek_69a6e1a4c50452.56178763', 6, 7, 1, 2, -1, '2026-03-03 13:27:52'),
(8, 'cek_69a6e1a4c50452.56178763', 5, 8, 1, 3, -2, '2026-03-03 13:27:52'),
(9, 'cek_69a6e1a4c50452.56178763', 9, 9, 1, 3, -2, '2026-03-03 13:27:52'),
(10, 'cek_69a6e1a4c50452.56178763', 10, 10, 0, 2, -2, '2026-03-03 13:27:52'),
(11, 'cek_69a7f3d4a162b0.50220009', 4, 1, 5, 1, 4, '2026-03-04 08:57:36'),
(12, 'cek_69a7f3d4a162b0.50220009', 2, 2, 4, 2, 2, '2026-03-04 08:57:36'),
(13, 'cek_69a7f3d4a162b0.50220009', 1, 3, 2, 2, 0, '2026-03-04 08:57:36'),
(14, 'cek_69a7f3d4a162b0.50220009', 7, 4, 1, 0, 1, '2026-03-04 08:57:36'),
(15, 'cek_69a7f3d4a162b0.50220009', 8, 5, 1, 1, 0, '2026-03-04 08:57:36'),
(16, 'cek_69a7f3d4a162b0.50220009', 3, 6, 1, 2, -1, '2026-03-04 08:57:36'),
(17, 'cek_69a7f3d4a162b0.50220009', 5, 7, 1, 3, -2, '2026-03-04 08:57:36'),
(18, 'cek_69a7f3d4a162b0.50220009', 9, 8, 1, 3, -2, '2026-03-04 08:57:36'),
(19, 'cek_69a7f3d4a162b0.50220009', 10, 9, 0, 0, 0, '2026-03-04 08:57:36'),
(20, 'cek_69a7f3d4a162b0.50220009', 6, 10, 0, 2, -2, '2026-03-04 08:57:36'),
(21, 'cek_69ac2bf28af093.93316377', 6, 1, 2, 0, 2, '2026-03-07 13:45:39'),
(22, 'cek_69ac2bf28af093.93316377', 3, 2, 2, 1, 1, '2026-03-07 13:45:39'),
(23, 'cek_69ac2bf28af093.93316377', 4, 3, 2, 2, 0, '2026-03-07 13:45:39'),
(24, 'cek_69ac2bf28af093.93316377', 7, 4, 1, 0, 1, '2026-03-07 13:45:39'),
(25, 'cek_69ac2bf28af093.93316377', 10, 5, 1, 0, 1, '2026-03-07 13:45:39'),
(26, 'cek_69ac2bf28af093.93316377', 1, 6, 1, 2, -1, '2026-03-07 13:45:39'),
(27, 'cek_69ac2bf28af093.93316377', 8, 7, 1, 2, -1, '2026-03-07 13:45:39'),
(28, 'cek_69ac2bf28af093.93316377', 2, 8, 0, 1, -1, '2026-03-07 13:45:39'),
(29, 'cek_69ac2bf28af093.93316377', 5, 9, 0, 1, -1, '2026-03-07 13:45:39'),
(30, 'cek_69ac2bf28af093.93316377', 9, 10, 0, 1, -1, '2026-03-07 13:45:39'),
(31, 'cek_69ace7215210b8.25511863', 4, 1, 3, 2, 1, '2026-03-08 03:04:14'),
(32, 'cek_69ace7215210b8.25511863', 9, 2, 3, 3, 0, '2026-03-08 03:04:14'),
(33, 'cek_69ace7215210b8.25511863', 8, 3, 2, 0, 2, '2026-03-08 03:04:14'),
(34, 'cek_69ace7215210b8.25511863', 1, 4, 2, 2, 0, '2026-03-08 03:04:14'),
(35, 'cek_69ace7215210b8.25511863', 10, 5, 1, 0, 1, '2026-03-08 03:04:14'),
(36, 'cek_69ace7215210b8.25511863', 2, 6, 1, 1, 0, '2026-03-08 03:04:14'),
(37, 'cek_69ace7215210b8.25511863', 5, 7, 1, 1, 0, '2026-03-08 03:04:14'),
(38, 'cek_69ace7215210b8.25511863', 7, 8, 1, 1, 0, '2026-03-08 03:04:14'),
(39, 'cek_69ace7215210b8.25511863', 3, 9, 1, 2, -1, '2026-03-08 03:04:14'),
(40, 'cek_69ace7215210b8.25511863', 6, 10, 0, 3, -3, '2026-03-08 03:04:14'),
(41, 'cek_69ad2a87346f83.59987088', 9, 1, 4, 1, 3, '2026-03-08 07:54:57'),
(42, 'cek_69ad2a87346f83.59987088', 4, 2, 3, 1, 2, '2026-03-08 07:54:57'),
(43, 'cek_69ad2a87346f83.59987088', 1, 3, 2, 2, 0, '2026-03-08 07:54:57'),
(44, 'cek_69ad2a87346f83.59987088', 3, 4, 2, 2, 0, '2026-03-08 07:54:57'),
(45, 'cek_69ad2a87346f83.59987088', 7, 5, 1, 0, 1, '2026-03-08 07:54:57'),
(46, 'cek_69ad2a87346f83.59987088', 2, 6, 1, 2, -1, '2026-03-08 07:54:57'),
(47, 'cek_69ad2a87346f83.59987088', 5, 7, 1, 2, -1, '2026-03-08 07:54:57'),
(48, 'cek_69ad2a87346f83.59987088', 8, 8, 1, 2, -1, '2026-03-08 07:54:57'),
(49, 'cek_69ad2a87346f83.59987088', 10, 9, 0, 0, 0, '2026-03-08 07:54:57'),
(50, 'cek_69ad2a87346f83.59987088', 6, 10, 0, 3, -3, '2026-03-08 07:54:57'),
(51, 'cek_69b0f2390e5da2.90828771', 3, 1, 0, 0, 0, '2026-03-11 04:40:37'),
(52, 'cek_69b0f2390e5da2.90828771', 5, 2, 0, 0, 0, '2026-03-11 04:40:37'),
(53, 'cek_69b0f26c60bf14.06490538', 8, 1, 4, 1, 3, '2026-03-11 04:41:24'),
(54, 'cek_69b0f26c60bf14.06490538', 2, 2, 3, 1, 2, '2026-03-11 04:41:24'),
(55, 'cek_69b0f26c60bf14.06490538', 4, 3, 3, 1, 2, '2026-03-11 04:41:24'),
(56, 'cek_69b0f26c60bf14.06490538', 3, 4, 3, 2, 1, '2026-03-11 04:41:24'),
(57, 'cek_69b0f26c60bf14.06490538', 1, 5, 2, 3, -1, '2026-03-11 04:41:24'),
(58, 'cek_69b0f26c60bf14.06490538', 7, 6, 1, 0, 1, '2026-03-11 04:41:24'),
(59, 'cek_69b0f26c60bf14.06490538', 10, 7, 1, 2, -1, '2026-03-11 04:41:24'),
(60, 'cek_69b0f26c60bf14.06490538', 6, 8, 1, 3, -2, '2026-03-11 04:41:24'),
(61, 'cek_69b0f26c60bf14.06490538', 5, 9, 0, 2, -2, '2026-03-11 04:41:24'),
(62, 'cek_69b0f26c60bf14.06490538', 9, 10, 0, 3, -3, '2026-03-11 04:41:24'),
(63, 'cek_69b0f4e7d1e6d7.59472934', 4, 1, 5, 1, 4, '2026-03-11 04:51:59'),
(64, 'cek_69b0f4e7d1e6d7.59472934', 2, 2, 3, 2, 1, '2026-03-11 04:51:59'),
(65, 'cek_69b0f4e7d1e6d7.59472934', 9, 3, 3, 2, 1, '2026-03-11 04:51:59'),
(66, 'cek_69b0f4e7d1e6d7.59472934', 7, 4, 2, 0, 2, '2026-03-11 04:51:59'),
(67, 'cek_69b0f4e7d1e6d7.59472934', 1, 5, 2, 2, 0, '2026-03-11 04:51:59'),
(68, 'cek_69b0f4e7d1e6d7.59472934', 6, 6, 1, 1, 0, '2026-03-11 04:51:59'),
(69, 'cek_69b0f4e7d1e6d7.59472934', 8, 7, 1, 2, -1, '2026-03-11 04:51:59'),
(70, 'cek_69b0f4e7d1e6d7.59472934', 3, 8, 1, 3, -2, '2026-03-11 04:51:59'),
(71, 'cek_69b0f4e7d1e6d7.59472934', 10, 9, 0, 2, -2, '2026-03-11 04:51:59'),
(72, 'cek_69b0f4e7d1e6d7.59472934', 5, 10, 0, 3, -3, '2026-03-11 04:51:59'),
(73, 'cek_69b0febfb3f1c8.18262885', 4, 1, 3, 0, 3, '2026-03-11 05:54:56'),
(74, 'cek_69b0febfb3f1c8.18262885', 2, 2, 2, 0, 2, '2026-03-11 05:54:56'),
(75, 'cek_69b0febfb3f1c8.18262885', 7, 3, 2, 0, 2, '2026-03-11 05:54:56'),
(76, 'cek_69b0febfb3f1c8.18262885', 6, 4, 2, 2, 0, '2026-03-11 05:54:56'),
(77, 'cek_69b0febfb3f1c8.18262885', 8, 5, 1, 1, 0, '2026-03-11 05:54:56'),
(78, 'cek_69b0febfb3f1c8.18262885', 3, 6, 1, 2, -1, '2026-03-11 05:54:56'),
(79, 'cek_69b0febfb3f1c8.18262885', 9, 7, 1, 2, -1, '2026-03-11 05:54:56'),
(80, 'cek_69b0febfb3f1c8.18262885', 1, 8, 1, 3, -2, '2026-03-11 05:54:56'),
(81, 'cek_69b0febfb3f1c8.18262885', 5, 9, 0, 1, -1, '2026-03-11 05:54:56'),
(82, 'cek_69b0febfb3f1c8.18262885', 10, 10, 0, 2, -2, '2026-03-11 05:54:56'),
(83, 'cek_69b104c2e778e5.14681204', 2, 1, 4, 1, 3, '2026-03-11 05:59:50'),
(84, 'cek_69b104c2e778e5.14681204', 4, 2, 4, 1, 3, '2026-03-11 05:59:50'),
(85, 'cek_69b104c2e778e5.14681204', 3, 3, 3, 2, 1, '2026-03-11 05:59:50'),
(86, 'cek_69b104c2e778e5.14681204', 8, 4, 2, 1, 1, '2026-03-11 05:59:50'),
(87, 'cek_69b104c2e778e5.14681204', 7, 5, 1, 0, 1, '2026-03-11 05:59:50'),
(88, 'cek_69b104c2e778e5.14681204', 1, 6, 1, 2, -1, '2026-03-11 05:59:50'),
(89, 'cek_69b104c2e778e5.14681204', 9, 7, 1, 2, -1, '2026-03-11 05:59:50'),
(90, 'cek_69b104c2e778e5.14681204', 6, 8, 1, 4, -3, '2026-03-11 05:59:50'),
(91, 'cek_69b104c2e778e5.14681204', 5, 9, 0, 2, -2, '2026-03-11 05:59:50'),
(92, 'cek_69b104c2e778e5.14681204', 10, 10, 0, 2, -2, '2026-03-11 05:59:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `nama_kriteria` text NOT NULL,
  `code_kriteria` varchar(5) NOT NULL,
  `jenis` text NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `nama_kriteria`, `code_kriteria`, `jenis`, `keterangan`) VALUES
(1, 'Biaya Masuk', 'C1', 'cost', 'Biaya masuk atau parkir'),
(2, 'Jarak Lokasi', 'C2', 'cost', 'Jarak Lokasi Dari Pusat Kota'),
(3, 'Fasilitas', 'C3', 'benefit', 'Fasilitas yang disediakan'),
(4, 'Akses', 'C4', 'benefit', 'akses jalan ke lokasi wisata'),
(5, 'Jumlah Pengunjung', 'C5', 'benefit', 'Jumlah Pengunjung/tahun');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria_lokasi`
--

CREATE TABLE `kriteria_lokasi` (
  `id_Kinput` int(11) NOT NULL,
  `id_cek` varchar(50) NOT NULL,
  `Id_kriteria` int(11) NOT NULL,
  `id_subkriteria` int(11) DEFAULT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria_lokasi`
--

INSERT INTO `kriteria_lokasi` (`id_Kinput`, `id_cek`, `Id_kriteria`, `id_subkriteria`, `keterangan`) VALUES
(1, 'cek_69a6e1a4c50452.56178763', 1, 1, ''),
(2, 'cek_69a6e1a4c50452.56178763', 2, 6, ''),
(3, 'cek_69a6e1a4c50452.56178763', 1, 1, ''),
(4, 'cek_69a6e1a4c50452.56178763', 2, 6, ''),
(5, 'cek_69a6e1a4c50452.56178763', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\"]'),
(6, 'cek_69a6e1a4c50452.56178763', 4, 14, ''),
(7, 'cek_69a6e1a4c50452.56178763', 5, 19, ''),
(8, 'cek_69a7f3d4a162b0.50220009', 1, 1, ''),
(9, 'cek_69a7f3d4a162b0.50220009', 2, 5, ''),
(10, 'cek_69a7f3d4a162b0.50220009', 3, NULL, '[\"Pos Jaga\"]'),
(11, 'cek_69a7f3d4a162b0.50220009', 4, 14, ''),
(12, 'cek_69a7f3d4a162b0.50220009', 5, 19, ''),
(13, 'cek_69ac1fe4c2c471.84027809', 1, 1, ''),
(14, 'cek_69ac1fe4c2c471.84027809', 2, 9, ''),
(15, 'cek_69ac1fe4c2c471.84027809', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\",\"MCK\\/Toilet\",\"Ruang Ganti\"]'),
(16, 'cek_69ac1fe4c2c471.84027809', 4, 18, ''),
(17, 'cek_69ac1fe4c2c471.84027809', 5, 21, ''),
(18, 'cek_69ac1ffa8bac38.99389196', 1, 1, ''),
(19, 'cek_69ac1ffa8bac38.99389196', 2, 5, ''),
(20, 'cek_69ac1ffa8bac38.99389196', 3, NULL, '[\"MCK\\/Toilet\",\"Tempat Parkir\"]'),
(21, 'cek_69ac1ffa8bac38.99389196', 4, 17, ''),
(22, 'cek_69ac1ffa8bac38.99389196', 5, 19, ''),
(23, 'cek_69ac2bf28af093.93316377', 1, 4, ''),
(24, 'cek_69ac2bf28af093.93316377', 2, 9, ''),
(25, 'cek_69ac2bf28af093.93316377', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\",\"MCK\\/Toilet\",\"Tempat Parkir\"]'),
(26, 'cek_69ac2bf28af093.93316377', 4, 18, ''),
(27, 'cek_69ac2bf28af093.93316377', 5, 21, ''),
(28, 'cek_69ace7215210b8.25511863', 1, 4, ''),
(29, 'cek_69ace7215210b8.25511863', 2, 7, ''),
(30, 'cek_69ace7215210b8.25511863', 3, NULL, '[\"Penginapan\\/Lopo\",\"MCK\\/Toilet\"]'),
(31, 'cek_69ace7215210b8.25511863', 4, 16, ''),
(32, 'cek_69ace7215210b8.25511863', 5, 19, ''),
(33, 'cek_69ad2a87346f83.59987088', 1, 3, ''),
(34, 'cek_69ad2a87346f83.59987088', 2, 8, ''),
(35, 'cek_69ad2a87346f83.59987088', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\",\"Ruang Ganti\"]'),
(36, 'cek_69ad2a87346f83.59987088', 4, 14, ''),
(37, 'cek_69ad2a87346f83.59987088', 5, 19, ''),
(38, 'cek_69ad2c98cb1d58.14493909', 1, 3, ''),
(39, 'cek_69ad2c98cb1d58.14493909', 2, 9, ''),
(40, 'cek_69ad2c98cb1d58.14493909', 3, NULL, '[\"Penginapan\\/Lopo\",\"MCK\\/Toilet\",\"Tempat Parkir\"]'),
(41, 'cek_69ad2c98cb1d58.14493909', 4, 14, ''),
(42, 'cek_69ad2c98cb1d58.14493909', 5, 20, ''),
(43, 'cek_69b0f22969d012.81995217', 1, 3, ''),
(44, 'cek_69b0f22969d012.81995217', 2, 8, ''),
(45, 'cek_69b0f22969d012.81995217', 3, NULL, '[\"Pos Jaga\",\"Ruang Ganti\"]'),
(46, 'cek_69b0f22969d012.81995217', 4, 15, ''),
(47, 'cek_69b0f22969d012.81995217', 5, 20, ''),
(48, 'cek_69b0f2390e5da2.90828771', 1, 4, ''),
(49, 'cek_69b0f2390e5da2.90828771', 2, 5, ''),
(50, 'cek_69b0f2390e5da2.90828771', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\",\"MCK\\/Toilet\",\"Ruang Ganti\"]'),
(51, 'cek_69b0f2390e5da2.90828771', 4, 17, ''),
(52, 'cek_69b0f2390e5da2.90828771', 5, 19, ''),
(53, 'cek_69b0f25b159323.04525967', 1, 1, ''),
(54, 'cek_69b0f25b159323.04525967', 2, 9, ''),
(55, 'cek_69b0f25b159323.04525967', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\",\"Ruang Ganti\"]'),
(56, 'cek_69b0f25b159323.04525967', 4, 14, ''),
(57, 'cek_69b0f25b159323.04525967', 5, 21, ''),
(58, 'cek_69b0f263db2d98.30713029', 1, 2, ''),
(59, 'cek_69b0f263db2d98.30713029', 2, 6, ''),
(60, 'cek_69b0f263db2d98.30713029', 3, NULL, '[\"Pos Jaga\",\"Tempat Parkir\"]'),
(61, 'cek_69b0f263db2d98.30713029', 4, 17, ''),
(62, 'cek_69b0f263db2d98.30713029', 5, 20, ''),
(63, 'cek_69b0f26c60bf14.06490538', 1, 2, ''),
(64, 'cek_69b0f26c60bf14.06490538', 2, 5, ''),
(65, 'cek_69b0f26c60bf14.06490538', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\"]'),
(66, 'cek_69b0f26c60bf14.06490538', 4, 16, ''),
(67, 'cek_69b0f26c60bf14.06490538', 5, 20, ''),
(68, 'cek_69b0f4deadfd79.22745039', 1, 2, ''),
(69, 'cek_69b0f4deadfd79.22745039', 2, 9, ''),
(70, 'cek_69b0f4deadfd79.22745039', 3, NULL, '[\"Pos Jaga\",\"MCK\\/Toilet\"]'),
(71, 'cek_69b0f4deadfd79.22745039', 4, 17, ''),
(72, 'cek_69b0f4deadfd79.22745039', 5, 21, ''),
(73, 'cek_69b0f4e7d1e6d7.59472934', 1, 2, ''),
(74, 'cek_69b0f4e7d1e6d7.59472934', 2, 7, ''),
(75, 'cek_69b0f4e7d1e6d7.59472934', 3, NULL, '[\"Pos Jaga\",\"Tempat Parkir\"]'),
(76, 'cek_69b0f4e7d1e6d7.59472934', 4, 15, ''),
(77, 'cek_69b0f4e7d1e6d7.59472934', 5, 19, ''),
(78, 'cek_69b0fe10d01381.97863953', 1, 2, ''),
(79, 'cek_69b0fe10d01381.97863953', 2, 7, ''),
(80, 'cek_69b0fe10d01381.97863953', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\"]'),
(81, 'cek_69b0fe10d01381.97863953', 4, 16, ''),
(82, 'cek_69b0fe10d01381.97863953', 5, 19, ''),
(83, 'cek_69b0febfb3f1c8.18262885', 1, 3, ''),
(84, 'cek_69b0febfb3f1c8.18262885', 2, 5, ''),
(85, 'cek_69b0febfb3f1c8.18262885', 3, NULL, '[\"Pos Jaga\",\"Tempat Parkir\"]'),
(86, 'cek_69b0febfb3f1c8.18262885', 4, 14, ''),
(87, 'cek_69b0febfb3f1c8.18262885', 5, 21, ''),
(88, 'cek_69b104c2e778e5.14681204', 1, 2, ''),
(89, 'cek_69b104c2e778e5.14681204', 2, 6, ''),
(90, 'cek_69b104c2e778e5.14681204', 3, NULL, '[\"Pos Jaga\",\"Penginapan\\/Lopo\"]'),
(91, 'cek_69b104c2e778e5.14681204', 4, 16, ''),
(92, 'cek_69b104c2e778e5.14681204', 5, 20, '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasi`
--

CREATE TABLE `lokasi` (
  `id_lokasi` int(11) NOT NULL,
  `nama_lokasi` text NOT NULL,
  `jenis_lokasi` text NOT NULL,
  `desa` varchar(50) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `titik_lokasi` text NOT NULL,
  `gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lokasi`
--

INSERT INTO `lokasi` (`id_lokasi`, `nama_lokasi`, `jenis_lokasi`, `desa`, `kecamatan`, `titik_lokasi`, `gambar`) VALUES
(1, 'Pantai Ena Gera', '[\"Alam\"]', 'Wolotelu', 'Mauponggo', '-8.890316966409731, 121.20434349903293', 'pantai-ena-gera/1770123325_c9a8e726a0f1a6ba66d2.jpg'),
(2, 'Pantai Batu Mau Embo', '[\"Alam\"]', 'Tonggo', 'Nangaroro', '-8.83790386078224, 121.36912706630255', 'pantai-batu-mau-embo/1770122929_3f0ad20661e5e0426a1c.jpg'),
(3, 'Pantai Dan Air Panas Maropokot', '[\"Alam\",\"Minat Khusus\"]', 'Marapokot', 'Aesesa', '-8.525213006049638, 121.32764706469602', 'pantai-dan-air-panas-maropokot/1770123072_579ab52ce7744787791b.jpg'),
(4, 'Pantai Tonggurambang', '[\"Alam\"]', 'Tonggurambang', 'Aesesa', '-8.57625105210279, 121.40996382397029', 'pantai-tonggurambang/1770123671_691d2b995fd8689e53b3.jpg'),
(5, 'Pantai Dan Air Panas Nangadhero', '[\"Alam\",\"Minat Khusus\"]', 'Nangadhero', 'Aesesa', '-8.537939080920456, 121.33584550087693', 'pantai-dan-air-panas-nangadhero/1770123217_60615899ecde35bc2862.jpg'),
(6, 'Pantai Kota Jogo', '[\"Alam\"]', 'Anakoli', 'Wolowae', '-8.576335923045237, 121.40996382397029', 'pantai-kota-jogo/1770123553_292fdfb0d88daaaa8523.jpg'),
(7, 'Pulau Kinde', '[\"Alam\"]', 'Tendakinde', 'Wolowae', '-8.565752064291209, 121.5010681063559', 'pulau-kinde/1770124023_cba6d014c24b66afdaf8.jpg'),
(8, 'Gunung Ebulobo', '[\"Alam\"]', 'Mulakoli', 'Boawae', '-8.819278775141461, 121.17999992177114', 'gunung-ebulobo/1770122898_429d9a4aa2f8a0f7fc88.jpeg'),
(9, 'Bukit Weworowet', '[\"Alam\"]', 'Nggolonio', 'Aesesa', '-8.479220483459669, 121.23550082396865', 'bukit-weworowet/1770124078_a90254b8c872c133a100.jpg'),
(10, 'Desa Wisata Pajoreja', '[\"Alam\"]', 'Ululoga', 'Mauponggo', '-8.844917349295638, 121.19589238525289', 'desa-wisata-pajoreja/1770122871_b281fc3576282297d164.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2017-11-20-223112', 'Myth\\Auth\\Database\\Migrations\\CreateAuthTables', 'default', 'Myth\\Auth', 1770485567, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `keterangan` text NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `keterangan`, `file`, `created_at`) VALUES
(1, 'Tes 123', 'pengumuman 123', '1770370492_7c054ecb5160c7958d62.pdf', '2026-02-06 09:00:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `subkriteria`
--

CREATE TABLE `subkriteria` (
  `id_subkriteria` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nama_subkriteria` text NOT NULL,
  `bobot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `subkriteria`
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

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(30) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `reset_hash` varchar(255) DEFAULT NULL,
  `reset_at` datetime DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `activate_hash` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `status_message` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `force_pass_reset` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password_hash`, `reset_hash`, `reset_at`, `reset_expires`, `activate_hash`, `status`, `status_message`, `active`, `force_pass_reset`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 'mbaywebsite@gmail.com', 'admin', '$2y$10$Vf9V0ByPVLD4WzBZfSUoSuT4e2nrVQvJSYaF3m1oQWDWghl87M9VS', NULL, NULL, NULL, 'f4205ec79ee9601d32f024611e0a7748', NULL, NULL, 1, 0, '2026-02-09 11:24:02', '2026-02-09 11:24:02', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indeks untuk tabel `auth_activation_attempts`
--
ALTER TABLE `auth_activation_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `auth_groups`
--
ALTER TABLE `auth_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `auth_groups_permissions`
--
ALTER TABLE `auth_groups_permissions`
  ADD KEY `auth_groups_permissions_permission_id_foreign` (`permission_id`),
  ADD KEY `group_id_permission_id` (`group_id`,`permission_id`);

--
-- Indeks untuk tabel `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD KEY `auth_groups_users_user_id_foreign` (`user_id`),
  ADD KEY `group_id_user_id` (`group_id`,`user_id`);

--
-- Indeks untuk tabel `auth_logins`
--
ALTER TABLE `auth_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `auth_permissions`
--
ALTER TABLE `auth_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `auth_reset_attempts`
--
ALTER TABLE `auth_reset_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `auth_tokens`
--
ALTER TABLE `auth_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auth_tokens_user_id_foreign` (`user_id`),
  ADD KEY `selector` (`selector`);

--
-- Indeks untuk tabel `auth_users_permissions`
--
ALTER TABLE `auth_users_permissions`
  ADD KEY `auth_users_permissions_permission_id_foreign` (`permission_id`),
  ADD KEY `user_id_permission_id` (`user_id`,`permission_id`);

--
-- Indeks untuk tabel `data_kriteria_lokasi`
--
ALTER TABLE `data_kriteria_lokasi`
  ADD PRIMARY KEY (`id_data`);

--
-- Indeks untuk tabel `gambar`
--
ALTER TABLE `gambar`
  ADD PRIMARY KEY (`id_gambar`);

--
-- Indeks untuk tabel `hasil_ranking`
--
ALTER TABLE `hasil_ranking`
  ADD PRIMARY KEY (`id_hasil`);

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indeks untuk tabel `kriteria_lokasi`
--
ALTER TABLE `kriteria_lokasi`
  ADD PRIMARY KEY (`id_Kinput`);

--
-- Indeks untuk tabel `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

--
-- Indeks untuk tabel `subkriteria`
--
ALTER TABLE `subkriteria`
  ADD PRIMARY KEY (`id_subkriteria`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT untuk tabel `auth_activation_attempts`
--
ALTER TABLE `auth_activation_attempts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `auth_groups`
--
ALTER TABLE `auth_groups`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `auth_logins`
--
ALTER TABLE `auth_logins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `auth_permissions`
--
ALTER TABLE `auth_permissions`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `auth_reset_attempts`
--
ALTER TABLE `auth_reset_attempts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `auth_tokens`
--
ALTER TABLE `auth_tokens`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `data_kriteria_lokasi`
--
ALTER TABLE `data_kriteria_lokasi`
  MODIFY `id_data` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT untuk tabel `gambar`
--
ALTER TABLE `gambar`
  MODIFY `id_gambar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `hasil_ranking`
--
ALTER TABLE `hasil_ranking`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `kriteria_lokasi`
--
ALTER TABLE `kriteria_lokasi`
  MODIFY `id_Kinput` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `subkriteria`
--
ALTER TABLE `subkriteria`
  MODIFY `id_subkriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `auth_groups_permissions`
--
ALTER TABLE `auth_groups_permissions`
  ADD CONSTRAINT `auth_groups_permissions_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `auth_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auth_groups_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `auth_permissions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD CONSTRAINT `auth_groups_users_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `auth_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auth_groups_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `auth_tokens`
--
ALTER TABLE `auth_tokens`
  ADD CONSTRAINT `auth_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `auth_users_permissions`
--
ALTER TABLE `auth_users_permissions`
  ADD CONSTRAINT `auth_users_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `auth_permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `auth_users_permissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
