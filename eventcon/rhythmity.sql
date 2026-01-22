-- phpMyAdmin SQL Dump
-- version 3.4.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 29, 2023 at 12:04 PM
-- Server version: 5.5.20
-- PHP Version: 5.3.9

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `rhythmity`
--

-- --------------------------------------------------------

--
-- Table structure for table `follower`
--

CREATE TABLE IF NOT EXISTS `follower` (
  `username` varchar(30) NOT NULL,
  `followeruser` varchar(30) NOT NULL,
  `category` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `follower`
--

INSERT INTO `follower` (`username`, `followeruser`, `category`) VALUES
('divya@gmail.com', 'divya@gmail.com', 'divya@gmail.com'),
('vijay@gmail.com', 'vijay@gmail.com', ''),
('sujay@gmail.com', 'vijay@gmail.com', 'dancer'),
('sujay@gmail.com', 'divya@gmail.com', 'dancer'),
('demo@gmail.com', 'divya@gmail.com', 'dancer'),
('demo@gmail.com', 'sujay@gmail.com', 'dancer'),
('demo@gmail.com ', 'anmol@gmail.com', 'dancer');

-- --------------------------------------------------------

--
-- Table structure for table `following`
--

CREATE TABLE IF NOT EXISTS `following` (
  `username` varchar(30) NOT NULL,
  `followinguser` varchar(30) NOT NULL,
  `category` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `following`
--

INSERT INTO `following` (`username`, `followinguser`, `category`) VALUES
('', '', ''),
('', '', ''),
('', '', ''),
('', '', ''),
('', '', ''),
('', '', ''),
('vijay@gmail.com', 'vijay@gmail.com', ''),
('vijay@gmail.com', 'sujay@gmail.com', 'dancer'),
('divya@gmail.com', 'sujay@gmail.com', 'dancer'),
('divya@gmail.com', 'demo@gmail.com', 'dancer'),
('sujay@gmail.com', 'demo@gmail.com', 'dancer'),
('anmol@gmail.com', 'demo@gmail.com ', 'dancer');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE IF NOT EXISTS `login` (
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `type` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`username`, `password`, `type`, `status`) VALUES
('vijay@gmail.com', '123123', 'Musician', 'active'),
('lkj', 'jl', 'Dancer', 'active'),
('Dancer', 'india', 'kar', 'active'),
('demo@gmail.com', '123123', 'Dancer', 'active'),
('m@gmail.com', '123123', 'Musician', 'active'),
('sujay@gmail.com', '123123', 'Dancer', 'active'),
('divya@gmail.com', '123123', 'Dancer', 'active'),
('anmol@gmail.com', '123123', 'Dancer', 'active'),
('organizer', '123123', 'organizer', 'active'),
('admin', '123123', 'admin', 'active'),
('abc@gmail.com', '123123', 'Studio', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE IF NOT EXISTS `message` (
  `messagefrom` varchar(30) NOT NULL,
  `messageto` varchar(30) NOT NULL,
  `message` varchar(60) NOT NULL,
  `date` varchar(20) NOT NULL,
  `time` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`messagefrom`, `messageto`, `message`, `date`, `time`) VALUES
('demo@gmail.com', 'demo@gmail.com', 'hello', '2020-06-29', '09:42:07'),
('m@gmail.com', 'demo@gmail.com', 'hi', '2020-06-29', '09:54:23'),
('', 'divya@gmail.com', 'hi', '2020-08-30', '08:37:31'),
('', 'divya@gmail.com', 'fghhjgff', '2022-08-15', '10:44:49'),
('', 'divya@gmail.com', 'fhhhddujnyui', '2022-08-15', '10:48:21'),
('', 'divya@gmail.com', 'fhhhddujnyui', '2022-08-15', '10:50:18'),
('', 'anmol@gmail.com', 'hi', '2022-08-17', '16:43:03');

-- --------------------------------------------------------

--
-- Table structure for table `organizerdetails`
--

CREATE TABLE IF NOT EXISTS `organizerdetails` (
  `orgnizername` varchar(30) NOT NULL,
  `copanyname` varchar(30) NOT NULL,
  `emailid` varchar(30) NOT NULL,
  `mobileno` varchar(30) NOT NULL,
  `city` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `userdetails`
--

CREATE TABLE IF NOT EXISTS `userdetails` (
  `username` varchar(30) NOT NULL,
  `emailid` varchar(30) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `category` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `userdetails`
--

INSERT INTO `userdetails` (`username`, `emailid`, `phone`, `category`) VALUES
('sujay', 'sujay@gmail.com', '9988776655', 'Dancer'),
('sujay', 'sujay@gmail.com', '9988776655', 'Dancer'),
('vijay', 'vijay@gmail.com', '8877665544', 'Musician'),
('kj', 'lkj', 'l', 'Dancer'),
('demo', 'demo@gmail.com', '9988776655', 'Dancer'),
('musician', 'm@gmail.com', '9988776655', 'Musician'),
('sujay', 'sujay@gmail.com', '9986982421', 'Dancer'),
('vijay', 'vijay@gmail.com', '9986982421', 'Dancer'),
('divya', 'divya@gmail.com', '9986982421', 'Dancer'),
('anmol', 'anmol@gmail.com', '9986982421', 'Dancer'),
('abc', 'abc@gmail.com', '9988776655', 'Studio');

-- --------------------------------------------------------

--
-- Table structure for table `userpost`
--

CREATE TABLE IF NOT EXISTS `userpost` (
  `username` varchar(30) NOT NULL,
  `postname` varchar(30) NOT NULL,
  `url` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `userpost`
--

INSERT INTO `userpost` (`username`, `postname`, `url`) VALUES
('', 'ghh', 'http://192.168.43.119/rhythmity/upload/img1660714989347.jpg'),
('', 'awards in 2022', 'http://192.168.43.119/rhythmity/upload/img1660734954726.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `userprofile`
--

CREATE TABLE IF NOT EXISTS `userprofile` (
  `username` varchar(30) NOT NULL,
  `category` varchar(30) NOT NULL,
  `subcategory` varchar(30) NOT NULL,
  `countery` varchar(30) NOT NULL,
  `state` varchar(30) NOT NULL,
  `district` varchar(30) NOT NULL,
  `city` varchar(30) NOT NULL,
  `emailid` varchar(30) NOT NULL,
  `aboutme` varchar(30) NOT NULL,
  `photo` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `userprofile`
--

INSERT INTO `userprofile` (`username`, `category`, `subcategory`, `countery`, `state`, `district`, `city`, `emailid`, `aboutme`, `photo`) VALUES
('', '', '', '', '', '', '', '', '', ' '),
('demo@gmail.com', 'Dancer', 'Hip-Hop', 'ind', 'kar', 'dwd', 'dwd', 'demo@gmail.com', 'new to dance', ' '),
('m@gmail.com', 'Musician', 'Classical', 'ind', 'kar', 'dwd', 'hubli', 'm@gmail.com', 'abc', ' '),
('sujay@gmail.com', 'Dancer', 'popping', 'dance', 'karnataka', 'dharwad', 'dharwad', 'sujay@gmail.com', 'good dancer', ' '),
('vijay@gmail.com', 'Dancer', 'Hip-Hop', 'india', 'karnataka', 'dharwad', 'dharwad', 'vijay@gmaul.com', 'good ', ' '),
('divya@gmail.com', 'Dancer', 'Hip-Hop', 'ind', 'karnataka', 'dharwad', 'dharwad', 'divya@gmail.com', 'gghhh', 'img1598756006621.jpg'),
('divya@gmail.com', 'Dancer', 'Hip-Hop', 'ind', 'karnataka', 'dharwad', 'dharwad', 'divya@gmail.com', 'gghhh', 'img1598756006621.jpg'),
('anmol@gmail.com', 'Dancer', 'popping', 'india', 'Karnataka ', 'dharwad', 'dharwad ', 'anmol@gmail.com', 'ffghh', 'img1660541312383.jpg');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
