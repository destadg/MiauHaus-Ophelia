-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 09:03 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_miauhaus`
--

-- --------------------------------------------------------

--
-- Table structure for table `mst_kucing`
--

CREATE TABLE `mst_kucing` (
  `id_kucing` int(11) NOT NULL,
  `id_pemilik` int(11) NOT NULL,
  `nama` varchar(60) NOT NULL,
  `ras` varchar(50) NOT NULL,
  `usia_bulan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_kucing`
--

INSERT INTO `mst_kucing` (`id_kucing`, `id_pemilik`, `nama`, `ras`, `usia_bulan`) VALUES
(1, 1, 'Loopy', 'Persia', 14);

-- --------------------------------------------------------

--
-- Table structure for table `mst_pemilik`
--

CREATE TABLE `mst_pemilik` (
  `id_pemilik` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_pemilik`
--

INSERT INTO `mst_pemilik` (`id_pemilik`, `nama`, `no_wa`, `alamat`) VALUES
(1, 'Diana', '081234567890', 'Jl. Sumur Batu No. 12, Jakarta');

-- --------------------------------------------------------

--
-- Table structure for table `trx_grooming`
--

CREATE TABLE `trx_grooming` (
  `id_trx` int(11) NOT NULL,
  `id_kucing` int(11) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `paket` varchar(40) NOT NULL,
  `jumlah_kucing` int(11) NOT NULL DEFAULT 1,
  `biaya_paket` decimal(10,2) NOT NULL,
  `diskon` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_bayar` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Antre'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mst_kucing`
--
ALTER TABLE `mst_kucing`
  ADD PRIMARY KEY (`id_kucing`),
  ADD KEY `fk_kucing_pemilik` (`id_pemilik`);

--
-- Indexes for table `mst_pemilik`
--
ALTER TABLE `mst_pemilik`
  ADD PRIMARY KEY (`id_pemilik`);

--
-- Indexes for table `trx_grooming`
--
ALTER TABLE `trx_grooming`
  ADD PRIMARY KEY (`id_trx`),
  ADD KEY `fk_trx_kucing` (`id_kucing`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mst_kucing`
--
ALTER TABLE `mst_kucing`
  MODIFY `id_kucing` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mst_pemilik`
--
ALTER TABLE `mst_pemilik`
  MODIFY `id_pemilik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `trx_grooming`
--
ALTER TABLE `trx_grooming`
  MODIFY `id_trx` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mst_kucing`
--
ALTER TABLE `mst_kucing`
  ADD CONSTRAINT `fk_kucing_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `mst_pemilik` (`id_pemilik`) ON UPDATE CASCADE;

--
-- Constraints for table `trx_grooming`
--
ALTER TABLE `trx_grooming`
  ADD CONSTRAINT `fk_trx_kucing` FOREIGN KEY (`id_kucing`) REFERENCES `mst_kucing` (`id_kucing`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
