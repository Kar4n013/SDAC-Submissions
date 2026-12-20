-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 06:33 AM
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
-- Database: `chargepoint`
--

-- --------------------------------------------------------

--
-- Table structure for table `charging_stations`
--

CREATE TABLE `charging_stations` (
  `id` int(11) NOT NULL,
  `station_name` varchar(50) NOT NULL,
  `staion_location` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `connector_type` varchar(50) NOT NULL,
  `charging_power` int(11) DEFAULT NULL,
  `station_status` varchar(50) NOT NULL,
  `technician_name` varchar(50) NOT NULL,
  `technician_email` varchar(50) NOT NULL,
  `last_inspection_date_` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `charging_stations`
--

INSERT INTO `charging_stations` (`id`, `station_name`, `staion_location`, `city`, `connector_type`, `charging_power`, `station_status`, `technician_name`, `technician_email`, `last_inspection_date_`) VALUES
(1, 'borivali', 'borivali', 'mumbai', 'ok', 120, 'working', 'tom', 'tom@gmail.com', '2026-12-19'),
(2, 'goregaon', 'goregaon', 'mumbai', 'ok', 200, 'working', 'peter', 'peter@gmail.com', '2026-12-01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(80) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` decimal(10,0) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `addresss` text NOT NULL,
  `city` text NOT NULL,
  `user_type` enum('individual','business') DEFAULT NULL,
  `preferred_vehicle` enum('two','four','commercial') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `dob`, `addresss`, `city`, `user_type`, `preferred_vehicle`) VALUES
(1, 'Karan Giri', 'karan@gmail.com', '$2y$10$ZNI.N4qDNHOWnbPbG/bCGO388Uh.PgN2CswkZX/rI5zDECf5U3/0S', 9082953594, '0000-00-00', 'borivali', 'mumbai', 'individual', 'two'),
(3, 'Ryland Grace', 'grace@gmail.com', '$2y$10$kPKcyoOEHfs5bEXjJdfAvOi5kdkHe1ZaDD0ONe6qB4gwjUetl.l.O', 9080706050, '1980-03-26', 'kablkjndc', 'kjbkbjfkjb', 'business', 'four');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `charging_stations`
--
ALTER TABLE `charging_stations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `charging_stations`
--
ALTER TABLE `charging_stations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
