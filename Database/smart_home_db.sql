-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 12:37 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_home_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `provider_id` int(11) DEFAULT NULL,
  `description` text NOT NULL,
  `address` text NOT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` time NOT NULL,
  `status` enum('pending','assigned','in_progress','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `assigned_at` datetime DEFAULT NULL,
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `customer_id`, `service_id`, `supervisor_id`, `provider_id`, `description`, `address`, `preferred_date`, `preferred_time`, `status`, `created_at`, `assigned_at`, `started_at`, `completed_at`) VALUES
(2, 3, 2, NULL, NULL, 'circuit Board distroy', 'Basundhara R/A, Block:B, Road:8,House:10', '2026-12-20', '15:54:00', 'pending', '2026-12-18 19:54:46', NULL, NULL, NULL),
(3, 5, 3, NULL, NULL, 'ac give not cool and need to service', 'Uttara 10,house:10:lift:1A', '2026-12-22', '16:00:00', 'pending', '2026-12-19 07:57:14', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `service_code` varchar(30) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `service_code`, `description`) VALUES
(1, 'Plumbing', 'Plumbing', 'Pipe leakage, tap repair and water-related problems.'),
(2, 'Electrical Services', 'Electrical', 'Light, fan, switch and electrical repairs.'),
(3, 'AC Servicing', 'AC', 'Air conditioner cleaning, servicing and maintenance.'),
(4, 'Home Cleaning', 'Cleaning', 'Cleaning rooms, kitchens and bathrooms.'),
(5, 'Appliance Repair', 'Appliance', 'Repairing refrigerators, washing machines and other household appliances.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `address` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer','supervisor','provider') NOT NULL,
  `status` enum('active','pending','rejected','inactive') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fname`, `lname`, `email`, `phone`, `address`, `password`, `role`, `status`, `created_at`) VALUES
(1, '', '', '', '', '', '$2y$12$xBXSGGkSbwHD7uJ.Xo2BSOcZ9sXThccrC8aas3Cb.07IUYSdpfXN2', 'customer', 'active', '2026-12-18 15:56:01'),
(3, 'Sakib', 'Hassan', 'sakibhassan346@gmail.com', '01768596542', 'Basundhara R/A,Dhaka', '$2y$12$bzz4OkSf8PmO7dzJSLGTIOgN9Wmkt/GANMg0GB87qPpobutRBBMnG', 'customer', 'active', '2026-12-18 16:03:05'),
(4, 'Shakib All', 'Hassan', 'sakiballhassan2003@gmail.com', '01863547659', 'Basundhara R/A Block:A,Road:11,house:110', '$2y$12$Xz6b1m9H88juvIywMb1Jceol..K..vkFxyiVuByWQH6p83gufHWpC', 'customer', 'active', '2026-12-19 07:20:25'),
(5, 'Jobaer', 'Ahmed', 'jobaer123@gmail.com', '01887596512', 'Mirpur 11 Road:10 House:12', '$2y$12$qlBb0fddO6YDxTYQwSMUn.bFCs6oobyv2QeL//VNRAMxRPnDooxkS', 'customer', 'active', '2026-12-19 07:38:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `supervisor_id` (`supervisor_id`),
  ADD KEY `provider_id` (`provider_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`),
  ADD UNIQUE KEY `service_code` (`service_code`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`),
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `bookings_ibfk_4` FOREIGN KEY (`provider_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
