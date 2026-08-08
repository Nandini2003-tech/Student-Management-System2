-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2026 at 09:09 PM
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
-- Database: `3-realphp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(13, 'Admin', 'admin@gmail.com', '$2y$10$Xk5QTHr5D7.Vdp0ADzWrpueLeYxmokZlQhNEDDrEHsGi23/jScQ0y', '2026-08-07 18:49:53'),
(14, 'Nandini', 'nandini4439@gmail.com', '$2y$10$N5xHEohX1qREZp9kQ5.Wa.FDgYl/37YUl6JHjZZxCusll1h4vkkxO', '2026-08-07 18:51:12');

-- --------------------------------------------------------

--
-- Table structure for table `studentsdata2`
--

CREATE TABLE `studentsdata2` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(13) NOT NULL,
  `address` text NOT NULL,
  `gender` varchar(20) NOT NULL,
  `course` varchar(50) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentsdata2`
--

INSERT INTO `studentsdata2` (`id`, `name`, `email`, `phone`, `address`, `gender`, `course`, `file`, `created_at`) VALUES
(2, 'Nandinii', 'nandini4449@gmail.com', '7249925698', 'uttarakhand', 'female', 'bsc', 'female.jpg', '2026-07-26 06:58:40'),
(3, 'priyanshi', 'priyanshi@gmail.com', '3454345654', 'Haridwar', 'female', 'msc', 'female.jpg', '2026-07-26 06:59:37'),
(9, 'shyam', 'shyam@gmail.com', '5654565434', 'uttarakhand', 'male', 'msc', '1785410840_male.jpg', '2026-07-30 11:27:20'),
(10, 'ravina', 'ravina@gmail.com', '7249925665', 'raypur', 'other', 'msc', '1785655704_female.jpg', '2026-08-02 07:28:24'),
(11, 'raman', 'raman@gmail.com', '7249925683', 'uttarakhand', 'male', 'bsc', '1785657643_male.jpg', '2026-08-02 08:00:43'),
(12, 'ram', 'ram@gmail.com', '7645787545', 'Noida', 'male', 'bsc', '1786121809_male.jpg', '2026-08-07 16:56:49'),
(13, 'ram', 'ramam@gmail.com', '0724992767', 'delhi', 'male', 'bsc', '1786122095_male.jpg', '2026-08-07 17:01:35'),
(14, 'akshita', 'akshita@gmail.com', '7249925663', 'uttarakhand', 'other', 'bsc', '1786122440_female.jpg', '2026-08-07 17:07:20');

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
-- Indexes for table `studentsdata2`
--
ALTER TABLE `studentsdata2`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `studentsdata2`
--
ALTER TABLE `studentsdata2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
