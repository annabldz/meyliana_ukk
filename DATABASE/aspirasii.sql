-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 06:15 AM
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
-- Database: `aspirasii`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`) VALUES
('mey', 'c4ca4238a0b923820dcc509a6f75849b');

-- --------------------------------------------------------

--
-- Table structure for table `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id_aspirasi` int(11) NOT NULL,
  `id_pelaporan` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `status` enum('Menunggu','Proses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `feedback` text DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aspirasi`
--

INSERT INTO `aspirasi` (`id_aspirasi`, `id_pelaporan`, `id_kategori`, `status`, `feedback`, `created_by`, `created_at`) VALUES
(1, 2, 0, 'Menunggu', 'aaaaa', 'mey', '2026-02-26 01:24:37'),
(2, 2, 0, 'Proses', 'a', 'mey', '2026-02-26 01:26:25'),
(3, 2, 0, 'Proses', 'aaa', 'mey', '2026-02-26 08:27:23'),
(4, 2, 0, 'Selesai', 'ssss', 'mey', '2026-02-26 08:33:07'),
(5, 8, 0, 'Proses', 'Sistem diperiksa oleh tim program kampus', 'mey', '2026-02-26 10:00:50'),
(6, 8, 0, 'Proses', 'Sistem dalam Pemeliharaan', 'mey', '2026-02-26 10:00:58'),
(7, 8, 0, 'Selesai', 'Fingerprint sudah kembali bekerja', 'mey', '2026-02-26 10:01:09'),
(8, 101, 0, 'Menunggu', 'a', 'mey', '2026-02-26 11:23:27'),
(9, 109, 0, 'Proses', 'Proses', 'mey', '2026-02-26 11:39:14'),
(10, 109, 0, 'Selesai', 'a', 'mey', '2026-02-26 11:39:43'),
(11, 109, 0, 'Selesai', 'aaaaa', 'mey', '2026-02-26 11:40:27'),
(12, 110, 0, 'Proses', 'Oke, cari tukang\r\n', 'mey', '2026-02-26 12:10:03'),
(13, 110, 0, 'Selesai', 'AC udah dingin', 'mey', '2026-02-26 12:10:18');

-- --------------------------------------------------------

--
-- Table structure for table `input_aspirasi`
--

