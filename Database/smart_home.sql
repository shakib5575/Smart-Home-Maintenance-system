-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 03:20 PM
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
-- Database: `smart_home`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `address` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `user_id`, `service_name`, `booking_date`, `booking_time`, `address`, `description`, `status`) VALUES
(1, 12, 'Plumbing', '2026-12-20', '10:00:00', 'Dhanmondi, Dhaka, Bangladesh', 'Kitchen sink water leakage', 'Completed'),
(2, 11, 'Electrical', '2026-12-21', '11:30:00', 'Uttara, Dhaka, Bangladesh', 'Electrical switch repair', 'Scheduled'),
(3, 8, 'Home Cleaning', '2026-12-22', '09:00:00', 'Mirpur, Dhaka, Bangladesh', 'Full house cleaning', 'In Progress'),
(4, 9, 'AC Servicing', '2026-12-23', '14:00:00', 'Mohammadpur, Dhaka, Bangladesh', 'AC servicing required', 'Completed'),
(5, 10, 'Plumbing', '2026-12-24', '15:00:00', 'Bashundhara, Dhaka, Bangladesh', 'Bathroom tap repair', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`service_id`, `service_name`, `description`, `price`, `status`) VALUES
(1, 'Plumbing', 'Water pipe and tap repair', 800.00, 'Active'),
(2, 'Electrical', 'Electrical wiring and switch repair', 1000.00, 'Active'),
(3, 'Home Cleaning', 'Complete home cleaning service', 1500.00, 'Active'),
(4, 'AC Servicing', 'Air conditioner servicing and cleaning', 1200.00, 'Active'),
(5, 'Painting', 'Home wall painting service', 2500.00, 'Inactive');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(300) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `nid_photo` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `username`, `email`, `password`, `phone`, `role`, `status`, `nid_photo`) VALUES
(1, 'Tahmina', '@tahmina', 'aktertahmina12@gmail.com', '$2y$10$.zo6kRdBfkO1yqbGxChjmOADtTOGIpklR6ffFG7s3fwGryyxu.MDC', '+8801979680624', 'Admin', 'Active', '../uploads/1797618059_6b25798b02076.jpg'),
(3, 'Arif', '@arif', 'arif@gmail.com', '@arif25', '+8801719680625', 'Supervisor', 'Active', '234.jpg'),
(6, 'Karim', '@karim', 'karim@gmail.com', 'nusu80', '+8801719680629', 'Service Provider', 'Inactive', '345.jpg'),
(8, 'Nusrat', '@nusrat', 'nusrat@gmail.com', '$2y$10$G5.mVBLabNqZatRlHJ8dFenEcXS9n501Ji0Jgcs8TJ9ZHb3.lE2lC', '+8801719680643', 'Customer', 'Active', ''),
(9, 'Saiful', '@saiful', 'saiful@gmail.com', '$2y$10$qB5GWyatKZwE0nooDCZTee.qiGxuLNj3UMlyCo55QUxXR0PTiJIAC', '+8801719680644', 'Customer', 'Active', ''),
(10, 'Jahid', '@jahid', 'jahid@gmail.com', '$2y$10$MAL7803gv7sZvWizZv3ZM.E3w.CGdDZf4S3LKuhi7t0xkSfAbjO12', '+8801719680645', 'Customer', 'Active', ''),
(11, 'Rahim', '@rahim', 'rahim@gmail.com', '$2y$10$P0Dm6fkdwKK.HpB3zd7ooeN1u5IUzfAeAB1cbyWujOw85aLSHopfi', '+8801719680646', 'Customer', 'Active', ''),
(12, 'Sanjida', '@sanjida', 'sanjida@gmail.com', '$2y$10$uKmGxBXmdbhWrlSJQvFmAOkhh3EFjsB1Tb1aDleLKhqMcR7LdrRue', '+8801719680646', 'Customer', 'Active', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
