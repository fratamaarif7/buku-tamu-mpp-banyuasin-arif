-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Des 2026 pada 11.20
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_buku_tamu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tamu`
--

CREATE TABLE `tamu` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `instansi` varchar(100) NOT NULL,
  `bidang_tujuan` varchar(100) NOT NULL,
  `keperluan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tamu`
--

INSERT INTO `tamu` (`id`, `nama`, `no_hp`, `instansi`, `bidang_tujuan`, `keperluan`, `created_at`) VALUES
(1, 'ARIF FRATAMA', '088706566086', 'Indonesia', 'PLN', 'bayar listrik', '2026-10-06 02:30:04'),
(2, 'ARIF FRATAMA', '088706566086', 'Indonesia', 'PLN', 'bayar listrik', '2026-10-06 03:02:26'),
(3, 'ARIF FRATAMA', '088706566086', 'Indonesia', 'PDAM', 'air', '2026-10-06 04:05:49'),
(4, 'ARIF FRATAMA', '088706566086', 'Indonesia', 'Counter 22', '22', '2026-10-06 04:38:26'),
(5, 'ARIF FRATAMA', '088706566086', 'Indonesia', 'Counter 22', '22', '2026-10-06 08:53:14'),
(6, 'ARIF FRATAMA', '088706566086', 'Indonesia', 'BPJS Kesehatan', 'kis', '2026-10-07 01:12:03'),
(7, '557575', '565', 'gugu8787jhk', 'PTSP Jasa Usaha', 'test', '2026-10-08 06:36:53'),
(8, '\'kk\'', '77', 'Indonesia', 'PTSP Nakes', 'j', '2026-10-08 06:40:29'),
(9, 'ARIF FRATAMA', '', 'Indonesia', 'Pengadilan Agama Pangkalan Balai', 'eererer', '2026-10-08 06:56:23'),
(10, 'ARIF FRATAMA', '', 'Indonesia', 'Pengadilan Agama Pangkalan Balai', 'eererer', '2026-10-08 06:56:38'),
(11, 'ARIF FRATAMA', '1234567890', 'gugu8787jhk', 'Bapenda 2', 'eeeeeee', '2026-10-08 06:59:22'),
(12, 'ARIF FRATAMA', '1234567890', 'gugu8787jhk', 'Bapenda 2', 'eeeeeee', '2026-10-08 07:00:01'),
(13, 'ARIF FRATAMA', '1234567890', 'Indonesia', 'Pengadilan Negeri Pangkalan Balai', 'qwerty', '2026-10-08 07:00:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123'),
(1711, 'ARIF FRATAMA', 'Arif1711');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tamu`
--
ALTER TABLE `tamu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tamu`
--
ALTER TABLE `tamu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1712;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
