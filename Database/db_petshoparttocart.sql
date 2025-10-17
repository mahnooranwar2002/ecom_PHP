-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2024 at 03:32 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_petshoparttocart`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `status` varchar(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `name`, `email`, `password`, `status`) VALUES
(1, 'admin', 'admin@gmail.com', '123', '1'),
(2, 'zainab1', 'admin2@gmail.com', '0', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_checkout`
--

CREATE TABLE `tbl_checkout` (
  `id` int(11) NOT NULL,
  `picture` varchar(250) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_checkout`
--

INSERT INTO `tbl_checkout` (`id`, `picture`, `name`, `price`, `quantity`, `amount`) VALUES
(26, 'images/product-1.png', 'product 101', '450', 1, 450),
(27, 'images/product-4.png', 'product 104', '550', 1, 550),
(28, 'images/product-3.png', 'product 103', '550', 1, 550),
(29, 'images/product-1.png', 'product 105', '650', 1, 650),
(30, 'images/product-4.png', 'product 107', '650', 1, 650);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_conatct`
--

CREATE TABLE `tbl_conatct` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_conatct`
--

INSERT INTO `tbl_conatct` (`id`, `name`, `email`, `subject`, `message`) VALUES
(1, 'abc', 'anwarmahnoor2002@gmail.com', 'gg', 'f');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_products`
--

CREATE TABLE `tbl_products` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `price` int(11) NOT NULL,
  `picture` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_products`
--

INSERT INTO `tbl_products` (`id`, `name`, `price`, `picture`) VALUES
(5, 'product 101', 450, 'images/product-1.png'),
(6, 'product 102', 500, 'images/product-2.png'),
(7, 'product 103', 550, 'images/product-3.png'),
(9, 'product 104', 550, 'images/product-4.png'),
(10, 'product 105', 650, 'images/product-1.png'),
(11, 'product 107', 650, 'images/product-4.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `email` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `username`, `password`, `status`, `email`) VALUES
(1, 'mahnoord', '1234', 1, 'mah@gmail.com'),
(38, 'mahnoor', '232', 1, 'a@gmail.com'),
(39, 'ali', '1234', 1, 'ali@gmail.com'),
(40, 'shoaib', '123', 1, 'shoaib@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_userdetails`
--

CREATE TABLE `tbl_userdetails` (
  `id` int(11) NOT NULL,
  `username` varchar(20) DEFAULT NULL,
  `email` varchar(40) DEFAULT NULL,
  `phone` int(11) DEFAULT NULL,
  `address` varchar(50) NOT NULL,
  `payment` varchar(250) NOT NULL,
  `productsdetails` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_userdetails`
--

INSERT INTO `tbl_userdetails` (`id`, `username`, `email`, `phone`, `address`, `payment`, `productsdetails`) VALUES
(6, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(7, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(8, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(9, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(11, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(12, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(13, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(14, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1)'),
(15, 'shoaib', 'ali@gmail.com', 987, 'j', 'bank', 'product 2(1), product 6(5), product 4(1), product '),
(16, 'mahnoor', 'mah@gmail.com', 987654321, 'alfalah E  house # 30 malir, malir kacrachi .', 'bank', 'product 2(1), product 6(5), product 4(1), product '),
(17, 'muzzamil', 'muzaamil@gmail.com', 456789, 'asss', 'cash', 'product 2(1), product 6(5), product 4(1), product '),
(18, 'e', 'e@gmail,com', 344, 'sd', 'cash', 'product 2(1), product 6(5), product 4(1), product 3(1)'),
(19, 'dd', 'ddd', 5677, 'ddd', 'cash', 'product 2(1), product 6(5), product 4(1), product 3(1)'),
(20, 'dd', 'ddd', 5677, 'ddd', 'cash', 'product 2(1), product 6(5), product 4(1), product 3(1)'),
(21, 'dd', 'ddd', 5677, 'ddd', 'cash', 'product 2(1), product 6(5), product 4(1), product 3(1)'),
(22, 'sss', 'ss', 234566, 'sdd', 'cash', 'product 2(1), product 6(5), product 4(1), product 3(1)'),
(23, 'mahnoor', 'mahnoor@gmail.com', 2147483647, 'alajalaja', 'cash', 'product 101(1), product 104(1), product 103(1)'),
(24, 'Muzammil', 'm@gmail.com', 987, 'society bilal 2020', 'cash', 'product 101(1), product 104(1), product 103(1)');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_wishlist`
--

CREATE TABLE `tbl_wishlist` (
  `id` int(11) NOT NULL,
  `picture` varchar(250) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_wishlist`
--

INSERT INTO `tbl_wishlist` (`id`, `picture`, `name`, `price`, `quantity`, `amount`) VALUES
(11, 'images/product-3.png', 'product 103', 550, 1, 550);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_checkout`
--
ALTER TABLE `tbl_checkout`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_conatct`
--
ALTER TABLE `tbl_conatct`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_products`
--
ALTER TABLE `tbl_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_userdetails`
--
ALTER TABLE `tbl_userdetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_wishlist`
--
ALTER TABLE `tbl_wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_checkout`
--
ALTER TABLE `tbl_checkout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_conatct`
--
ALTER TABLE `tbl_conatct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_products`
--
ALTER TABLE `tbl_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tbl_userdetails`
--
ALTER TABLE `tbl_userdetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_wishlist`
--
ALTER TABLE `tbl_wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
