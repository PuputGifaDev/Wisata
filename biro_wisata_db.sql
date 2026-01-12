-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 01:20 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `biro_wisata_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `paket_wisata`
--

CREATE TABLE `paket_wisata` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `destinasi` varchar(200) DEFAULT NULL,
  `durasi_hari` int(11) DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL,
  `kuota` int(11) DEFAULT NULL,
  `tersedia` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_wisata`
--

INSERT INTO `paket_wisata` (`id`, `nama_paket`, `deskripsi`, `destinasi`, `durasi_hari`, `harga`, `kuota`, `tersedia`) VALUES
(1, 'Explore Bali 4D3N', 'Paket liburan lengkap ke Bali dengan pantai dan budaya', 'Bali', 4, 4500000.00, 20, 1),
(2, 'Petualangan Raja Ampat', 'Snorkeling dan diving di surga bawah laut Indonesia', 'Raja Ampat, Papua Barat', 5, 12000000.00, 12, 1),
(3, 'Wisata Jogja Budaya', 'Mengunjungi candi dan keraton di Yogyakarta', 'Yogyakarta', 3, 2500000.00, 30, 1),
(4, 'Bandung Weekend Getaway', 'Liburan singkat ke kota kembang dengan kuliner', 'Bandung', 2, 1800000.00, 25, 1),
(5, 'Lombok Gili Tranquil', 'Pantai eksotis dan pulau kecil di Lombok', 'Lombok', 4, 5500000.00, 15, 1),
(6, 'Tour Labuan Bajo & Komodo', 'Bertemu komodo dan pink beach', 'Labuan Bajo, NTT', 4, 9500000.00, 10, 1),
(7, 'Sumatra Adventure', 'Danau Toba dan Bukit Lawang', 'Sumatra Utara', 6, 7500000.00, 8, 1),
(8, 'Belitung Island Hopping', 'Pantai indah dan batu granit unik', 'Belitung', 3, 3800000.00, 18, 1),
(9, 'Bromo Sunrise Tour', 'Menyaksikan sunrise spektakuler di Gunung Bromo', 'Jawa Timur', 2, 2200000.00, 40, 1),
(10, 'Derawan Diving Paradise', 'Spot diving kelas dunia di Kalimantan Timur', 'Derawan, Kalimantan Timur', 5, 8500000.00, 10, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tanggal_daftar` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `email`, `telepon`, `alamat`, `tanggal_daftar`) VALUES
(1, 'Ahmad Fauzi', 'ahmad.fauzi@email.com', '081234567890', 'Jl. Sudirman No. 12, Jakarta', '2025-01-15'),
(2, 'Siti Nurhaliza', 'siti.nur@email.com', '082345678901', 'Jl. Thamrin No. 45, Jakarta', '2025-02-20'),
(3, 'Budi Santoso', 'budi.santoso@gmail.com', '083456789012', 'Jl. Gatot Subroto No. 78, Bandung', '2025-03-10'),
(4, 'Rina Wijaya', 'rina.wijaya@yahoo.com', '081567890123', 'Jl. Malioboro No. 34, Yogyakarta', '2025-04-05'),
(5, 'Dedi Kurniawan', 'dedi.k@email.com', '085678901234', 'Jl. Diponegoro No. 56, Surabaya', '2025-05-12'),
(6, 'Larasati Putri', 'laras.putri@email.com', '087789012345', 'Jl. Ahmad Yani No. 89, Bali', '2025-06-18'),
(7, 'Eko Prasetyo', 'eko.pras@email.com', '081890123456', 'Jl. Pemuda No. 23, Semarang', '2025-07-22'),
(8, 'Maya Sari', 'maya.sari@gmail.com', '082901234567', 'Jl. Veteran No. 67, Medan', '2025-08-30'),
(9, 'Andi Rahman', 'andi.rahman@email.com', '083012345678', 'Jl. Sudirman No. 101, Makassar', '2025-09-14'),
(10, 'Dewi Lestari', 'dewi.lestari@yahoo.com', '081123456789', 'Jl. Kartini No. 32, Bogor', '2025-10-25');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `pemesanan_id` int(11) NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `tanggal_bayar` datetime DEFAULT current_timestamp(),
  `metode_pembayaran` enum('transfer_bank','kartu_kredit','cash','ewallet') NOT NULL,
  `status` enum('lunas','dp','belum_lunas') DEFAULT 'dp',
  `bukti_pembayaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `pemesanan_id`, `jumlah_bayar`, `tanggal_bayar`, `metode_pembayaran`, `status`, `bukti_pembayaran`) VALUES
