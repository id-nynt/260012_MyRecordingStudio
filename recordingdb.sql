-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 02:43 AM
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
-- Database: `recordingdb`
--
CREATE DATABASE IF NOT EXISTS `recordingdb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `recordingdb`;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `bookingID` int(10) UNSIGNED NOT NULL,
  `clientID` int(10) UNSIGNED NOT NULL,
  `locationID` int(10) UNSIGNED NOT NULL,
  `bookingDate` date NOT NULL,
  `startTime` time NOT NULL,
  `endTime` time NOT NULL,
  `duration` int(11) NOT NULL,
  `totalCost` decimal(10,2) NOT NULL,
  `status` enum('active','completed','cancelled') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`bookingID`, `clientID`, `locationID`, `bookingDate`, `startTime`, `endTime`, `duration`, `totalCost`, `status`) VALUES
(1, 1, 2, '2025-12-01', '14:00:00', '17:00:00', 3, 135.00, 'completed'),
(2, 2, 1, '2025-12-01', '14:00:00', '17:00:00', 3, 150.00, 'cancelled'),
(3, 3, 1, '2026-07-02', '10:00:00', '11:00:00', 1, 50.00, 'active'),
(4, 4, 2, '2026-07-02', '21:00:00', '22:00:00', 1, 45.00, 'active'),
(5, 1, 2, '2026-07-03', '10:00:00', '22:00:00', 12, 540.00, 'active'),
(6, 1, 1, '2026-07-04', '14:00:00', '17:00:00', 3, 150.00, 'active'),
(7, 2, 1, '2026-07-04', '14:00:00', '17:00:00', 3, 150.00, 'active'),
(8, 3, 1, '2026-07-04', '14:00:00', '17:00:00', 3, 150.00, 'active'),
(9, 4, 1, '2026-07-04', '14:00:00', '17:00:00', 3, 150.00, 'active'),
(10, 1, 1, '2026-07-01', '14:00:00', '17:00:00', 3, 150.00, 'active'),
(11, 2, 1, '2026-07-01', '14:00:00', '17:00:00', 3, 150.00, 'active'),
(12, 3, 1, '2026-07-01', '14:30:00', '16:30:00', 2, 100.00, 'active'),
(13, 4, 2, '2026-08-15', '10:00:00', '12:00:00', 2, 90.00, 'active'),
(14, 1, 2, '2026-06-20', '10:00:00', '12:00:00', 2, 90.00, 'active'),
(15, 2, 1, '2026-07-05', '10:00:00', '11:00:00', 1, 50.00, 'active'),
(16, 3, 2, '2026-07-05', '21:00:00', '22:00:00', 1, 45.00, 'active'),
(17, 1, 1, '2026-07-06', '15:00:00', '18:00:00', 3, 150.00, 'active'),
(18, 2, 2, '2026-07-06', '15:00:00', '18:00:00', 3, 135.00, 'active'),
(19, 1, 3, '2026-03-06', '15:00:00', '17:00:00', 2, 110.00, 'cancelled'),
(20, 1, 3, '2026-05-11', '10:00:00', '14:00:00', 4, 220.00, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `locationID` int(10) UNSIGNED NOT NULL,
  `locationName` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `numberOfStudios` int(11) NOT NULL,
  `costPerHour` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`locationID`, `locationName`, `description`, `numberOfStudios`, `costPerHour`) VALUES
(1, 'Sydney', 'Located in the Sydney CBD.', 4, 50.00),
(2, 'Wollongong', 'On Crown Street in Wollongong.', 2, 45.00),
(3, 'Canberra', 'Located in the heart of Canberra.', 3, 55.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `type` enum('admin','client') NOT NULL,
  `passwordHash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `name`, `phone`, `email`, `type`, `passwordHash`) VALUES
(1, 'Taylor Swift', '0434567890', 'taylor@mail.com', 'client', '$2y$10$ZBHY2Q/CQgFaP1n6CxRvIOQTcsf0SLJlFKc..xv0FrlVY2aeFE59K'),
(2, 'Ed Sheeran', '0434567891', 'ed@mail.com', 'client', '$2y$10$JVb/bPUD5oIipsA4xEvtuuZQn7LkrYZa/V1dDkj66TsAtVAnYqfHW'),
(3, 'Adele', '0434567892', 'adele@mails.com', 'client', '$2y$10$1v4HIVEdphcyVO4mbgXX5OROTDGfYsMHKea48My7ycxa7q3TF8fDq'),
(4, 'Michael Jackson', '0434567893', 'michael@mail.com', 'client', '$2y$10$SRyjSVxyA87k800WIB9q3Om297stB2RMKFZ3ltmmTr2o.hWG4Pdly'),
(5, 'Amy Black', '0434567894', 'amy@mail.com', 'admin', '$2y$10$P3Jvem.8sRT1iJy2ThqBBeDcGuj.YX35yOZezBbw6eC9Fmlya5RO6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`bookingID`),
  ADD KEY `clientID` (`clientID`),
  ADD KEY `locationID` (`locationID`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`locationID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `bookingID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `locationID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`clientID`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`locationID`) REFERENCES `locations` (`locationID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
