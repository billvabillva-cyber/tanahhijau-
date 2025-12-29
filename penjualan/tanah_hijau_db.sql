-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2025 at 05:30 AM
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
-- Database: `tanah_hijau_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` enum('buku','pakaian') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `whatsapp_link` varchar(255) DEFAULT NULL,
  `shopee_link` varchar(255) DEFAULT NULL,
  `is_recommended` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `description`, `image`, `whatsapp_link`, `shopee_link`, `is_recommended`, `created_at`) VALUES
(1, 'Buku Tanaman Organik', 'buku', 85000.00, 'Buku panduan lengkap menanam tanaman organik untuk pemula.', 'buku1.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/buku-tanaman-organik', 1, '2025-12-20 11:41:09'),
(3, 'Panduan Berkebun Modern', 'buku', 95000.00, 'Teknik berkebun modern untuk hasil maksimal.', '1766237871_Screenshot 2025-10-24 074629.png', 'https://wa.me/6289676060466', 'https://shopee.co.id/panduan-berkebun-modern', 1, '2025-12-20 11:41:09'),
(4, 'Kemeja Linen Organik', 'pakaian', 185000.00, 'Kemeja pria dari linen organik, cocok untuk kegiatan outdoor.', 'kemeja1.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/kemeja-linen-organik', 1, '2025-12-20 11:41:09'),
(6, 'Kaun Hijau Organik', 'pakaian', 120000.00, 'Kaun berkualitas tinggi dari bahan organik, nyaman dan ramah lingkungan.', 'kaun1.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/kaun-hijau-organik', 1, '2025-12-20 11:44:22'),
(8, 'Kemeja Linen Organik', 'pakaian', 185000.00, 'Kemeja pria dari linen organik, cocok untuk kegiatan outdoor.', 'kemeja1.jpg', 'https://wa.me/6281234567890', 'https://shopee.co.id/kemeja-linen-organik', 1, '2025-12-20 11:44:22'),
(25, 'Dongeng Sang Kancil', 'buku', 120000.00, 'Buku ini adalah cerita fiksi', '1766232313_Screenshot 2025-09-11 125553.png', 'https://wa.me/089676060466', 'https://shopee.id/buku-kancil', 1, '2025-12-20 12:05:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `user_type`, `created_at`) VALUES
(1, 'Admin', 'admin@tanahhijau.com', 'admin123', 'admin', '2025-12-20 11:41:09'),
(2, 'John Doe', 'user@example.com', 'user123', 'user', '2025-12-20 11:41:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
