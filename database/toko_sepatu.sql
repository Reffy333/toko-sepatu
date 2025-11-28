-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Apr 2023 pada 04.19
-- Versi server: 10.4.13-MariaDB
-- Versi PHP: 7.4.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_sepatu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_distributor`
--

CREATE TABLE `tbl_distributor` (
  `id_dist` int(11) NOT NULL,
  `nama_dist` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_telp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_distributor`
--

INSERT INTO `tbl_distributor` (`id_dist`, `nama_dist`, `alamat`, `no_telp`) VALUES
(0, 'Pilih Nama Distributor!!!', '-', '-'),
(1, 'PT Industri Jamu Dan Farmasi Sido Muncul Tbk.', 'Jl. Gajahmada No. 123, Semarang, 50134', '+62 2476-928-811'),
(2, 'Orang Tua Group (OT) ', 'Jl. Lingkar Luar Barat Kav. 35 - 36, Cengkareng, Jakarta Barat, 11740, Indonesia.', '+62-21-5839-7777'),
(3, 'PT Anugerah Pharmindo Lestari ', 'Jl. Pulo Letut No.10 Pulo Gadung Jakarta Timur.', '021-4893140'),
(4, 'PT Kimia Farma Depot Sentral', 'Jl. Raya Bogor Km 28 Jakarta Timur.', '021-46822422');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `id_kat` int(11) NOT NULL,
  `nama_kat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`id_kat`, `nama_kat`) VALUES
(0, 'Pilih Kategorinya!!!'),
(1, 'Obat Bebas'),
(2, 'Obat Bebas Terbatas'),
(3, 'Obat Keras'),
(4, 'Obat Golongan Narkotika'),
(10, 'Obat Herbal Terstandar (OHT)'),
(11, 'Obat Herbal (Jamu)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_obat`
--

CREATE TABLE `tbl_obat` (
  `kode_obat` varchar(255) NOT NULL,
  `id_dist` int(11) NOT NULL,
  `id_kat` int(11) NOT NULL,
  `id_pet` int(11) NOT NULL,
  `nama_obat` varchar(255) NOT NULL,
  `masa_Expired` varchar(255) NOT NULL,
  `harga` varchar(255) NOT NULL,
  `jumlah` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_obat`
--

INSERT INTO `tbl_obat` (`kode_obat`, `id_dist`, `id_kat`, `id_pet`, `nama_obat`, `masa_Expired`, `harga`, `jumlah`) VALUES
('OB001', 1, 1, 3, 'Penisilin', '20 januari 2024', '5000', '100'),
('TB001', 1, 11, 1, 'Tolak angin', 'Jan 2025', '3500/pcs', '10 kotak'),
('TB002', 1, 11, 1, 'Sari kunyit kapsule', 'Apr 2025', '45000', '100'),
('TB003', 2, 10, 1, 'Kiranti', 'Jun 2025', '25000', '50'),
('TB004', 4, 3, 1, 'Amoxili 500mg', 'Apr 2026', '30,000', '5 blister');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_petugas`
--

CREATE TABLE `tbl_petugas` (
  `id_pet` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_petugas`
--

INSERT INTO `tbl_petugas` (`id_pet`, `username`, `password`, `level`) VALUES
(0, 'Pilih Admin', '-', '-'),
(1, 'Tiara', 'a6f2db0aa240b95f1d5792be63cc3f09', 'Apoteker1'),
(10, 'Adiga', 'd1b4e29223c34e0ff185e8bbe4b4a0e8', 'Apoteker2');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_distributor`
--
ALTER TABLE `tbl_distributor`
  ADD PRIMARY KEY (`id_dist`);

--
-- Indeks untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`id_kat`);

--
-- Indeks untuk tabel `tbl_obat`
--
ALTER TABLE `tbl_obat`
  ADD PRIMARY KEY (`kode_obat`);

--
-- Indeks untuk tabel `tbl_petugas`
--
ALTER TABLE `tbl_petugas`
  ADD PRIMARY KEY (`id_pet`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_distributor`
--
ALTER TABLE `tbl_distributor`
  MODIFY `id_dist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `id_kat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `tbl_petugas`
--
ALTER TABLE `tbl_petugas`
  MODIFY `id_pet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
