-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2026 at 07:44 AM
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
-- Database: `treadx`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password_hash`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$/RABQrO7pJsvTd4NQmagTOeciqBsPgltGK8Qcwzdkvird5m5sbHiC', '2026-09-30 03:56:39');

-- --------------------------------------------------------

--
-- Table structure for table `holdings`
--

CREATE TABLE `holdings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `symbol` varchar(30) NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `avg_price` decimal(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `holdings`
--

INSERT INTO `holdings` (`id`, `user_id`, `symbol`, `qty`, `avg_price`) VALUES
(13, 4, 'RELIANCE', 26, 1450.71),
(14, 6, 'AXISBANK', 50, 1124.60),
(15, 6, 'RELIANCE', 49, 1451.44),
(16, 7, 'ICICIBANK', 10, 1285.38),
(17, 7, 'TCS', 15, 3607.75),
(18, 7, 'MARUTI', 20, 14268.53),
(19, 4, 'NIFTY', 10, 24793.34);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `symbol` varchar(30) NOT NULL,
  `side` enum('BUY','SELL') NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `order_type` varchar(20) NOT NULL DEFAULT 'MARKET',
  `status` varchar(30) NOT NULL DEFAULT 'COMPLETED',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `symbol`, `side`, `qty`, `price`, `total`, `order_type`, `status`, `created_at`) VALUES
