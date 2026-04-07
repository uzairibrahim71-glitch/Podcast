-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 11:10 AM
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
-- Database: `podcasttmingle`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `password` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'Khulaid', 'khulaid@gmail.com', 'Khulaid123');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `message` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `message`) VALUES
(3, 'Kamran Ali', 'kamran@gmail.com', 'This is demo content just for checking purpose. Thank You.');

-- --------------------------------------------------------

--
-- Table structure for table `infopodcast`
--

CREATE TABLE `infopodcast` (
  `id` int(11) NOT NULL,
  `name` varchar(500) NOT NULL,
  `country` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `phone` varchar(500) NOT NULL,
  `socials` varchar(500) NOT NULL,
  `expertise` varchar(500) NOT NULL,
  `career` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `infopodcast`
--

INSERT INTO `infopodcast` (`id`, `name`, `country`, `email`, `phone`, `socials`, `expertise`, `career`) VALUES
(1, 'Khulaid', 'Pakistan', 'khulaid@gmail.com', '090078601', 'https://elevoratech.us/', '', ''),
(2, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '56757575675', 'https://elevoratech.us/', 'Entrepreneurship', 'gtyjhtj'),
(3, 'Komal Khan', 'Pakistan', 'komal@gmail.com', '0900988877', 'https://elevoratech.us/', 'Entrepreneurship', 'ghjgjgh'),
(4, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '0900988877', 'https://elevoratech.us/', 'Aviculture', 'fghfghfg'),
(5, 'thrh tryhr', 'fthr', 'uzairibrahim71@gmail.com', '56756756757', 'https://elevoratech.us/', 'Aviculture', 'rthrhrhr'),
(6, 'regregeg', 'fdgdfg', 'uzairibrahim71@gmail.com', '56757575675', 'https://elevoratech.us/', 'Entrepreneurship', 'ergeg'),
(7, 'Uzair Ibrahim', 'fdgdfg', 'uzairibrahim71@gmail.com', '56757575675', 'https://elevoratech.us/', 'Veterinary / Pet Care', 'rthrhrth rthyrhrhtyr'),
(8, 'trhrh', 'Indonesia', 'uzairibrahim71@gmail.com', '0900988877', 'https://elevoratech.us/', 'Marketing', 'rthrhrh rthrhrthrth'),
(9, 'Uzair Ibrahim', 'Maldives', 'uzairibrahim71@gmail.com', '+960 5665656', 'https://elevoratech.us/', 'Marketing', 'reetert rthyr'),
(10, 'dfgdf', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3444545455', 'https://elevoratech.us/', 'Marketing', 'fdgdgdg'),
(11, 'Talha Party', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3443434566', 'https://elevoratech.us/', 'Marketing', 'This is a demo content'),
(12, 'Khuzaima Attari Qadri Al Madani Chisti', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3443434566', 'https://elevoratech.us/', 'Aviculture', 'This is demo content..'),
(13, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3444545455', 'https://elevoratech.us/', 'Marketing', 'cvxgvj hyt'),
(14, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3444545455', 'https://elevoratech.us/', 'Marketing', 'cvxgvj hyt'),
(15, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3444545455', 'https://elevoratech.us/', 'Entrepreneurship', 'cvxgvj hyt'),
(16, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3444545455', 'https://elevoratech.us/', 'Aviculture', 'cvxgvj hyt'),
(17, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3444545455', 'https://elevoratech.us/', 'Aviculture', 'cvxgvj hyt'),
(18, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3444545455', 'https://elevoratech.us/', 'Marketing', 'grtgrh rte'),
(19, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3443434558', 'https://elevoratech.us/', 'Marketing', 'hfhfthf rtyhrht'),
(20, 'Uzair Ibrahim', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3443434558', 'https://elevoratech.us/', 'Marketing', 'hfhfthf rtyhrht'),
(21, 'Ali Khan', 'Pakistan', 'ali@gmail.com', '+92 3443434344', 'https://elevoratech.us/', 'Marketing', 'sdfsdgfds drgrehgrthg'),
(24, 'Adeel', 'Pakistan', 'uzairibrahim71@gmail.com', '+92 3443434566', 'elevoratech.us', 'Veterinary / Pet Care', 'For testing pupose.'),
(25, 'Kamran Ali', 'Pakistan', 'kamran@gmail.com', '+92 3443434544', 'elevoratech.us', 'Aviculture', 'This is demo content just for checking. Thank you.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `infopodcast`
--
ALTER TABLE `infopodcast`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `infopodcast`
--
ALTER TABLE `infopodcast`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
