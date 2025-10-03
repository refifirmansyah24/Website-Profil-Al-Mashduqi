-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2025 at 09:00 AM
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
-- Database: `db_ais`
--

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `name`, `title`, `slug`, `content`, `views`, `image`, `created_at`, `updated_at`) VALUES
(3, 'Mantap Gaes', 'sdfasdasdas', 'sdfasdasdas', 'refi firmansyah kasepp', 0, '1758869845_6f35329d6a68e50f2206.jpg', '2025-09-26', '2025-09-26'),
(4, 'Refi Firmansyah ', 'Ponpes Al Mashduqi Garut Latih Santri Murid Sampai Ke Luar Negeri', 'ponpes-al-mashduqi-garut-latih-santri-murid-sampai-ke-luar-negeri', 'Pondok Pesantren Al Mashduqi Islamic Boarding School Garut latih santrinya hingga ke luar negeri untuk disiapkan menjadi duta Islam internasional.\r\n\r\nPuluhan santrinya diterbangkan ke luar negeri dalam program South East Asian Academic Exursion di dua negara yakni Singapura dan Malaysia.\r\n\r\n\"Perjalanan mereka bukan sekedar perjalanan fisik, tapi perjalanan spiritual dan intelektua, mereka disiapkan untuk jadi duta nilai-nilai Islam,\" ujar Kepala Pengembangan Bahasa Internasional Ponpes Al Mashduqi Garut Amir Hamzah kepada Tribunjabar.id, Minggu (11/5/2025).\r\n\r\nBaca juga: Kasus Pelecehan di Ponpes Soreang Harus Diusut Tuntas, Pengawasan Pesantren Perlu Diperkuat\r\n\r\nIa menuturkan, sejumlah santrinya juga diharapkan mampu mengetahui keberadaan budaya sebagai sarana saling mengenal.\r\n\r\nMereka nantinya akan menjadi bagian dari muslim global yang terbentuk dengan rasa percaya diri hingga mengukuhkan identitas spiritual mereka di tengah arus globalisasi. \r\n\r\n\"Beberapa waktu yang lalu kami telah berangkatkan mereka, mereka mengikuti pembelajaran bersama pelajar internasional,\" ungkapnya.\r\n\r\nAnggota Komisi V DPRD Jawa Barat H Aten Munajat mengapresiasi program tersebut, ia menyebut bahwa inisiatif seperti South East Asian Academic Excursion sangat relevan dengan kebutuhan zaman.\r\n\r\nMenurutnya, program ini bukan hanya mencerminkan kemajuan sistem pendidikan pesantren, tetapi juga menunjukkan bahwa santri mampu bersaing dan berkontribusi di level internasional.\r\n\r\n\"Saya sangat mengapresiasi langkah visioner Ponpes Al Mashduqi Garut. Ini bukti nyata bahwa pesantren tidak hanya fokus pada aspek keagamaan semata, tapi juga menyiapkan generasi muda yang siap menjadi pemimpin global yang tetap berpegang pada nilai-nilai Islam,\" ujarnya.\r\n\r\n', 1, '1758857940_07b4aa7f88249f46f451.jpg', '2025-09-26', '2025-10-01'),
(5, 'Tauhidasd', 'asdasdasda', 'asdasdasda', 'asdasdasdasdasdaasdadsaasd', 0, '1758858718_75cb90926e8b69405875.jpg', '2025-09-26', '2025-09-26'),
(6, 'ujang maman ', 'udin ganteng ', 'udin-ganteng', 'sipedan keun pokin ama h aman nyaman jnasdjandsadjsnsadasdadsasd', 0, '1758858762_20d080c65eca5f41b358.png', '2025-09-26', '2025-09-26'),
(7, 'asdasdasd', 'asdasdasdasd', 'asdasdasdasd', 'asdasdadsrg thjyhjghjghjghjghjghj', 0, '1758858851_12ca5ffbc58ef0cc7308.webp', '2025-09-26', '2025-09-26'),
(8, 'dfgdgdfgdgf', 'gfdgdgfdgfdgf', 'gfdgdgfdgfdgf', 'dfgdfgdfgdfgdfgdfg', 0, '1758858880_eab6c2968f6ceea0fb7e.jpg', '2025-09-26', '2025-09-26'),
(9, 'sdfsdfsdf', 'sdfsdfsdf', 'sdfsdfsdf', 'sdfsdfsdfsdfsdf', 1, '1758858900_930d70c13052bd228a06.jpeg', '2025-09-26', '2025-09-27'),
(10, 'dsgsdgsdgsd', 'gsdgsdgsdgsdg', 'gsdgsdgsdgsdg', 'dsgsdgsdgsdgsdgsdg', 0, '1758858924_c4e6a4ef126ad90d1bb3.png', '2025-09-26', '2025-09-26'),
(11, 'Refi Firmansyah', 'Mantap Gaes ', 'mantap-gaes', 'Edankeun pokonamah wellll', 0, '1758940814_d214f8b6f137e89c1b39.jpg', '2025-09-27', '2025-09-27'),
(12, 'Siti Sunduz. S.Pd', 'Polres Garut Ajak Siswa SMA Al Mashduqi Bijak Bermedia Sosial', 'polres-garut-ajak-siswa-sma-al-mashduqi-bijak-bermedia-sosial', 'Polres Garut, melaksanakan kegiatan pembinaan dan penyuluhan di SMA Boarding School Al Mashduqi, Selasa (11/02/2025).\r\n\r\nKegiatan ini berfokus pada penggunaan media sosial yang cerdas dan sehat,  mengingat dampak signifikan media sosial bagi generasi muda di era digital.\r\n\r\nKasi Humas Polres Garut, IPDA Susilo Adhi, S.H., dan Kanit Bintibmas Dhaikamtibmas, Aiptu Umar Taufik, hadir langsung memberikan materi.\r\n\r\nDalam kesempatan tersebut, Kasi Humas Polres Garut menekankan pentingnya berhati-hati terhadap informasi hoaks dan ujaran kebencian yang sering beredar di media sosial. Ia mengajak para siswa untuk berpikir kritis sebelum mempercayai dan menyebarkan informasi yang belum tentu kebenarannya.\r\n\r\nSementara itu, Aiptu Umar Taufik, S.Sos.I, yang juga Da’i Kamtibmas Polri,  memberikan arahan yang lebih luas terkait Kamtibmas.', 1, '1758941017_b21125847b53270f9a81.jpeg', '2025-09-27', '2025-09-27'),
(13, 'asdas', 'dasdasd', 'dasdasd', 'adasdasdasd', 0, '1758941776_a48f1799aa046cedb54e.png', '2025-09-27', '2025-09-27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','editor') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$jsdAzA9XaNvmU6Mk2w7Igu/9Wanm6q6ygqRfJ38RBn0IsdtTNR6wG', 'admin', '2025-09-26 07:30:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `news`
--
ALTER TABLE `news`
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
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
