-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2025 at 07:32 AM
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
-- Database: `homenursing_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `card_last4` int(11) NOT NULL,
  `expiry_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user` varchar(100) NOT NULL,
  `nurse` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `card_last4`, `expiry_date`, `created_at`, `user`, `nurse`, `service_id`, `status`) VALUES
(7, 7654, '2025-08-16', '2025-08-08 09:12:25', '8', 9, 4, 'Completed'),
(8, 9065, '2025-08-29', '2025-08-08 09:09:22', '10', 8, 2, 'In Progress'),
(9, 2345, '2025-08-27', '2025-08-08 07:33:24', '8', 5, 3, 'Completed'),
(10, 9654, '2025-07-22', '2025-08-08 09:13:08', '9', 9, 4, 'In Progress'),
(11, 9065, '2025-08-04', '2025-08-08 09:13:06', '9', 9, 4, 'Completed'),
(12, 9654, '2025-08-28', '2025-08-11 09:24:06', '11', 9, 4, 'Completed'),
(13, 4321, '2025-07-16', '2025-08-08 09:56:14', '9', 10, 7, 'Completed'),
(14, 8765, '2025-08-12', '2025-08-09 05:21:08', '6', 10, 5, 'Completed'),
(15, 9654, '2025-08-16', '2025-08-11 10:51:32', '6', 9, 4, 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `reply` text NOT NULL,
  `Userid` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `message`, `reply`, `Userid`) VALUES
(1, 'archa', 'hghejdhfjrhfvg', 'thhtfgg', 'miya@gmail.com'),
(2, 'archa', 'hghejdhfjrhfvg', 'nil', 'miya@gmail.com'),
(3, 'haritha', 'tyhyh', 'nil', 'miya@gmail.com'),
(4, 'arathi', 'tgth', 'frgrfg', 'miya@gmail.com'),
(5, 'archana', 'jinhuhnu', 'nil', 'miya@gmail.com'),
(8, 'sreshta', 'good ', 'thank you', 'sreshta@gmail.com'),
(9, 'miya', 'well response', 'thank you', 'miya@gmail.com'),
(10, 'keerthi', 'good', 'thankyou', 'keerthi@gmail.com'),
(11, 'surya', 'well response', 'thank you', 'surya@gmail.com'),
(17, 'sreshta', 'hb hgd', 'nil', ''),
(18, 'sreshta', 'hb hgd', 'nil', ''),
(19, 'keerthi', 'well response', 'thank you', 'keerthi@gmail.com'),
(20, 'surya', 'good', 'thankyou', 'surya@gmail.com'),
(21, 'miya', 'well response', 'THANKYOU', 'miya@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `nurseregister`
--

CREATE TABLE `nurseregister` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `qualification` varchar(100) NOT NULL,
  `experience` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nurseregister`
--

INSERT INTO `nurseregister` (`id`, `name`, `address`, `qualification`, `experience`, `email`, `mobile`, `username`, `password`, `status`) VALUES
(1, 'devu', 'devi vilasam', 'mba', '2', 'devi@gmaqil.com', '9945132674', 'devi1', 'devi1', 'pending'),
(5, 'neelima m', 'neelima vilasam', 'BSE', '4 YEAR', 'neelima@gmail.com', '7654217899', 'neelima1', 'neelima', 'Approve'),
(7, 'meenu', 'meenu vilasam', 'BSE', '2', 'meenu@gmail.com', '5645321899', 'meenu1', 'meenu1', 'Approve'),
(8, 'meenakshi A', 'meenakshi vilasam', 'BSE', '5', 'meenakshi@gmail.com', '7511129429', 'meenakshi1', 'meenakski1', 'Approve'),
(9, 'archana ', 'archana vilasam', 'BSE', '4 YEAR', 'archana@gmail.com', '9945132674', 'archana', 'archana', 'Approve'),
(10, 'Haritha', 'haritha vilasam', 'BSE', '1', 'haritha@gmail.com', '9945132674', 'haritha', 'haritha', 'Approve');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Address` varchar(50) NOT NULL,
  `Pin` int(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Mobile` varchar(50) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `status` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `Name`, `Address`, `Pin`, `Email`, `Mobile`, `Password`, `status`) VALUES
(3, 'sreelatha', 'sree vilasam', 987653, 'sreelatha@gmail.com', '3276543245', '123', 'Reject'),
(4, 'haritha', 'haritha vilasam', 897643, 'haritha@gmail.com', '9943267898', '12367', 'Reject'),
(6, 'miya A', 'miya vilasam', 876523, 'miya@gmail.com', '9876345213', 'miya', 'Approve'),
(7, 'karthika', 'karthika vilasam', 897654, 'karthika@gmail.com', '9856432123', 'karthika', 'Approve'),
(8, 'sreshta ', 'sreshta vilasam', 876523, 'sreshta@gmail.com', '8954236789', 'sreshta', 'Approve'),
(9, 'keerthi', 'keerthi vilasam', 984323, 'keerthi@gmail.com', '7654237809', 'keerthi', 'Approve'),
(10, 'surya', 'surya vilasam', 986545, 'surya@gmail.com', '3456234567', 'surya', 'Approve'),
(11, 'sreeja', 'sreeja vilasam', 34566, 'sreeja@gmail.com', '9945132665', 'sreeja', 'Approve');

-- --------------------------------------------------------

--
-- Table structure for table `serviceregister`
--

CREATE TABLE `serviceregister` (
  `id` int(11) NOT NULL,
  `service` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `description` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `serviceregister`
--

INSERT INTO `serviceregister` (`id`, `service`, `price`, `description`) VALUES
(2, 'Palliative Care', '4500', 'Palliative Care is specialized medical support for'),
(3, 'Blood Test Collection', '200', 'Blood Test Collection is a convenient diagnostic s'),
(4, 'Wellness Support Services', '5678', 'Wellness Support Services is a dedicated departmen'),
(5, 'Family Planning', '25000', 'Lorem ipsum dolor sit amet consectetur adipisicing'),
(6, ' Prevention', '5500', 'Lorem ipsum dolor sit amet consectetur adipisicing'),
(7, ' Flu Shots', '567', 'Lorem ipsum dolor sit amet consectetur adipisicing');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

CREATE TABLE `tbl_login` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `usertype` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`id`, `username`, `password`, `usertype`, `status`) VALUES
(1, 'admin', 'admin', 'admin', 'Approve');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user` (`user`),
  ADD KEY `nurse` (`nurse`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nurseregister`
--
ALTER TABLE `nurseregister`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `serviceregister`
--
ALTER TABLE `serviceregister`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_login`
--
ALTER TABLE `tbl_login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `nurseregister`
--
ALTER TABLE `nurseregister`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `serviceregister`
--
ALTER TABLE `serviceregister`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_login`
--
ALTER TABLE `tbl_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
