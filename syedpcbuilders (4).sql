-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2026 at 01:42 PM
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
-- Database: `syedpcbuilders`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `AdminID` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`AdminID`, `Name`, `Email`, `Password`) VALUES
(0, 'Rakin', 'syed10@gmail.com', 'xelpac'),
(1, 'Fuzzy', 'kabu10@gmail.com', 'xelpac');

-- --------------------------------------------------------

--
-- Table structure for table `ai`
--

CREATE TABLE `ai` (
  `BuildID` int(11) NOT NULL,
  `Build` varchar(200) NOT NULL,
  `Report` int(200) NOT NULL,
  `recommendations` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `builds`
--

CREATE TABLE `builds` (
  `BuildID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `BuildName` varchar(100) NOT NULL,
  `Components` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`Components`)),
  `TotalPrice` decimal(10,2) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `builds`
--

INSERT INTO `builds` (`BuildID`, `UserID`, `BuildName`, `Components`, `TotalPrice`, `CreatedAt`) VALUES
(1, 0, 'k23', '{\"Casing\":\"70006\",\"Graphics Card\":\"40008\",\"Monitor\":\"80005\",\"Motherboard\":\"10004\",\"Processor\":\"20005\",\"PSU\":\"50004\",\"Ram\":\"30007\",\"Storage\":\"50006\"}', 145499.00, '2026-01-02 15:57:35'),
(2, 0, 'k23', '{\"Casing\":\"70006\",\"Graphics Card\":\"40008\",\"Monitor\":\"80005\",\"Motherboard\":\"10004\",\"Processor\":\"20005\",\"PSU\":\"50004\",\"Ram\":\"30007\",\"Storage\":\"50006\"}', 145499.00, '2026-01-02 15:57:35'),
(3, 0, 'k23', '{\"Casing\":\"70006\",\"Graphics Card\":\"40008\",\"Monitor\":\"80005\",\"Motherboard\":\"10004\",\"Processor\":\"20005\",\"PSU\":\"50004\",\"Ram\":\"30007\",\"Storage\":\"50006\"}', 145499.00, '2026-01-02 15:57:35'),
(4, 0, 'k1', '{\"Casing\":\"70006\",\"Graphics Card\":\"40008\",\"Monitor\":\"80005\",\"Motherboard\":\"10004\",\"Processor\":\"20005\",\"PSU\":\"50004\",\"Ram\":\"30007\",\"Storage\":\"50006\"}', 145499.00, '2026-01-02 15:57:35'),
(5, 0, 'g3', '{\"Casing\":\"70006\",\"Graphics Card\":\"40005\",\"Monitor\":\"80006\",\"Motherboard\":\"10008\",\"Processor\":\"20004\",\"PSU\":\"50002\",\"Ram\":\"30007\",\"Storage\":\"60004\"}', 141500.00, '2026-01-02 15:57:35'),
(6, 0, 'g3', '{\"Casing\":\"70006\",\"Graphics Card\":\"40005\",\"Monitor\":\"80006\",\"Motherboard\":\"10008\",\"Processor\":\"20004\",\"PSU\":\"50002\",\"Ram\":\"30007\",\"Storage\":\"60004\"}', 141500.00, '2026-01-02 15:57:35'),
(7, 0, '45', '{\"Casing\":\"70008\",\"Graphics Card\":\"40006\",\"Monitor\":\"80002\",\"Motherboard\":\"10009\",\"Processor\":\"20005\",\"PSU\":\"50002\",\"Ram\":\"30005\",\"Storage\":\"60003\"}', 125900.00, '2026-01-02 15:57:35'),
(8, 0, '45', '{\"Casing\":\"70008\",\"Graphics Card\":\"40006\",\"Monitor\":\"80002\",\"Motherboard\":\"10009\",\"Processor\":\"20005\",\"PSU\":\"50002\",\"Ram\":\"30005\",\"Storage\":\"60003\"}', 125900.00, '2026-01-02 15:57:35'),
(9, 0, 'l0', '{\"Casing\":\"70009\",\"Graphics Card\":\"40003\",\"Monitor\":\"80001\",\"Motherboard\":\"10004\",\"Processor\":\"20003\",\"PSU\":\"50004\",\"Ram\":\"30005\",\"Storage\":\"60007\"}', 90500.00, '2026-01-02 15:58:37'),
(10, 0, 'f5', '{\"Casing\":\"70008\",\"Graphics Card\":\"40006\",\"Monitor\":\"80006\",\"Motherboard\":\"10001\",\"Processor\":\"20001\",\"PSU\":\"50003\",\"Ram\":\"30005\",\"Storage\":\"50006\"}', 91849.00, '2026-01-02 16:01:09'),
(11, 0, 'f6', '{\"Casing\":\"70009\",\"Graphics Card\":\"40009\",\"Monitor\":\"80010\",\"Motherboard\":\"10009\",\"Processor\":\"20004\",\"PSU\":\"50004\",\"Ram\":\"30003\",\"Storage\":\"60007\"}', 145000.00, '2026-01-02 16:02:36'),
(12, 0, 'l9', '{\"Casing\":\"70009\",\"Graphics Card\":\"40002\",\"Monitor\":\"80006\",\"Motherboard\":\"10004\",\"Processor\":\"20003\",\"PSU\":\"50003\",\"Ram\":\"30006\",\"Storage\":\"60001\"}', 101850.00, '2026-01-02 16:09:57'),
(13, 0, 'hhj', '{\"Casing\":\"70008\",\"Graphics Card\":\"40007\",\"Monitor\":\"80006\",\"Motherboard\":\"10004\",\"Processor\":\"20003\",\"PSU\":\"50007\",\"Ram\":\"30001\",\"Storage\":\"60004\"}', 111200.00, '2026-01-03 18:48:17'),
(14, 0, 'hhj', '{\"Casing\":\"70008\",\"Graphics Card\":\"40007\",\"Monitor\":\"80006\",\"Motherboard\":\"10004\",\"Processor\":\"20003\",\"PSU\":\"50007\",\"Ram\":\"30001\",\"Storage\":\"60004\"}', 111200.00, '2026-01-03 18:48:33'),
(15, 0, 'hhg', '{\"Casing\":\"70008\",\"Graphics Card\":\"40007\",\"Monitor\":\"80006\",\"Motherboard\":\"10004\",\"Processor\":\"20003\",\"PSU\":\"50007\",\"Ram\":\"30001\",\"Storage\":\"60004\"}', 111200.00, '2026-01-03 18:48:45'),
(16, 0, 'hhg', '{\"Casing\":\"70008\",\"Graphics Card\":\"40007\",\"Monitor\":\"80006\",\"Motherboard\":\"10004\",\"Processor\":\"20003\",\"PSU\":\"50007\",\"Ram\":\"30001\",\"Storage\":\"60004\"}', 111200.00, '2026-01-03 18:49:01');

-- --------------------------------------------------------

--
-- Table structure for table `compatibility`
--

CREATE TABLE `compatibility` (
  `CompID1` int(11) NOT NULL,
  `CompID2` int(11) NOT NULL,
  `BuildID` int(11) NOT NULL,
  `IsComp` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `components`
--

CREATE TABLE `components` (
  `ComponentID` int(11) NOT NULL,
  `ImageURL` varchar(255) NOT NULL,
  `Type` varchar(100) NOT NULL,
  `Brand` varchar(100) NOT NULL,
  `Model` varchar(100) NOT NULL,
  `Price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `components`
--

INSERT INTO `components` (`ComponentID`, `ImageURL`, `Type`, `Brand`, `Model`, `Price`) VALUES
(10001, 'uploads/1767343247_cover_cache_optimize-70.webp', 'Motherboard', 'MSI', 'H310M Intel', 8800),
(10002, 'uploads/1767343359_cover_cache_optimize-70 (1).webp', 'Motherboard', 'MSI', 'H610M-E PRO', 10200),
(10003, 'uploads/1767343404_cover_cache_optimize-70 (2).webp', 'Motherboard', 'MSI', 'B760M-E PRO Intel', 13000),
(10004, 'uploads/1767343481_h310m-m2-500x500.jpg', 'Motherboard', 'Gigabyte', 'H310M AMD', 9200),
(10005, '', 'Motherboard', 'Gigabyte', 'H610M HV3 AMD', 11000),
(10006, '', 'Motherboard', 'Gigabyte', 'B760M D3HP', 16000),
(10007, 'uploads/1767346366_cover_cache_optimize-70 (3).webp', 'Motherboard', 'Asus', 'A620M-K AM5 AMD', 11850),
(10008, '', 'Motherboard', 'Asus', 'B650M-F AM5 AMD', 14300),
(10009, '', 'Motherboard', 'Asus', 'B650M-A', 16900),
(20001, '', 'Processor', 'Intel', 'Core i3-10320', 11000),
(20002, '', 'Processor', 'Intel', 'CORE I3-13100', 16500),
(20003, '', 'Processor', 'Intel', 'CORE I5 12400F', 16500),
(20004, '', 'Processor', 'Intel', 'CORE I5-14600K', 26000),
(20005, '', 'Processor', 'Intel', 'Core i7-12700', 33800),
(20006, '', 'Processor', 'Intel', 'CORE I7-14700KF', 41300),
(30001, '', 'Ram', 'Netac', 'Shadow II 8GB DDR4 3200MHz', 3100),
(30002, '', 'Ram', 'Patriot', 'Viper Steel RGB 8GB DDR4 3600MHz', 7700),
(30003, '', 'Ram', 'Team', 'VULCAN RED 8GB DDR5 5200MHz', 11000),
(30004, '', 'Ram', 'Kingston', 'FURY Beast 8GB DDR5 5600Mhz', 11000),
(30005, '', 'Ram', 'Team', 'Delta RGB 8GB DDR5 6000MHz', 12000),
(30006, '', 'Ram', 'Kingston', 'FURY Renegade RGB 16GB DDR5 6400Mhz', 24000),
(30007, '', 'Ram', 'Team', 'Delta RGB 24GB DDR5 7600MHz CL36', 35000),
(40001, '', 'Graphics Card', 'Gigabyte', 'GT 1030 Low Profile D4 2GB DDR4', 9200),
(40002, '', 'Graphics Card', 'Gigabyte', 'Intel Arc A310 WINDFORCE 4G GDDR6', 14500),
(40003, '', 'Graphics Card', 'PELADN', 'RX 5500 8G GDDR6', 17900),
(40004, '', 'Graphics Card', 'Yeston', 'Radeon RX 6500 XT 4GB D6 GDDR6', 19500),
(40005, '', 'Graphics Card', 'ASUS', 'Dual Radeon RX 6500 XT V2 OC Edition 4GB GDDR6', 20000),
(40006, '', 'Graphics Card', 'MSI', 'GeForce RTX 3050 VENTUS 2X 6G OC GDDR6', 23900),
(40007, '', 'Graphics Card', 'Gigabyte', 'GeForce RTX 3050 OC Low Profile 6G GDDR6', 26200),
(40008, '', 'Graphics Card', 'Gunnir', 'Intel Arc A770 Tri 16G GDDR6', 33900),
(40009, '', 'Graphics Card', 'MSI', 'GeForce RTX 5050 8G SHADOW 2X OC 8GB GDDR6', 37500),
(50001, '', 'PSU', 'Huntkey', 'CP3000 300W', 2000),
(50002, '', 'PSU', 'Gamdias', 'AURA GP450 PRO 450W 80 Plus', 3100),
(50003, '', 'PSU', 'Antec', 'META V550 550W', 3650),
(50004, '', 'PSU', 'Gigabyte', 'P650SS 650W 80 Plus', 6100),
(50005, '', 'PSU', 'OCPC', 'ENERGIA BZ750 750W', 6200),
(50006, '', 'PSU', '1STPLAYER', 'ACK Silver 850W', 7199),
(50007, '', 'PSU', 'Antec', 'CSK 1000 PRO 1000W', 10900),
(50008, '', 'PSU', 'DeepCool', 'PN1200M 12000W', 18500),
(60001, '', 'Storage', 'Seagate', 'Barracuda 1TB', 6000),
(60002, '', 'Storage', 'Toshiba', 'P300 2TB', 10500),
(60003, '', 'Storage', 'Seagate', 'SkyHawk 4TB', 16500),
(60004, '', 'Storage', 'Seagate', 'Skyhawk 6TB', 20000),
(50005, '', 'Storage', 'OCPC', 'MFL-300 128GB', 2800),
(50006, '', 'Storage', 'Netac', 'N930E Pro 256GB', 3690),
(60007, '', 'Storage', 'Western Digital', 'Green SN350 500GB', 7000),
(60008, '', 'Storage', 'Netac', 'N535N 1TB', 10500),
(60009, '', 'Storage', 'ORICO', 'J-10 2TB', 17500),
(70001, '', 'Casing', 'Xtreme', 'M09 RGB', 1600),
(70002, '', 'Casing', 'MaxGreen', 'H6 M-ATX', 2399),
(70003, '', 'Casing', 'Monarch', 'GEN-Z X6 ARGB', 3000),
(70004, '', 'Casing', 'Antec', 'VCX100M ARGB M-ATX', 3300),
(70005, '', 'Casing', 'Xigmatek', 'Hero II Air 3F', 3800),
(70006, '', 'Casing', 'Gamdias', 'TALOS E3', 4100),
(70007, '', 'Casing', 'PC Power', 'Crystal Mesh V3 BK ATX', 5300),
(70008, '', 'Casing', 'DeepCool', 'CYCLOPS ARGB WH Mid Tower E-ATX', 6300),
(70009, '', 'Casing', 'Thermaltake', 'Divider 300 TG Air', 9000),
(80001, '', 'Monitor', 'MSI', 'PRO MP225 21.5\" 100Hz', 12800),
(80002, '', 'Monitor', 'BenQ', 'GW2283 21.5\" 60Hz', 13400),
(80003, '', 'Monitor', 'Acer', 'EK240Y P6 23.8\" 144Hz', 14700),
(80004, '', 'Monitor', 'Xiaomi', 'Redmi P27FBB-RA 27\" FHD 100Hz', 15500),
(80005, '', 'Monitor', 'Xiaomi', 'Redmi G24 23.8\" 240Hz', 16200),
(80006, '', 'Monitor', 'Asus', 'TUF Gaming VG249QE5A 23.8\" FHD 146Hz', 19000),
(80007, '', 'Monitor', 'GIGABYTE', 'G25F2 25\" 200Hz', 20500),
(80008, '', 'Monitor', 'Lenovo', 'Legion 25-10 24.5\" 320Hz', 25000),
(80009, '', 'Monitor', 'KOORUI', '34E6UC 34\" 165Hz WQHD Curved', 42500),
(80010, '', 'Monitor', 'ThunderRobot', 'ZQ27F210L 27 Inch Fast IPS 1440p 210Hz', 31500);

-- --------------------------------------------------------

--
-- Table structure for table `mybuilds`
--

CREATE TABLE `mybuilds` (
  `BuildID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `BuildName` varchar(100) NOT NULL,
  `Components` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`Components`)),
  `TotalPrice` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prebuiltpcs`
--

CREATE TABLE `prebuiltpcs` (
  `BuildID` int(11) NOT NULL,
  `AdminID` int(11) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `CPU` varchar(50) NOT NULL,
  `GPU` varchar(50) NOT NULL,
  `RAM` varchar(50) NOT NULL,
  `Storage` varchar(50) NOT NULL,
  `Motherboard` varchar(50) NOT NULL,
  `Casing` varchar(50) NOT NULL,
  `Price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prebuiltpcs`
--

INSERT INTO `prebuiltpcs` (`BuildID`, `AdminID`, `Name`, `CPU`, `GPU`, `RAM`, `Storage`, `Motherboard`, `Casing`, `Price`) VALUES
(1, 0, 'Budget Gamer', 'AMD Ryzen 5 5500', 'Radeon Rx 7600', '16GB DDR4 3200MHz', '500GB NVMe SSD', 'B550 Micro-ATX', 'Thermaltake Versa H18', 56000),
(2, 0, 'Mid-Range Powerhouse', 'Intel Core i5-14400F', 'RTX 4060 Ti 8GB\'', '32GB DDR5 5600MHz', '1TB NVMe Gen4 SSD', 'B760 ATX', 'NZXT H510', 118000),
(3, 0, 'High-End Beast', 'Ryzen 7 7800X3D', 'RTX 4080 Super 16GB', '32GB DDR5 6000MHz', '2TB NVMe Gen4 SSD', 'X670E ATX', 'Lian Li Lancool III', 246000);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `Password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `Name`, `Email`, `Password`) VALUES
(1, 'kenzo', 'kabbo1@gmail.com', 'xelpac'),
(2, 'syed', 'syed1@gmail.com', 'xelpac');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`AdminID`);

--
-- Indexes for table `builds`
--
ALTER TABLE `builds`
  ADD PRIMARY KEY (`BuildID`);

--
-- Indexes for table `mybuilds`
--
ALTER TABLE `mybuilds`
  ADD PRIMARY KEY (`BuildID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `builds`
--
ALTER TABLE `builds`
  MODIFY `BuildID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
