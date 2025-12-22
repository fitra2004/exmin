-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Des 2025 pada 03.30
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `exmin`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `destinasi`
--

CREATE TABLE `destinasi` (
  `id_destinasi` int(11) NOT NULL,
  `nama_destinasi` varchar(150) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi_singkat` text DEFAULT NULL,
  `deskripsi_lengkap` text DEFAULT NULL,
  `gambar_utama` varchar(255) DEFAULT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `destinasi`
--

INSERT INTO `destinasi` (`id_destinasi`, `nama_destinasi`, `harga`, `deskripsi_singkat`, `deskripsi_lengkap`, `gambar_utama`, `status_aktif`, `created_at`) VALUES
(1, 'Pantai Padang', 150000, 'Wisata pantai populer di Kota Padang.', 'Pantai Padang menawarkan pemandangan sunset terbaik dengan garis pantai yang luas, cocok untuk jalan sore, kuliner, dan bersantai.', 'https://dispar.sumbarprov.go.id/album/2022/01/wisata_rancak/21__Pantai_Padang.JPG', 1, '2025-11-24 09:32:57'),
(2, 'Lembah Harau', 250000, 'Lembah tebing indah di Payakumbuh.', 'Lembah Harau memiliki tebing granit tinggi, air terjun, dan suasana alam yang sejuk. Cocok untuk wisata keluarga dan pecinta alam.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSECjB9RL4HD0Vs8zaxQBPPigd5kWv81H8QPg&s', 1, '2025-11-24 09:32:57'),
(3, 'Jam Gadang Bukittinggi', 200000, 'Ikon wisata Sumatera Barat.', 'Jam Gadang merupakan bangunan bersejarah yang menjadi ikon Kota Bukittinggi. Dikelilingi oleh taman kota dan spot foto menarik.', 'https://images.genpi.co/resize/1280x860-100/uploads/news/2018/03/27/87c93a8f4037427e65a7ba56bef25086.webp', 1, '2025-11-24 09:32:57'),
(4, 'Danau Maninjau', 300000, 'Danau vulkanik yang sangat indah.', 'Danau Maninjau menawarkan panorama danau yang menakjubkan, udara sejuk, serta cocok sebagai tempat healing dan fotografi.', 'https://assets.pikiran-rakyat.com/crop/0x0:4096x1547/1200x675/photo/2024/06/11/1982226681.jpg', 1, '2025-11-24 09:32:57'),
(5, 'Puncak Mandeh', 350000, 'Raja Ampat-nya Sumatera Barat.', 'Puncak Mandeh terkenal dengan panorama laut biru, bukit hijau, dan spot foto yang luar biasa indah. Cocok untuk wisata adventure.', 'https://visitbeautifulwestsumatra.id/wp-content/uploads/2022/11/mandeh.jpg', 1, '2025-11-24 09:32:57'),
(8, 'danau', 312313, 'dfgdg', 'sfgddfg', 'https://regalsprings.co.id/wp-content/uploads/2023/05/Danau-Toba.png', 0, '2025-11-30 10:38:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id_kontak` int(11) NOT NULL,
  `jenis_kontak` enum('instagram','email','whatsapp','lokasi') NOT NULL,
  `nilai` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`id_kontak`, `jenis_kontak`, `nilai`, `icon`, `status_aktif`, `created_at`) VALUES
(1, 'instagram', 'exmin_tour', 'fab fa-instagram text-danger', 1, '2025-11-30 14:12:29'),
(2, 'email', 'exploreminang@gmail.com', 'fas fa-envelope text-primary', 1, '2025-11-30 14:12:29'),
(3, 'whatsapp', '6281234567890', 'fab fa-whatsapp text-success', 1, '2025-11-30 14:12:29'),
(4, 'lokasi', 'https://maps.google.com/?q=Padang+Sumatera+Barat', 'fas fa-map-marker-alt text-danger', 1, '2025-11-30 14:12:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `icon`, `deskripsi`, `status_aktif`, `created_at`) VALUES
(1, 'Include Lunch & Dinner', 'fa-utensils', 'Makan siang dan makan malam sudah termasuk sesuai itinerary paket.', 1, '2025-11-30 13:14:03'),
(2, 'Tour Guide Profesional', 'fa-user-friends', 'Guide berpengalaman yang menguasai rute dan budaya lokal.', 1, '2025-11-30 13:14:03'),
(3, 'Harga Termurah', 'fa-tags', 'Paket harga kompetitif tanpa mengurangi kualitas layanan.', 1, '2025-11-30 13:14:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id_pemesanan` int(11) NOT NULL,
  `id_destinasi` int(11) NOT NULL,
  `nama_pemesan` varchar(150) NOT NULL,
  `nomor_wa` varchar(30) NOT NULL,
  `jumlah_orang` int(11) NOT NULL,
  `tanggal_berangkat` date NOT NULL,
  `catatan` text DEFAULT NULL,
  `status_pemesanan` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `tanggal_pesan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemesanan`
--

INSERT INTO `pemesanan` (`id_pemesanan`, `id_destinasi`, `nama_pemesan`, `nomor_wa`, `jumlah_orang`, `tanggal_berangkat`, `catatan`, `status_pemesanan`, `tanggal_pesan`) VALUES
(1, 4, 'daffiq', '0822', 5, '2025-11-28', 'ubah gaya stek da', 'pending', '2025-11-26 02:44:07'),
(3, 4, 'adilah', '082256548789', 2, '2025-12-28', 'perbanyak tawakal', 'confirmed', '2025-11-30 13:15:14'),
(4, 1, 'alvin', '085381664788', 1, '2025-12-16', 'jo oto dih', 'confirmed', '2025-12-15 01:53:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `dibuat_pada`) VALUES
(4, 'Nofri Aidil Fitra', 'admin', '$2y$10$6dAjwfbWaB2SdAJWxe8ZOOQl4Bm9ZzQYPIHg4ylLILdNoL.PuDIWG', 'admin', '2025-11-29 14:15:18');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `destinasi`
--
ALTER TABLE `destinasi`
  ADD PRIMARY KEY (`id_destinasi`);

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id_kontak`);

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indeks untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD KEY `id_destinasi` (`id_destinasi`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `destinasi`
--
ALTER TABLE `destinasi`
  MODIFY `id_destinasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id_kontak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`id_destinasi`) REFERENCES `destinasi` (`id_destinasi`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
