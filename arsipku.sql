-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 03:51 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arsipku`
--

-- --------------------------------------------------------

--
-- Table structure for table `arsip`
--

CREATE TABLE `arsip` (
  `id` int NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `asal` varchar(255) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `tanggal_arsip` date NOT NULL,
  `status` varchar(50) DEFAULT 'Diarsipkan',
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `arsip`
--

INSERT INTO `arsip` (`id`, `nomor_surat`, `perihal`, `asal`, `jenis`, `tanggal_arsip`, `status`, `keterangan`) VALUES
(1, '002/SM/XI/2026', 'Surat Pemberitahuan', 'Instansi Pemerintah', 'Masuk', '2026-11-07', 'Diarsipkan', 'Sudah selesai, dipindah ke arsip.'),
(3, '007/SK/XI/2026', 'Pemberitahuan Hasil Rapat', 'Instansi Pemerintah', 'Keluar', '2026-12-03', 'Diarsipkan', 'Surat keluar yang sudah selesai, diarsipkan.'),
(4, '007/SK/XI/20266', 'Pemberitahuan Hasil Rapat', 'Instansi Pemerintah', 'Keluar', '2026-12-03', 'Diarsipkan', 'Pemberitahuan hasil rapat resmi.'),
(5, '009/SK/XI/2026', 'Laporan Pertanggungjawaban', 'Bagian Keuangan', 'Keluar', '2026-12-03', 'Diarsipkan', 'Laporan pertanggungjawaban kegiatan.'),
(9, 'TEST123', 'coba perihal', 'coba asall', 'Masuk', '2026-12-03', 'Diarsipkan', 'bjbb'),
(10, 'TEST123', 'coba perihal', 'coba asal', 'Masuk', '2026-12-03', 'Diarsipkan', '');

-- --------------------------------------------------------

--
-- Table structure for table `disposisi`
--

CREATE TABLE `disposisi` (
  `id` int NOT NULL,
  `nomor_surat` varchar(50) DEFAULT NULL,
  `surat_masuk_id` int DEFAULT NULL,
  `tujuan_disposisi` varchar(255) NOT NULL,
  `isi_disposisi` text,
  `tanggal_disposisi` date NOT NULL,
  `status` varchar(50) DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `disposisi`
--

INSERT INTO `disposisi` (`id`, `nomor_surat`, `surat_masuk_id`, `tujuan_disposisi`, `isi_disposisi`, `tanggal_disposisi`, `status`) VALUES
(1, NULL, 1, 'Bagian Keuangan', 'Mohon ditindaklanjuti dan dipersiapkan bahan rapat.', '2026-11-15', 'Selesai'),
(2, '005', NULL, 'Bagian Umum', 'Mohon koordinasikan jadwal kegiatan dengan pihak terkait.', '2026-11-13', 'Selesai'),
(3, '004', NULL, 'Kepala Bidang', 'Pelajari laporan dan sampaikan hasil evaluasi.', '2026-11-11', 'Selesai'),
(4, '02', NULL, 'Bagian Administrasi', 'Lengkapi data administrasi sesuai permintaan surat.', '2026-11-09', 'Selesai'),
(5, '01', 3, 'Sekretaris', 'Untuk diketahui dan menjadi bahan tindak lanjut.', '2026-11-07', 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `keterangan` text,
  `file_surat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id`, `nomor_surat`, `perihal`, `tujuan`, `tanggal_surat`, `keterangan`, `file_surat`, `created_at`) VALUES
(1, '014/SK/XI/2026', 'Permohonan Data Pegawai', 'Kantor Kecamatan', '2026-11-14', 'Permohonan data pegawai untuk keperluan pendataan kecamatan.', NULL, '2026-12-03 01:45:34'),
(2, '013/SK/XI/2026', 'Surat Tugas Perjalanan Dinas', 'Tim Administrasi', '2026-11-12', 'Surat tugas perjalanan dinas ke luar kota.', NULL, '2026-12-03 01:45:34'),
(3, '011/SK/XI/2026', 'Undangan Kegiatan Koordinasi', 'Dinas Pendidikan', '2026-11-10', 'Undangan kegiatan koordinasi dengan Dinas Pendidikan.', NULL, '2026-12-03 01:45:34'),
(7, '007/SK/XI/20266', 'Pemberitahuan Hasil Rapat', 'Instansi Pemerintah', '2026-11-06', 'knkjhh', NULL, '2026-12-03 03:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `asal_surat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tanggal_surat` date NOT NULL,
  `keterangan` text,
  `file_surat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id`, `nomor_surat`, `perihal`, `asal_surat`, `tanggal_surat`, `keterangan`, `file_surat`, `created_at`) VALUES
(1, '001/SM/XI/2026', 'Undangan Rapat Koordinasi', 'Dinas Pendidikan', '2026-11-15', 'Undangan rapat koordinasi bulanan', NULL, '2026-12-02 15:36:21'),
(2, '008/SM/XI/2026', 'Pemberitahuan Kegiatan', 'Bagian Umum', '2026-11-13', 'Pemberitahuan kegiatan bersih-bersih lingkungan kantor', NULL, '2026-12-02 16:02:43'),
(3, '002/SM/XI/2026', 'Surat Pemberitahuan', 'Instansi Pemerintah', '2026-11-07', 'Surat pemberitahuan resmi dari instansi pemerintah', NULL, '2026-12-02 16:02:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `nama_lengkap`, `username`, `password`, `foto`) VALUES
(1, NULL, NULL, 'Administrator', 'admin', 'admin123', NULL),
(2, 'lala', 'lala@gmail.com', 'lalaaa', 'lala@gmail.com', '$2y$10$NaV/Ucmlj1zOw7CvgSYRuuEhdqR4AT9pgrWlDEMs0OojEWwDKIc5.', 'uploads/foto_2_1796273099.jpeg'),
(3, 'lalaa', 'lalaa@gmail.com', 'lalaa@gmail.com', 'lalaa@gmail.com', '$2y$10$.6N6RzWJ6A7h8vzSqdX5h.FomtjOPQ7gnNKiSYWfHtiQ3uyOVk68y', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arsip`
--
ALTER TABLE `arsip`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `surat_masuk_id` (`surat_masuk_id`);

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `arsip`
--
ALTER TABLE `arsip`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `disposisi`
--
ALTER TABLE `disposisi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD CONSTRAINT `disposisi_ibfk_1` FOREIGN KEY (`surat_masuk_id`) REFERENCES `surat_masuk` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
