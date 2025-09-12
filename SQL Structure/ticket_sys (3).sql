-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2025 at 05:24 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ticket_sys`
--

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `id` int(11) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`id`, `company_name`, `address`) VALUES
(1, 'miaw', 'asdada'),
(2, 'ium', 'dada');

-- --------------------------------------------------------

--
-- Table structure for table `contact_person`
--

CREATE TABLE `contact_person` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `contact_name` varchar(100) NOT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_person`
--

INSERT INTO `contact_person` (`id`, `company_id`, `contact_name`, `phone_no`, `position`) VALUES
(2, 2, 'test', '0112345678', 'Kuli'),
(3, 1, 'Kitty', '1234567821', 'HR'),
(4, 1, 'Kitty', '1234567890', 'HR'),
(5, 1, 'Kitty', '1234567890', 'HR');

-- --------------------------------------------------------

--
-- Table structure for table `job_case`
--

CREATE TABLE `job_case` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `task_description` text NOT NULL,
  `date` date NOT NULL,
  `due` datetime NOT NULL,
  `contact_person_id` int(11) NOT NULL,
  `assign_support` varchar(100) DEFAULT NULL,
  `status` enum('pending','in_progress','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_case`
--

INSERT INTO `job_case` (`id`, `company_id`, `task_description`, `date`, `due`, `contact_person_id`, `assign_support`, `status`, `created_at`) VALUES
(1, 1, 'pc rosak dan x berfungsi', '2025-09-11', '2025-09-11 10:22:00', 0, 'rul', 'completed', '2025-09-11 02:22:38'),
(2, 1, 'Pc X leh Onnnnnnzzzzzz', '2025-09-11', '2025-09-12 14:40:00', 1, NULL, 'pending', '2025-09-11 06:43:10'),
(3, 1, 'adad', '2025-09-11', '2025-09-11 14:43:00', 1, NULL, 'pending', '2025-09-11 06:43:35'),
(4, 2, 'Harini rasa down', '2025-09-11', '2025-09-11 16:12:00', 2, 'ril ral', 'pending', '2025-09-11 08:12:53'),
(5, 2, 'esok saya down', '2025-09-11', '2025-09-19 16:13:00', 2, '', 'completed', '2025-09-11 08:13:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','company') NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `company_id`, `created_at`) VALUES
(1, 'admin', '$2y$10$3efo5UU.Tah7joThSYInwu4xwNnm9S1VR89XaVsW5cbluZMW3xKOu', 'admin', NULL, '2025-09-11 02:06:08'),
(2, 'miaw', '$2y$10$0ZLVNSJzI1cd3Q9mBU8epuccTiB93rv.dwJFMBinLZFfNweMACZQu', 'company', 1, '2025-09-11 02:21:27'),
(3, 'ium', '$2y$10$w4t1J34TYbKCBMaXg4JYROQc3gSNByaTEPUPDVozT33u/gQ5nvb.u', 'company', 2, '2025-09-11 03:04:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_name` (`company_name`);

--
-- Indexes for table `contact_person`
--
ALTER TABLE `contact_person`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `job_case`
--
ALTER TABLE `job_case`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `company_id` (`company_id`,`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_person`
--
ALTER TABLE `contact_person`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `job_case`
--
ALTER TABLE `job_case`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contact_person`
--
ALTER TABLE `contact_person`
  ADD CONSTRAINT `contact_person_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_case`
--
ALTER TABLE `job_case`
  ADD CONSTRAINT `job_case_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
