-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 10:37 PM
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
-- Database: `smart_home_maintenance`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `email`, `mobile`, `address`, `created_at`) VALUES
(1, 'Rahim Ahmed', 'rahim@gmail.com', '01711111111', 'Bashundhara, Dhaka', '2026-12-19 17:18:14'),
(2, 'Karim Hasan', 'karim@gmail.com', '01822222222', 'Uttara, Dhaka', '2026-12-19 17:18:14'),
(3, 'Nusrat Jahan', 'nusrat@gmail.com', '01933333333', 'Mirpur, Dhaka', '2026-12-19 17:18:14'),
(4, 'Sadia Islam', 'sadia@gmail.com', '01644444444', 'Dhanmondi, Dhaka', '2026-12-19 17:18:14'),
(5, 'Tanvir Hossain', 'tanvir@gmail.com', '01755555555', 'Mohammadpur, Dhaka', '2026-12-19 17:18:14'),
(6, 'Fahim Rahman', 'fahim@gmail.com', '01866666666', 'Banani, Dhaka', '2026-12-19 17:18:14'),
(7, 'Mim Akter', 'mim@gmail.com', '01977777777', 'Rampura, Dhaka', '2026-12-19 17:18:14'),
(8, 'Sakib Ahmed', 'sakib@gmail.com', '01688888888', 'Badda, Dhaka', '2026-12-19 17:18:14'),
(9, 'Tania Rahman', 'tania@gmail.com', '01799999999', 'Gulshan, Dhaka', '2026-12-19 17:18:14'),
(10, 'Imran Chowdhury', 'imran@gmail.com', '01812345678', 'Khilgaon, Dhaka', '2026-12-19 17:18:14'),
(11, 'Tanvir Hasan', 'tanvir@gmail.com', '01711111111', 'Mirpur 10, Dhaka', '2026-12-19 18:54:37'),
(12, 'Nusrat Jahan', 'nusrat@gmail.com', '01822222222', 'Uttara, Dhaka', '2026-12-19 18:54:37'),
(13, 'Sakib Rahman', 'sakib@gmail.com', '01933333333', 'Dhanmondi, Dhaka', '2026-12-19 18:54:37'),
(14, 'Farhana Akter', 'farhana@gmail.com', '01644444444', 'Mohammadpur, Dhaka', '2026-12-19 18:54:37'),
(15, 'Imran Hossain', 'imran@gmail.com', '01755555555', 'Bashundhara, Dhaka', '2026-12-19 18:54:37'),
(16, 'Sumaiya Islam', 'sumaiya@gmail.com', '01866666666', 'Badda, Dhaka', '2026-12-19 18:54:37'),
(17, 'Mahmudul Hasan', 'mahmud@gmail.com', '01977777777', 'Banani, Dhaka', '2026-12-19 18:54:37'),
(18, 'Tania Ahmed', 'tania@gmail.com', '01688888888', 'Khilgaon, Dhaka', '2026-12-19 18:54:37'),
(19, 'Rafiul Islam', 'rafiul@gmail.com', '01799999999', 'Rampura, Dhaka', '2026-12-19 18:54:37'),
(20, 'Nabila Chowdhury', 'nabila@gmail.com', '01812345678', 'Gulshan, Dhaka', '2026-12-19 18:54:37');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_id` int(11) NOT NULL,
  `provider_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `service_name` varchar(100) NOT NULL,
  `service_category` varchar(100) NOT NULL,
  `assigned_date` date DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `service_address` text NOT NULL,
  `service_description` text DEFAULT NULL,
  `status` enum('Pending','Accepted','In Progress','Completed','Cancelled') DEFAULT 'Pending',
  `progress` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `work_update_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_id`, `provider_id`, `customer_id`, `service_name`, `service_category`, `assigned_date`, `appointment_date`, `appointment_time`, `service_address`, `service_description`, `status`, `progress`, `created_at`, `updated_at`, `work_update_description`) VALUES
