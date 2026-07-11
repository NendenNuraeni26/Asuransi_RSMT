-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 03 Okt 2025 pada 07.48
-- Versi server: 10.9.2-MariaDB-log
-- Versi PHP: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `asuransirs`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `asuransi_nonbpjs`
--

CREATE TABLE `asuransi_nonbpjs` (
  `id_asuransi` int(11) NOT NULL,
  `nama_asuransi` varchar(100) COLLATE utf8mb4_croatian_ci NOT NULL,
  `syarat` text COLLATE utf8mb4_croatian_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Dumping data untuk tabel `asuransi_nonbpjs`
--

INSERT INTO `asuransi_nonbpjs` (`id_asuransi`, `nama_asuransi`, `syarat`) VALUES
(1, 'AddMedika', 'Fotokopi KTP, Kartu Asuransi, Surat Rujukan dari RSsss'),
(2, 'Allianz', 'Kartu Asuransi, Fotokopi KK, Rekam Medis Lengkap'),
(3, 'Prudential', 'Kartu Asuransi, Surat Keterangan Dokter, Bukti Pembayaran Premi Terakhir'),
(4, 'AXA Mandiri', 'Fotokopi KTP, Kartu Asuransi, Surat Pengantar Dokter'),
(5, 'Manulife', 'Kartu Asuransi, Fotokopi KK, Rekam Medis Rumah Sakit'),
(6, 'Cigna', 'Fotokopi KTP, Kartu Asuransi, Surat Rujukan Dokter'),
(7, 'Lippo Insurance', 'Kartu Asuransi, Fotokopi KK, Surat Keterangan Perawatan'),
(8, 'Sinarmas MSIG', 'Fotokopi KTP, Kartu Asuransi, Hasil Pemeriksaan Dokter'),
(9, 'Avrist', 'Kartu Asuransi, Fotokopi KK, Bukti Pembayaran Premi'),
(10, 'BNI Lifee', 'Fotokopi KTP, Kartu Asuransi, Surat Pengantar dari RS'),
(11, 'BRI Life', 'Kartu Asuransi, Fotokopi KK, Surat Rujukan Dokter'),
(12, 'Jasa Raharja Putera', 'Fotokopi KTP, Kartu Asuransi, Surat Keterangan Kecelakaan'),
(13, 'Tokio Marine Life', 'Kartu Asuransi, Fotokopi KK, Rekam Medis Terbaru'),
(14, 'Panin Dai-ichi Life', 'Fotokopi KTP, Kartu Asuransi, Surat Rujukan dari RS'),
(15, 'Sequis Life', 'Kartu Asuransi, Fotokopi KK, Surat Keterangan Dokter'),
(16, 'Hanwha Life', 'Fotokopi KTP, Kartu Asuransi, Rekam Medis Pasien'),
(17, 'Commonwealth Life', 'Kartu Asuransi, Fotokopi KK, Bukti Premi Terakhir'),
(18, 'Mega Life', 'Fotokopi KTP, Kartu Asuransi, Surat Rujukan RS'),
(19, 'Zurich Topas Life', 'Kartu Asuransi, Fotokopi KK, Hasil Pemeriksaan Dokter'),
(20, 'Generali Indonesia', 'Fotokopi KTP, Kartu Asuransi, Surat Keterangan Rawat Inap');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bpjs_asuransi`
--

CREATE TABLE `bpjs_asuransi` (
  `id_bpjs` int(11) NOT NULL,
  `diagnosis` varchar(100) COLLATE utf8mb4_croatian_ci NOT NULL,
  `tarif_k1` decimal(15,2) NOT NULL,
  `tarif_k2` decimal(15,2) NOT NULL,
  `tarif_k3` decimal(15,2) NOT NULL,
  `keterangan` text COLLATE utf8mb4_croatian_ci DEFAULT NULL,
  `detail_diagnosis` text COLLATE utf8mb4_croatian_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Dumping data untuk tabel `bpjs_asuransi`
--

INSERT INTO `bpjs_asuransi` (`id_bpjs`, `diagnosis`, `tarif_k1`, `tarif_k2`, `tarif_k3`, `keterangan`, `detail_diagnosis`) VALUES
(1, 'Tipes', '3000000.00', '2000000.00', '1000000.00', 'Penyakit menularrr', 'Demam yang tidak kunjung turun, kelelahan, sakit kepala, nyeri otot, mual, muntah, sakit perut aja'),
(2, 'Demam Berdarah', '4000000.00', '2500000.00', '1500000.00', 'Penyakit menular', 'Demam tinggi mendadak, pendarahan, nyeri otot dan sendi, sakit kepala parah, mual, muntah'),
(3, 'Influenza', '1500000.00', '1000000.00', '700000.00', 'Infeksi saluran pernapasan', 'Pilek, hidung tersumbat, sakit tenggorokan, batuk, demam ringan, sakit kepala'),
(4, 'Pneumonia', '5000000.00', '3500000.00', '2000000.00', 'Infeksi paru-paru', 'Demam tinggi, batuk berdahak, nyeri dada, sesak napas, kelelahan'),
(5, 'Tuberkulosis', '6000000.00', '4000000.00', '2500000.00', 'Penyakit paru menular', 'Batuk lebih dari 2 minggu, dahak bercampur darah, keringat malam, penurunan berat badan'),
(6, 'Malaria', '4500000.00', '3000000.00', '1800000.00', 'Penyakit menular melalui nyamuk', 'Demam berkala, menggigil, keringat dingin, sakit kepala, mual, muntah'),
(7, 'Asma', '3500000.00', '2500000.00', '1500000.00', 'Gangguan pernapasan', 'Sesak napas, batuk kering, dada terasa berat, sulit bernapas malam hari'),
(8, 'Hipertensi', '2000000.00', '1500000.00', '1000000.00', 'Tekanan darah tinggi', 'Sakit kepala, pusing, mual, mudah lelah, pandangan kabur'),
(9, 'Diabetes Mellitus', '4000000.00', '3000000.00', '2000000.00', 'Gangguan metabolisme', 'Sering buang air kecil, haus berlebihan, berat badan turun, luka sulit sembuh'),
(10, 'Gastritis', '2500000.00', '1800000.00', '1200000.00', 'Peradangan lambung', 'Nyeri ulu hati, mual, muntah, perut kembung, kehilangan nafsu makan'),
(11, 'Hepatitis A', '5500000.00', '3800000.00', '2500000.00', 'Infeksi hati', 'Mual, muntah, sakit perut, mata kuning, kulit kuning, kelelahan'),
(12, 'Hepatitis B', '6500000.00', '4500000.00', '3000000.00', 'Infeksi hati menular', 'Demam, mual, muntah, urine gelap, mata kuning, nyeri sendi'),
(13, 'Hepatitis C', '7000000.00', '5000000.00', '3200000.00', 'Infeksi hati kronis', 'Mual, kelelahan, sakit perut, pembengkakan perut, gangguan hati kronis'),
(14, 'Gagal Ginjal', '8000000.00', '6000000.00', '4000000.00', 'Gangguan ginjal kronis', 'Pembengkakan kaki, kelelahan, urine berkurang, sesak napas, mual, muntah'),
(15, 'Batu Ginjal', '5500000.00', '4000000.00', '2500000.00', 'Gangguan saluran kemih', 'Nyeri punggung bawah, nyeri perut, urine berdarah, mual, muntah'),
(16, 'Stroke Iskemik', '10000000.00', '7500000.00', '5000000.00', 'Gangguan saraf', 'Kelumpuhan sebelah tubuh, bicara pelo, pusing mendadak, kehilangan keseimbangan'),
(17, 'Stroke Hemoragik', '12000000.00', '9000000.00', '6000000.00', 'Gangguan saraf', 'Sakit kepala parah, mual, muntah, kehilangan kesadaran, kejang'),
(18, 'Jantung Koroner', '15000000.00', '11000000.00', '8000000.00', 'Gangguan jantung', 'Nyeri dada kiri, sesak napas, keringat dingin, kelelahan, pusing');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_username` varchar(50) COLLATE utf8mb4_croatian_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_croatian_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_croatian_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_croatian_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_username`, `nama`, `password`) VALUES
('00338', 'nenden', '2002');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `asuransi_nonbpjs`
--
ALTER TABLE `asuransi_nonbpjs`
  ADD PRIMARY KEY (`id_asuransi`);

--
-- Indeks untuk tabel `bpjs_asuransi`
--
ALTER TABLE `bpjs_asuransi`
  ADD PRIMARY KEY (`id_bpjs`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `asuransi_nonbpjs`
--
ALTER TABLE `asuransi_nonbpjs`
  MODIFY `id_asuransi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `bpjs_asuransi`
--
ALTER TABLE `bpjs_asuransi`
  MODIFY `id_bpjs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
