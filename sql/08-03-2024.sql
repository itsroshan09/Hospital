-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 08, 2024 at 01:02 PM
-- Server version: 10.1.30-MariaDB
-- PHP Version: 7.2.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(8, 'abc', '$2y$10$2uRVpF8uDTGyovSDY3XqYOCZjD9YVtPTmIhg15NxM70z/ajoI.dve'),
(10, 'patil', '$2y$10$yXHnMMTWN0ztowWMKaC9a.DJ5y6sZFnriQMqWQ0Hkfpuj41Zd7qRa'),
(12, 'roshan', '$2y$10$lDUiq5ivg4tJ4eYIW6eALOM6aPfoKaQYmVUElXiV29iqmKawrwG.i'),
(13, 'neha', '$2y$10$S0u.Y3LPxaRzI0IWxX6J6e12Xsy.X3oVM.6NHy.iw3SubSJjQbzS.'),
(14, 'sneha', '$2y$10$OSKNogbaY6QkHC6wpLL/9en7SumzdjX1y292pPPqE7XKm78AtLqWq'),
(15, 'neha', '$2y$10$LGImhTSxZqs3I9rGEQYUTehnrcTBUKr/KrMQ6Krhp/MtwRzfEtLB.');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `address` text NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `branch` varchar(50) NOT NULL,
  `selected_doctor` varchar(100) NOT NULL,
  `appointment_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) DEFAULT 'scheduled'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_name`, `age`, `dob`, `gender`, `address`, `mobile_number`, `branch`, `selected_doctor`, `appointment_date`, `status`) VALUES
(1, 'Roshan', 19, '2024-01-19', 'male', 'eyt', '56786785645', 'cardiology', 'Dr. Arjun Sharma', '2024-01-03 19:04:02', 'scheduled'),
(2, 'neha', 19, '2024-01-25', 'female', 'sdf', '56786785645', 'cardiology', 'Dr. Priya Mehta', '2024-01-03 20:36:11', 'scheduled'),
(3, 'Purvesh', 18, '2005-10-31', 'male', 'abcd', '56786785645', 'orthopedics', 'Dr. Vikram Singh', '2024-01-07 04:46:34', 'scheduled'),
(4, 'Roshan', 4, '2024-01-25', 'male', 'rf', '56786785645', 'cardiology', 'Dr. Arjun Sharma', '2024-01-26 11:36:46', 'scheduled'),
(5, 'sneha', 20, '2002-09-30', 'female', 'Jalgaon', '9837347347', 'dermatology', 'Dr. Karan Malhotra', '2024-01-26 21:04:15', 'scheduled'),
(6, 'Roshan', 30, '2024-12-31', 'female', 'djdjdj', '399494940', 'cardiology', 'Dr. Arjun Sharma', '2024-01-27 09:02:38', 'scheduled'),
(7, 'Tushar', 24, '2024-12-31', 'female', 'jh', '56786785645', 'orthopedics', 'Dr. Deepika Joshi', '2024-01-30 01:53:40', 'scheduled');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `message`, `timestamp`) VALUES
(1, 'Patient1', 'helloo', '2024-01-03 19:33:08'),
(2, 'Patient 2', 'hii', '2024-01-03 19:34:52'),
(3, 'Patient 3', 'hey', '2024-01-03 21:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `admit_date` date NOT NULL,
  `discharge_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `name`, `age`, `gender`, `dob`, `address`, `mobile_number`, `admit_date`, `discharge_date`) VALUES
(2, 'mayuri', 19, 'Female', '2024-02-01', 'fd', '56786785645', '2024-01-17', '2024-01-02'),
(3, 'unkown', 19, 'Female', '2024-12-30', 'fdg', '56786785645', '2024-12-31', '2024-12-31'),
(4, 'unkown', 19, 'Female', '2024-12-30', 'fdg', '56786785645', '2024-12-31', '2024-12-31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
