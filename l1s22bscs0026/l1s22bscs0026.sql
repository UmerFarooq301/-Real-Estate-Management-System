-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2025 at 03:02 PM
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
-- Database: `l1s22bscs0026`
--

-- --------------------------------------------------------

--
-- Table structure for table `recordtable`
--

CREATE TABLE `recordtable` (
  `rid` int(11) NOT NULL,
  `pname` text NOT NULL,
  `dateofpurchase` date NOT NULL,
  `totalamount` int(50) NOT NULL,
  `duration` date NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recordtable`
--

INSERT INTO `recordtable` (`rid`, `pname`, `dateofpurchase`, `totalamount`, `duration`, `user_id`) VALUES
(1, 'kashmir hostel', '2022-12-12', 12000, '2027-12-12', NULL),
(5, 'cafe 24/7', '2024-02-02', 120000, '2029-12-12', 12),
(12, 'awan house', '2017-06-01', 12000012, '0000-00-00', NULL),
(13, 'ayan house', '2020-02-02', 12000000, '0000-00-00', NULL),
(14, 'muneeb house', '2017-01-12', 1200000012, '0000-00-00', 1),
(15, 'room2', '2024-02-02', 120000, '2028-02-02', 1),
(17, 'fdsklafjds', '2028-02-02', 2147483647, '2042-02-02', 13),
(20, 'shani house', '2015-12-12', 1111000000, '2029-02-02', 10),
(21, 'cfe 5g', '2015-02-02', 120032000, '2050-03-03', 10),
(22, 'ayans house2', '2029-02-02', 40000, '2050-02-02', 10),
(23, 'plot', '2019-02-02', 20000, '2040-02-02', 10),
(24, 'aqib town', '2018-12-09', 1200000000, '2080-12-12', 10),
(25, 'DHA plot1', '2012-02-21', 10000000, '2029-02-18', 10),
(26, 'DHA', '2025-04-19', 120000, '2025-04-29', 16);

-- --------------------------------------------------------

--
-- Table structure for table `soldrecordtable`
--

CREATE TABLE `soldrecordtable` (
  `sid` int(11) NOT NULL,
  `dateofpurchase` date NOT NULL,
  `dateofsale` date NOT NULL,
  `pname` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `totalsellingamount` int(50) NOT NULL,
  `recievedamount` int(50) NOT NULL,
  `remainingamount` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soldrecordtable`
--

INSERT INTO `soldrecordtable` (`sid`, `dateofpurchase`, `dateofsale`, `pname`, `user_id`, `totalsellingamount`, `recievedamount`, `remainingamount`) VALUES
(1, '2023-12-31', '2024-12-12', 'town', 0, 12000, 1200, 10800),
(2, '2024-01-12', '2025-02-02', 'ali house', 0, 10000, 200, 9800),
(3, '2012-12-31', '2024-12-02', 'staywell', 0, 1200000, 120000, 1080000),
(4, '2012-12-31', '2024-02-02', 'staywell', 0, 1200000, 12000, 1188000),
(5, '2022-02-02', '2024-02-02', 'aleem house', 0, 12000, 120, 11880),
(6, '2024-02-02', '2024-02-05', 'park view hostel', 0, 120000000, 12000000, 108000000),
(7, '2023-02-02', '2024-02-02', 'karim house', 0, 120000, 1200, 118800),
(8, '2011-02-10', '2024-02-02', 'dmart', 0, 200000000, 200000000, 0),
(9, '2023-02-02', '2025-02-02', 'kdshfdksalhfdjks', 10, 120000, 12000, 108000),
(10, '2024-02-02', '2029-02-02', 'umer house', 13, 1200000, 12000, 1188000),
(11, '2027-02-02', '2024-02-02', 'fdsafdshjk', 10, 1200000, 12000, 1188000);

-- --------------------------------------------------------

--
-- Table structure for table `t2`
--

CREATE TABLE `t2` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `username` text NOT NULL,
  `email` varchar(30) NOT NULL,
  `phonenumber` int(11) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t2`
--

INSERT INTO `t2` (`id`, `name`, `username`, `email`, `phonenumber`, `password`) VALUES
(1, 'm', 'muneeb', 'muneebalimarwat@gmail.com', 12312, '123'),
(2, 'm', 'm1', 'sdfsas@gmail.com', 98989, '12'),
(3, 'm', 'm1', 'sdfsas@gmail.com', 98989, '12'),
(4, 'ali ahmad', 'ali123', 'ali@gmail.com', 12321, '3214321'),
(5, 'ali ahmad', 'ali123', 'ali@gmail.com', 12321, '3214321'),
(6, 'ali ahmad', 'ali123', 'ali@gmail.com', 12321, '3214321'),
(7, 'm', '1', '1@gmail.com', 123, '1'),
(8, 'ali ahmad   ', 'ali123', 'ali@gmail.com', 123, '1'),
(10, 'Muneeb Ali', 'muneeb789', 'alimarwat@gmail.com', 12908754, 'muneeb@'),
(11, 'usama', 'usama123', 'usama@gmail.com', 12312312, 'mm'),
(12, 'muneeb', 'khan123', 'khan123@gmail.com', 1232132, 'mm'),
(13, 'umer', 'umer123', 'umer@gmail.com', 1232131, 'mm'),
(14, 'Ahsan', 'Ahsan Khalid', 'Ahsan@gmail.com', 2147483647, 'AH'),
(15, 'Nabeel', 'Nabeel Ahmed', 'N@gmail.com', 2147483647, 'N123'),
(16, 'Kashif', 'Kashif Ahmed', 'Kashif@gmail.com', 2147483647, 'Kashif123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `recordtable`
--
ALTER TABLE `recordtable`
  ADD PRIMARY KEY (`rid`);

--
-- Indexes for table `soldrecordtable`
--
ALTER TABLE `soldrecordtable`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `t2`
--
ALTER TABLE `t2`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `recordtable`
--
ALTER TABLE `recordtable`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `soldrecordtable`
--
ALTER TABLE `soldrecordtable`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `t2`
--
ALTER TABLE `t2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
