-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Feb 2026 pada 04.17
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `polres_bengkayang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_kriminal`
--

CREATE TABLE `laporan_kriminal` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `tanggal_kejadian` date NOT NULL,
  `foto_bukti` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Menunggu',
  `tanggal_lapor` datetime DEFAULT current_timestamp(),
  `pelapor` varchar(100) NOT NULL,
  `deskripsi_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `laporan_kriminal`
--

INSERT INTO `laporan_kriminal` (`id`, `user_id`, `judul`, `isi`, `lokasi`, `kategori`, `tanggal_kejadian`, `foto_bukti`, `status`, `tanggal_lapor`, `pelapor`, `deskripsi_admin`) VALUES
(12, 15, 'Pencurian uang di bank', 'telah terjadi pembololan bank tadi pagi', 'Bank', 'Pencurian', '2026-02-27', 'uploads/bukti_1772161908.jpeg', 'Diproses', '2026-02-27 04:11:48', 'Rui01', 'Terimakasih atas laporannya akan segera ditindaklanjuti sekarang!!');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(50) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `nama`, `email`, `password`, `no_hp`, `created_at`, `role`) VALUES
(11, 'admin2', 'admin', 'admin1@gmail.com', '$2y$10$7/BIszy3LFDcxLipneoNQuhZ897EJzI.4kfMHz.wHUAzZ17uBf6tm', '081122334455', '2025-06-23 02:19:21', 'admin'),
(15, 'Rui01', 'Mingrui', 'rui@gmail.com', '$2y$10$iZ6QIEoX8/OTjoy.ZdlM/.T52BJ.zs36PaB2dwi/ARh/G0RxClb0q', '0899223344556677', '2026-02-27 03:09:08', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `laporan_kriminal`
--
ALTER TABLE `laporan_kriminal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `laporan_kriminal`
--
ALTER TABLE `laporan_kriminal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `laporan_kriminal`
--
ALTER TABLE `laporan_kriminal`
  ADD CONSTRAINT `laporan_kriminal_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
