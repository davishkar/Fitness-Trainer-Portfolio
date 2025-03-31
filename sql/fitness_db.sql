-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 13, 2025 at 09:10 PM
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
-- Database: `fitness_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','moderator') NOT NULL DEFAULT 'moderator',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Avishkar', 'dev.avishkar@gmail.com', 'admin123', '', '2025-02-13 17:57:03'),
(2, 'Bhavesh', 'Bhavesh@gmail.com', 'admin123', '', '2025-02-13 17:57:03');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `message`, `submitted_at`) VALUES
(1, 'Avishkar Deshmukh ', 'dev.avishkar@gmail.com', 'This is a demo message', '2025-02-10 17:16:43'),
(2, 'Avishkar Deshmukh ', 'dev.avishkar@gmail.com', 'This is a demo message', '2025-02-10 17:18:31'),
(3, 'Avishkar Deshmukh ', 'dev.avishkar@gmail.com', 'This is a demo message', '2025-02-10 17:18:34'),
(4, 'Bhavesh ', 'try.bhavesh@gmail.com', 'demo message', '2025-02-10 17:19:29'),
(5, 'Bhavesh ', 'try.bhavesh@gmail.com', 'demo message', '2025-02-10 17:19:33'),
(6, 'Bhavesh ', 'try.bhavesh@gmail.com', 'demo message', '2025-02-10 17:25:33'),
(7, 'Bhavesh ', 'try.bhavesh@gmail.com', 'demo', '2025-02-11 10:21:11'),
(8, 'Demo user', 'dev.avishkar@gmail.com', 'mmm', '2025-02-11 14:26:21'),
(9, 'Avishkar ', 'dev.avishkar@gmail.com', 'This is a demo message ', '2025-02-12 12:54:05');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `feedback` text NOT NULL,
  `feedback_type` enum('Suggest','Like','Dislike') NOT NULL,
  `feedback_area` enum('General Feedback','Training Issues','Issues with Account') NOT NULL,
  `include_screenshot` tinyint(1) DEFAULT 0,
  `screenshot_path` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `username`, `feedback`, `feedback_type`, `feedback_area`, `include_screenshot`, `screenshot_path`, `submitted_at`) VALUES
(1, '<br /><b>Warning</b>:  Undefined global variable $_SESSION in <b>C:xampphtdocsFitness-Trainer-Portfoliofeedback.php</b> on line <b>92</b><br /><br /><b>Warning</b>:  Trying to access array offset on value of type null in <b>C:xampphtdocsFitness-Trainer-Po', 'this is a demo message', 'Like', 'General Feedback', 1, NULL, '2025-02-12 06:18:16'),
(2, '<br /><b>Warning</b>:  Undefined global variable $_SESSION in <b>C:xampphtdocsFitness-Trainer-Portfoliofeedback.php</b> on line <b>92</b><br /><br /><b>Warning</b>:  Trying to access array offset on value of type null in <b>C:xampphtdocsFitness-Trainer-Po', 'this is a demo message', 'Like', 'General Feedback', 1, NULL, '2025-02-12 06:21:41'),
(3, 'Avishkar ', 'this is also demo message', 'Suggest', 'General Feedback', 1, NULL, '2025-02-12 06:22:19'),
(4, 'Avishkar ', 'this is also demo message', 'Suggest', 'General Feedback', 1, '', '2025-02-12 06:26:56'),
(5, 'Avishkar ', 'this is also demo message', 'Suggest', 'General Feedback', 1, '', '2025-02-12 06:27:27'),
(6, 'Avishkar ', 'this is also demo message', 'Suggest', 'General Feedback', 1, '', '2025-02-12 06:27:40'),
(7, 'Avishkar ', 'this is also demo message', 'Suggest', 'General Feedback', 1, '', '2025-02-12 06:29:52'),
(8, 'Avishkar ', 'this is also demo message', 'Suggest', 'General Feedback', 1, '', '2025-02-12 06:30:14'),
(9, 'Avishkar ', 'this is also demo message', 'Suggest', 'General Feedback', 1, 'uploads/1739341957_6537937.jpg', '2025-02-12 06:32:37'),
(10, 'Bhavesh ', 'this is a demo message', 'Suggest', 'General Feedback', 1, 'uploads/1739342054_Screenshot 2025-01-23 012030.png', '2025-02-12 06:34:14'),
(11, 'Bhavesh ', 'this is a demo message', 'Suggest', 'General Feedback', 1, 'uploads/1739342185_Screenshot 2025-01-23 012030.png', '2025-02-12 06:36:25'),
(12, 'Avishkar', 'This is a demo feedback', 'Suggest', 'General Feedback', 1, 'uploads/1739364920_02ba867e545f953631148c89629412b1.jpg', '2025-02-12 12:55:20');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `plan` varchar(50) NOT NULL,
  `payment_method` enum('card','upi') NOT NULL,
  `cardholder_name` varchar(255) DEFAULT NULL,
  `card_number` varchar(16) DEFAULT NULL,
  `expiry_date` varchar(7) DEFAULT NULL,
  `cvv` varchar(4) DEFAULT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `username`, `email`, `plan`, `payment_method`, `cardholder_name`, `card_number`, `expiry_date`, `cvv`, `upi_id`, `payment_date`) VALUES
(1, 'demo', 'dev.avishkar@gmail.com', 'Basic', 'upi', NULL, NULL, NULL, NULL, 'avishkar@ypl', '2025-02-12 12:46:16'),
(2, 'Avishkar', 'avishkar@gmail.com', 'Basic', 'upi', NULL, NULL, NULL, NULL, 'avishkar@ypl', '2025-02-12 12:50:01'),
(3, 'Avishkar', 'avishkar@gmail.com', 'Basic', 'card', 'Avishkar ', '1234567891', '2026-12', '8353', NULL, '2025-02-12 12:50:31'),
(4, 'Avishkar', 'dev.avishkar@gmail.com', 'Basic', 'card', 'Avishkar ', '1234567891', '2025-13', '9988', NULL, '2025-02-12 12:56:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `dt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `email`, `password`, `dt`) VALUES
(1, 'dev.avishkar', 'Avishkar D', 'dev.avishkar@gmail.com', '123456', '2025-01-05 14:46:57'),
(4, 'demo', 'demo', 'demo@gmail.com', '123456', '2025-01-05 15:00:56'),
(7, 'ajeem', 'Ajeem S', 'ajeemshaikh@gmail.com', '123456', '2025-01-05 16:10:26'),
(8, 'Raj ', 'Raj K', 'rajk@gmail.com', '123456', '2025-01-18 08:32:11'),
(9, 'Omkar', 'Omkar l', 'onkarl@gmail.com', 'omkar', '2025-01-26 12:10:07'),
(11, 'Avishkar', 'Avishkar D', 'dev.avishkar1@gmail.com', '123456', '2025-02-01 13:22:42'),
(12, 'Nitin', 'Nitin Bharat Katare', 'nitinkatare352@gmail.com', 'nitin', '2025-02-01 13:53:24'),
(13, 'Bhavesh ', 'Bhavesh S', 'try.bhavesh@gmail.com', '1234', '2025-02-10 17:35:13'),
(14, 'Ajeem S', 'Ajeem ', 'ajeemshaikh2004@gmail.com', '15082004', '2025-02-11 14:29:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
