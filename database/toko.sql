-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 04:43 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `etalase` varchar(20) DEFAULT NULL,
  `ukuran` varchar(50) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `gambar` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama`, `etalase`, `ukuran`, `harga`, `gambar`) VALUES
(1, 'Air Jordan 1 Signature', 'Etalase 1 ', 'Size: 39-42', 3000000, NULL),
(2, 'Nike SB Dunk Orange', 'Etalase 2', ' Size: 38-43', 4000000, NULL),
(3, 'Air Jordan VIII', 'Etalase 3', 'Size: 40-44', 5000000, NULL),
(4, 'ANike Jordan 1 Low WRB', 'Etalase 4', 'Size: 39-43', 3200000, NULL),
(5, 'Jordan 1 Low', 'Etalase 5', 'Size: 38-40', 2450000, NULL),
(6, 'Nike AJ1 Light Pink', 'Etalase 6', 'Size: 39-42', 7000000, NULL),
(7, 'Jordan 1 High', 'Etalase 7', 'Size: 40-42', 7000000, NULL),
(8, 'Nike Air Max 90 Duck Camo', 'Etalase 8', 'Size: 41-44', 2100000, NULL),
(9, 'Nike Hoodie Pink', 'Etalase 9', 'Size: S-XXL', 300000, NULL),
(10, 'Nike Hoodie Blue', 'Etalase 10', 'Size: S-XXL', 400000, NULL),
(11, 'Nike Hoodie Green', 'Etalase 11', 'Size: S-XXL', 350000, NULL),
(12, 'Nike Hoodie Mens Soccer', 'Etalase 12', 'Size: S-XXL', 800000, NULL),
(13, 'Nike Hoodie White Futura', 'Etalase 13', 'Size: S-XXL', 470000, NULL),
(14, 'Nike Sweater White', 'Etalase 14', 'Size: S-XXL', 200000, NULL),
(15, 'Nike Sweater CLB Rattan', 'Etalase 15', 'Size: S-XXL', 240000, NULL),
(16, 'Nike Sweater Earth', 'Etalase 16', 'Size: S-XXL', 600000, NULL),
(17, 'Nike Sweater White Supreme', 'Etalase 17', 'Size: S-XXL', 1000000, NULL),
(18, 'Nike Sweater Swoosh', 'Etalase 18', 'Size: S-XXL', 550000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `berita_id` int(5) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `isi` longtext NOT NULL,
  `input_by` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `komentar_id` int(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pesan` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `komentar`
--

INSERT INTO `komentar` (`komentar_id`, `nama`, `email`, `pesan`, `date`) VALUES
(2, 'Budi', 'budi@gmail.com', 'Secara desain sudah bisa, tetapi sebaiknya dilakukan update secara berkala pada website agar lebih informatif ', '2023-12-18 03:05:51'),
(3, 'Delta', 'delta@yahoo.com', 'Tes saja ', '2023-12-18 03:06:29');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `mahasiswa_id` int(3) NOT NULL,
  `nim` char(8) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `jenis_kelamin` varchar(9) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`mahasiswa_id`, `nim`, `nama`, `jenis_kelamin`, `alamat`) VALUES
(3, '2120231', 'Alfa Tanggo', 'Perempuan', 'Jl. Jamin Ginting Medan'),
(4, '231234', '243234', 'Laki-laki', 'fsaf'),
(5, '2341234', 'Delta', 'Laki-laki', 'Medan');

-- --------------------------------------------------------

--
-- Table structure for table `memesan`
--

CREATE TABLE `memesan` (
  `produk` varchar(50) NOT NULL,
  `harga` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nohp` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `size` varchar(60) NOT NULL,
  `no` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memesan`
--

INSERT INTO `memesan` (`produk`, `harga`, `nama`, `nohp`, `alamat`, `size`, `no`) VALUES
('Jordan 1 High', '7000000', 'Rizky fauzan', '5467677657', 'sungai ular', '42', 1),
('Nike AJ1 Light Pink', '7000000', 'andi', '33638335435', 'dggdgdgdgdgd', '40', 2);

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `nilai_id` int(5) NOT NULL,
  `user_id` int(5) NOT NULL,
  `matakuliah` varchar(30) NOT NULL,
  `nilai` char(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`nilai_id`, `user_id`, `matakuliah`, `nilai`) VALUES
(1, 1, 'Pemrograman 1', 'A'),
(2, 1, 'Pemrograman 2', 'B'),
(3, 2, 'Basis Data', 'B'),
(4, 1, 'Basis Data 2', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(254) NOT NULL,
  `email` varchar(50) NOT NULL,
  `token` char(128) DEFAULT NULL,
  `status` char(1) DEFAULT NULL,
  `foto` varchar(50) NOT NULL,
  `last_login` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `email`, `token`, `status`, `foto`, `last_login`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'roberto.kakaban@yahoo.com', 'c0e024d9200b5705bc4804722636378a', '1', '2025-11-27-5-31-32.jpg', '2025-12-05 22:09:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memesan`
--
ALTER TABLE `memesan`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`nilai_id`),
  ADD KEY `pk_user` (`user_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `memesan`
--
ALTER TABLE `memesan`
  MODIFY `no` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `nilai_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
