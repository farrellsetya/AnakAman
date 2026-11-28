-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Nov 2026 pada 16.37
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `anakanaman_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_penilaian`
--

CREATE TABLE `hasil_penilaian` (
  `id_hasil` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal_penilaian` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_skor` int(11) NOT NULL DEFAULT 0,
  `kategori_hasil` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `item_checklist`
--

CREATE TABLE `item_checklist` (
  `id_item` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_item` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jawaban_kuis`
--

CREATE TABLE `jawaban_kuis` (
  `id_jawaban` int(11) NOT NULL,
  `id_riwayat` int(11) NOT NULL,
  `id_soal` int(11) NOT NULL,
  `jawaban_pengguna` enum('A','B','C','D') NOT NULL,
  `benar` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jawaban_penilaian`
--

CREATE TABLE `jawaban_penilaian` (
  `id_jawaban` int(11) NOT NULL,
  `id_hasil` int(11) NOT NULL,
  `id_soal` int(11) NOT NULL,
  `jawaban_pengguna` enum('A','B','C','D') NOT NULL,
  `skor_diperoleh` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_checklist`
--

CREATE TABLE `kategori_checklist` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_checklist`
--

INSERT INTO `kategori_checklist` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Keamanan Perangkat', 'Pemeriksaan keamanan perangkat digital anak'),
(2, 'Privasi dan Konten', 'Pemeriksaan privasi dan keamanan konten digital'),
(3, 'Pendampingan Orang Tua', 'Pemeriksaan pendampingan penggunaan teknologi oleh orang tua');

-- --------------------------------------------------------

--
-- Struktur dari tabel `materi`
--

CREATE TABLE `materi` (
  `id_materi` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `isi_materi` longtext DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `progres_checklist`
--

CREATE TABLE `progres_checklist` (
  `id_progres` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_item` int(11) NOT NULL,
  `status` tinyint(1) DEFAULT 0,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `progres_materi`
--

CREATE TABLE `progres_materi` (
  `id_progres` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_materi` int(11) NOT NULL,
  `status` enum('belum','selesai') DEFAULT 'belum',
  `tanggal_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_kuis`
--

CREATE TABLE `riwayat_kuis` (
  `id_riwayat` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal_kuis` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_soal` int(11) NOT NULL DEFAULT 0,
  `skor` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal_kuis`
--

CREATE TABLE `soal_kuis` (
  `id_soal` int(11) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_a` text NOT NULL,
  `pilihan_b` text NOT NULL,
  `pilihan_c` text NOT NULL,
  `pilihan_d` text NOT NULL,
  `jawaban_benar` enum('A','B','C','D') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal_penilaian`
--

CREATE TABLE `soal_penilaian` (
  `id_soal` int(11) NOT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_a` text NOT NULL,
  `pilihan_b` text NOT NULL,
  `pilihan_c` text NOT NULL,
  `pilihan_d` text NOT NULL,
  `skor_a` int(11) NOT NULL DEFAULT 0,
  `skor_b` int(11) NOT NULL DEFAULT 0,
  `skor_c` int(11) NOT NULL DEFAULT 0,
  `skor_d` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `hasil_penilaian`
--
ALTER TABLE `hasil_penilaian`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `item_checklist`
--
ALTER TABLE `item_checklist`
  ADD PRIMARY KEY (`id_item`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `jawaban_kuis`
--
ALTER TABLE `jawaban_kuis`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD UNIQUE KEY `unique_jawaban_kuis` (`id_riwayat`,`id_soal`),
  ADD KEY `id_soal` (`id_soal`);

--
-- Indeks untuk tabel `jawaban_penilaian`
--
ALTER TABLE `jawaban_penilaian`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD UNIQUE KEY `unique_jawaban_penilaian` (`id_hasil`,`id_soal`),
  ADD KEY `id_soal` (`id_soal`);

--
-- Indeks untuk tabel `kategori_checklist`
--
ALTER TABLE `kategori_checklist`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id_materi`);

--
-- Indeks untuk tabel `progres_checklist`
--
ALTER TABLE `progres_checklist`
  ADD PRIMARY KEY (`id_progres`),
  ADD UNIQUE KEY `unique_progres_checklist` (`id_user`,`id_item`),
  ADD KEY `id_item` (`id_item`);

--
-- Indeks untuk tabel `progres_materi`
--
ALTER TABLE `progres_materi`
  ADD PRIMARY KEY (`id_progres`),
  ADD UNIQUE KEY `unique_progres_materi` (`id_user`,`id_materi`),
  ADD KEY `id_materi` (`id_materi`);

--
-- Indeks untuk tabel `riwayat_kuis`
--
ALTER TABLE `riwayat_kuis`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `soal_kuis`
--
ALTER TABLE `soal_kuis`
  ADD PRIMARY KEY (`id_soal`);

--
-- Indeks untuk tabel `soal_penilaian`
--
ALTER TABLE `soal_penilaian`
  ADD PRIMARY KEY (`id_soal`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `hasil_penilaian`
--
ALTER TABLE `hasil_penilaian`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `item_checklist`
--
ALTER TABLE `item_checklist`
  MODIFY `id_item` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jawaban_kuis`
--
ALTER TABLE `jawaban_kuis`
  MODIFY `id_jawaban` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jawaban_penilaian`
--
ALTER TABLE `jawaban_penilaian`
  MODIFY `id_jawaban` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_checklist`
--
ALTER TABLE `kategori_checklist`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `progres_checklist`
--
ALTER TABLE `progres_checklist`
  MODIFY `id_progres` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `progres_materi`
--
ALTER TABLE `progres_materi`
  MODIFY `id_progres` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `riwayat_kuis`
--
ALTER TABLE `riwayat_kuis`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `soal_kuis`
--
ALTER TABLE `soal_kuis`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `soal_penilaian`
--
ALTER TABLE `soal_penilaian`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `hasil_penilaian`
--
ALTER TABLE `hasil_penilaian`
  ADD CONSTRAINT `hasil_penilaian_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `item_checklist`
--
ALTER TABLE `item_checklist`
  ADD CONSTRAINT `item_checklist_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_checklist` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jawaban_kuis`
--
ALTER TABLE `jawaban_kuis`
  ADD CONSTRAINT `jawaban_kuis_ibfk_1` FOREIGN KEY (`id_riwayat`) REFERENCES `riwayat_kuis` (`id_riwayat`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jawaban_kuis_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal_kuis` (`id_soal`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jawaban_penilaian`
--
ALTER TABLE `jawaban_penilaian`
  ADD CONSTRAINT `jawaban_penilaian_ibfk_1` FOREIGN KEY (`id_hasil`) REFERENCES `hasil_penilaian` (`id_hasil`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jawaban_penilaian_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal_penilaian` (`id_soal`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `progres_checklist`
--
ALTER TABLE `progres_checklist`
  ADD CONSTRAINT `progres_checklist_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `progres_checklist_ibfk_2` FOREIGN KEY (`id_item`) REFERENCES `item_checklist` (`id_item`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `progres_materi`
--
ALTER TABLE `progres_materi`
  ADD CONSTRAINT `progres_materi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `progres_materi_ibfk_2` FOREIGN KEY (`id_materi`) REFERENCES `materi` (`id_materi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayat_kuis`
--
ALTER TABLE `riwayat_kuis`
  ADD CONSTRAINT `riwayat_kuis_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
