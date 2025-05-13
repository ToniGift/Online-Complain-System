-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2019 at 09:47 PM
-- Server version: 5.7.14
-- PHP Version: 5.6.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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

CREATE TABLE `admin_user` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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

CREATE TABLE `complaint_log` (
  `c_id` int(11) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `c_title` varchar(250) NOT NULL,
  `c_type` varchar(250) NOT NULL,
  `c_body` text NOT NULL,
  `status` varchar(250) NOT NULL,
  `reply` text NOT NULL,
  `assigned_staff` varchar(250) NOT NULL,
  `date_logged` varchar(250) NOT NULL,
  `time_logged` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `complaint_log`
--

INSERT INTO `complaint_log` (`c_id`, `student_id`, `c_title`, `c_type`, `c_body`, `status`, `reply`, `assigned_staff`, `date_logged`, `time_logged`) VALUES
(1, 'H/14/21/2121', 'Ayemi', 'SUG Issues', 'I never collect SUG receipt.b alaskajdhaidhaiodh', 'closed', 'hello radhello radhello radhello radhello radhello radhello radhello radhello radhello radhello rad', 'staff', 'Monday/16/07/2018', '06:09pm'),
(2, 'H/14/21/2121', 'Ayemi', 'Departmental', 'jkuguiglilig', 'closed', 'blahblahblah', 'staff', 'Monday/16/07/2018', '06:09pm'),
(3, 'H/CS/17/0453', 'Bitter side', 'Departmental', 'Please wake me when am done', 'closed', 'sasa', 'staff', 'Thursday/02/08/2018', '01:16pm'),
(4, 'H/CS/17/0453', 'help', 'Departmental', 'i need help about my result ', 'closed', 'tell us more about the complain', 'administator', 'Saturday/29/06/2019', '04:53pm'),
(5, 'HCSF/17/00050', 'result', 'Departmental', 'my result is been delayed ', 'open', 'awaiting reply', 'administator', 'Monday/01/07/2019', '10:24am');

-- --------------------------------------------------------

--
-- Table structure for table `dept`
--

CREATE TABLE `dept` (
  `dept_id` int(11) NOT NULL,
  `hod` varchar(250) NOT NULL,
  `dept` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `dept`
--

INSERT INTO `dept` (`dept_id`, `hod`, `dept`) VALUES
(1, 'Mrs. Soyemi', 'Computer Science'),
(2, 'Bello Yahaya', 'Administrative'),
(3, 'Dosumu L.A', 'Mathematics and Statistics'),
(4, 'Dayo Amusa', 'Accountancy');

-- --------------------------------------------------------

--
-- Table structure for table `guest`
--

CREATE TABLE `guest` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `cat` varchar(50) NOT NULL,
  `msg` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guest`
--

INSERT INTO `guest` (`id`, `name`, `email`, `phone`, `cat`, `msg`) VALUES
(1, 'IDOWU OLAYINKA ', 'olayinkancs@gmail.com', '08141875056', 'Admission', 'i want to ask about the process of ungoing admission '),
(2, 'IDOWU OLAYINKA ', 'olayinkancs@gmail.com', '08141875056', 'Admission', 'i want to ask about the process of ungoing admission '),
(3, 'IDOWU OLAYINKA ', 'olayinkancs@gmail.com', '08141875056', 'Admission', 'i want to ask about the process of ungoing admission '),
(4, 'IDOWU OLAYINKA ', 'olayinkancs@gmail.com', '08141875056', 'Admission', 'i want to ask about the process of ungoing admission ');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` varchar(150) NOT NULL,
  `staff_name` varchar(250) NOT NULL,
  `maiden` varchar(250) NOT NULL,
  `staff_dept` varchar(150) NOT NULL,
  `staff_cat` varchar(250) NOT NULL,
  `password` varchar(150) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_name`, `maiden`, `staff_dept`, `staff_cat`, `password`) VALUES
('CS/L2/212', 'Akinode samson', 'john', 'Computer Science', 'staff', 'john'),
('CS/L2/213', 'Babatunde aderibigbe', 'ismail', 'Computer Science', 'staff', 'ismail'),
('CS/L2/214', 'Amode habeeb', 'johnson', 'Computer Science', 'staff', 'johnson'),
('CS/L2/215', 'Mrs. olayinka  A.O', '', 'Computer Science', 'staff', 'aderemi'),
('AD/L2/21533', 'Akin Badmus', 'teju', 'Administrative', 'staff', 'teju');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` varchar(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `dept` varchar(250) NOT NULL,
  `pass` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `name`, `dept`, `pass`) VALUES
('HCSF/17/00050', 'Somide Bukola', 'Computer Science', '1234567'),
('HCSF/17/00038', 'Adekunle Abidemi', 'Computer Science', '1234567'),
('HCSF/17/00025', 'Ogunkanbi damilola', 'Computer Science', '1234567'),
('HCSF/17/00044', 'Adesanya Oluwatosin', 'Computer Science', '1234567'),
('HCSF/17/00028', 'Adesunloye Damilola', 'Computer Science', '1234567'),
('HSTF/17/00043', 'Nneme Douglas', 'Mathematics and Statistics', '1234567'),
('HACF/17/00010', 'azeez Muhibat', 'Accountancy', '1234567');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_assign`
--

CREATE TABLE `tbl_assign` (
  `a_id` int(11) NOT NULL,
  `c_id` int(250) NOT NULL,
  `staff_id` varchar(250) NOT NULL,
  `instruction` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_assign`
--

INSERT INTO `tbl_assign` (`a_id`, `c_id`, `staff_id`, `instruction`) VALUES
(1, 3, 'CS/L2/213', 'aaaaaaaaa'),
(2, 2, 'CS/L2/214', 'treat asap'),
(3, 1, 'CS/L2/214', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_user`
--
ALTER TABLE `admin_user`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `complaint_log`
--
ALTER TABLE `complaint_log`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `dept`
--
ALTER TABLE `dept`
  ADD PRIMARY KEY (`dept_id`);

--
-- Indexes for table `guest`
--
ALTER TABLE `guest`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `tbl_assign`
--
ALTER TABLE `tbl_assign`
  ADD PRIMARY KEY (`a_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_user`
--
ALTER TABLE `admin_user`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `complaint_log`
--
ALTER TABLE `complaint_log`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `dept`
--
ALTER TABLE `dept`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `guest`
--
ALTER TABLE `guest`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tbl_assign`
--
ALTER TABLE `tbl_assign`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
