-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 10:05 PM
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
-- Database: `inventorymanagementdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblcategory`
--

CREATE TABLE `tblcategory` (
  `categoryid` int(11) NOT NULL,
  `categoryname` varchar(15) NOT NULL,
  `categorydescription` text DEFAULT NULL,
  `iscategoryactive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcategory`
--

INSERT INTO `tblcategory` (`categoryid`, `categoryname`, `categorydescription`, `iscategoryactive`) VALUES
(15, 'Electronics', 'Items that use electricity to work', 1),
(16, 'Stationery', 'different stationary materials used in everyday work', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblitem`
--

CREATE TABLE `tblitem` (
  `itemid` int(11) NOT NULL,
  `itemname` varchar(25) NOT NULL,
  `reorderlevel` float NOT NULL,
  `itemdescription` text DEFAULT NULL,
  `unitid` int(11) NOT NULL,
  `categoryid` int(11) NOT NULL,
  `isitemactive` tinyint(1) NOT NULL,
  `itemaverageprice` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblitem`
--

INSERT INTO `tblitem` (`itemid`, `itemname`, `reorderlevel`, `itemdescription`, `unitid`, `categoryid`, `isitemactive`, `itemaverageprice`) VALUES
(17, 'Laptop', 10, 'ordinary laptop computers', 12, 15, 1, 20000),
(18, 'Paper', 5, 'normal A4 size white papers', 11, 16, 1, 500),
(21, 'Pen', 20, 'black ink pens encapsulated in packs, each package contains 12 pieces', 13, 16, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblrequisition`
--

CREATE TABLE `tblrequisition` (
  `requisitionid` int(11) NOT NULL,
  `requisitionstatus` varchar(15) NOT NULL CHECK (`requisitionstatus` in ('pending','approved','rejected')),
  `createdattime` datetime DEFAULT NULL,
  `approvedattime` datetime DEFAULT NULL,
  `requestedbyuserid` int(11) NOT NULL,
  `approvedbyuserid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblrequisitiondetail`
--

CREATE TABLE `tblrequisitiondetail` (
  `requisitiondetailid` int(11) NOT NULL,
  `quantityrequested` float NOT NULL,
  `requisitionid` int(11) NOT NULL,
  `itemid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblrole`
--

CREATE TABLE `tblrole` (
  `roleid` int(11) NOT NULL,
  `rolename` varchar(20) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblrole`
--

INSERT INTO `tblrole` (`roleid`, `rolename`, `description`) VALUES
(1, 'Admin', 'Administerator with full access'),
(2, 'Storeman', 'Storeman with limited privilages & limited access');

-- --------------------------------------------------------

--
-- Table structure for table `tblstockbalnce`
--

CREATE TABLE `tblstockbalnce` (
  `balanceid` int(11) NOT NULL,
  `quantity` double NOT NULL,
  `lastupdated` timestamp NULL DEFAULT NULL,
  `itemid` int(11) NOT NULL,
  `storeid` int(11) NOT NULL,
  `itemtotalprice` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblstockbalnce`
--

INSERT INTO `tblstockbalnce` (`balanceid`, `quantity`, `lastupdated`, `itemid`, `storeid`, `itemtotalprice`) VALUES
(7, 9, NULL, 17, 8, 180000),
(8, 15, NULL, 18, 8, 7500);

-- --------------------------------------------------------

--
-- Table structure for table `tblstocktransaction`
--

CREATE TABLE `tblstocktransaction` (
  `transactionid` int(11) NOT NULL,
  `transactiontype` varchar(10) NOT NULL CHECK (`transactiontype` in ('stockin','stockout')),
  `reference` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `quantity` double NOT NULL,
  `transactiondate` timestamp NULL DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `storeid` int(11) NOT NULL,
  `itemid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblstocktransaction`
--

INSERT INTO `tblstocktransaction` (`transactionid`, `transactiontype`, `reference`, `remarks`, `quantity`, `transactiondate`, `userid`, `storeid`, `itemid`) VALUES
(4, 'stockin', 'Abegaz Electronics Shop', 'dell laptops', 10, NULL, 16, 8, 17),
(5, 'stockin', 'Adot Internet Cafe', 'we received 15 kilogram of white A4 sized papers each kilogram costing about 500 birr', 15, NULL, 21, 8, 18),
(8, 'stockout', 'To Finance Office', 'needed because new finance employees have been added', 2, NULL, 21, 8, 17),
(9, 'stockin', 'returned from finance office', 'the new two employees are gone', 2, NULL, 21, 8, 17),
(10, 'stockout', 'To Finance Office', 'one of the employees that had left have returned', 1, NULL, 16, 8, 17);

-- --------------------------------------------------------

--
-- Table structure for table `tblstocktransfer`
--

CREATE TABLE `tblstocktransfer` (
  `transferid` int(11) NOT NULL,
  `transferdate` datetime DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `tostoreid` int(11) NOT NULL,
  `fromstoreid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblstocktransferdetail`
--

CREATE TABLE `tblstocktransferdetail` (
  `transferdetailid` int(11) NOT NULL,
  `quantity` float NOT NULL,
  `transferid` int(11) NOT NULL,
  `itemid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblstore`
--

CREATE TABLE `tblstore` (
  `storeid` int(11) NOT NULL,
  `storename` varchar(25) NOT NULL,
  `storelocation` varchar(15) DEFAULT NULL,
  `isstoreactive` tinyint(1) DEFAULT NULL,
  `storedescription` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblstore`
--

INSERT INTO `tblstore` (`storeid`, `storename`, `storelocation`, `isstoreactive`, `storedescription`) VALUES
(8, 'Main Store', 'Addis Ababa Com', 1, 'the largest store in our possession');

-- --------------------------------------------------------

--
-- Table structure for table `tblstoreassignment`
--

CREATE TABLE `tblstoreassignment` (
  `assignmentid` int(11) NOT NULL,
  `status` varchar(10) NOT NULL,
  `assignmentdate` datetime DEFAULT NULL,
  `storeid` int(11) NOT NULL,
  `userid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblsystemlog`
--

CREATE TABLE `tblsystemlog` (
  `systemlogid` int(11) NOT NULL,
  `timedate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `logaction` varchar(100) NOT NULL,
  `userid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblsystemlog`
--

INSERT INTO `tblsystemlog` (`systemlogid`, `timedate`, `logaction`, `userid`) VALUES
(62, '2025-08-25 21:33:51', 'Edited Item(Laptop)', 16),
(63, '2025-08-25 21:36:07', 'Edited Store(Main Store)', 16),
(64, '2025-08-25 21:37:49', 'Edited Unit(pcs)', 16),
(65, '2025-08-25 22:25:45', 'Logged Out', 16),
(66, '2025-08-25 22:26:04', 'Logged In', 21),
(67, '2025-08-25 22:27:08', 'Changed His Password', 21),
(68, '2025-08-25 22:53:51', 'Logged Out', 21),
(69, '2025-08-25 22:54:00', 'Logged In', 16),
(70, '2025-08-25 23:03:39', 'Created New Category(Stationery)', 16),
(71, '2025-08-25 23:27:34', 'Registered New Item(Paper)', 16),
(72, '2025-08-25 23:27:51', 'Edited Item(Paper)', 16),
(73, '2025-08-25 23:28:12', 'Logged Out', 16),
(74, '2025-08-25 23:28:23', 'Logged In', 21),
(75, '2025-08-25 23:32:32', 'Performed Stock-In(paper: quantity = 15)', 21),
(76, '2025-08-26 01:49:13', 'Registered New Item(pena)', 21),
(77, '2025-08-26 01:49:48', 'Performed Stock-In(pena: quantity = 1)', 21),
(78, '2025-08-26 02:28:44', 'Registered New Item(pena)', 21),
(79, '2025-08-26 02:29:14', 'Performed Stock-In(pena: quantity = 5)', 21),
(80, '2025-08-26 02:42:35', 'Performed Stock-Out(Laptop: quantity = 2)', 21),
(81, '2025-08-26 02:45:58', 'Performed Stock-In(Laptop: quantity = 2)', 21),
(82, '2025-08-26 02:46:19', 'Logged Out', 21),
(83, '2025-08-26 02:46:27', 'Logged In', 16),
(84, '2025-08-26 03:02:21', 'Created New Unit(pcks)', 16),
(85, '2025-08-26 03:04:28', 'Registered New Item(Pen)', 16),
(86, '2025-08-26 03:06:33', 'Performed Stock-Out(Laptop: quantity = 1)', 16),
(87, '2025-08-26 20:02:48', 'Logged In', 16);

-- --------------------------------------------------------

--
-- Table structure for table `tblunit`
--

CREATE TABLE `tblunit` (
  `unitid` int(11) NOT NULL,
  `unitname` varchar(10) NOT NULL,
  `unitdescription` varchar(20) DEFAULT NULL,
  `isunitactive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblunit`
--

INSERT INTO `tblunit` (`unitid`, `unitname`, `unitdescription`, `isunitactive`) VALUES
(11, 'kg', 'kilogram', 1),
(12, 'pcs', 'piece', 1),
(13, 'pcks', 'packs', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `userid` int(11) NOT NULL,
  `keyword` varchar(10) NOT NULL,
  `userpassword` varchar(255) NOT NULL,
  `userstatus` varchar(15) DEFAULT NULL,
  `fname` varchar(15) NOT NULL,
  `mname` varchar(15) NOT NULL,
  `lname` varchar(15) NOT NULL,
  `email` varchar(25) DEFAULT NULL,
  `username` varchar(25) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `roleid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`userid`, `keyword`, `userpassword`, `userstatus`, `fname`, `mname`, `lname`, `email`, `username`, `phone`, `roleid`) VALUES
(16, 'abiti', '$2y$10$cV2xUcRf1WckpPnAktgV4.3Mm/VUKC3c6OH1ffnwrIrLLC9UQxVDW', 'Active', 'Abel', 'Aschalew', 'Assefa', 'abelaschalew@gmail.com', 'abas', '0920126420', 1),
(17, 'natolski', '$2y$10$.0dkzrshIq8eFtDDoPZ.8uhaHxohOgSehNgVmG6QRx847omm5hfpm', 'Active', 'Natol', 'Degefu', 'Woyessa', 'natoldegefu@gmail.com', 'ntdgf', '0911164868', 1),
(18, 'gobew', '$2y$10$QlgxGOif3OrEh7bG6xuVR.nVE4My9qPfCqh6IRIskwSnT3GojYtyO', 'Active', 'Minase', 'Wondu', 'G/Selassie', 'minasewondu@gmail.com', 'mnwd', '0912170917', 2),
(19, 'keda', '$2y$10$Ose7xccucIIZXdsXt94cWOaolDye/yLGLKEGTLyxCWda6KGrCJpsi', 'Active', 'Kidus', 'Aschalew', 'Assefa', 'kidusaschalew98@gamil.com', 'kdas', '0966277071', 1),
(21, 'ethan', '$2y$10$4lTnXC1q8JHN7cK9.kfR7O8Xq1aRT/JMg/vl2DbSjfYJ6VSTdfoP2', 'Active', 'Ethan', 'Dagnachew', 'Assefa', 'ethan@gmail.com', 'ethdgn', '0966277071', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblcategory`
--
ALTER TABLE `tblcategory`
  ADD PRIMARY KEY (`categoryid`);

--
-- Indexes for table `tblitem`
--
ALTER TABLE `tblitem`
  ADD PRIMARY KEY (`itemid`),
  ADD UNIQUE KEY `itemname` (`itemname`),
  ADD KEY `unitid` (`unitid`),
  ADD KEY `categoryid` (`categoryid`);

--
-- Indexes for table `tblrequisition`
--
ALTER TABLE `tblrequisition`
  ADD PRIMARY KEY (`requisitionid`),
  ADD KEY `requestedbyuserid` (`requestedbyuserid`),
  ADD KEY `approvedbyuserid` (`approvedbyuserid`);

--
-- Indexes for table `tblrequisitiondetail`
--
ALTER TABLE `tblrequisitiondetail`
  ADD PRIMARY KEY (`requisitiondetailid`),
  ADD KEY `requisitionid` (`requisitionid`),
  ADD KEY `itemid` (`itemid`);

--
-- Indexes for table `tblrole`
--
ALTER TABLE `tblrole`
  ADD PRIMARY KEY (`roleid`),
  ADD UNIQUE KEY `rolename` (`rolename`);

--
-- Indexes for table `tblstockbalnce`
--
ALTER TABLE `tblstockbalnce`
  ADD PRIMARY KEY (`balanceid`),
  ADD KEY `itemid` (`itemid`),
  ADD KEY `storeid` (`storeid`);

--
-- Indexes for table `tblstocktransaction`
--
ALTER TABLE `tblstocktransaction`
  ADD PRIMARY KEY (`transactionid`),
  ADD KEY `userid` (`userid`),
  ADD KEY `storeid` (`storeid`),
  ADD KEY `itemid` (`itemid`);

--
-- Indexes for table `tblstocktransfer`
--
ALTER TABLE `tblstocktransfer`
  ADD PRIMARY KEY (`transferid`),
  ADD KEY `userid` (`userid`),
  ADD KEY `tostoreid` (`tostoreid`),
  ADD KEY `fromstoreid` (`fromstoreid`);

--
-- Indexes for table `tblstocktransferdetail`
--
ALTER TABLE `tblstocktransferdetail`
  ADD PRIMARY KEY (`transferdetailid`),
  ADD KEY `transferid` (`transferid`),
  ADD KEY `itemid` (`itemid`);

--
-- Indexes for table `tblstore`
--
ALTER TABLE `tblstore`
  ADD PRIMARY KEY (`storeid`),
  ADD UNIQUE KEY `storename` (`storename`);

--
-- Indexes for table `tblstoreassignment`
--
ALTER TABLE `tblstoreassignment`
  ADD PRIMARY KEY (`assignmentid`),
  ADD KEY `storeid` (`storeid`),
  ADD KEY `userid` (`userid`);

--
-- Indexes for table `tblsystemlog`
--
ALTER TABLE `tblsystemlog`
  ADD PRIMARY KEY (`systemlogid`),
  ADD KEY `userid` (`userid`);

--
-- Indexes for table `tblunit`
--
ALTER TABLE `tblunit`
  ADD PRIMARY KEY (`unitid`),
  ADD UNIQUE KEY `unitname` (`unitname`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `roleid` (`roleid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblcategory`
--
ALTER TABLE `tblcategory`
  MODIFY `categoryid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblitem`
--
ALTER TABLE `tblitem`
  MODIFY `itemid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tblrequisition`
--
ALTER TABLE `tblrequisition`
  MODIFY `requisitionid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblrequisitiondetail`
--
ALTER TABLE `tblrequisitiondetail`
  MODIFY `requisitiondetailid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblrole`
--
ALTER TABLE `tblrole`
  MODIFY `roleid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblstockbalnce`
--
ALTER TABLE `tblstockbalnce`
  MODIFY `balanceid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tblstocktransaction`
--
ALTER TABLE `tblstocktransaction`
  MODIFY `transactionid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tblstocktransfer`
--
ALTER TABLE `tblstocktransfer`
  MODIFY `transferid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblstocktransferdetail`
--
ALTER TABLE `tblstocktransferdetail`
  MODIFY `transferdetailid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblstore`
--
ALTER TABLE `tblstore`
  MODIFY `storeid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblstoreassignment`
--
ALTER TABLE `tblstoreassignment`
  MODIFY `assignmentid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblsystemlog`
--
ALTER TABLE `tblsystemlog`
  MODIFY `systemlogid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `tblunit`
--
ALTER TABLE `tblunit`
  MODIFY `unitid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblitem`
--
ALTER TABLE `tblitem`
  ADD CONSTRAINT `tblitem_ibfk_1` FOREIGN KEY (`unitid`) REFERENCES `tblunit` (`unitid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblitem_ibfk_2` FOREIGN KEY (`categoryid`) REFERENCES `tblcategory` (`categoryid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblrequisition`
--
ALTER TABLE `tblrequisition`
  ADD CONSTRAINT `tblrequisition_ibfk_1` FOREIGN KEY (`requestedbyuserid`) REFERENCES `tbluser` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblrequisition_ibfk_2` FOREIGN KEY (`approvedbyuserid`) REFERENCES `tbluser` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblrequisitiondetail`
--
ALTER TABLE `tblrequisitiondetail`
  ADD CONSTRAINT `tblrequisitiondetail_ibfk_1` FOREIGN KEY (`requisitionid`) REFERENCES `tblrequisition` (`requisitionid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblrequisitiondetail_ibfk_2` FOREIGN KEY (`itemid`) REFERENCES `tblitem` (`itemid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblstockbalnce`
--
ALTER TABLE `tblstockbalnce`
  ADD CONSTRAINT `tblstockbalnce_ibfk_1` FOREIGN KEY (`itemid`) REFERENCES `tblitem` (`itemid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblstockbalnce_ibfk_2` FOREIGN KEY (`storeid`) REFERENCES `tblstore` (`storeid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblstocktransaction`
--
ALTER TABLE `tblstocktransaction`
  ADD CONSTRAINT `tblstocktransaction_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `tbluser` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblstocktransaction_ibfk_2` FOREIGN KEY (`storeid`) REFERENCES `tblstore` (`storeid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblstocktransaction_ibfk_3` FOREIGN KEY (`itemid`) REFERENCES `tblitem` (`itemid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblstocktransfer`
--
ALTER TABLE `tblstocktransfer`
  ADD CONSTRAINT `tblstocktransfer_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `tbluser` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblstocktransfer_ibfk_2` FOREIGN KEY (`tostoreid`) REFERENCES `tblstore` (`storeid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblstocktransfer_ibfk_3` FOREIGN KEY (`fromstoreid`) REFERENCES `tblstore` (`storeid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblstocktransferdetail`
--
ALTER TABLE `tblstocktransferdetail`
  ADD CONSTRAINT `tblstocktransferdetail_ibfk_1` FOREIGN KEY (`transferid`) REFERENCES `tblstocktransfer` (`transferid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblstocktransferdetail_ibfk_2` FOREIGN KEY (`itemid`) REFERENCES `tblitem` (`itemid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblstoreassignment`
--
ALTER TABLE `tblstoreassignment`
  ADD CONSTRAINT `tblstoreassignment_ibfk_1` FOREIGN KEY (`storeid`) REFERENCES `tblstore` (`storeid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tblstoreassignment_ibfk_2` FOREIGN KEY (`userid`) REFERENCES `tbluser` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblsystemlog`
--
ALTER TABLE `tblsystemlog`
  ADD CONSTRAINT `tblsystemlog_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `tbluser` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD CONSTRAINT `tbluser_ibfk_1` FOREIGN KEY (`roleid`) REFERENCES `tblrole` (`roleid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
