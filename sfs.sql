-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 29, 2021 at 09:54 AM
-- Server version: 5.7.31
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sfs`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_user`
--

DROP TABLE IF EXISTS `admin_user`;
CREATE TABLE IF NOT EXISTS `admin_user` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_user`
--

INSERT INTO `admin_user` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', 'admin'),
(2, 'adder', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_log`
--

DROP TABLE IF EXISTS `complaint_log`;
CREATE TABLE IF NOT EXISTS `complaint_log` (
  `c_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(255) NOT NULL,
  `c_title` varchar(250) NOT NULL,
  `c_type` varchar(250) NOT NULL,
  `c_body` text NOT NULL,
  `status` varchar(250) NOT NULL,
  `reply` text NOT NULL,
  `assigned_staff` varchar(250) NOT NULL,
  `date_logged` varchar(250) NOT NULL,
  `time_logged` varchar(250) NOT NULL,
  PRIMARY KEY (`c_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `dept`
--

DROP TABLE IF EXISTS `dept`;
CREATE TABLE IF NOT EXISTS `dept` (
  `dept_id` int(11) NOT NULL AUTO_INCREMENT,
  `hod` varchar(250) NOT NULL,
  `dept` varchar(250) NOT NULL,
  PRIMARY KEY (`dept_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dept`
--

INSERT INTO `dept` (`dept_id`, `hod`, `dept`) VALUES
(1, 'mr Oloruntoba', 'Computer Science'),
(2, 'Bello Yahaya', 'Administrative'),
(3, 'Dosumu L.A', 'Mathematics and Statistics'),
(4, 'Dayo Amusa', 'Accountancy');

-- --------------------------------------------------------

--
-- Table structure for table `guest`
--

DROP TABLE IF EXISTS `guest`;
CREATE TABLE IF NOT EXISTS `guest` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `cat` varchar(50) NOT NULL,
  `msg` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
CREATE TABLE IF NOT EXISTS `staff` (
  `staff_id` varchar(150) NOT NULL,
  `staff_name` varchar(250) NOT NULL,
  `maiden` varchar(250) NOT NULL,
  `staff_dept` varchar(150) NOT NULL,
  `staff_cat` varchar(250) NOT NULL,
  `password` varchar(150) NOT NULL,
  PRIMARY KEY (`staff_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_name`, `maiden`, `staff_dept`, `staff_cat`, `password`) VALUES
('CS/L2/212', 'samson', 'john', 'Computer Science', 'staff', 'john');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

DROP TABLE IF EXISTS `student`;
CREATE TABLE IF NOT EXISTS `student` (
  `student_id` varchar(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `dept` varchar(250) NOT NULL,
  `pass` varchar(250) NOT NULL,
  PRIMARY KEY (`student_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `name`, `dept`, `pass`) VALUES
('HCSF/17/00050', 'Somide ', 'Computer Science', '1234567'),
('HCSF/17/0050', 'testing', 'Computer Science', '1234567');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assign`
--

DROP TABLE IF EXISTS `tbl_assign`;
CREATE TABLE IF NOT EXISTS `tbl_assign` (
  `a_id` int(11) NOT NULL AUTO_INCREMENT,
  `c_id` int(250) NOT NULL,
  `staff_id` varchar(250) NOT NULL,
  `instruction` varchar(200) NOT NULL,
  PRIMARY KEY (`a_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
