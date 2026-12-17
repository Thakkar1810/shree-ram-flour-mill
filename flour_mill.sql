-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Mar 05, 2026 at 01:24 PM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `flour_mill`
--
CREATE DATABASE IF NOT EXISTS `flour_mill` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `flour_mill`;

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE IF NOT EXISTS `address` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `address` text,
  `city` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=28 ;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `user_id`, `full_name`, `mobile`, `address`, `city`, `pincode`, `created_at`) VALUES
(1, 1, 'Demo Customer', '9000000000', 'Nana Bazar, V.V. Nagar', 'Anand', '388120', '2026-02-19 08:49:24'),
(2, 2, 'Sample Buyer', '9000000001', 'Station Road', 'Anand', '388001', '2026-02-25 11:01:20');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`) VALUES
(1, 'admin', 'Admin@1234', 'admin@shreeramflourmill.local');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=32 ;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `product_name`, `price`, `quantity`, `created_at`) VALUES
(28, 4, 45, 'Jav Flour', 80, 1, '2026-03-04 01:53:05');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE IF NOT EXISTS `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `rating` varchar(50) DEFAULT NULL,
  `message` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `rating`, `message`, `created_at`) VALUES
(1, 'Demo Customer', 'customer@example.com', '5 Star', 'Freshly milled flour and very clean packaging!', '2026-02-27 07:27:11');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Delivered','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=19 ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `payment_method`, `status`, `order_date`) VALUES
(1, 1, 200, 'Cash on Delivery', 'Delivered', '2026-02-19 08:52:31'),
(8, 1, 240, 'Card', 'Pending', '2026-02-25 11:04:10'),
(9, 0, 240, 'Cash on Delivery', 'Pending', '2026-02-26 08:22:11'),
(18, 5, 380, 'Cash on Delivery', 'Delivered', '2026-03-05 13:20:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`) VALUES
(1, 14, 12, 'Idli Flour', 1, 60),
(2, 14, 43, 'Multi Grain Flour', 2, 80),
(3, 17, 45, 'Jav Flour', 1, 80),
(4, 18, 4, 'Bajra Flour', 2, 50),
(5, 18, 45, 'Jav Flour', 2, 80),
(6, 18, 44, 'Jowar Flour', 2, 60);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=51 ;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `category`) VALUES
(1, 'Regular Wheat Flour', 40, 'r wheat flour.jpg', 'wheat'),
(2, 'Sharbati Wheat Flour', 50, 'wheat flour.jpg', 'wheat'),
(3, 'Bhaliya Wheat Flour', 80, 'wheat flour.jpg', 'wheat'),
(4, 'Bajra Flour', 50, 'bajriflourrrrr.jpg', 'millet'),
(6, 'Chana Dal Flour', 100, 'chana.jpg', 'pulse'),
(7, 'Mathiya Flour', 100, 'mathiy.jpg', 'pulse'),
(8, 'Ready to cook Thepla Flour', 100, 'Thepla.jpg', 'special'),
(9, 'Ready to cook Vada Flour', 120, 'Vada.jpg', 'special'),
(11, 'Handvo Flour', 80, 'handvo.jpg', 'special'),
(12, 'Idli Flour', 60, 'idlii.jpg', 'special'),
(38, 'Ready To Cook Papdi Flour', 100, 'papdi.jpg', 'special'),
(39, 'Bhakhri Wheat Flour', 60, 'bhakhriflour.jpg', 'wheat'),
(40, 'Ragi Flour', 80, 'ragi.jpg', 'millet'),
(41, 'Chorafali Flour', 120, 'chorafli.jpg', 'pulse'),
(42, 'Rice Flour', 60, 'riceflour.jpg', 'special'),
(43, 'Multi Grain Flour', 80, 'multigrain.jpg', 'special'),
(44, 'Jowar Flour', 60, 'jowarr.jpg', 'millet'),
(45, 'Jav Flour', 80, 'javv.jpg', 'millet'),
(47, 'Choda Flour', 140, 'chodaflour.jpg', 'pulse'),
(48, 'Adadiya Pak Flour', 140, 'Adadiya flour.jpg', 'pulse'),
(50, 'Ladva Flour', 60, 'ladva flour.jpg', 'wheat');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `created_at`) VALUES
(1, 'Demo Customer', 'customer@example.com', 'Demo@1234', '2026-02-27 07:26:01'),
(2, 'Sample Buyer', 'buyer@example.com', 'Demo@1234', '2026-02-28 10:15:00');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
