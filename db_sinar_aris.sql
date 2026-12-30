-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Des 2026 pada 05.15
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_sinar_aris`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Admin Utama', 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelompok_arisan`
--

CREATE TABLE `kelompok_arisan` (
  `id_kelompok` int(11) NOT NULL,
  `nama_kelompok` varchar(100) NOT NULL,
  `nominal_iuran` int(11) NOT NULL,
  `periode` enum('Mingguan','Bulanan') DEFAULT 'Bulanan'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peserta_arisan`
--

CREATE TABLE `peserta_arisan` (
  `id_peserta` int(11) NOT NULL,
  `kode_anggota` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `nama_kelompok` varchar(100) NOT NULL,
  `nominal_setoran` int(11) NOT NULL,
  `status_bayar` enum('Lunas','Belum Bayar') DEFAULT 'Belum Bayar',
  `status_menang` enum('Sudah Dapat','Belum Dapat') DEFAULT 'Belum Dapat',
  `tanggal_daftar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `peserta_arisan`
--

INSERT INTO `peserta_arisan` (`id_peserta`, `kode_anggota`, `nama_lengkap`, `no_hp`, `nama_kelompok`, `nominal_setoran`, `status_bayar`, `status_menang`, `tanggal_daftar`) VALUES
(1, 'ARS-001', 'Putra Magistra', '082252830915', 'UMKM Pasar Pagi', 500000, 'Lunas', 'Sudah Dapat', '2026-12-01'),
(2, 'ARS-002', 'Chairul Ardhi', '082198765432', 'UMKM Pasar Pagi', 250000, 'Lunas', 'Belum Dapat', '2026-12-05'),
(3, 'ARS-003', 'Abdul Zaki', '085215764837', 'Kuliner Lhokseumawe', 500000, 'Belum Bayar', 'Belum Dapat', '2026-12-10'),
(4, 'ARS-004', 'Muhammad Kusay', '082234567890', 'Kuliner Lhokseumawe', 100000, 'Lunas', 'Belum Dapat', '2026-12-30'),
(5, 'ARS-005', 'Muyasir', '085215768475', 'Kuliner', 500000, 'Belum Bayar', 'Sudah Dapat', '2026-12-30'),
(6, 'ARS-006', 'Ahmad Bunayya', '082234567438', 'Kuliner', 250000, 'Belum Bayar', 'Belum Dapat', '2026-12-30'),
(7, 'ARS-007', 'Muhammad Fauzi', '085215764854', 'Kuliner Lhokseumawe', 100000, 'Belum Bayar', 'Belum Dapat', '2026-12-30'),
(8, 'ARS-008', 'Muhammad Danil', '085215766543', 'UMKM Pasar Pagi', 250000, 'Belum Bayar', 'Sudah Dapat', '2026-12-30'),
(9, 'ARS-009', 'Ariful Mahyar', '082252867385', 'Kuliner', 500000, 'Lunas', 'Belum Dapat', '2026-12-30'),
(10, 'ARS-010', 'Baihaqi', '082252898473', 'Kuliner Lhokseumawe', 100000, 'Lunas', 'Sudah Dapat', '2026-12-30');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `kelompok_arisan`
--
ALTER TABLE `kelompok_arisan`
  ADD PRIMARY KEY (`id_kelompok`);

--
-- Indeks untuk tabel `peserta_arisan`
--
ALTER TABLE `peserta_arisan`
  ADD PRIMARY KEY (`id_peserta`),
  ADD UNIQUE KEY `kode_anggota` (`kode_anggota`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kelompok_arisan`
--
ALTER TABLE `kelompok_arisan`
  MODIFY `id_kelompok` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `peserta_arisan`
--
ALTER TABLE `peserta_arisan`
  MODIFY `id_peserta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
