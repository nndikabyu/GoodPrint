-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Jun 2023 pada 21.08
-- Versi server: 10.4.18-MariaDB
-- Versi PHP: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_goodprint`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama_admin` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_admin`) VALUES
(2, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Akmal Annafis');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `email_pelanggan` varchar(100) NOT NULL,
  `password_pelanggan` varchar(50) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `telp_pelanggan` varchar(30) NOT NULL,
  `alamat_pelanggan` varchar(500) NOT NULL,
  `kode_pos` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `email_pelanggan`, `password_pelanggan`, `nama_pelanggan`, `telp_pelanggan`, `alamat_pelanggan`, `kode_pos`) VALUES
(1, 'wahyu@gmail.com', 'wahyu', 'wahyu', '09888876', 'Bandung kota jl h nawi', '5466690'),
(2, 'annafisakmal@gmail.com', 'akmal', 'Akmal Annafis ', '08998655412', 'JL.H.Mawi NO.27 RT.13/RW.04 Kel.Bojong Indah Kec.Parung', '16330');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `bank` varchar(100) NOT NULL,
  `jumlah` varchar(100) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `bukti` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pembelian`, `nama`, `bank`, `jumlah`, `tanggal`, `bukti`) VALUES
(9, 23, 'Akmal Annafis ', 'Mandiri', '140000', '2023-06-12 22:41:53', '20230613004153Undangan.jpg'),
(10, 33, 'Akmal Annafis ', 'Mandiri', '40000', '2023-06-13 07:24:34', '20230613092434Tiket.jpg'),
(11, 34, 'Akmal Annafis ', 'Dana', '50000', '2023-06-14 18:52:18', '20230614205145');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal_pembelian` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `total_pembelian` int(11) NOT NULL,
  `status_pembelian` varchar(100) NOT NULL DEFAULT 'Menunggu pembayaran',
  `resi_pengiriman` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `id_pelanggan`, `tanggal_pembelian`, `total_pembelian`, `status_pembelian`, `resi_pengiriman`) VALUES
(22, 1, '2023-06-12 22:33:20', 50000, 'Menunggu pembayaran', ''),
(23, 2, '2023-06-14 15:54:33', 140000, 'Dalam pengiriman', ''),
(24, 1, '2023-06-12 14:58:13', 45000, 'Menunggu pembayaran', ''),
(25, 1, '2023-06-12 15:01:20', 60000, 'Menunggu pembayaran', ''),
(26, 1, '2023-06-12 15:04:03', 30000, 'Menunggu pembayaran', ''),
(27, 1, '2023-06-12 16:58:23', 60000, 'Menunggu pembayaran', ''),
(28, 2, '2023-06-13 01:49:50', 40000, 'Menunggu pembayaran', ''),
(29, 2, '2023-06-13 01:57:16', 105000, 'Menunggu pembayaran', ''),
(30, 2, '2023-06-13 02:07:17', 80000, 'Menunggu pembayaran', ''),
(31, 2, '2023-06-13 04:17:51', 60000, 'Menunggu pembayaran', ''),
(32, 2, '2023-06-13 04:51:39', 70000, 'Menunggu pembayaran', ''),
(33, 2, '2023-06-14 03:07:07', 40000, 'Selesai', 'ABC123456'),
(34, 2, '2023-06-14 18:51:45', 50000, 'Pembayaran selesai', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_produk`
--

CREATE TABLE `pembelian_produk` (
  `id_pembelian_produk` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `desain_pembelian` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `subharga` int(11) NOT NULL,
  `tanggal_pembelian` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pembelian_produk`
--

INSERT INTO `pembelian_produk` (`id_pembelian_produk`, `id_pembelian`, `id_produk`, `desain_pembelian`, `jumlah`, `nama`, `harga`, `subharga`, `tanggal_pembelian`) VALUES
(13, 22, 6, '', 5, 'Notebook', 10000, 50000, '2023-06-12 14:43:44'),
(14, 26, 5, 'Lanyard.jpg', 2, 'Kalender', 15000, 30000, '2023-06-12 15:04:03'),
(15, 27, 5, '', 4, 'Kalender', 15000, 60000, '2023-06-12 16:58:23'),
(16, 29, 7, 'Kartu Nama.jpg', 3, 'Kartu Nama', 35000, 105000, '2023-06-13 01:57:16'),
(17, 30, 8, 'Lanyard.jpg', 4, 'Lanyard', 20000, 80000, '2023-06-13 02:07:17'),
(18, 31, 5, 'Kalender.jpg', 4, 'Kalender', 15000, 60000, '2023-06-13 04:17:51'),
(19, 32, 7, 'Kartu Nama.jpg', 2, 'Kartu Nama', 35000, 70000, '2023-06-13 04:51:39'),
(20, 33, 6, 'Notebook.jpg', 4, 'Notebook', 10000, 40000, '2023-06-13 07:21:57'),
(21, 34, 6, 'Notebook.jpg', 5, 'Notebook', 10000, 50000, '2023-06-14 18:49:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga_produk` int(11) NOT NULL,
  `foto_produk` varchar(100) NOT NULL,
  `deskripsi_produk` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga_produk`, `foto_produk`, `deskripsi_produk`) VALUES
(4, 'ID CARD', 35000, 'Id Card.jpg', 'Layar\r\n\r\nIPS LCD 6.5 inci\r\n\r\nChipset\r\n\r\nUnisoc 9863\r\n\r\nRAM\r\n\r\n4 GB\r\n\r\nMemori Internal\r\n\r\n64 GB\r\n\r\nKamera\r\n\r\n8 MP (wide)\r\n\r\nBaterai\r\n\r\nLi-Po 5000 mAh\r\n\r\nHarga Saat Rilis\r\n\r\nRp 1.599.000                                  '),
(5, 'Kalender', 15000, 'Kalender.jpg', 'Kalender Meja yang wajib ada di atas meja kerja, selain itu kalender juga bisa di buat custom dengan design dan photo yang kita inginkan ataupun untuk promosi perusahaan.\r\nUkuran : A6 (10.5 x 15 cm)\r\nPosisi : Potrait\r\nDudukan : Duplex 400gr'),
(6, 'Notebook', 10000, 'Notebook.jpg', 'Notebook merupakan'),
(7, 'Kartu Nama', 35000, 'Kartu Nama.jpg', 'Kartu nama bagus'),
(8, 'Lanyard', 20000, 'Lanyard.jpg', 'Lanyard bagus'),
(9, 'Poster', 3500, 'Poster.jpg', 'Poster kece'),
(10, 'Tiket', 2500, 'Tiket.jpg', 'Tiket mantap'),
(11, 'Totebag', 30000, 'Totebag.jpg', 'Totebag bagus'),
(12, 'Undangan', 7500, 'Undangan.jpg', 'Undangan mantul'),
(13, 'Brosur', 500, 'Brosur.jpg', 'Brosur ajib'),
(14, 'Packaging Box', 2500, 'Packaging Box.jpg', 'Packaging Box keren');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indeks untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD PRIMARY KEY (`id_pembelian_produk`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  MODIFY `id_pembelian_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
