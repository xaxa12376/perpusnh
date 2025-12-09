-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Nov 2025 pada 16.16
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `no_anggota` varchar(20) NOT NULL,
  `nm_anggota` varchar(100) NOT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `jenis_kel` enum('L','P') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`no_anggota`, `nm_anggota`, `kelas`, `jenis_kel`) VALUES
('12345678', 'anggi', 'Guru', 'L'),
('A001', 'Budi Santoso', 'XII-RPL', 'L'),
('A002', 'Siti Aminah', 'XI-TKJ', 'P'),
('A003', 'LUKMAN', 'X-IPA', 'L');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `no_buku` varchar(20) NOT NULL,
  `judul_buku` varchar(200) NOT NULL,
  `pengarang` varchar(100) DEFAULT NULL,
  `balik_nama` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `jenis` varchar(50) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `jumlah_buku` int(11) DEFAULT 0,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`no_buku`, `judul_buku`, `pengarang`, `balik_nama`, `penerbit`, `tahun_terbit`, `jenis`, `kategori`, `jumlah_buku`, `status`) VALUES
('B001', 'Pemrograman Web PHP', 'Abdul Kadir', 'Kadir, Abdul', 'Andi Offset', 2020, 'Buku Cetak', 'Komputer', 5, 'Tersedia'),
('PLJ001', 'ips kelas 7', 'yf', NULL, 'aerlangga', NULL, NULL, 'Pelajaran Umum', 30, 'Tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `denda`
--

CREATE TABLE `denda` (
  `no_bukti_denda` varchar(20) NOT NULL,
  `no_trans_pinjam` varchar(20) NOT NULL,
  `no_trans_kembali` varchar(20) NOT NULL,
  `jumlah_denda` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kembali`
--

CREATE TABLE `kembali` (
  `no_trans_kembali` varchar(20) NOT NULL,
  `no_trans_pinjam` varchar(20) NOT NULL,
  `no_anggota` varchar(20) NOT NULL,
  `no_buku` varchar(20) NOT NULL,
  `tgl_kembali` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kembali`
--

INSERT INTO `kembali` (`no_trans_kembali`, `no_trans_pinjam`, `no_anggota`, `no_buku`, `tgl_kembali`) VALUES
('KEM-1764211586', 'PNJ-6038', 'A003', 'B001', '2025-11-27'),
('KEM-1764255687', 'TRX-1764213111', '12345678', 'PLJ001', '2025-11-27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pinjam`
--

CREATE TABLE `pinjam` (
  `no_trans_pinjam` varchar(20) NOT NULL,
  `no_anggota` varchar(20) NOT NULL,
  `no_buku` varchar(20) NOT NULL,
  `tgl_pinjam` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pinjam`
--

INSERT INTO `pinjam` (`no_trans_pinjam`, `no_anggota`, `no_buku`, `tgl_pinjam`) VALUES
('PNJ-6038', 'A003', 'B001', '2025-11-27'),
('TRX-1764213111', '12345678', 'PLJ001', '2025-11-27');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`no_anggota`);

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`no_buku`);

--
-- Indeks untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`no_bukti_denda`),
  ADD KEY `no_trans_pinjam` (`no_trans_pinjam`),
  ADD KEY `no_trans_kembali` (`no_trans_kembali`);

--
-- Indeks untuk tabel `kembali`
--
ALTER TABLE `kembali`
  ADD PRIMARY KEY (`no_trans_kembali`),
  ADD KEY `no_trans_pinjam` (`no_trans_pinjam`),
  ADD KEY `no_anggota` (`no_anggota`),
  ADD KEY `no_buku` (`no_buku`);

--
-- Indeks untuk tabel `pinjam`
--
ALTER TABLE `pinjam`
  ADD PRIMARY KEY (`no_trans_pinjam`),
  ADD KEY `no_anggota` (`no_anggota`),
  ADD KEY `no_buku` (`no_buku`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `denda_ibfk_1` FOREIGN KEY (`no_trans_pinjam`) REFERENCES `pinjam` (`no_trans_pinjam`),
  ADD CONSTRAINT `denda_ibfk_2` FOREIGN KEY (`no_trans_kembali`) REFERENCES `kembali` (`no_trans_kembali`);

--
-- Ketidakleluasaan untuk tabel `kembali`
--
ALTER TABLE `kembali`
  ADD CONSTRAINT `kembali_ibfk_1` FOREIGN KEY (`no_trans_pinjam`) REFERENCES `pinjam` (`no_trans_pinjam`),
  ADD CONSTRAINT `kembali_ibfk_2` FOREIGN KEY (`no_anggota`) REFERENCES `anggota` (`no_anggota`),
  ADD CONSTRAINT `kembali_ibfk_3` FOREIGN KEY (`no_buku`) REFERENCES `buku` (`no_buku`);

--
-- Ketidakleluasaan untuk tabel `pinjam`
--
ALTER TABLE `pinjam`
  ADD CONSTRAINT `pinjam_ibfk_1` FOREIGN KEY (`no_anggota`) REFERENCES `anggota` (`no_anggota`) ON DELETE CASCADE,
  ADD CONSTRAINT `pinjam_ibfk_2` FOREIGN KEY (`no_buku`) REFERENCES `buku` (`no_buku`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
