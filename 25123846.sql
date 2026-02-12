-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 07:12 PM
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
-- Database: `25123846`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `image`) VALUES
(1, 'Admin User', 'admin@gmail.com', '$2y$10$GmJncZdUAx75xoVuSti3IuLIU92FHm5N0hIzs6WGHgi.xMx6FkxmW', 'Screenshot 2025-09-05 203618.png');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES
(64, 32, 221, 'Chicken Leg Pieces', 320, 1, 'chicken leg pieces.png'),
(65, 31, 220, 'Chicken Breast', 380, 1, 'chicken.png'),
(66, 31, 307, 'Face Cream (50g)', 320, 1, 'facecream.png');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `user_id`, `name`, `email`, `number`, `message`) VALUES
(8, 31, 'Smriti Basnet', 'basnetsmriti62@gmail.com', '9867564534', 'this is nice application');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` varchar(50) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`) VALUES
(13, 31, 'Smriti Basnet', '984733333', 'basnetsmriti62@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 34343', 'Chicken Breast (1)', 380, '28-Jan-2026', 'pending'),
(14, 31, 'Smriti Basnet', '9867564765', 'basnetsmriti62@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 1234', 'Dairy Milk Chocolate (2)', 360, '28-Jan-2026', 'pending'),
(15, 31, 'Smriti Basnet', '9867564534', 'basnetsmriti62@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 1234', 'Fresh Tomato (1kg) (1)', 60, '28-Jan-2026', 'pending'),
(16, 31, 'Smriti Basnet', '9867564534', 'basnetsmriti62@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 12345', 'Chicken Breast (1)', 380, '28-Jan-2026', 'pending'),
(17, 31, 'Bindu Basnet', '9867564534', 'kavya@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 3434', 'Chicken Breast (1)', 380, '28-Jan-2026', 'pending'),
(18, 31, 'Bipin Basnet', '9867564534', 'yoda@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 6767', 'Dairy Milk Chocolate (1)', 180, '28-Jan-2026', 'pending'),
(19, 31, 'Eda Yildirim', '9878675645', 'eda@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 5656', 'Chicken Breast (1)', 380, '28-Jan-2026', 'pending'),
(20, 32, 'Nirallu Nima', '98675645', 'nirallunima@gmail.com', 'cash on delivery', 'flat no. maitidevi maitidevi , kathmandu Kathmandu bagmati Nepal - 76767', 'Chicken Leg Pieces (1), Chicken Wings (1), Chicken Drumstick (1), Coca Cola (1.5L) (1), Chicken Breast (1)', 1520, '28-Jan-2026', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(20) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `details`, `price`, `image`) VALUES
(24, 'Karai', 'beverages', 'mix juice', 650, 'mix juice.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(20) NOT NULL DEFAULT 'user',
  `image` varchar(100) NOT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `password_changed_at` timestamp NULL DEFAULT NULL,
  `otp_code` varchar(10) DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `otp_expires` timestamp NULL DEFAULT NULL,
  `lock_until` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`, `image`, `login_attempts`, `password_changed_at`, `otp_code`, `last_login_at`, `otp_expires`, `lock_until`) VALUES
(31, 'Smriti Basnet', 'basnetsmriti62@gmail.com', '$2y$10$Orrc..Xvr7b.bdSheeO3.uP3MOLpP7PjylCBNgj0moIHm529SmnMu', 'user', 'Screenshot 2025-09-07 222051.png', 0, '2026-01-28 15:53:35', NULL, NULL, NULL, NULL),
(32, 'Bindu Basnet', 'smriti_25123846@sunway.edu.np', '$2y$10$ePIY69lRrX7ARoINb.J0iORFwMaR/zM.XGVrVzH3mMb0XKayDGVme', 'user', 'Screenshot 2025-09-05 203618.png', 0, '2026-01-28 17:27:53', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `pid`, `name`, `price`, `image`) VALUES
(54, 31, 221, 'Chicken Leg Pieces', 320, 'chicken leg pieces.png'),
(55, 32, 307, 'Face Cream (50g)', 320, 'facecream.png'),
(56, 32, 220, 'Chicken Breast', 380, 'chicken.png'),
(57, 32, 304, 'Dairy Milk Chocolate', 180, 'dairy milk.png'),
(58, 32, 245, 'Chicken Wings', 340, 'chicken.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