CREATE TABLE `input_aspirasi` (
  `id_pelaporan` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `nis` int(11) DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` enum('Menunggu','Proses','Selesai') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `input_aspirasi`
--

INSERT INTO `input_aspirasi` (`id_pelaporan`, `id_kategori`, `nis`, `lokasi`, `keterangan`, `created_at`, `status`) VALUES
(2, 1, 23161008, 'Kelas AKT 12', 'a', '2026-02-25 15:24:33', 'Selesai'),
(7, 59, 23161004, 'Kelas AKT 11', 'Kameranya gak detect', '2026-02-26 01:07:50', 'Menunggu'),
(8, 86, 23161008, 'Kelas AKT 11', 'Fingerprint gak kebaca', '2026-02-26 09:55:40', 'Selesai'),
(9, 12, 23161008, 'Kelas AKT 12', 'AC rusak tidak dingin', '2026-02-26 11:22:39', 'Menunggu'),
(10, 8, 23161002, 'Kelas AKT 10', 'Lampu mati sebagian', '2026-02-26 11:22:39', 'Proses'),
(11, 25, 23161004, 'Kelas AKT 11', 'Kursi patah di pojok', '2026-02-26 11:22:39', 'Selesai'),
(12, 37, 23161008, 'Laboratorium Fisika', 'Microscope rusak', '2026-02-26 11:22:39', 'Selesai'),
(13, 44, 23161002, 'Perpustakaan', 'Lampu baca mati', '2026-02-26 11:22:39', 'Menunggu'),
(14, 56, 23161004, 'Kantin', 'Meja bocor', '2026-02-26 11:22:39', 'Proses'),
(15, 19, 23161008, 'Kelas AKT 12', 'Papan tulis retak', '2026-02-26 11:22:39', 'Selesai'),
(16, 73, 23161002, 'Laboratorium Kimia', 'Kaca pengaman pecah', '2026-02-26 11:22:39', 'Menunggu'),
(17, 81, 23161004, 'Kelas AKT 11', 'Kursi longgar', '2026-02-26 11:22:39', 'Selesai'),
(18, 62, 23161008, 'Lapangan Basket', 'Ring basket patah', '2026-02-26 11:22:39', 'Proses'),
(19, 5, 23161002, 'Kelas AKT 10', 'AC bocor', '2026-02-26 11:22:39', 'Menunggu'),
(20, 91, 23161004, 'Perpustakaan', 'Rak buku rusak', '2026-02-26 11:22:39', 'Selesai'),
(21, 33, 23161008, 'Kantin', 'Kursi goyah', '2026-02-26 11:22:39', 'Selesai'),
(22, 17, 23161002, 'Kelas AKT 10', 'Lampu mati total', '2026-02-26 11:22:39', 'Proses'),
(23, 28, 23161004, 'Laboratorium Fisika', 'Kompas rusak', '2026-02-26 11:22:39', 'Menunggu'),
(24, 47, 23161008, 'Kelas AKT 12', 'Papan tulis kotor', '2026-02-26 11:22:39', 'Selesai'),
(25, 54, 23161002, 'Lapangan Voli', 'Jaring robek', '2026-02-26 11:22:39', 'Proses'),
(26, 61, 23161004, 'Kelas AKT 11', 'Lampu proyektor mati', '2026-02-26 11:22:39', 'Selesai'),
(27, 2, 23161008, 'Laboratorium Kimia', 'Kursi rusak', '2026-02-26 11:22:39', 'Menunggu'),
(28, 38, 23161002, 'Kantin', 'AC tidak dingin', '2026-02-26 11:22:39', 'Selesai'),
(29, 75, 23161004, 'Perpustakaan', 'Meja patah', '2026-02-26 11:22:39', 'Proses'),
(30, 66, 23161008, 'Kelas AKT 12', 'Kipas angin mati', '2026-02-26 11:22:39', 'Selesai'),
(31, 13, 23161002, 'Lapangan Basket', 'Gawang rusak', '2026-02-26 11:22:39', 'Menunggu'),
(32, 9, 23161004, 'Kelas AKT 11', 'Lampu sensor mati', '2026-02-26 11:22:39', 'Proses'),
(33, 36, 23161008, 'Laboratorium Fisika', 'Meja labor rusak', '2026-02-26 11:22:39', 'Selesai'),
(34, 49, 23161002, 'Kelas AKT 10', 'Rak buku miring', '2026-02-26 11:22:39', 'Proses'),
(35, 11, 23161004, 'Kantin', 'Kursi sobek', '2026-02-26 11:22:39', 'Menunggu'),
(36, 84, 23161008, 'Kelas AKT 12', 'Lampu kelas mati', '2026-02-26 11:22:39', 'Selesai'),
(37, 31, 23161002, 'Laboratorium Kimia', 'Papan tulis retak', '2026-02-26 11:22:39', 'Proses'),
(38, 22, 23161004, 'Kelas AKT 11', 'AC bocor', '2026-02-26 11:22:39', 'Selesai'),
(39, 7, 23161008, 'Perpustakaan', 'Lampu baca mati', '2026-02-26 11:22:39', 'Menunggu'),
(40, 18, 23161002, 'Kantin', 'Meja patah', '2026-02-26 11:22:39', 'Selesai'),
(41, 29, 23161004, 'Kelas AKT 11', 'Kipas angin rusak', '2026-02-26 11:22:39', 'Proses'),
(42, 40, 23161008, 'Lapangan Voli', 'Jaring putus', '2026-02-26 11:22:39', 'Selesai'),
(43, 51, 23161002, 'Kelas AKT 10', 'Gagang pintu rusak', '2026-02-26 11:22:39', 'Menunggu'),
(44, 16, 23161004, 'Laboratorium Fisika', 'AC rusak', '2026-02-26 11:22:39', 'Selesai'),
(45, 58, 23161008, 'Kantin', 'Lampu mati', '2026-02-26 11:22:39', 'Proses'),
(46, 20, 23161002, 'Kelas AKT 10', 'Meja goyah', '2026-02-26 11:22:39', 'Selesai'),
(47, 69, 23161004, 'Laboratorium Kimia', 'Kursi patah', '2026-02-26 11:22:39', 'Menunggu'),
(48, 41, 23161008, 'Kelas AKT 12', 'Papan tulis rusak', '2026-02-26 11:22:39', 'Selesai'),
(49, 15, 23161002, 'Perpustakaan', 'Lampu mati total', '2026-02-26 11:22:39', 'Proses'),
(50, 23, 23161004, 'Kelas AKT 11', 'AC tidak dingin', '2026-02-26 11:22:39', 'Selesai'),
(51, 64, 23161008, 'Lapangan Basket', 'Ring rusak', '2026-02-26 11:22:39', 'Menunggu'),
(52, 35, 23161002, 'Kantin', 'Kursi goyah', '2026-02-26 11:22:39', 'Selesai'),
(53, 21, 23161004, 'Kelas AKT 11', 'Lampu sensor mati', '2026-02-26 11:22:39', 'Proses'),
(54, 5, 23161008, 'Laboratorium Fisika', 'Microscope rusak', '2026-02-26 11:22:39', 'Selesai'),
(55, 32, 23161002, 'Kelas AKT 10', 'Lampu mati sebagian', '2026-02-26 11:22:39', 'Menunggu'),
(56, 27, 23161004, 'Laboratorium Kimia', 'Kaca pengaman pecah', '2026-02-26 11:22:39', 'Selesai'),
(57, 60, 23161008, 'Kelas AKT 12', 'Papan tulis kotor', '2026-02-26 11:22:39', 'Proses'),
(58, 14, 23161002, 'Lapangan Voli', 'Jaring rusak', '2026-02-26 11:22:39', 'Selesai'),
(59, 72, 23161004, 'Kelas AKT 11', 'Lampu mati', '2026-02-26 11:22:39', 'Menunggu'),
(60, 39, 23161008, 'Laboratorium Fisika', 'Meja rusak', '2026-02-26 11:22:39', 'Selesai'),
(61, 6, 23161002, 'Kantin', 'AC bocor', '2026-02-26 11:22:39', 'Proses'),
(62, 43, 23161004, 'Kelas AKT 11', 'Kursi goyah', '2026-02-26 11:22:39', 'Selesai'),
(63, 50, 23161008, 'Perpustakaan', 'Lampu baca rusak', '2026-02-26 11:22:39', 'Menunggu'),
(64, 24, 23161002, 'Kelas AKT 10', 'Lampu mati total', '2026-02-26 11:22:39', 'Selesai'),
(65, 30, 23161004, 'Kantin', 'Meja patah', '2026-02-26 11:22:39', 'Proses'),
(66, 57, 23161008, 'Kelas AKT 12', 'Kipas angin rusak', '2026-02-26 11:22:39', 'Selesai'),
(67, 34, 23161002, 'Laboratorium Kimia', 'Papan tulis retak', '2026-02-26 11:22:39', 'Menunggu'),
(68, 26, 23161004, 'Kelas AKT 11', 'AC tidak dingin', '2026-02-26 11:22:39', 'Proses'),
(69, 46, 23161008, 'Lapangan Basket', 'Ring rusak', '2026-02-26 11:22:39', 'Selesai'),
(70, 48, 23161002, 'Kantin', 'Kursi patah', '2026-02-26 11:22:39', 'Menunggu'),
(71, 55, 23161004, 'Kelas AKT 11', 'Lampu mati sebagian', '2026-02-26 11:22:39', 'Selesai'),
(72, 3, 23161008, 'Laboratorium Fisika', 'Kompas rusak', '2026-02-26 11:22:39', 'Proses'),
(73, 42, 23161002, 'Kelas AKT 10', 'Meja rusak', '2026-02-26 11:22:39', 'Selesai'),
(74, 59, 23161004, 'Perpustakaan', 'Rak buku miring', '2026-02-26 11:22:39', 'Menunggu'),
(75, 1, 23161008, 'Kelas AKT 12', 'Lampu kelas mati', '2026-02-26 11:22:39', 'Selesai'),
(76, 45, 23161002, 'Lapangan Voli', 'Jaring putus', '2026-02-26 11:22:39', 'Proses'),
(77, 10, 23161004, 'Kantin', 'AC bocor', '2026-02-26 11:22:39', 'Selesai'),
(78, 70, 23161008, 'Kelas AKT 12', 'Papan tulis retak', '2026-02-26 11:22:39', 'Menunggu'),
(79, 63, 23161002, 'Laboratorium Kimia', 'Kaca pecah', '2026-02-26 11:22:39', 'Selesai'),
(80, 53, 23161004, 'Kelas AKT 11', 'Kursi rusak', '2026-02-26 11:22:39', 'Proses'),
(81, 4, 23161008, 'Lapangan Basket', 'Ring patah', '2026-02-26 11:22:39', 'Selesai'),
(82, 68, 23161002, 'Kelas AKT 10', 'Lampu mati total', '2026-02-26 11:22:39', 'Menunggu'),
(83, 67, 23161004, 'Kantin', 'Meja goyah', '2026-02-26 11:22:39', 'Selesai'),
(84, 71, 23161008, 'Laboratorium Fisika', 'Microscope pecah', '2026-02-26 11:22:39', 'Proses'),
(85, 74, 23161002, 'Kelas AKT 10', 'AC bocor', '2026-02-26 11:22:39', 'Selesai'),
(86, 76, 23161004, 'Kelas AKT 11', 'Kipas angin mati', '2026-02-26 11:22:39', 'Menunggu'),
(87, 77, 23161008, 'Perpustakaan', 'Lampu baca mati', '2026-02-26 11:22:39', 'Selesai'),
(88, 78, 23161002, 'Kantin', 'Kursi rusak', '2026-02-26 11:22:39', 'Proses'),
(89, 79, 23161004, 'Kelas AKT 12', 'Papan tulis kotor', '2026-02-26 11:22:39', 'Selesai'),
(90, 80, 23161008, 'Kelas AKT 12', 'Lampu mati sebagian', '2026-02-26 11:22:39', 'Menunggu'),
(91, 82, 23161002, 'Laboratorium Kimia', 'Meja rusak', '2026-02-26 11:22:39', 'Selesai'),
(92, 83, 23161004, 'Lapangan Basket', 'Ring patah', '2026-02-26 11:22:39', 'Proses'),
(93, 85, 23161008, 'Kelas AKT 11', 'AC tidak dingin', '2026-02-26 11:22:39', 'Selesai'),
(94, 86, 23161002, 'Kantin', 'Meja goyah', '2026-02-26 11:22:39', 'Menunggu'),
(95, 87, 23161004, 'Kelas AKT 10', 'Lampu mati total', '2026-02-26 11:22:39', 'Selesai'),
(96, 88, 23161008, 'Laboratorium Fisika', 'Kursi patah', '2026-02-26 11:22:39', 'Proses'),
(97, 89, 23161002, 'Kelas AKT 12', 'Papan tulis retak', '2026-02-26 11:22:39', 'Selesai'),
(98, 90, 23161004, 'Perpustakaan', 'Lampu baca rusak', '2026-02-26 11:22:39', 'Menunggu'),
(99, 92, 23161008, 'Kantin', 'AC bocor', '2026-02-26 11:22:39', 'Selesai'),
(100, 93, 23161002, 'Kelas AKT 10', 'Lampu mati sebagian', '2026-02-26 11:22:39', 'Proses'),
(101, 94, 23161004, 'Kelas AKT 11', 'Meja rusak', '2026-02-26 11:22:39', 'Menunggu'),
(102, 95, 23161008, 'Laboratorium Kimia', 'Microscope rusak', '2026-02-26 11:22:39', 'Menunggu'),
(103, 96, 23161002, 'Lapangan Voli', 'Jaring putus', '2026-02-26 11:22:39', 'Selesai'),
(104, 97, 23161004, 'Kelas AKT 12', 'Lampu mati total', '2026-02-26 11:22:39', 'Proses'),
(105, 98, 23161008, 'Kelas AKT 12', 'Kipas angin rusak', '2026-02-26 11:22:39', 'Selesai'),
(106, 99, 23161002, 'Kantin', 'Kursi patah', '2026-02-26 11:22:39', 'Menunggu'),
(107, 100, 23161004, 'Perpustakaan', 'Lampu baca mati', '2026-02-26 11:22:39', 'Selesai'),
(108, 37, 23161008, 'Administrasi', 'Gabisa bayar spp', '2026-02-26 11:24:20', 'Menunggu'),
(109, 86, 123456, 'Kelas AKT 11', 'Gabisa fingerprint', '2026-02-26 11:38:21', 'Selesai'),
(110, 15, 111111, 'Ruang Laboratorium', 'AC nya gak dingin', '2026-02-26 12:09:35', 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(86, 'Absensi Fingerprint'),
(59, 'Absensi Online'),
(78, 'AC Bocor'),
(15, 'AC Rusak'),
(37, 'Administrasi Akademik'),
(50, 'Air Mati'),
(98, 'Air Minum'),
(109, 'Akses Difabel'),
(111, 'Aplikasi Error'),
(108, 'Area Merokok'),
(97, 'ATM Kampus'),
(39, 'Aula'),
(104, 'Banner Event'),
(35, 'Beasiswa'),
(44, 'BEM'),
(65, 'Bimbingan Akademik'),
(34, 'CCTV'),
(79, 'Dinding Retak'),
(99, 'Dispenser Rusak'),
(27, 'Dosen Terlambat'),
(68, 'E-learning'),
(71, 'Email Kampus'),
(103, 'Escalator'),
(46, 'Event Kampus'),
(13, 'Fasilitas Kampus'),
(1, 'Fasilitas Kelas'),
(5, 'Fasilitas Olahraga & Rekreasi'),
(55, 'Gedung Bocor'),
(45, 'Himpunan'),
(69, 'Hotspot Area'),
(4, 'Infrastruktur & Bangunan'),
(7, 'IT & Jaringan'),
(26, 'Jadwal Kuliah'),
(76, 'Jaringan Error'),
(31, 'Kantin Mahal'),
(89, 'Kartu Mahasiswa'),
(33, 'Keamanan'),
(6, 'Keamanan & Penerangan'),
(32, 'Kebersihan'),
(3, 'Kebersihan & Lingkungan'),
(100, 'Kebisingan'),
(42, 'KKN'),
(53, 'Komputer Lemot'),
(94, 'Koperasi Kampus'),
(25, 'KRS Online'),
(85, 'Kursi Dosen'),
(17, 'Kursi Rusak'),
(22, 'Lab Komputer'),
(8, 'Lain-lain'),
(51, 'Lampu Mati'),
(48, 'Lapangan'),
(61, 'Layanan TU'),
(75, 'Lift Lambat'),
(30, 'Lift Rusak'),
(77, 'Listrik Padam'),
(41, 'Magang'),
(84, 'Meja Dosen'),
(18, 'Meja Rusak'),
(49, 'Mushola'),
(28, 'Nilai Belum Keluar'),
(43, 'Organisasi Mahasiswa'),
(81, 'Papan Tulis'),
(74, 'Parkir Basement'),
(105, 'Parkir Liar'),
(58, 'Parkir Mobil'),
(57, 'Parkir Motor'),
(96, 'Parkir Sepeda'),
(20, 'Parkiran Penuh'),
(21, 'Perpustakaan'),
(2, 'Perpustakaan & Laboratorium'),
(80, 'Plafon Rusak'),
(60, 'Portal Mahasiswa'),
(52, 'Printer Rusak'),
(83, 'Proyektor Blur'),
(16, 'Proyektor Rusak'),
(101, 'Renovasi Gedung'),
(38, 'Ruang Diskusi'),
(92, 'Ruang Editing'),
(29, 'Ruang Panas'),
(72, 'Ruang Praktikum'),
(66, 'Ruang Seminar'),
(67, 'Ruang Sidang'),
(73, 'Ruang Tunggu'),
(90, 'Ruang UKM'),
(47, 'Sarana Olahraga'),
(107, 'Satpam Kurang'),
(106, 'Security'),
(40, 'Seminar'),
(70, 'Server Down'),
(64, 'Sidang Skripsi'),
(23, 'Sistem Akademik'),
(62, 'Sistem Pembayaran'),
(54, 'Sound System'),
(82, 'Spidol Habis'),
(91, 'Studio Multimedia'),
(102, 'Tangga Rusak'),
(93, 'Tempat Fotokopi'),
(88, 'Tempat Ibadah'),
(95, 'Tempat Nongkrong'),
(56, 'Tempat Sampah'),
(87, 'Toilet Bau'),
(19, 'Toilet Kampus'),
(63, 'Transkrip Nilai'),
(36, 'UKT'),
(110, 'Website Error'),
(24, 'Website Kampus'),
(14, 'WiFi Lambat');

-- --------------------------------------------------------

--
-- Table structure for table `logo_settings`
--

CREATE TABLE `logo_settings` (
  `id_setting` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `logo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logo_settings`
--

INSERT INTO `logo_settings` (`id_setting`, `title`, `logo`) VALUES
(2, 'Pengaduan UIB', 'logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE `progress` (
  `id_progress` int(11) NOT NULL,
  `id_aspirasi` int(11) NOT NULL,
  `progres` varchar(255) NOT NULL,
  `is_done` tinyint(1) NOT NULL DEFAULT 0,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `nis` varchar(255) NOT NULL,
  `kelas` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `kelas`, `nama`) VALUES
('111111', 'Sisfo AKT 12', 'Kevin'),
('123456', 'Sisfo AKT 12', 'Kalila'),
('2001001', 'Teknik Informatika 2023', NULL),
('2001002', 'Teknik Informatika 2023', NULL),
('2001003', 'Sistem Informasi 2023', NULL),
('2001004', 'Sistem Informasi 2023', NULL),
('2001005', 'Manajemen 2023', NULL),
('2001006', 'Akuntansi 2023', NULL),
('2001007', 'Ilmu Hukum 2023', NULL),
('2001008', 'Psikologi 2023', NULL),
('2001009', 'Teknik Informatika 2022', NULL),
('2001010', 'Sistem Informasi 2022', NULL),
('2001011', 'Manajemen 2022', NULL),
('2001012', 'Akuntansi 2022', NULL),
('2001013', 'Ilmu Hukum 2022', NULL),
('2001014', 'Psikologi 2022', NULL),
('2001015', 'Teknik Informatika 2021', NULL),
('2001016', 'Sistem Informasi 2021', NULL),
('2001017', 'Manajemen 2021', NULL),
('2001018', 'Akuntansi 2021', NULL),
('2001019', 'Ilmu Hukum 2021', NULL),
('2001020', 'Psikologi 2021', NULL),
('2001021', 'Teknik Informatika 2023', NULL),
('2001022', 'Sistem Informasi 2023', NULL),
('2001023', 'Manajemen 2023', NULL),
('2001024', 'Akuntansi 2023', NULL),
('2001025', 'Ilmu Hukum 2023', NULL),
('2001026', 'Psikologi 2023', NULL),
('2001027', 'Teknik Informatika 2022', NULL),
('2001028', 'Sistem Informasi 2022', NULL),
('2001029', 'Manajemen 2022', NULL),
('2001030', 'Akuntansi 2022', NULL),
('2001031', 'Ilmu Hukum 2022', NULL),
('2001032', 'Psikologi 2022', NULL),
('2001033', 'Teknik Informatika 2021', NULL),
('2001034', 'Sistem Informasi 2021', NULL),
('2001035', 'Manajemen 2021', NULL),
('2001036', 'Akuntansi 2021', NULL),
('2001037', 'Ilmu Hukum 2021', NULL),
('2001038', 'Psikologi 2021', NULL),
('2001039', 'Teknik Informatika 2023', NULL),
('2001040', 'Sistem Informasi 2023', NULL),
('2001041', 'Manajemen 2023', NULL),
('2001042', 'Akuntansi 2023', NULL),
('2001043', 'Ilmu Hukum 2023', NULL),
('2001044', 'Psikologi 2023', NULL),
('2001045', 'Teknik Informatika 2022', NULL),
('2001046', 'Sistem Informasi 2022', NULL),
('2001047', 'Manajemen 2022', NULL),
('2001048', 'Akuntansi 2022', NULL),
('2001049', 'Ilmu Hukum 2022', NULL),
('2001050', 'Psikologi 2022', NULL),
('2001051', 'Teknik Informatika 2021', NULL),
('2001052', 'Sistem Informasi 2021', NULL),
('2001053', 'Manajemen 2021', NULL),
('2001054', 'Akuntansi 2021', NULL),
('2001055', 'Ilmu Hukum 2021', NULL),
('2001056', 'Psikologi 2021', NULL),
('2001057', 'Teknik Informatika 2023', NULL),
('2001058', 'Sistem Informasi 2023', NULL),
('2001059', 'Manajemen 2023', NULL),
('2001060', 'Akuntansi 2023', NULL),
('2001061', 'Ilmu Hukum 2023', NULL),
('2001062', 'Psikologi 2023', NULL),
('2001063', 'Teknik Informatika 2022', NULL),
('2001064', 'Sistem Informasi 2022', NULL),
('2001065', 'Manajemen 2022', NULL),
('2001066', 'Akuntansi 2022', NULL),
('2001067', 'Ilmu Hukum 2022', NULL),
('2001068', 'Psikologi 2022', NULL),
('2001069', 'Teknik Informatika 2021', NULL),
('2001070', 'Sistem Informasi 2021', NULL),
('2001071', 'Manajemen 2021', NULL),
('2001072', 'Akuntansi 2021', NULL),
('2001073', 'Ilmu Hukum 2021', NULL),
('2001074', 'Psikologi 2021', NULL),
('2001075', 'Teknik Informatika 2023', NULL),
('2001076', 'Sistem Informasi 2023', NULL),
('2001077', 'Manajemen 2023', NULL),
('2001078', 'Akuntansi 2023', NULL),
('2001079', 'Ilmu Hukum 2023', NULL),
('2001080', 'Psikologi 2023', NULL),
('2001081', 'Teknik Informatika 2022', NULL),
('2001082', 'Sistem Informasi 2022', NULL),
('2001083', 'Manajemen 2022', NULL),
('2001084', 'Akuntansi 2022', NULL),
('2001085', 'Ilmu Hukum 2022', NULL),
('2001086', 'Psikologi 2022', NULL),
('2001087', 'Teknik Informatika 2021', NULL),
('2001088', 'Sistem Informasi 2021', NULL),
('2001089', 'Manajemen 2021', NULL),
('2001090', 'Akuntansi 2021', NULL),
('2001091', 'Ilmu Hukum 2021', NULL),
('2001092', 'Psikologi 2021', NULL),
('2001093', 'Teknik Informatika 2023', NULL),
('2001094', 'Sistem Informasi 2023', NULL),
('2001095', 'Manajemen 2023', NULL),
('2001096', 'Akuntansi 2023', NULL),
('2001097', 'Ilmu Hukum 2023', NULL),
('2001098', 'Psikologi 2023', NULL),
('2001099', 'Teknik Informatika 2022', NULL),
('2001100', 'Sistem Informasi 2022', NULL),
('23161002', 'Sisfo AKT 12', NULL),
('23161004', 'Sisfo AKT 12', NULL),
('23161008', 'Sisfo AKT 12', NULL),
('23161012', 'Sisfo AKT 12', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id_aspirasi`);

--
-- Indexes for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  ADD PRIMARY KEY (`id_pelaporan`),
  ADD KEY `keterangan` (`keterangan`),
  ADD KEY `lokasi` (`lokasi`),
  ADD KEY `status` (`status`),
  ADD KEY `nis` (`nis`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `logo_settings`
--
ALTER TABLE `logo_settings`
  ADD PRIMARY KEY (`id_setting`);

--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`id_progress`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`),
  ADD KEY `nis` (`nis`),
  ADD KEY `kelas` (`kelas`),
  ADD KEY `nama` (`nama`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id_aspirasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `input_aspirasi`
--
ALTER TABLE `input_aspirasi`
  MODIFY `id_pelaporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `logo_settings`
--
ALTER TABLE `logo_settings`
  MODIFY `id_setting` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`
  MODIFY `id_progress` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
