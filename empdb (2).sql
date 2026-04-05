-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 18, 2025 at 03:28 PM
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
-- Database: `empdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `id` int(11) NOT NULL,
  `email` tinytext CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `password` longtext CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`id`, `email`, `password`) VALUES
(1, 'admin', 'Admin12@');

-- --------------------------------------------------------

--
-- Table structure for table `allow`
--

CREATE TABLE `allow` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `nid` varchar(100) NOT NULL,
  `startdate` date NOT NULL,
  `enddate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `allow`
--

INSERT INTO `allow` (`id`, `name`, `nid`, `startdate`, `enddate`) VALUES
(8, 'ဦးသန့်', '၅/ခမစ(နိုင်)၂၃၄၅၇၆', '2024-01-15', '2024-02-15'),
(11, 'ဒေါ််မို့မို့သန့်', '၉/ခမစ(နိုင်)၀၀၆၃၂၂', '2024-01-01', '2024-01-31'),
(12, 'ဦးသန့်', '၅/ခမစ(နိုင်)၂၃၄၅၇၆', '2024-03-16', '2024-04-16'),
(13, 'ဒေါ််မို့မို့သန့်', '၉/ခမစ(နိုင်)၀၀၆၃၂၂', '2024-02-01', '2024-02-29'),
(18, '‌ဒေါ်ယု', '၅/မရန(နိုင်)၁၆၀၉၄၈', '2022-06-01', '2022-06-30'),
(22, '‌ဒေါ်ယု', '၅/မရန(နိုင်)၁၆၀၉၄၈', '2024-02-14', '2024-03-14');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `name` varchar(100) NOT NULL,
  `nid` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `firstposition` varchar(100) NOT NULL,
  `firstsalary` varchar(200) NOT NULL,
  `firstdate` date NOT NULL,
  `lastposition` varchar(100) NOT NULL,
  `lastsalary` varchar(100) NOT NULL,
  `lastdate` date NOT NULL,
  `currentsalary` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`name`, `nid`, `date`, `firstposition`, `firstsalary`, `firstdate`, `lastposition`, `lastsalary`, `lastdate`, `currentsalary`) VALUES
('ဦးဇော်ခင်', '၁၁/ကတန(နိုင်)၀၇၀၂၂၆', '1966-01-23', 'ဦးစီးအရာရှိ', '80000-2000-90000', '2007-03-26', 'ဌာနမှူး(စီမံ)', '341000-4000-361000', '2022-02-22', 345000),
('‌ဒေါ်နှင်း', '၅/ကဘလ(နိုင်)၂၆၀၆၂၁', '1966-09-30', 'နည်းပြ', '50000-1000-55000', '1991-11-18', 'ဒုတိယပါမောက္ခချုပ်', '418000-4000-438000', '2021-05-13', 422000),
('‌ဒေါ်ယု', '၅/မရန(နိုင်)၁၆၀၉၄၈', '1986-09-21', 'နည်းပြ', '33000-1000-38000', '2004-10-01', 'ကထိက', '308000-4000-328000', '2021-01-20', 312000);

-- --------------------------------------------------------

--
-- Table structure for table `increase`
--

CREATE TABLE `increase` (
  `id` int(11) NOT NULL,
  `nid` varchar(100) DEFAULT NULL,
  `first` date DEFAULT NULL,
  `second` date DEFAULT NULL,
  `third` date DEFAULT NULL,
  `fourth` date DEFAULT NULL,
  `fifth` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `increase`
--

INSERT INTO `increase` (`id`, `nid`, `first`, `second`, `third`, `fourth`, `fifth`) VALUES
(69, '၁၁/ကတန(နိုင်)၀၇၀၂၂၆', '2024-02-22', NULL, NULL, NULL, NULL),
(70, '၅/ခမစ(နိုင်)၂၃၄၅၇၆', '2023-06-15', NULL, NULL, NULL, NULL),
(74, '၅/မရန(နိုင်)၁၆၀၉၄၈', '2023-02-20', '2025-03-20', NULL, NULL, NULL),
(75, '၉/ခမစ(နိုင်)၀၀၆၃၂၂', '2023-06-15', '2025-08-15', NULL, NULL, NULL),
(76, '၅/ကဘလ(နိုင်)၂၆၀၆၂၁', '2023-05-13', '2025-05-13', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `salary`
--

CREATE TABLE `salary` (
  `id` int(11) NOT NULL,
  `position` varchar(100) NOT NULL,
  `salaryrange` varchar(100) NOT NULL,
  `salary` double NOT NULL,
  `increase` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary`
--

INSERT INTO `salary` (`id`, `position`, `salaryrange`, `salary`, `increase`) VALUES
(2, 'ပါမောက္ခချုပ်', '500000', 500000, 0),
(3, 'ဒုတိယပါမောက္ခချုပ်', '418000-4000-438000', 418000, 4000),
(4, 'ကထိက', '308000-4000-328000', 308000, 4000),
(5, 'ဌာနမှူး(စီမံ)', '341000-4000-361000', 341000, 4000),
(6, 'ပါမောက္ခ', '374000-4000-394000', 374000, 4000),
(7, 'ရုံးအုပ်', '234000-2000-244000', 234000, 2000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminlogin`
--
ALTER TABLE `adminlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `allow`
--
ALTER TABLE `allow`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`nid`);

--
-- Indexes for table `increase`
--
ALTER TABLE `increase`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary`
--
ALTER TABLE `salary`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminlogin`
--
ALTER TABLE `adminlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `allow`
--
ALTER TABLE `allow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `increase`
--
ALTER TABLE `increase`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `salary`
--
ALTER TABLE `salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
