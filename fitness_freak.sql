-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 23, 2023 at 08:07 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fitness_freak`
--

-- --------------------------------------------------------

--
-- Table structure for table `assigntrainer`
--

CREATE TABLE `assigntrainer` (
  `at_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `member_id` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `assigntrainer`
--

INSERT INTO `assigntrainer` (`at_id`, `trainer_id`, `member_id`) VALUES
(1, 7, 3),
(2, 8, 3);

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `class_id` int(11) NOT NULL,
  `title` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `video` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `date` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `added_by` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `con_id` int(11) NOT NULL,
  `user_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `user_contact` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `user_message` varchar(300) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`con_id`, `user_name`, `user_contact`, `user_message`) VALUES
(1, 'Husnain', '03087020521', 'Hello Admin');

-- --------------------------------------------------------

--
-- Table structure for table `cpackages`
--

CREATE TABLE `cpackages` (
  `cpack_id` int(11) NOT NULL,
  `cpack_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `customer_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `contact` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `cpackages`
--

INSERT INTO `cpackages` (`cpack_id`, `cpack_name`, `customer_name`, `email`, `password`, `contact`, `status`) VALUES
(3, 'Gold Pack', 'huzaifa', 'huzaifaarif1616@gmail.com', '1111', '03029869963', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `fprogram`
--

CREATE TABLE `fprogram` (
  `fp_id` int(11) NOT NULL,
  `fprogram` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `details` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `image` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `fprogram`
--

INSERT INTO `fprogram` (`fp_id`, `fprogram`, `details`, `image`) VALUES
(2, 'STRENGTH TRAINING', 'This program focuses on building muscle mass and increasing strength through weight lifting and resi', 'service-1.jpg'),
(3, 'POWER BOOSTER', 'This program focuses on building muscle mass and increasing strength through weight lifting and resi', 'service-3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `plan_detail`
--

CREATE TABLE `plan_detail` (
  `plan_id` int(11) NOT NULL,
  `plan_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `duration` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `plan_amount` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `benifits` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `plan_detail`
--

INSERT INTO `plan_detail` (`plan_id`, `plan_name`, `duration`, `plan_amount`, `benifits`) VALUES
(7, 'Standard Pack', '1 Month', '3000 ', 'Training overview.\r\nFoundation Training.\r\nBegineers Classes.\r\n'),
(8, 'Gold Pack', '3 Month', '10000', 'Training overview.\nFoundation Training.\nBegineers Classes.\nPersonal Training.'),
(9, 'Pro Pack', '12 Months', '100000', 'Training overview.\r\nFoundation Training.\r\nBegineers Classes.\r\nOlympic weighlifting.\r\nPersonal Traini');

-- --------------------------------------------------------

--
-- Table structure for table `trainer_detail`
--

CREATE TABLE `trainer_detail` (
  `t_id` int(11) NOT NULL,
  `t_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `t_email` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `t_password` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `image` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `speciality` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `trainer_detail`
--

INSERT INTO `trainer_detail` (`t_id`, `t_name`, `t_email`, `t_password`, `image`, `speciality`) VALUES
(7, 'Hussnain', 'hussain@gmail.com', '1122', 'total-shape-TY_Ce5d2G-k-unsplash.jpg', 'CROSS EXPERT TRAINER'),
(8, 'Huzaifa', 'huzaifaarif1616@gmail.com', '4563', 'total-shape-wXBK9JrM0iU-unsplash.jpg', 'Byceps Expert');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(300) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `type` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `name`, `email`, `password`, `type`) VALUES
(1, 'Husnain', 'husnain123@gmail.com', '1122', 'admin'),
(12, 'Hussnain', 'hussain@gmail.com', '1122', 'trainer'),
(13, 'Huzaifa', 'huzaifaarif1616@gmail.com', '4563', 'trainer'),
(14, 'huzaifa', 'huzaifaarif1616@gmail.com', '1111', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assigntrainer`
--
ALTER TABLE `assigntrainer`
  ADD PRIMARY KEY (`at_id`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`con_id`);

--
-- Indexes for table `cpackages`
--
ALTER TABLE `cpackages`
  ADD PRIMARY KEY (`cpack_id`);

--
-- Indexes for table `fprogram`
--
ALTER TABLE `fprogram`
  ADD PRIMARY KEY (`fp_id`);

--
-- Indexes for table `plan_detail`
--
ALTER TABLE `plan_detail`
  ADD PRIMARY KEY (`plan_id`);

--
-- Indexes for table `trainer_detail`
--
ALTER TABLE `trainer_detail`
  ADD PRIMARY KEY (`t_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assigntrainer`
--
ALTER TABLE `assigntrainer`
  MODIFY `at_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `con_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cpackages`
--
ALTER TABLE `cpackages`
  MODIFY `cpack_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fprogram`
--
ALTER TABLE `fprogram`
  MODIFY `fp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `plan_detail`
--
ALTER TABLE `plan_detail`
  MODIFY `plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `trainer_detail`
--
ALTER TABLE `trainer_detail`
  MODIFY `t_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
