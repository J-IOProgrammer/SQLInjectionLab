-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 04:43 PM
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
-- Database: `sqlinjectionlab`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int NOT NULL,
  `action_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `action_name`, `created_at`) VALUES
(1, 'User Login', '2026-12-07 13:57:27'),
(2, 'Password Changed', '2026-12-07 13:57:27'),
(3, 'Profile Viewed', '2026-12-07 13:57:27'),
(5, 'Hacked by Stacked Query', '2026-12-10 05:43:21');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`) VALUES
(1, 'phone', 50),
(2, 'ps5', 520),
(3, 'xbox', 120),
(4, 'ram', 450),
(5, 'cd', 60),
(6, 'ssd', 90),
(7, 'keyboard', 510),
(8, 'monitor', 230),
(9, 'dvd', 40),
(10, 'mouse', 180);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL DEFAULT '1234'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`) VALUES
(1, 'Ali', 'Ahmadi', 'ali.ahmadi@example.com', '123'),
(2, 'Sara', 'Mohammadi', 'sara.m@example.com', '123'),
(3, 'Reza', 'Karimi', 'reza.karimi@example.com', '123'),
(4, 'Neda', 'Hosseini', 'neda.h@example.com', '123'),
(5, 'Amir', 'Rahimi', 'amir.rahimi@example.com', '123'),
(6, 'Mina', 'Jafari', 'mina.jafari@example.com', '123'),
(7, 'Arman', 'Moradi', 'arman.m@example.com', '123'),
(8, 'Parisa', 'Ebrahimi', 'parisa.e@example.com', '123'),
(9, 'Sina', 'Hashemi', 'sina.hashemi@example.com', '123'),
(10, 'Zahra', 'Abbasi', 'zahra.abbasi@example.com', '123'),
(11, 'Mona', 'Test', 'Mona@test.com', '123'),
(12, 'Admin', 'Admin', 'admin@test.com', '123'),
(13, 'Mobina', 'N', 'mobina@n.com', '123'),
(21, 'hacker', 'h', 'admin@site.local\' OR \'1\'=\'1', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
