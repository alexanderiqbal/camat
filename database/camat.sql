-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Nov 2023 pada 18.04
-- Versi server: 10.4.19-MariaDB
-- Versi PHP: 8.0.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `camat`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `idberita` int(11) NOT NULL,
  `tgl` date NOT NULL,
  `judul` text NOT NULL,
  `isi` text NOT NULL,
  `foto` text NOT NULL,
  `jenis` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`idberita`, `tgl`, `judul`, `isi`, `foto`, `jenis`) VALUES
(2, '2023-05-21', 'Berita Skripsi Ica', 'Tes Skripsi Ica', 'bg_1.jpg', 'Berita'),
(3, '2023-05-21', 'TES TES TE', 'Mantan Walikota Jakarta Utara Rustam Effendi dimutasikan ke Badan Pendidikan dan Pelatihan (Diklat) DKI Jakarta. Namun hingga pagi ini Rustam masih belum terlihat di kantor barunya. \r\n\r\n\"Belum, Pak Rustam hingga hari ini belum terlihat di sini,\" kata Sekertaris Badan Diklat, Lutfi Arifin, ketika ditemui detikcom di Kantor Badan Diklat DKI, Gedung Pelayanan Teknis, Jl Abdul Muis, Jakarta Pusat, Kamis (28/4/2016). \r\n\r\nLutfi mengaku sudah mendengar kabar pemindahan Rustam Effendi ke Badan Diklat. Namun hingga pagi ini dirinya belum menerima SK-tembusan mutasi tersebut. \r\n\r\n\"Kita di Badan Diklat belum terima (SK), tapi saya sudah dengar pak Rustam dipindah ke sini. Mungkin beliau juga belum terima SK-nya, jadi belum bisa datang ke sini untuk melapor. Kan semua harus dilaporkan dulu,\" imbuh dia. \r\n\r\n\r\nRustam Effendi akan menempati posisi sebagai Staf Fungsional Umum dengan jabatan teknis ahli. \"Nanti kalau Pak Rustam datang akan kami terima sudah ada disediakan ruangannya juga, sedang kami tata. Nanti (Rustam) akan jadi staf fungsional umum,\" jelas Lutfi.\r\n\r\nKepala Badan Kepegawaian Daerah (BKD) DKI Agus Suradika menyebut Rustam efektif berkantor di Badan Diklat DKI per tanggal 27 April 2016. Agus menyebut SK Rustam sudah selesai dan siap untuk diproses.\r\n\r\n\"Per hari ini SK-nya tapi. Sesuai dengan proses nanti beliau memindahkan sidik jarinya dulu karena kan semua pakai touchscreen. Mungkin proses mulai besok lah (28/4),\" kata Agus di ruang kerjanya, Rabu (27/4).\r\n\r\nKategori\r\nNasional1\r\n', 'nature_big_5.jpg', 'Informasi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berkas`
--

CREATE TABLE `berkas` (
  `idberkas` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `tgl` date NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `file` text NOT NULL,
  `status` varchar(20) NOT NULL,
  `ket` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `berkas`
--

INSERT INTO `berkas` (`idberkas`, `iduser`, `tgl`, `jenis`, `file`, `status`, `ket`) VALUES
(1, 1, '2023-05-13', 'Tidak Mampu', 'BAB 4 Dani.pdf', 'Terverifikasi', 'Sukses'),
(2, 1, '2023-06-06', 'Rekomendasi IMB', '5224.pdf', 'Terverifikasi', 'Sukses'),
(3, 1, '2023-06-06', 'KTP Baru', 'ppidpadang_60ed4f7097bb0.pdf', 'Proses', 'Proses'),
(4, 1, '2023-06-06', 'KTP Baru', 'f878aea7eb9bcc4f39a1a4a7130d2e857e07895e41a4107e436b34d101b69866 (2).pdf', 'Proses', 'Proses'),
(5, 1, '2023-06-08', 'Nikah', 'BAB 4 Dani.pdf', 'Proses', 'Proses');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelurahan`
--

CREATE TABLE `kelurahan` (
  `idkelurahan` int(11) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `luas` varchar(30) NOT NULL,
  `daerah` text NOT NULL,
  `pria` int(11) NOT NULL,
  `wanita` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kelurahan`
--

INSERT INTO `kelurahan` (`idkelurahan`, `nama`, `luas`, `daerah`, `pria`, `wanita`) VALUES
(2, 'Balai Gadang', '106.9', 'Jl Baringin RT 01 RW 12', 7493, 8983);

-- --------------------------------------------------------

--
-- Struktur dari tabel `monografi`
--

CREATE TABLE `monografi` (
  `id_monografi` int(11) NOT NULL,
  `ket` varchar(50) NOT NULL,
  `detail` text NOT NULL,
  `jenis` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `monografi`
--

INSERT INTO `monografi` (`id_monografi`, `ket`, `detail`, `jenis`) VALUES
(2, 'Letak Kecamatan', '0-58 LS dan 100\'21\'11\" BT', 'Kecamatan'),
(3, 'Batas Utara', 'Kec. Batang Anai (Kab. Padang Pariaman)', 'Kecamatan'),
(4, 'Balai Gadang', '106.9', 'Jl. Baringin RT.01 RW.12'),
(5, 'Sawah', '1279,24', 'Lahan'),
(6, 'Air Terjun 7 Tingkat Sarasah', 'di Lori (Kel.Lubuk Minturun Sei.Lareh)', 'Wilayah'),
(7, 'Mesjid', '172', 'Ibadah'),
(8, 'PAUD', '40', 'Pendidikan'),
(9, 'Pasir Jambak', 'Kel. Pasie Nan Tigo', 'Pariwisata'),
(10, 'Rumah Sakit Siti Rahmah', 'Jln By Pass Padang', 'Kesehatan'),
(11, 'Pasar Lubuk Buaya', 'Lubuk Buaya', 'Pasar'),
(12, 'Batang Kandis', 'Padang', 'Sungai'),
(13, 'Kebun', '440,5', 'Lahan'),
(14, 'TK', '78', 'Pendidikan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `idpegawai` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `jabatan` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `pasw` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`idpegawai`, `nama`, `jabatan`, `username`, `pasw`) VALUES
(1, 'Ica', 'admin', 'admin', 'admin'),
(3, 'Alex', 'Admin', 'alex', 'alex');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(30) NOT NULL,
  `username` varchar(20) NOT NULL,
  `pasw` varchar(20) NOT NULL,
  `nowa` varchar(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `email`, `username`, `pasw`, `nowa`) VALUES
(1, 'alexander.iqbal81@gmail.com', 'alex', 'admin', '08116688097'),
(2, 'dasdsad@gmail.com', 'babal', 'babal', '08546465');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`idberita`);

--
-- Indeks untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD PRIMARY KEY (`idberkas`);

--
-- Indeks untuk tabel `kelurahan`
--
ALTER TABLE `kelurahan`
  ADD PRIMARY KEY (`idkelurahan`);

--
-- Indeks untuk tabel `monografi`
--
ALTER TABLE `monografi`
  ADD PRIMARY KEY (`id_monografi`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`idpegawai`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `idberita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `berkas`
--
ALTER TABLE `berkas`
  MODIFY `idberkas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kelurahan`
--
ALTER TABLE `kelurahan`
  MODIFY `idkelurahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `monografi`
--
ALTER TABLE `monografi`
  MODIFY `id_monografi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `idpegawai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