(1, 1, 4500000.00, '2025-11-02 10:30:00', 'transfer_bank', 'dp', 'bukti/bukti_001.jpg'),
(2, 1, 4500000.00, '2025-11-20 14:00:00', 'transfer_bank', 'lunas', 'bukti/bukti_002.jpg'),
(3, 2, 5000000.00, '2025-11-06 09:15:00', 'kartu_kredit', 'dp', NULL),
(4, 2, 5000000.00, '2025-12-01 11:00:00', 'kartu_kredit', 'lunas', NULL),
(5, 3, 2700000.00, '2025-11-11 15:45:00', 'transfer_bank', 'dp', 'bukti/bukti_003.jpg'),
(6, 4, 24000000.00, '2025-11-13 08:20:00', 'transfer_bank', 'lunas', 'bukti/bukti_004.jpg'),
(7, 5, 30000000.00, '2025-11-16 12:00:00', 'transfer_bank', 'dp', 'bukti/bukti_005.jpg'),
(8, 7, 8800000.00, '2025-11-21 10:10:00', 'ewallet', 'lunas', NULL),
(9, 8, 2250000.00, '2025-11-23 13:30:00', 'transfer_bank', 'dp', 'bukti/bukti_006.jpg'),
(10, 10, 7500000.00, '2025-11-29 16:00:00', 'transfer_bank', 'dp', 'bukti/bukti_007.jpg'),
(11, 11, 5000000.00, '2025-12-02 09:00:00', 'kartu_kredit', 'lunas', NULL),
(12, 13, 3600000.00, '2025-12-09 11:20:00', 'cash', 'lunas', NULL),
(13, 14, 9000000.00, '2025-12-11 14:50:00', 'transfer_bank', 'dp', 'bukti/bukti_008.jpg'),
(14, 15, 19000000.00, '2025-12-13 10:00:00', 'kartu_kredit', 'lunas', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `paket_wisata_id` int(11) NOT NULL,
  `tanggal_pemesanan` date DEFAULT curdate(),
  `tanggal_keberangkatan` date NOT NULL,
  `jumlah_peserta` int(11) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `pelanggan_id`, `paket_wisata_id`, `tanggal_pemesanan`, `tanggal_keberangkatan`, `jumlah_peserta`, `total_harga`, `status`, `catatan`) VALUES
(1, 1, 1, '2025-11-01', '2025-12-20', 2, 9000000.00, 'confirmed', 'Request kamar view pantai'),
(2, 2, 3, '2025-11-05', '2025-12-15', 4, 10000000.00, 'confirmed', 'Anak-anak usia 5 dan 8 tahun'),
(3, 3, 4, '2025-11-10', '2025-12-25', 3, 5400000.00, 'pending', NULL),
(4, 4, 2, '2025-11-12', '2026-01-10', 2, 24000000.00, 'confirmed', 'Honeymoon package'),
(5, 5, 6, '2025-11-15', '2025-12-28', 6, 57000000.00, 'confirmed', 'Grup keluarga besar'),
(6, 6, 5, '2025-11-18', '2026-01-05', 2, 11000000.00, 'pending', 'Menunggu konfirmasi jadwal'),
(7, 7, 9, '2025-11-20', '2025-12-22', 4, 8800000.00, 'confirmed', NULL),
(8, 8, 1, '2025-11-22', '2026-01-15', 1, 4500000.00, 'confirmed', 'Solo traveler'),
(9, 9, 8, '2025-11-25', '2025-12-18', 5, 19000000.00, 'cancelled', 'Dibatalkan karena sakit'),
(10, 10, 7, '2025-11-28', '2026-02-01', 2, 15000000.00, 'pending', NULL),
(11, 1, 3, '2025-12-01', '2026-01-20', 2, 5000000.00, 'confirmed', 'Pemesanan kedua pelanggan'),
(12, 3, 10, '2025-12-05', '2026-03-15', 3, 25500000.00, 'pending', 'Request guide berbahasa Inggris'),
(13, 4, 4, '2025-12-08', '2026-01-03', 2, 3600000.00, 'confirmed', NULL),
(14, 6, 1, '2025-12-10', '2026-02-10', 4, 18000000.00, 'confirmed', 'Ulang tahun pernikahan'),
(15, 2, 6, '2025-12-12', '2026-02-20', 2, 19000000.00, 'confirmed', 'Corporate outing');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `paket_wisata`
--
ALTER TABLE `paket_wisata`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_nama_paket` (`nama_paket`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pemesanan_id` (`pemesanan_id`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pelanggan_id` (`pelanggan_id`),
  ADD KEY `paket_wisata_id` (`paket_wisata_id`),
  ADD KEY `idx_tanggal_keberangkatan` (`tanggal_keberangkatan`),
  ADD KEY `idx_status_pemesanan` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `paket_wisata`
--
ALTER TABLE `paket_wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`paket_wisata_id`) REFERENCES `paket_wisata` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
