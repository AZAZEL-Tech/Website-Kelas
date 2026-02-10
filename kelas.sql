-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 10, 2026 at 12:34 AM
-- Server version: 8.4.3
-- PHP Version: 8.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kelas`
--

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_pelajaran`
--

CREATE TABLE `jadwal_pelajaran` (
  `id_jadwal` int NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `mata_pelajaran` varchar(100) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `guru_pengampu` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal_pelajaran`
--

INSERT INTO `jadwal_pelajaran` (`id_jadwal`, `hari`, `mata_pelajaran`, `jam_mulai`, `jam_selesai`, `guru_pengampu`) VALUES
(1, 'Senin', 'Upacara Bendera', '06:30:00', '07:15:00', '-'),
(2, 'Senin', 'Matematika', '07:15:00', '08:45:00', 'Pak Meizi'),
(3, 'Senin', 'DPK', '09:15:00', '11:30:00', 'Pak Agus (Lab 2)'),
(4, 'Senin', 'Seni Budaya', '12:30:00', '16:15:00', 'Pak Warya'),
(5, 'Selasa', 'PAI & BP', '06:30:00', '08:45:00', 'Pak Agus'),
(6, 'Selasa', 'PJOK', '09:15:00', '11:30:00', 'Pak Yusup'),
(7, 'Selasa', 'Bahasa Inggris', '12:30:00', '16:15:00', 'Bu Eri'),
(8, 'Rabu', 'Bahasa Indonesia', '06:30:00', '08:45:00', 'Pak Doni'),
(9, 'Rabu', 'Bahasa Sunda', '09:15:00', '11:30:00', 'Pak Riyan'),
(10, 'Rabu', 'DPK', '12:30:00', '16:15:00', 'Pak Agus (Lab 3)'),
(11, 'Kamis', 'Informatika', '06:30:00', '08:00:00', 'Pak Rizal'),
(12, 'Kamis', 'Lab KKPI', '08:00:00', '10:45:00', '-'),
(13, 'Kamis', 'IPAS', '10:00:00', '12:30:00', 'Bu Weti'),
(14, 'Kamis', 'DPK', '12:30:00', '16:15:00', '-'),
(15, 'Jumat', 'Kegiatan Pembiasaan', '06:30:00', '07:15:00', '-'),
(16, 'Jumat', 'Pendidikan Pancasila', '07:15:00', '08:45:00', 'Bu Vihantika'),
(17, 'Jumat', 'Sejarah Indonesia', '09:15:00', '10:45:00', 'Bu Vihantika'),
(18, 'Jumat', 'BK', '10:45:00', '11:30:00', 'Pak Sri'),
(19, 'Jumat', 'DPK', '12:30:00', '16:15:00', 'Pak Agus (Lab 2)');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id_kegiatan` int NOT NULL,
  `nama_kegiatan` varchar(200) NOT NULL,
  `deskripsi` text,
  `tanggal_kegiatan` date NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `status` enum('Akan Datang','Selesai','Dibatalkan') DEFAULT 'Akan Datang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id_kegiatan`, `nama_kegiatan`, `deskripsi`, `tanggal_kegiatan`, `lokasi`, `status`) VALUES
(1, 'Kerja Bakti Kelas', NULL, '2025-02-15', 'Ruang Kelas XII IPA 1', 'Akan Datang'),
(2, 'Study Tour', NULL, '2025-05-20', 'Yogyakarta', 'Akan Datang');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int NOT NULL,
  `judul_pengumuman` varchar(200) NOT NULL,
  `isi_pengumuman` text NOT NULL,
  `tanggal_post` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `penulis` varchar(50) DEFAULT NULL,
  `kategori` enum('umum','tugas') DEFAULT 'umum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul_pengumuman`, `isi_pengumuman`, `tanggal_post`, `penulis`, `kategori`) VALUES
(1, 'Laporan DPK', 'Selesaikan laporan praktikum Lab 2 materi PHP Native.', '2026-02-08 15:35:31', NULL, 'tugas'),
(2, 'Bawa Baju Olahraga', 'Hari Selasa ada praktek lapangan bersama Pak Yusup.', '2026-02-08 15:35:31', NULL, 'umum'),
(3, 'Deadline Matematika', 'Kumpulkan tugas logaritma di meja Pak Meizi jam 07.15.', '2026-02-08 15:35:31', NULL, 'tugas'),
(4, 'Kas Kelas', 'Jangan lupa bayar kas mingguan ke Zhafran ya!', '2026-02-08 15:35:31', NULL, 'umum');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `jabatan` varchar(50) DEFAULT 'Anggota',
  `foto` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama_siswa`, `jenis_kelamin`, `jabatan`, `foto`) VALUES
(1, '00000000', 'AFIKA AWWALIYAH ROZZAQ, S.Pd.', 'P', 'Wali Kelas', 'default.jpg'),
(2, '12530990', 'KAYLA AQILA AZIZA', 'P', 'Ketua Kelas', 'default.jpg'),
(3, '12530970', 'ACHMAD DZAKY MAULANA', 'L', 'Wakil Ketua', 'default.jpg'),
(4, '12530971', 'AINI SAFWANA ROHA', 'P', 'Sekretaris 1', 'default.jpg'),
(5, '12530973', 'ALIFIA PUTRI NURRIZKI YANI', 'P', 'Sekretaris 2', 'default.jpg'),
(6, '12531005', 'ZHAFRAN AIMAN VESILE', 'L', 'Bendahara 1', 'default.jpg'),
(7, '12531004', 'ZAHWA FAZA KAMILA', 'P', 'Bendahara 2', 'default.jpg'),
(8, '12530972', 'ALESY ANDRIANI', 'P', 'Anggota', 'default.jpg'),
(9, '12530974', 'ANDI RAQIL RIZQULLAH', 'L', 'Anggota', 'default.jpg'),
(10, '12530975', 'ANGGIA LIANA', 'P', 'Anggota', 'default.jpg'),
(11, '12530976', 'ATHA FADILAH RAMADHANI', 'P', 'Anggota', 'default.jpg'),
(12, '12530977', 'AUREL AZKIA AZMI', 'P', 'Anggota', 'default.jpg'),
(13, '12530978', 'CHYNTIA QURROTA A\'INI', 'P', 'Anggota', 'default.jpg'),
(14, '12530979', 'DAFFA PILAR RAMADHAN', 'L', 'Anggota', 'default.jpg'),
(15, '12530980', 'DAVIN FABIAN', 'L', 'Anggota', 'default.jpg'),
(16, '12530981', 'DEDE RIO', 'L', 'Anggota', 'default.jpg'),
(17, '12530982', 'DILLA AUGUSTINE NIO', 'P', 'Anggota', 'default.jpg'),
(18, '12530983', 'ERLLICA ADILLA META', 'P', 'Anggota', 'default.jpg'),
(19, '12530984', 'FIDI NAIDZAR', 'L', 'Anggota', 'default.jpg'),
(20, '12530985', 'GURAT LUCKY WICAKSONO', 'L', 'Anggota', 'default.jpg'),
(21, '12530986', 'HALIMATUZ SADIYAH', 'P', 'Anggota', 'default.jpg'),
(22, '12530987', 'ILHAM ALFAHRIZY', 'L', 'Anggota', 'default.jpg'),
(23, '12530988', 'IMRON HIDAYAT ALGIFARY', 'L', 'Anggota', 'default.jpg'),
(24, '12530989', 'JAENAL ARIFIN', 'L', 'Anggota', 'default.jpg'),
(25, '12530991', 'LUTFIAH SABILAH', 'P', 'Anggota', 'default.jpg'),
(26, '12530992', 'MIRASANTIKA APRIANI', 'P', 'Anggota', 'default.jpg'),
(27, '12530993', 'MOCHAMMAD ARKANA ADRIAN', 'L', 'Anggota', 'default.jpg'),
(28, '12530994', 'MOHAMMAD AFFAN', 'L', 'Anggota', 'default.jpg'),
(29, '12530995', 'MUHAMMAD MAULANA SEPUH', 'L', 'Anggota', 'default.jpg'),
(30, '12530996', 'MUHAMMAD RAFFI ALHIKMAH', 'L', 'Anggota', 'default.jpg'),
(31, '12530997', 'NASYA AULIA AZZAHRA', 'P', 'Anggota', 'default.jpg'),
(32, '12530998', 'NURHALIZA', 'P', 'Anggota', 'default.jpg'),
(33, '12530999', 'REYHAN WAHYU S', 'L', 'Anggota', 'default.jpg'),
(34, '12531000', 'RIZKY EZAR ACHMAD', 'L', 'Anggota', 'default.jpg'),
(35, '12531001', 'RIZKY FERIANSYAH', 'L', 'Anggota', 'default.jpg'),
(36, '12531002', 'SAFIRA AULIA PUTRI', 'P', 'Anggota', 'default.jpg'),
(37, '12531003', 'ZAHRA ANDYNI', 'P', 'Anggota', 'default.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jadwal_pelajaran`
--
ALTER TABLE `jadwal_pelajaran`
  ADD PRIMARY KEY (`id_jadwal`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id_kegiatan`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jadwal_pelajaran`
--
ALTER TABLE `jadwal_pelajaran`
  MODIFY `id_jadwal` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id_kegiatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
