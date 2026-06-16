-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 19, 2025 at 03:48 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bike`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`) VALUES
(1, 'admin', 'admin123', 'admin@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `bikes`
--

CREATE TABLE `bikes` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `brand` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `stock` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bikes`
--

INSERT INTO `bikes` (`id`, `name`, `type`, `price`, `image`, `brand`, `description`, `stock`, `created_at`, `updated_at`) VALUES
(3, 'Hero EV V50', 'EV Scooter', 300.00, 'Bajaj_Chetak.jpg', 'Hero', 'xyz', 1, '2024-09-19 13:16:48', '2025-07-29 05:03:28'),
(4, 'Ather', 'EV Scooter', 300.00, 'ather ev.jpg', 'Ather', 'xyz', 1, '2024-09-19 13:18:34', '2025-07-22 05:27:09'),
(5, 'Ola s1 pro', 'EV ', 400.00, 'OLa-S1.jpg', 'Honda', 'xyz', 0, '2024-09-19 13:20:38', '2025-07-31 08:10:38'),
(7, 'Ultraviolette-F77', 'EV F77', 1950.00, 'Ultraviolette-F77.jpg', 'Ultraviolette', 'xyz', 1, '2024-09-19 13:25:14', '2025-07-22 05:37:21'),
(9, 'Revolt', 'EV bike', 1500.00, 'Revolt.jpg', 'Revolt', 'xyz', 1, '2024-09-19 13:29:51', '2025-07-22 05:36:55'),
(10, 'Roadster s-plus', 'EV Bike', 1600.00, 'roadster-x-plus.jpg', 'OLA', 'xyz', 1, '2024-09-19 13:31:58', '2025-07-22 05:39:07'),
(12, 'Activa', 'Scooter', 700.00, 'Activa.jpg', 'Honda', 'xyz', 1, '2024-09-19 13:36:37', '2025-07-22 05:46:04'),
(13, 'Access', 'Scooter', 599.00, 'Access.jpeg', 'Suzuki', 'xyz', 1, '2024-09-19 13:38:56', '2025-08-05 05:10:38'),
(14, 'Ntork125', 'Scooter', 600.00, 'NTORQ-125.jpg', 'TVs', 'xyz', 0, '2024-09-19 13:40:54', '2025-08-22 07:15:47'),
(18, 'Hero EV V50', 'EV Scooter', 200.00, 'honda-activa-electric.jpg', 'Honda', 'xyz', 1, '2024-10-08 14:03:06', '2025-07-31 08:11:42');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `bike_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `discount_percent` int NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `title`, `description`, `discount_percent`, `image`, `start_date`, `end_date`, `status`, `created_at`) VALUES
(1, 'niga saki', 'nikal ', 10, 'uploads/1756367987_Screenshot 2025-07-18 125422.png', '2004-02-02', '2025-03-10', 'Active', '2025-08-28 07:59:47'),
(2, 'niga saki', 'nikal ', 10, 'uploads/1756368260_Screenshot 2025-07-18 125422.png', '2004-02-02', '2025-03-10', 'Active', '2025-08-28 08:04:20');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `days` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `days`, `start_date`, `end_date`, `status`, `address`, `created_at`) VALUES
(1, 7, 300.00, 1, '2025-09-10', '2025-09-15', 'pending', 'drfd', '2025-09-09 04:44:26'),
(2, 7, 300.00, 1, '2025-09-10', '2025-09-15', 'pending', 'drgf', '2025-09-09 04:45:24'),
(3, 7, 700.00, 1, '2025-09-10', '2025-09-15', 'pending', 'fdvc', '2025-09-09 04:49:24'),
(4, 7, 200.00, 1, '2025-09-10', '2025-09-15', 'pending', 'sdz', '2025-09-09 04:50:15'),
(5, 7, 1500.00, 5, '2025-09-10', '2025-09-15', 'pending', 'gg', '2025-09-09 05:05:14'),
(6, 7, 1500.00, 5, '2025-09-10', '2025-09-15', 'pending', 'df', '2025-09-09 05:05:48'),
(7, 7, 1500.00, 5, '2025-09-10', '2025-09-15', 'pending', 'ff', '2025-09-09 05:12:30'),
(8, 7, 2000.00, 5, '2025-09-10', '2025-09-15', 'pending', 'hdhdh', '2025-09-09 05:16:44'),
(9, 7, 1200.00, 4, '2025-09-17', '2025-09-21', 'pending', 'ff', '2025-09-16 04:35:46'),
(10, 7, 1200.00, 4, '2025-09-17', '2025-09-21', 'pending', 'frd', '2025-09-16 04:48:21'),
(11, 7, 1800.00, 6, '2025-09-17', '2025-09-23', 'pending', 'dsd', '2025-09-16 04:55:33'),
(12, 7, 700.00, 1, '2025-09-17', '2025-09-18', 'pending', 'gfyggg', '2025-09-16 05:03:04'),
(13, 7, 300.00, 1, '2025-09-17', '2025-09-18', 'pending', 'tff', '2025-09-16 05:08:14'),
(14, 7, 600.00, 1, '2025-09-17', '2025-09-18', 'pending', 'cfvfgbcfv', '2025-09-16 05:08:54'),
(15, 7, 600.00, 2, '2025-09-18', '2025-09-20', 'pending', 'dgrg', '2025-09-16 05:18:14'),
(16, 7, 600.00, 2, '2025-09-17', '2025-09-19', 'pending', 'dfx', '2025-09-16 05:38:26'),
(17, 7, 1200.00, 4, '2025-09-19', '2025-09-23', 'pending', 'rrtgr', '2025-09-18 06:59:57'),
(18, 7, 1200.00, 4, '2025-09-19', '2025-09-23', 'pending', 'gerfe', '2025-09-18 07:05:08'),
(19, 7, 2000.00, 5, '2025-09-25', '2025-09-30', 'pending', 'ctu7ufu7', '2025-09-18 07:22:18'),
(20, 7, 300.00, 1, '2025-09-27', '2025-09-26', 'pending', 'nnv', '2025-09-18 07:23:33'),
(21, 7, 300.00, 1, '2025-09-26', '2025-09-20', 'pending', 'wed', '2025-09-18 07:25:54'),
(22, 7, 300.00, 1, '2025-10-10', '2025-09-10', 'pending', 'hf', '2025-09-18 07:30:12'),
(23, 7, 900.00, 3, '2025-09-20', '2025-09-23', 'pending', 'sa', '2025-09-18 07:51:51'),
(24, 7, 5600.00, 14, '2025-09-20', '2025-10-04', 'pending', 's', '2025-09-18 07:55:58'),
(25, 7, 15600.00, 8, '2025-09-19', '2025-09-27', 'pending', 'e', '2025-09-18 08:03:51'),
(26, 7, 14700.00, 21, '2025-09-13', '2025-10-04', 'pending', 'as', '2025-09-18 08:05:23'),
(27, 7, 400.00, 1, '2025-09-20', '2025-09-12', 'pending', 'SA', '2025-09-18 08:17:52'),
(28, 7, 400.00, 1, '2025-09-19', '2025-09-20', 'pending', 'wqs', '2025-09-18 08:19:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `bike_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `bike_id`, `quantity`, `price`) VALUES
(1, 5, 3, 1, 300.00),
(2, 6, 3, 1, 300.00),
(3, 7, 4, 1, 300.00),
(4, 8, 5, 1, 400.00),
(5, 9, 3, 1, 300.00),
(6, 10, 4, 1, 300.00),
(7, 11, 4, 1, 300.00),
(8, 12, 12, 1, 700.00),
(9, 13, 3, 1, 300.00),
(10, 14, 14, 1, 600.00),
(11, 15, 3, 1, 300.00),
(12, 16, 4, 1, 300.00),
(13, 17, 4, 1, 300.00),
(14, 18, 4, 1, 300.00),
(15, 19, 5, 1, 400.00),
(16, 20, 3, 1, 300.00),
(17, 21, 4, 1, 300.00),
(18, 22, 4, 1, 300.00),
(19, 23, 4, 1, 300.00),
(20, 24, 5, 1, 400.00),
(21, 25, 7, 1, 1950.00),
(22, 26, 12, 1, 700.00),
(23, 27, 5, 1, 400.00),
(24, 28, 5, 1, 400.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `first_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address_line1` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address_line2` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `postal_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `reset_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `email`, `first_name`, `last_name`, `phone`, `address_line1`, `address_line2`, `city`, `state`, `postal_code`, `country`, `profile_picture`, `created_at`, `updated_at`, `reset_token`, `reset_expires`) VALUES
(1, 'John Doe', 'aa', 'vishu@2008', 'aa@gmail.com', 'FirstAA', 'LastAA', '1234567890', 'UmiyaChowk , 150 feet ring road ', 'UmiyaChowk , 150 feet ring road ', 'Rajkot', 'Gujarat', '360004', 'India', 'profile_picture/testimonial04.jpg', '2024-09-19 12:54:04', '2025-08-26 05:55:06', NULL, NULL),
(2, 'Alice Smith', 'vishu', '$2y$10$vwvB1HSvm.aTaRQUopjFreeVbkgEYLosVpHMYOIyCdB3Ysygel11u', 'vsaresa202@rku.ac.in', 'vishal', 'saresa', '6351390405', '514815615', 'fdsfgghhhfbf', 'rajkot', 'gujrat', '360003', 'India', 'profile_picture/LEB_.jpg', '2025-07-17 07:33:23', '2025-08-26 05:55:06', NULL, NULL),
(4, NULL, 'vishal', '$2y$10$6rdKZBprnohpJSpif0ydw.OaXQL65y8h65KEA8qMSCY/wKwZm7PGC', 'vishu@gmail.com', 'vishal', 'hdijdi', '849656263', 'juhdijhidksjd', 'nrikdmkmkmkl', 'rajkot', 'gujrat', '360003', 'inida', 'profile_picture/lion.jpg', '2025-07-29 04:52:16', '2025-07-29 04:52:16', NULL, NULL),
(6, NULL, 'KP', '1234567890', 'KP2432@GFNMAIL.COM', 'vishal', 'hdijdi', '849656263', 'juhdijhidksjd', 'nrikdmkmkmkl', 'rajkot', 'gujrat', '360003', 'India', 'profile_picture/lion.jpg', '2025-07-29 04:58:28', '2025-07-31 07:49:58', NULL, NULL),
(7, NULL, 'kavy', '$2y$10$tqFpOb2TDJKhLvzYHE2/z.HyI9S4MqgBaLATOZnfP453wnrB4brQy', 'kkansagara543@gmail.com', 'kavy', 'kansagara', '2151561651', 'hybuy', 'hjkn', 'rajkot', 'gujrat', '360003', 'India', 'profile_picture/AD1.png', '2025-07-31 07:18:40', '2025-09-11 08:18:14', '35924af03fdc7111e9f57caffbe6d67d9edd2df7d14e3605f45fdd86183233db', '2025-09-11 09:18:14');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `bike_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `bike_id`) VALUES
(3, 1, 13),
(7, 6, 3),
(8, 7, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bikes`
--
ALTER TABLE `bikes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bike_id` (`bike_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `bike_id` (`bike_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bike_id` (`bike_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bikes`
--
ALTER TABLE `bikes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`bike_id`) REFERENCES `bikes` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`bike_id`) REFERENCES `bikes` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`bike_id`) REFERENCES `bikes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