(12, 4, 'TATAMOTORS', 'BUY', 100, 711.59, 71159.00, 'MARKET', 'COMPLETED', '2026-09-21 13:20:46'),
(13, 4, 'ITC', 'BUY', 500, 467.78, 233890.00, 'MARKET', 'COMPLETED', '2026-09-21 13:25:23'),
(14, 4, 'TATAMOTORS', 'SELL', 100, 712.44, 71244.00, 'MARKET', 'COMPLETED', '2026-09-21 13:26:51'),
(15, 4, 'ITC', 'SELL', 500, 469.00, 234500.00, 'MARKET', 'COMPLETED', '2026-09-21 13:27:04'),
(18, 4, 'RELIANCE', 'BUY', 10, 1450.28, 14502.80, 'LIMIT', 'COMPLETED', '2026-09-28 09:33:49'),
(19, 4, 'RELIANCE', 'SELL', 10, 1456.23, 14562.30, 'MARKET', 'COMPLETED', '2026-09-28 09:34:27'),
(20, 4, 'TATAMOTORS', 'BUY', 1, 713.01, 713.01, 'MARKET', 'COMPLETED', '2026-10-01 09:20:32'),
(21, 4, 'NIFTY', 'BUY', 1, 24790.86, 24790.86, 'MARKET', 'COMPLETED', '2026-10-01 09:29:33'),
(22, 4, 'TATAMOTORS', 'SELL', 1, 713.94, 713.94, 'MARKET', 'COMPLETED', '2026-10-01 09:29:45'),
(23, 4, 'NIFTY', 'SELL', 1, 24892.75, 24892.75, 'MARKET', 'COMPLETED', '2026-10-01 09:30:14'),
(24, 4, 'NIFTY', 'BUY', 15, 24880.32, 373204.80, 'MARKET', 'COMPLETED', '2026-10-01 09:30:38'),
(25, 4, 'NIFTY', 'SELL', 10, 24830.62, 248306.20, 'MARKET', 'COMPLETED', '2026-10-01 09:31:55'),
(26, 4, 'NIFTY', 'SELL', 5, 24818.19, 124090.95, 'MARKET', 'COMPLETED', '2026-10-01 09:32:13'),
(27, 4, 'RELIANCE', 'BUY', 26, 1450.71, 37718.46, 'MARKET', 'COMPLETED', '2026-10-05 09:27:50'),
(28, 6, 'AXISBANK', 'BUY', 50, 1124.60, 56230.00, 'MARKET', 'COMPLETED', '2026-10-07 09:19:31'),
(29, 6, 'RELIANCE', 'BUY', 100, 1451.44, 145144.00, 'MARKET', 'COMPLETED', '2026-10-07 09:20:39'),
(30, 6, 'RELIANCE', 'SELL', 51, 1449.26, 73912.26, 'MARKET', 'COMPLETED', '2026-10-07 09:21:20'),
(31, 7, 'ICICIBANK', 'BUY', 10, 1285.38, 12853.80, 'MARKET', 'COMPLETED', '2026-10-07 09:24:47'),
(32, 7, 'TCS', 'BUY', 15, 3607.75, 54116.25, 'MARKET', 'COMPLETED', '2026-10-07 09:25:01'),
(33, 7, 'MARUTI', 'BUY', 20, 14268.53, 285370.60, 'MARKET', 'COMPLETED', '2026-10-07 09:25:25'),
(34, 4, 'NIFTY', 'BUY', 10, 24793.34, 247933.40, 'MARKET', 'COMPLETED', '2026-10-07 09:28:54');

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `symbol` varchar(30) NOT NULL,
  `name` varchar(150) NOT NULL,
  `exchange` varchar(20) NOT NULL,
  `base_price` decimal(15,2) NOT NULL,
  `change_pct` decimal(8,2) NOT NULL DEFAULT 0.00,
  `tv_symbol` varchar(60) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 100
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stocks`
--

INSERT INTO `stocks` (`symbol`, `name`, `exchange`, `base_price`, `change_pct`, `tv_symbol`, `sort_order`) VALUES
('ADANIENT', 'Adani Enterprises', 'NSE', 2685.90, 0.18, 'NSE:ADANIENT', 14),
('AXISBANK', 'Axis Bank', 'NSE', 1125.50, 0.27, 'NSE:AXISBANK', 21),
('BANKNIFTY', 'BANK NIFTY', 'NSE', 54820.75, 0.63, 'NSE:BANKNIFTY', 3),
('BHARTIARTL', 'Bharti Airtel', 'NSE', 1940.00, 0.51, 'NSE:BHARTIARTL', 28),
('GOLD', 'Gold', 'MCX', 72500.00, 0.35, 'MCX:GOLD1!', 18),
('HDFCBANK', 'HDFC Bank', 'NSE', 1745.60, 0.24, 'NSE:HDFCBANK', 12),
('HINDUNILVR', 'Hindustan Unilever', 'NSE', 2680.00, -0.08, 'NSE:HINDUNILVR', 27),
('ICICIBANK', 'ICICI Bank', 'NSE', 1284.10, 0.56, 'NSE:ICICIBANK', 16),
('INFY', 'Infosys', 'NSE', 1542.30, 0.45, 'NSE:INFY', 13),
('ITC', 'ITC Limited', 'NSE', 468.25, -0.12, 'NSE:ITC', 15),
('KOTAKBANK', 'Kotak Mahindra Bank', 'NSE', 1975.30, 0.22, 'NSE:KOTAKBANK', 22),
('LT', 'Larsen & Toubro', 'NSE', 3650.00, 0.29, 'NSE:LT', 23),
('M&M', 'Mahindra & Mahindra', 'NSE', 3180.00, 0.44, 'NSE:M&M', 25),
('MARUTI', 'Maruti Suzuki India', 'NSE', 14250.00, 0.18, 'NSE:MARUTI', 24),
('NIFTY', 'NIFTY 50', 'NSE', 24850.50, 0.82, 'NSE:NIFTY', 1),
('RELIANCE', 'Reliance Industries', 'NSE', 1452.60, 0.82, 'NSE:RELIANCE', 10),
('SBIN', 'State Bank of India', 'NSE', 820.25, 0.35, 'NSE:SBIN', 20),
('SENSEX', 'SENSEX', 'BSE', 81350.25, 0.41, 'BSE:SENSEX', 2),
('SUNPHARMA', 'Sun Pharma', 'NSE', 1725.00, 0.36, 'NSE:SUNPHARMA', 26),
('TATAMOTORS', 'Tata Motors', 'NSE', 712.80, 0.31, 'NSE:TATAMOTORS', 11),
('TCS', 'Tata Consultancy Services', 'NSE', 3612.45, 0.38, 'NSE:TCS', 17),
('WIPRO', 'Wipro', 'NSE', 520.00, 0.15, 'NSE:WIPRO', 29);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 1000000.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `balance`, `created_at`) VALUES
(4, 'kargthra jainish', 'jainish123@gmail.com', '$2y$10$nSpvGDQA3kX8BosRv83UE.f8fnN.Ukh/2Miw6P1hFPijCj7iSW.cq', 714396.94, '2026-09-21 12:13:45'),
(5, 'admin', 'admin@gmail.com', '$2y$10$w3eLj.gLfpbQ2bq9H1A8G.GZnqayTV./JJnMGELB5mXitUwPlWf.a', 1000000.00, '2026-09-29 09:31:36'),
(6, 'vinit jadeja', 'vinit123@gmail.com', '$2y$10$.zYx.9K5iap59paNkvbS2OryIhInTQZEUy2Kn.TUnwqPXCXdPA5Ii', 872538.26, '2026-10-07 09:19:02'),
(7, 'shyam jadiya', 'shyam123@gmail.com', '$2y$10$Gm71HtNgwWqhw08MWdwyXu5EwU9AVrEWIx1uwRNgP5c.bA1/34UC6', 647659.35, '2026-10-07 09:24:13');

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

CREATE TABLE `watchlist` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `symbol` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`id`, `user_id`, `symbol`) VALUES
(5, 4, 'INFY'),
(2, 4, 'NIFTY'),
(3, 4, 'RELIANCE'),
(4, 4, 'TATAMOTORS'),
(8, 6, 'KOTAKBANK'),
(6, 6, 'RELIANCE'),
(7, 6, 'TCS'),
(11, 7, 'ICICIBANK'),
(10, 7, 'KOTAKBANK'),
(9, 7, 'TCS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `holdings`
--
ALTER TABLE `holdings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_holding` (`user_id`,`symbol`),
  ADD KEY `fk_h_stock` (`symbol`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `fk_o_stock` (`symbol`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`symbol`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_watch` (`user_id`,`symbol`),
  ADD KEY `fk_w_stock` (`symbol`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `holdings`
--
ALTER TABLE `holdings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `watchlist`
--
ALTER TABLE `watchlist`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `holdings`
--
ALTER TABLE `holdings`
  ADD CONSTRAINT `fk_h_stock` FOREIGN KEY (`symbol`) REFERENCES `stocks` (`symbol`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_h_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_o_stock` FOREIGN KEY (`symbol`) REFERENCES `stocks` (`symbol`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_o_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `fk_w_stock` FOREIGN KEY (`symbol`) REFERENCES `stocks` (`symbol`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_w_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
