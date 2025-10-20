-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2024 at 01:04 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 7.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `septa`
--

-- --------------------------------------------------------

--
-- Table structure for table `bantuan`
--

CREATE TABLE `bantuan` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `id_tahun` int(11) DEFAULT NULL,
  `nama` varchar(25) NOT NULL,
  `nik` int(30) NOT NULL,
  `no_rekening` int(30) DEFAULT NULL,
  `bank` varchar(100) DEFAULT NULL,
  `status` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bantuan`
--

INSERT INTO `bantuan` (`id`, `id_pengaju`, `id_tahun`, `nama`, `nik`, `no_rekening`, `bank`, `status`) VALUES
(1, 5, 1, 'diky', 1, 1, 'Bri', 'Terseleksi');

-- --------------------------------------------------------

--
-- Table structure for table `domisili`
--

CREATE TABLE `domisili` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `wa` varchar(20) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `jk` enum('laki-laki','perempuan') NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `rw` varchar(50) NOT NULL,
  `rt` varchar(50) NOT NULL,
  `agama` enum('islam','kristen','katolik','hindu','budha') NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat_ktp` varchar(50) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `ktp` varchar(50) NOT NULL,
  `kk` varchar(50) NOT NULL,
  `status` enum('Pending','Acc','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `domisili`
--

INSERT INTO `domisili` (`id`, `id_pengaju`, `nama`, `wa`, `nik`, `jk`, `alamat`, `rw`, `rt`, `agama`, `tempat_lahir`, `tanggal_lahir`, `alamat_ktp`, `pekerjaan`, `ktp`, `kk`, `status`) VALUES
(13, 1, 'diky', '0311111111', '2221111111111111', 'laki-laki', 'jalan girigondo', '1', '2', 'islam', 'jakarta', '2024-08-20', '12', '1', '16422f83fb7100b5e44cf46c76c8578c.png', '1f304a26d633f36251b83cd52a69551e.png', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `kehilangan`
--

CREATE TABLE `kehilangan` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `umur` int(5) NOT NULL,
  `jk` enum('laki-laki','perempuan') NOT NULL,
  `rw` varchar(50) NOT NULL,
  `rt` varchar(50) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `tanggal_kehilangan` date NOT NULL,
  `tempat_kehilangan` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `nomor_wa` varchar(20) NOT NULL,
  `status` enum('Pending','Acc') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kehilangan`
--

INSERT INTO `kehilangan` (`id`, `id_pengaju`, `nama`, `umur`, `jk`, `rw`, `rt`, `tempat_lahir`, `tanggal_lahir`, `tanggal_kehilangan`, `tempat_kehilangan`, `keterangan`, `nomor_wa`, `status`) VALUES
(1, 2, '2', 1, 'laki-laki', '1', '2', '1', '2024-06-12', '2024-06-26', '1', '1', '1', 'Acc');

-- --------------------------------------------------------

--
-- Table structure for table `kematian`
--

CREATE TABLE `kematian` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `wa` varchar(20) NOT NULL,
  `nik` int(25) NOT NULL,
  `jk` enum('laki-laki','perempuan') NOT NULL,
  `tanggal_kematian` date NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `penyebab_kematian` varchar(50) NOT NULL,
  `nomor_kk` int(25) NOT NULL,
  `status` enum('Pending','Acc','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kematian`
--

INSERT INTO `kematian` (`id`, `id_pengaju`, `nama`, `wa`, `nik`, `jk`, `tanggal_kematian`, `alamat`, `penyebab_kematian`, `nomor_kk`, `status`) VALUES
(4, 1, 'diky', '6282135138307', 2147483647, 'laki-laki', '2024-08-21', 'jalan girigondo', 'cek', 1, 'Acc');

-- --------------------------------------------------------

--
-- Table structure for table `masyarakat`
--

CREATE TABLE `masyarakat` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `jk` enum('laki-laki','perempuan') NOT NULL,
  `agama` enum('islam','kristen','katolik','hindu','budha') NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` varchar(500) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL,
  `email` varchar(50) NOT NULL,
  `penilaian` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `masyarakat`
--

INSERT INTO `masyarakat` (`id`, `id_pengaju`, `nama`, `nik`, `jk`, `agama`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `username`, `password`, `email`, `penilaian`) VALUES
(1, 5, 'diky', '1', 'laki-laki', 'islam', 'jakarta  ', '2024-06-12', '       edit', 'diky', '12345', '123', '2,4,1,1,1,1');

-- --------------------------------------------------------

--
-- Table structure for table `pindah_desa`
--

CREATE TABLE `pindah_desa` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `wa` varchar(20) NOT NULL,
  `nik` int(25) NOT NULL,
  `umur` int(5) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `rw` varchar(50) NOT NULL,
  `rt` varchar(50) NOT NULL,
  `status_kawin` enum('Kawin','Belum Kawin') NOT NULL,
  `kewarganegaraan` enum('WNRI','Orang Asing') NOT NULL,
  `pendidikan` varchar(50) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `nomor_wa` varchar(20) NOT NULL,
  `alamat_asal` varchar(20) NOT NULL,
  `alamat_tujuan` varchar(20) NOT NULL,
  `agama` enum('islam','kristen','katolik','hindu','budha') NOT NULL,
  `nomor_kk` int(25) NOT NULL,
  `tanggal_kk` date NOT NULL,
  `alasan` text NOT NULL,
  `tanggal_pindah` date NOT NULL,
  `status` enum('Pending','Acc','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pindah_desa`
--

INSERT INTO `pindah_desa` (`id`, `id_pengaju`, `nama`, `wa`, `nik`, `umur`, `tempat_lahir`, `tanggal_lahir`, `rw`, `rt`, `status_kawin`, `kewarganegaraan`, `pendidikan`, `pekerjaan`, `nomor_wa`, `alamat_asal`, `alamat_tujuan`, `agama`, `nomor_kk`, `tanggal_kk`, `alasan`, `tanggal_pindah`, `status`) VALUES
(1, 1, 'diky', '123', 1, 1, '1', '2024-06-16', '1', '1', 'Kawin', 'Orang Asing', '1', '1', '11', '1', '1', 'kristen', 0, '2024-06-18', '11', '2024-06-16', 'Acc');

-- --------------------------------------------------------

--
-- Table structure for table `rekomendasi`
--

CREATE TABLE `rekomendasi` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `wa` varchar(20) NOT NULL,
  `umur` int(5) NOT NULL,
  `alamat` varchar(20) NOT NULL,
  `rekomendasi` varchar(20) NOT NULL,
  `keterangan` text NOT NULL,
  `status` enum('Pending','Acc') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekomendasi`
--

INSERT INTO `rekomendasi` (`id`, `id_pengaju`, `nama`, `wa`, `umur`, `alamat`, `rekomendasi`, `keterangan`, `status`) VALUES
(3, 1, 'diky', '1234444', 12, '12', '12', '12', 'Acc');

-- --------------------------------------------------------

--
-- Table structure for table `tahun`
--

CREATE TABLE `tahun` (
  `id` int(11) NOT NULL,
  `tahun` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tahun`
--

INSERT INTO `tahun` (`id`, `tahun`) VALUES
(1, 2024),
(2, 2025);

-- --------------------------------------------------------

--
-- Table structure for table `tidak_mampu`
--

CREATE TABLE `tidak_mampu` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nomor_wa` varchar(20) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `rw` varchar(50) NOT NULL,
  `rt` varchar(50) NOT NULL,
  `agama` enum('islam','kristen','katolik','hindu','budha') NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jk` enum('laki-laki','perempuan','','') NOT NULL,
  `status_kawin` enum('Kawin','Belum Kawin','','') NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `nama_anak` varchar(50) NOT NULL,
  `tanggal_kk` date NOT NULL,
  `tanggal_ktp` date NOT NULL,
  `status` enum('Pending','Acc') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tidak_mampu`
--

INSERT INTO `tidak_mampu` (`id`, `id_pengaju`, `nama`, `nik`, `nomor_wa`, `alamat`, `rw`, `rt`, `agama`, `tempat_lahir`, `tanggal_lahir`, `jk`, `status_kawin`, `pekerjaan`, `nama_anak`, `tanggal_kk`, `tanggal_ktp`, `status`) VALUES
(1, 2, '1', '1222222', '1', '1', '1', '2', 'islam', '1', '2024-06-21', 'laki-laki', 'Belum Kawin', '1', '1', '2024-06-18', '2024-07-01', 'Acc');

-- --------------------------------------------------------

--
-- Table structure for table `usaha`
--

CREATE TABLE `usaha` (
  `id` int(11) NOT NULL,
  `id_pengaju` int(11) NOT NULL,
  `nama_usaha` varchar(50) NOT NULL,
  `wa` varchar(20) NOT NULL,
  `pemilik` varchar(20) NOT NULL,
  `jenis_usaha` varchar(20) NOT NULL,
  `rw` varchar(50) NOT NULL,
  `rt` varchar(50) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `nomor_wa` int(20) NOT NULL,
  `kegunaan` text NOT NULL,
  `tanggal_pendirian` date NOT NULL,
  `alamat_usaha` varchar(100) NOT NULL,
  `status` enum('Pending','Acc') NOT NULL,
  `ktp` varchar(50) NOT NULL,
  `kk` varchar(50) NOT NULL,
  `foto_usaha` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usaha`
--

INSERT INTO `usaha` (`id`, `id_pengaju`, `nama_usaha`, `wa`, `pemilik`, `jenis_usaha`, `rw`, `rt`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `pekerjaan`, `nomor_wa`, `kegunaan`, `tanggal_pendirian`, `alamat_usaha`, `status`, `ktp`, `kk`, `foto_usaha`) VALUES
(3, 4, 'cek', '0', 'pemilik', 'cek', '1', '1', 'jakarta', '2024-08-18', 'sss', 'ss', 0, 'ssss', '2024-08-18', 'ssssss', 'Pending', '9aaf94e4e1f30d2be35dbf1c247ca174.png', 'cb579d94bafb5a12427ca7807a03e7e2.png', 'ee260d8bff6f52f6c1d6c4b2103ad578.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(100) NOT NULL,
  `level` enum('Admin','Sekdes','Kades','Masyarakat') NOT NULL,
  `foto` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `level`, `foto`) VALUES
(1, 'admin', '827ccb0eea8a706c4c34a16891f84e7b', 'Admin', '464588db182bdbd91e05d0a6e897f37f.png'),
(2, 'sekdes', '827ccb0eea8a706c4c34a16891f84e7b', 'Sekdes', NULL),
(3, 'kades', '827ccb0eea8a706c4c34a16891f84e7b', 'Kades', NULL),
(5, 'septa', '827ccb0eea8a706c4c34a16891f84e7b', 'Masyarakat', 'd966b0ffdc101435b1c327a2ea9a7ec0.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bantuan`
--
ALTER TABLE `bantuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `domisili`
--
ALTER TABLE `domisili`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kehilangan`
--
ALTER TABLE `kehilangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kematian`
--
ALTER TABLE `kematian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `masyarakat`
--
ALTER TABLE `masyarakat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pindah_desa`
--
ALTER TABLE `pindah_desa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tahun`
--
ALTER TABLE `tahun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tidak_mampu`
--
ALTER TABLE `tidak_mampu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usaha`
--
ALTER TABLE `usaha`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bantuan`
--
ALTER TABLE `bantuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `domisili`
--
ALTER TABLE `domisili`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `kehilangan`
--
ALTER TABLE `kehilangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kematian`
--
ALTER TABLE `kematian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `masyarakat`
--
ALTER TABLE `masyarakat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pindah_desa`
--
ALTER TABLE `pindah_desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tahun`
--
ALTER TABLE `tahun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tidak_mampu`
--
ALTER TABLE `tidak_mampu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usaha`
--
ALTER TABLE `usaha`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
