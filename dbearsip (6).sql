-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Jul 2025 pada 17.17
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
-- Database: `dbearsip`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `arsip`
--

CREATE TABLE `arsip` (
  `id_arsip` int(15) NOT NULL,
  `nomor_surat` varchar(25) NOT NULL,
  `tanggal` date NOT NULL,
  `perihal` varchar(250) NOT NULL,
  `tim` varchar(250) NOT NULL,
  `lokasi_laporan` varchar(250) NOT NULL,
  `file` varchar(225) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `arsip`
--

INSERT INTO `arsip` (`id_arsip`, `nomor_surat`, `tanggal`, `perihal`, `tim`, `lokasi_laporan`, `file`, `id_kategori`) VALUES
(8, '1001', '2025-06-03', 'Surat Penugasan Karyawan', 'Indah Permata Sari, Agus Supriyanto, Ujang', 'Lemari 1', '1751217303_SURAT TUGAS.pdf', 1),
(9, '1002', '2025-06-13', 'Rapat', 'Dimas Putra, Andi Sayoga', 'Lemari 3', '1751245097_RAPAT.pdf', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Surat Tugas'),
(2, 'Surat Disposisi'),
(3, 'Rapat');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` int(11) NOT NULL,
  `nomor_surat` varchar(15) NOT NULL,
  `tanggal` date NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `tim` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `anggaran` decimal(15,2) NOT NULL,
  `status_validasi` enum('menunggu_divalidasi','diterima','ditolak') NOT NULL,
  `id_kategori` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `nomor_surat`, `tanggal`, `perihal`, `tim`, `deskripsi`, `file`, `anggaran`, `status_validasi`, `id_kategori`) VALUES
(3, '1301', '2025-07-04', 'Surat Penugasan Karyawan', 'Rizky Aditya Pratama, Dimas Arya Saputra, Nadya Salsabila Putri', 'Surat Penugasan Karyawan di wilayah Sumatera Selatan', '1753368110_1751245097_RAPAT5.pdf', 300000000.00, 'menunggu_divalidasi', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(20) NOT NULL,
  `username` varchar(25) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL,
  `role` enum('admin','user','kepala_divisi') NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `no_hp`, `email`, `password`, `role`, `foto`) VALUES
(1, 'lily', '089624542527', 'lily@gmail.com', 'lily12', 'admin', 'profile_6880ffff3a08e.jpeg'),
(2, 'allain', '0622308001676', 'allain@gmail.com', 'allain123', 'user', 'profile_68545654d4212.jpeg'),
(3, 'dyadia', '062230801676', 'dyadia@gmail.com', '$2y$10$L2uWKQE/Eq8wG0cGc2', 'user', ''),
(5, 'yixing', '08762184563', 'yixing@gmail.com', '$2y$10$4dfaKgNkOxGSGVEO3T', 'user', ''),
(6, 'Tulip', '08563428484627', 'Tulip@gmail.com', '$2y$10$WriUcUZ8FfgodBZZv7', 'user', ''),
(7, 'duoduo', '08222527932741', 'duoduo@gmail.com', '$2y$10$j81gXI1t233lHj9l7H', 'user', ''),
(8, 'heino', '7359827529729', 'heino@gmail.com', '$2y$10$eKTna8the0HlqtRg3I', 'user', ''),
(9, 'Andi', '295724924942411', 'andi@gmail.com', '$2y$10$koyapPc5z6ax0kUeRZ', 'user', ''),
(10, 'Nadia', '528371041134', 'nadia@gmail.com', '$2y$10$jOO2AECY91ljOFWQER', 'user', ''),
(11, 'Clara', '245862529', 'clara@gmail.com', '$2y$10$4Ga2pJ4nuXU5FYKK2k', 'user', ''),
(12, 'ikan', '0834453952242', 'ikan@gmail.com', '$2y$10$ceFBIx6oE2Pw3MA9PL', 'admin', ''),
(14, 'semangka', '4294319871', 'semangka@gmail.com', '$2y$10$dDHd1m02zwxGouW5Ah', 'user', ''),
(15, 'nanas', '239402841234', 'nanas@gmail.com', '$2y$10$lvABfn0D6doorHCKdR', 'user', ''),
(16, 'tulip', '089624542526', 'bunga@gmail.com', '$2y$10$oaL51TeIGbtrbvneIv', 'user', ''),
(17, 'lala', '0871432564', 'lala@gmail.com', 'lala123', 'admin', 'profile_686210c6cae20.jpg'),
(18, 'sheva', '0821675431269', 'sheva@gmail.com', 'sheva123', 'kepala_divisi', 'profile_6880f537ab854.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `arsip`
--
ALTER TABLE `arsip`
  ADD PRIMARY KEY (`id_arsip`),
  ADD KEY `fk_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `arsip`
--
ALTER TABLE `arsip`
  MODIFY `id_arsip` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `arsip`
--
ALTER TABLE `arsip`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `fk_laporan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