(1, 1, 1, 'Pipe Leakage Repair', 'plumbing', '2026-12-15', '2026-12-21', '10:00:00', 'Bashundhara, Dhaka', 'Repairing a leaking kitchen water pipe.', 'Pending', 0, '2026-12-19 17:26:37', '2026-12-19 17:26:37', NULL),
(2, 1, 2, 'Electrical Wiring', 'electricalServices', '2026-12-16', '2026-12-22', '11:30:00', 'Uttara, Dhaka', 'Checking and repairing faulty electrical wiring.', 'Pending', 0, '2026-12-19 17:26:37', '2026-12-19 17:26:37', NULL),
(3, 1, 3, 'AC Servicing', 'ac', '2026-12-17', '2026-12-23', '14:00:00', 'Mirpur, Dhaka', 'Complete air conditioner cleaning and servicing.', 'Pending', 0, '2026-12-19 17:26:37', '2026-12-19 17:26:37', NULL),
(4, 1, 4, 'Bathroom Plumbing', 'plumbing', '2026-12-12', '2026-12-20', '09:30:00', 'Dhanmondi, Dhaka', 'Bathroom water supply pipe repair.', 'Accepted', 10, '2026-12-19 17:26:37', '2026-12-19 17:26:37', 'Job accepted. Preparing necessary equipment.'),
(5, 1, 5, 'Fan Installation', 'electricalServices', '2026-12-13', '2026-12-20', '12:00:00', 'Mohammadpur, Dhaka', 'Installing two ceiling fans.', 'Accepted', 10, '2026-12-19 17:26:37', '2026-12-19 17:26:37', 'Job accepted. Ready for installation.'),
(6, 1, 6, 'AC Repair', 'ac', '2026-12-10', '2026-12-19', '15:00:00', 'Banani, Dhaka', 'Repairing an AC cooling problem.', 'In Progress', 50, '2026-12-19 17:26:37', '2026-12-19 17:26:37', 'AC inspection completed. Repair work is ongoing.'),
(7, 1, 7, 'House Cleaning', 'cleaning', '2026-12-11', '2026-12-19', '16:00:00', 'Rampura, Dhaka', 'Complete cleaning of a residential apartment.', 'In Progress', 70, '2026-12-19 17:26:37', '2026-12-19 17:26:37', 'Living room and bedrooms cleaned. Kitchen cleaning is ongoing.'),
(8, 1, 8, 'Water Tap Repair', 'plumbing', '2026-12-05', '2026-12-07', '10:00:00', 'Badda, Dhaka', 'Repairing a damaged water tap.', 'Completed', 100, '2026-12-19 17:26:37', '2026-12-19 17:26:37', 'Water tap successfully repaired and tested.'),
(9, 1, 9, 'Electrical Switch Repair', 'electricalServices', '2026-12-06', '2026-12-08', '11:00:00', 'Gulshan, Dhaka', 'Replacing damaged electrical switches.', 'Completed', 100, '2026-12-19 17:26:37', '2026-12-19 17:26:37', 'All damaged switches replaced successfully.'),
(10, 1, 10, 'AC Maintenance', 'ac', '2026-12-08', '2026-12-10', '13:00:00', 'Khilgaon, Dhaka', 'General AC maintenance and filter cleaning.', 'Completed', 100, '2026-12-19 17:26:37', '2026-12-19 17:26:37', 'AC maintenance completed successfully.'),
(11, 1, 1, 'Kitchen Pipe Repair', 'Plumbing', '2026-12-15', '2026-12-22', '10:00:00', 'Mirpur 10, Dhaka', 'Repair leaking kitchen water pipes.', 'Pending', 0, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(12, 1, 2, 'Bathroom Tap Installation', 'Plumbing', '2026-12-14', '2026-12-21', '11:30:00', 'Uttara, Dhaka', 'Install a new bathroom water tap.', 'Accepted', 10, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(13, 1, 3, 'Water Tank Pipe Repair', 'Plumbing', '2026-12-13', '2026-12-20', '14:00:00', 'Dhanmondi, Dhaka', 'Repair damaged water tank connections.', 'In Progress', 60, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(14, 1, 4, 'Kitchen Sink Repair', 'Plumbing', '2026-12-10', '2026-12-12', '09:30:00', 'Mohammadpur, Dhaka', 'Fix the kitchen sink drainage problem.', 'Completed', 100, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(15, 1, 5, 'Bathroom Pipeline Repair', 'Plumbing', '2026-12-11', '2026-12-13', '15:00:00', 'Bashundhara, Dhaka', 'Repair a damaged bathroom pipeline.', 'Completed', 100, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(16, 1, 6, 'Water Tap Replacement', 'Plumbing', '2026-12-16', '2026-12-23', '12:00:00', 'Badda, Dhaka', 'Replace old water taps in the kitchen.', 'Pending', 0, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(17, 2, 7, 'Electrical Wiring Repair', 'Electrical Services', '2026-12-14', '2026-12-21', '10:30:00', 'Banani, Dhaka', 'Inspect and repair damaged electrical wiring.', 'Pending', 0, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(18, 2, 8, 'Ceiling Fan Installation', 'Electrical Services', '2026-12-12', '2026-12-18', '11:00:00', 'Khilgaon, Dhaka', 'Install a new ceiling fan in the bedroom.', 'Accepted', 15, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(19, 2, 9, 'Switchboard Repair', 'Electrical Services', '2026-12-13', '2026-12-19', '13:00:00', 'Rampura, Dhaka', 'Repair a faulty electrical switchboard.', 'In Progress', 70, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(20, 2, 10, 'Light Installation', 'Electrical Services', '2026-12-09', '2026-12-11', '16:00:00', 'Gulshan, Dhaka', 'Install LED lights in the living room.', 'Completed', 100, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(21, 2, 1, 'Circuit Breaker Replacement', 'Electrical Services', '2026-12-16', '2026-12-24', '09:00:00', 'Mirpur 10, Dhaka', 'Replace a faulty circuit breaker.', 'Pending', 0, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL),
(22, 2, 2, 'Electrical Socket Installation', 'Electrical Services', '2026-12-10', '2026-12-14', '14:30:00', 'Uttara, Dhaka', 'Install additional electrical wall sockets.', 'Completed', 100, '2026-12-19 18:59:33', '2026-12-19 18:59:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `service_providers`
--

CREATE TABLE `service_providers` (
  `provider_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `profile_picture` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `dob` date NOT NULL,
  `nid` varchar(17) NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `password` varchar(255) NOT NULL,
  `service` varchar(50) NOT NULL,
  `experience` int(11) NOT NULL,
  `description` text NOT NULL,
  `present_address` text NOT NULL,
  `permanent_address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_providers`
--

INSERT INTO `service_providers` (`provider_id`, `name`, `profile_picture`, `email`, `mobile`, `dob`, `nid`, `gender`, `password`, `service`, `experience`, `description`, `present_address`, `permanent_address`, `created_at`, `status`) VALUES
(1, 'Test Provider', 'uploads/provider_6b266171b72352.33829647.png', 'testprovider@gmail.com', '01712345678', '2003-02-18', '1234567890', 'male', '$2y$12$n0YD.1D4epI.bV35c4psyOUD4XIQFRe/IWbpI1SJpEGEfn0TUkVAS', 'plumbing', 2, 'Experienced plumbing service provider', 'dhaka', 'rajshahi', '2026-12-19 10:50:26', 'active'),
(2, 'Rahim Ahmed', 'uploads/provider_6b26d22b54d6c9.50658425.png', 'rahim25@gmail.com', '01712345678', '1990-06-13', '1987654321098', 'male', '$2y$12$AV1mgzUB7YwDyRGMlHB.Du/Fwkf3QHj1exKV5HI7kM569BIQ3nhx6', 'electricalServices', 6, 'Experienced electrician specializing in residential electrical wiring, switch and socket installation, circuit breaker repair, lighting installation, and electrical troubleshooting.', 'House 12, Road 5, Mirpur 10, Dhaka', 'Bogura', '2026-12-19 18:51:23', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`),
  ADD KEY `provider_id` (`provider_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `service_providers`
--
ALTER TABLE `service_providers`
  ADD PRIMARY KEY (`provider_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nid` (`nid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `service_providers`
--
ALTER TABLE `service_providers`
  MODIFY `provider_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`provider_id`) REFERENCES `service_providers` (`provider_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `jobs_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
