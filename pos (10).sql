-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2026 at 08:53 AM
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
-- Database: `pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `cus_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `land_line` varchar(20) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fax` varchar(20) DEFAULT NULL,
  `acc_no` varchar(50) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `route` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`cus_id`, `name`, `address`, `land_line`, `mobile`, `email`, `fax`, `acc_no`, `contact_no`, `route`, `created_at`) VALUES
(1, 'W.T.Shakya', 'Beliatta', '', '0710236542', '', '', '', '0710236541', '', '2026-03-19 08:23:53');

-- --------------------------------------------------------

--
-- Table structure for table `grn`
--

CREATE TABLE `grn` (
  `grn_id` int(11) NOT NULL,
  `grn_number` varchar(50) DEFAULT NULL,
  `supplier_id` int(11) NOT NULL,
  `invoice_no` varchar(100) DEFAULT NULL,
  `received_date` date DEFAULT NULL,
  `grn_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `other_charges` decimal(10,2) DEFAULT 0.00,
  `net_amount` decimal(10,2) DEFAULT 0.00,
  `payment_status` varchar(20) DEFAULT 'Pending',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grn`
--

INSERT INTO `grn` (`grn_id`, `grn_number`, `supplier_id`, `invoice_no`, `received_date`, `grn_date`, `created_by`, `total_amount`, `discount`, `other_charges`, `net_amount`, `payment_status`, `notes`) VALUES
(1, 'GRN-20260326-045354', 3, 'INV-00125', '2026-03-26', '2026-03-26 03:53:54', 1, 10000.00, 500.00, 200.00, 9700.00, 'Paid', 'Some items slightly damaged'),
(10, 'GRN-20260327-052502', 3, 'INV-00129', '2026-03-27', '2026-03-27 04:25:02', 1, 670.00, 30.00, 0.00, 670.00, 'Pending', 'GHYTY'),
(11, 'GRN-20260327-053213', 3, 'INV-00129', '2026-03-27', '2026-03-27 04:32:13', 3, 670.00, 30.00, 0.00, 670.00, 'Pending', 'GHYTY'),
(12, 'GRN-20260327-063733', 3, 'INV-00129', '2026-03-27', '2026-03-27 05:37:33', 3, 670.00, 30.00, 0.00, 670.00, 'Pending', 'GHYTY'),
(13, 'GRN-20260327-063931', 11, 'INV-0002', '2026-03-27', '2026-03-27 05:39:31', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(14, 'GRN-20260327-064241', 11, 'INV-0002', '2026-03-27', '2026-03-27 05:42:41', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(15, 'GRN-20260327-064507', 11, 'INV-0002', '2026-03-27', '2026-03-27 05:45:07', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(16, 'GRN-20260327-064536', 11, 'INV-0002', '2026-03-27', '2026-03-27 05:45:36', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(17, 'GRN-20260327-065033', 11, 'INV-0002', '2026-03-27', '2026-03-27 05:50:33', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(18, 'GRN-20260327-082554', 11, 'INV-0002', '2026-03-27', '2026-03-27 07:25:54', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(19, 'GRN-20260327-082620', 11, 'INV-0002', '2026-03-27', '2026-03-27 07:26:20', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(20, 'GRN-20260327-083026', 11, 'INV-0002', '2026-03-27', '2026-03-27 07:30:26', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(21, 'GRN-20260327-083357', 11, 'INV-0002', '2026-03-27', '2026-03-27 07:33:57', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(22, 'GRN-20260327-083415', 11, 'INV-0002', '2026-03-27', '2026-03-27 07:34:15', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.'),
(23, 'GRN-20260327-084134', 11, 'INV-0002', '2026-03-27', '2026-03-27 07:41:34', 3, 10000.00, 0.00, 0.00, 10000.00, 'Pending', 'Alex brand is good. We paid full cost.');

-- --------------------------------------------------------

--
-- Table structure for table `grn_items`
--

CREATE TABLE `grn_items` (
  `id` int(11) NOT NULL,
  `grn_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `size` varchar(50) NOT NULL,
  `received_qty` int(11) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `profit` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grn_items`
--

INSERT INTO `grn_items` (`id`, `grn_id`, `item_id`, `size`, `received_qty`, `cost_price`, `selling_price`, `discount`, `profit`, `total`) VALUES
(1, 1, 21, '6/7/8', 10, 1000.00, 1500.00, 0.00, 500.00, 10000.00),
(2, 10, 9, '6', 4, 100.00, 150.00, 10.00, 50.00, 390.00),
(3, 10, 9, '7', 2, 100.00, 150.00, 10.00, 50.00, 190.00),
(4, 10, 9, '8', 1, 100.00, 150.00, 10.00, 50.00, 90.00),
(5, 11, 9, '6', 4, 100.00, 150.00, 10.00, 50.00, 390.00),
(6, 11, 9, '7', 2, 100.00, 150.00, 10.00, 50.00, 190.00),
(7, 11, 9, '8', 1, 100.00, 150.00, 10.00, 50.00, 90.00),
(8, 12, 9, '6', 4, 100.00, 150.00, 10.00, 50.00, 390.00),
(9, 12, 9, '7', 2, 100.00, 150.00, 10.00, 50.00, 190.00),
(10, 12, 9, '8', 1, 100.00, 150.00, 10.00, 50.00, 90.00),
(11, 13, 25, '7', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(12, 13, 25, '8', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(13, 14, 25, '7', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(14, 14, 25, '8', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(15, 15, 25, '7', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(16, 15, 25, '8', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(17, 16, 25, '7', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(18, 16, 25, '8', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(19, 17, 25, '7', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(20, 17, 25, '8', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(21, 18, 25, '7', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(22, 18, 25, '8', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(23, 19, 25, '7', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(24, 19, 25, '8', 5, 1000.00, 1500.00, 0.00, 500.00, 5000.00),
(25, 20, 25, '7', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00),
(26, 20, 25, '8', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00),
(27, 21, 25, '7', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00),
(28, 21, 25, '8', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00),
(29, 22, 25, '7', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00),
(30, 22, 25, '8', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00),
(31, 23, 25, '7', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00),
(32, 23, 25, '8', 5, 1000.00, 1500.00, 0.00, 2500.00, 5000.00);

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `id` int(11) NOT NULL,
  `item_barcode` varchar(255) DEFAULT NULL,
  `item_code` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `brand` varchar(255) NOT NULL,
  `bulck_unit` varchar(30) DEFAULT NULL,
  `conv_unit` varchar(30) DEFAULT NULL,
  `conv_prop` varchar(50) DEFAULT NULL,
  `item_size` varchar(30) DEFAULT NULL,
  `item_brand` varchar(50) DEFAULT NULL,
  `item_color` varchar(100) DEFAULT NULL,
  `cat_id` int(11) DEFAULT NULL,
  `cat_sub_id` int(11) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
  `sup_id` int(11) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT 0.00,
  `selling_price` decimal(10,2) DEFAULT 0.00,
  `qty` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`id`, `item_barcode`, `item_code`, `description`, `brand`, `bulck_unit`, `conv_unit`, `conv_prop`, `item_size`, `item_brand`, `item_color`, `cat_id`, `cat_sub_id`, `type`, `sup_id`, `cost_price`, `selling_price`, `qty`) VALUES
(1, '', '3215', 'coconut tree icon slipper', '', NULL, NULL, NULL, '4', 'coconut tree', NULL, 0, NULL, '', NULL, 0.00, 1500.00, 0),
(2, '', '1225', 'trhh', '', NULL, NULL, NULL, '1', '', NULL, NULL, 1, '', NULL, 0.00, 1200.00, 0),
(3, '', '24522', '', '', NULL, NULL, NULL, '', '', NULL, NULL, 1, '', NULL, 0.00, 0.00, 0),
(4, '', '752', 'bvgfbgf', '', NULL, NULL, NULL, '', '', NULL, NULL, 2, '', NULL, 0.00, 2000.00, 0),
(5, '', '454', '', '', NULL, NULL, NULL, '4', 'coconut tree', NULL, NULL, 2, '', NULL, 0.00, 0.00, 0),
(7, '', '12', 'Niche new Brand ', '', '1', '6', '', '7', 'Niche', NULL, 1, 2, 'Brand', NULL, 5000.00, 6700.00, 4),
(9, '', '14', 'DSI ', '', '1', '10', '', NULL, 'DSI', NULL, 1, 1, 'Brand', NULL, 25000.00, 3000.00, 0),
(21, '', 'O235D', 'Odel carries varied brands like Odel Basics, OVS Pegada, Pinkabelle, and Puma.', '', '2', '20', '', NULL, 'Odel', NULL, 1, 2, 'Brand', NULL, 25000.00, 2000.00, 0),
(22, '', 'AL210', 'Alex Brand ', '', '1', '10', '', NULL, 'Alex', NULL, 2, 3, 'Brand', NULL, 20000.00, 0.00, 0),
(23, '', 'cfcds', '', '', '', '1', '', NULL, '', NULL, 1, 1, '', NULL, 0.00, 0.00, 0),
(25, '', '752', 'Alex Brand ', '', '1', '10', '', NULL, 'Niche', NULL, 1, 2, 'Brand', NULL, 10000.00, 0.00, 0),
(27, '', 'Odel21', '', '', '1', '10', '', NULL, 'Odel', NULL, 2, 15, 'Brand', NULL, 10000.00, 0.00, 0),
(28, '', 'DSS45', 'DSS', 'DSS', '1', '5', '', NULL, 'DSS', NULL, 3, 5, 'Local', NULL, 5000.00, 0.00, 0),
(29, '', 'WJ54', 'Wijemuni Brand', 'Wijemuni', '', '', '', NULL, 'Wijemuni', NULL, 2, 13, 'Brand', NULL, 10000.00, 0.00, 0),
(30, '', 'WJ54', 'Wijemuni Brand', 'Wijemuni', '1', '10', '', NULL, 'Wijemuni', NULL, 2, 13, 'Brand', NULL, 10000.00, 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `item_category`
--

CREATE TABLE `item_category` (
  `cat_id` int(11) NOT NULL,
  `cat_sub_id` int(11) NOT NULL,
  `cat_name` varchar(150) NOT NULL,
  `cat_sub_name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_category`
--

INSERT INTO `item_category` (`cat_id`, `cat_sub_id`, `cat_name`, `cat_sub_name`) VALUES
(1, 1, 'Footwear', 'Slippers'),
(1, 2, 'Footwear', 'Shoes'),
(2, 1, 'Women\'s Shoes', 'Formal / Work Shoes'),
(2, 2, 'Women\'s Shoes', 'Pumps'),
(2, 3, 'Women\'s Shoes', 'Heels'),
(2, 4, 'Women\'s Shoes', 'Flats'),
(2, 5, 'Women\'s Shoes', 'Casual Shoes'),
(2, 6, 'Women\'s Shoes', 'Loafers'),
(2, 7, 'Women\'s Shoes', 'Slip-ons'),
(2, 8, 'Women\'s Shoes', 'Ballet Flats'),
(2, 9, 'Women\'s Shoes', 'Sports / Athletic Shoes'),
(2, 10, 'Women\'s Shoes', 'Running Shoes'),
(2, 11, 'Women\'s Shoes', 'Sneakers'),
(2, 12, 'Women\'s Shoes', 'Cross-Trainers'),
(2, 13, 'Women\'s Shoes', 'Boots'),
(2, 14, 'Women\'s Shoes', 'Ankle Boots'),
(2, 15, 'Women\'s Shoes', 'Knee-High Boots'),
(2, 16, 'Women\'s Shoes', 'Wedges'),
(2, 17, 'Women\'s Shoes', 'Sandals & Slippers'),
(2, 18, 'Women\'s Shoes', 'Heeled Sandals'),
(2, 19, 'Women\'s Shoes', 'Slides'),
(2, 20, 'Women\'s Shoes', 'Flip-Flops'),
(3, 1, 'Kids\' Shoes', 'Casual / Everyday'),
(3, 2, 'Kids\' Shoes', 'Sneakers'),
(3, 3, 'Kids\' Shoes', 'Slip-ons'),
(3, 4, 'Kids\' Shoes', 'Sports Shoes'),
(3, 5, 'Kids\' Shoes', 'Trainers'),
(3, 6, 'Kids\' Shoes', 'Cleats'),
(3, 7, 'Kids\' Shoes', 'School / Formal Shoes'),
(3, 8, 'Kids\' Shoes', 'Mary Janes'),
(3, 9, 'Kids\' Shoes', 'Loafers'),
(3, 10, 'Kids\' Shoes', 'Sandals'),
(3, 11, 'Kids\' Shoes', 'Velcro Sandals'),
(3, 12, 'Kids\' Shoes', 'Flip-Flops'),
(3, 13, 'Kids\' Shoes', 'Boots'),
(3, 14, 'Kids\' Shoes', 'Rain Boots'),
(3, 15, 'Kids\' Shoes', 'Winter Boots');

-- --------------------------------------------------------

--
-- Table structure for table `item_stock`
--

CREATE TABLE `item_stock` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `size` varchar(50) NOT NULL,
  `qty` int(11) DEFAULT 0,
  `cost_price` decimal(10,2) DEFAULT 0.00,
  `selling_price` decimal(10,2) DEFAULT 0.00,
  `profit` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_stock`
--

INSERT INTO `item_stock` (`id`, `item_id`, `size`, `qty`, `cost_price`, `selling_price`, `profit`) VALUES
(60, 25, '7', 60, 1000.00, 1500.00, 2500.00),
(61, 25, '8', 60, 1000.00, 1500.00, 2500.00),
(66, 22, '7', 5, 2000.00, 3000.00, 5000.00),
(67, 22, '8', 5, 2000.00, 3000.00, 5000.00),
(68, 9, '6', 4, 100.00, 150.00, 50.00),
(69, 9, '7', 2, 100.00, 150.00, 50.00),
(70, 9, '8', 1, 100.00, 150.00, 50.00),
(73, 27, '10', 5, 1000.00, 1500.00, 2500.00),
(74, 27, '15', 5, 1000.00, 1500.00, 2500.00),
(75, 28, '15', 2, 1000.00, 2000.00, 2000.00),
(76, 28, '17', 3, 1000.00, 2000.00, 3000.00),
(79, 30, '5', 5, 1000.00, 2000.00, 5000.00),
(80, 30, '6', 5, 1000.00, 2000.00, 5000.00);

-- --------------------------------------------------------

--
-- Table structure for table `item_supplier`
--

CREATE TABLE `item_supplier` (
  `item_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_supplier`
--

INSERT INTO `item_supplier` (`item_id`, `supplier_id`) VALUES
(1, 7),
(7, 3),
(21, 8);

-- --------------------------------------------------------

--
-- Table structure for table `stock_log`
--

CREATE TABLE `stock_log` (
  `id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_log`
--

INSERT INTO `stock_log` (`id`, `item_id`, `size`, `qty`, `type`, `reference_id`, `created_at`) VALUES
(1, 21, '6/7/8', 10, 'GRN', 1, '2026-03-26 03:53:54'),
(2, 9, '6', 4, 'GRN', 10, '2026-03-27 04:25:02'),
(3, 9, '7', 2, 'GRN', 10, '2026-03-27 04:25:02'),
(4, 9, '8', 1, 'GRN', 10, '2026-03-27 04:25:02'),
(5, 9, '6', 4, 'GRN', 11, '2026-03-27 04:32:13'),
(6, 9, '7', 2, 'GRN', 11, '2026-03-27 04:32:13'),
(7, 9, '8', 1, 'GRN', 11, '2026-03-27 04:32:13'),
(8, 9, '6', 4, 'GRN', 12, '2026-03-27 05:37:33'),
(9, 9, '7', 2, 'GRN', 12, '2026-03-27 05:37:33'),
(10, 9, '8', 1, 'GRN', 12, '2026-03-27 05:37:33'),
(11, 25, '7', 5, 'GRN', 13, '2026-03-27 05:39:31'),
(12, 25, '8', 5, 'GRN', 13, '2026-03-27 05:39:31'),
(13, 25, '7', 5, 'GRN', 14, '2026-03-27 05:42:41'),
(14, 25, '8', 5, 'GRN', 14, '2026-03-27 05:42:41'),
(15, 25, '7', 5, 'GRN', 15, '2026-03-27 05:45:07'),
(16, 25, '8', 5, 'GRN', 15, '2026-03-27 05:45:07'),
(17, 25, '7', 5, 'GRN', 16, '2026-03-27 05:45:36'),
(18, 25, '8', 5, 'GRN', 16, '2026-03-27 05:45:36'),
(19, 25, '7', 5, 'GRN', 17, '2026-03-27 05:50:33'),
(20, 25, '8', 5, 'GRN', 17, '2026-03-27 05:50:33'),
(21, 25, '7', 5, 'GRN', 18, '2026-03-27 07:25:54'),
(22, 25, '8', 5, 'GRN', 18, '2026-03-27 07:25:54'),
(23, 25, '7', 5, 'GRN', 19, '2026-03-27 07:26:20'),
(24, 25, '8', 5, 'GRN', 19, '2026-03-27 07:26:20'),
(25, 25, '7', 5, 'GRN', 20, '2026-03-27 07:30:26'),
(26, 25, '8', 5, 'GRN', 20, '2026-03-27 07:30:26'),
(27, 25, '7', 5, 'GRN', 21, '2026-03-27 07:33:57'),
(28, 25, '8', 5, 'GRN', 21, '2026-03-27 07:33:57'),
(29, 25, '7', 5, 'GRN', 22, '2026-03-27 07:34:15'),
(30, 25, '8', 5, 'GRN', 22, '2026-03-27 07:34:15'),
(31, 25, '7', 5, 'GRN', 23, '2026-03-27 07:41:34'),
(32, 25, '8', 5, 'GRN', 23, '2026-03-27 07:41:34');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `account_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `supplier_name`, `contact`, `email`, `address`, `account_no`) VALUES
(3, 'Shakyan', '0710586632', 'shani@gmail.com', 'No.24,Colombo', '54120147895'),
(7, 'Gihansi', '0475215482', '', '', '120365478920'),
(8, 'W.Gamini', '0775235487', 'gamini@gmail.com', 'No.24,Odel Company,Colombo', '123456987012'),
(11, 'Alex Mapeli', '0710258933', 'alex@gmail.com', 'Alex Brand Company,Gampaha Road,Colombo 10.', '123456987014'),
(15, 'W.T.Shakya', '0710832254', 'shtakya12345@gmail.com', 'Odel,Colombo 3', '123456987012'),
(16, 'Wijemuni', '0470214214', 'wijemuni@gmail.com', 'wj, Old Glle Road, Colombo', '123456980023');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$DW9Q1fTf4P3letq6mYlYsOlRVTbeO1P2ZT2wyWqTMT2Kkkb5Oza4m', '2026-03-17 05:17:33'),
(2, 'admin', '$2y$10$1MNOJ.hrsioW4wJn8eg9MepHGFpDL67GfJFFvjLpUrU4wnXHg2XaO', '2026-03-17 05:18:25'),
(3, 'shakya', '$2y$10$Mz3n6pjKjWOeX91iCFfcl.oasQEPbGr0.kanMpdRDdo6elaOBpPVe', '2026-03-27 04:29:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`cus_id`);

--
-- Indexes for table `grn`
--
ALTER TABLE `grn`
  ADD PRIMARY KEY (`grn_id`),
  ADD UNIQUE KEY `grn_number` (`grn_number`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_grn_date` (`received_date`);

--
-- Indexes for table `grn_items`
--
ALTER TABLE `grn_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grn_id` (`grn_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_item_category` (`cat_id`,`cat_sub_id`);

--
-- Indexes for table `item_category`
--
ALTER TABLE `item_category`
  ADD PRIMARY KEY (`cat_id`,`cat_sub_id`);

--
-- Indexes for table `item_stock`
--
ALTER TABLE `item_stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_item_stock` (`item_id`,`size`);

--
-- Indexes for table `item_supplier`
--
ALTER TABLE `item_supplier`
  ADD PRIMARY KEY (`item_id`,`supplier_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `stock_log`
--
ALTER TABLE `stock_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `password` (`password`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `cus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `grn`
--
ALTER TABLE `grn`
  MODIFY `grn_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `grn_items`
--
ALTER TABLE `grn_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `item_stock`
--
ALTER TABLE `item_stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `stock_log`
--
ALTER TABLE `stock_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `grn`
--
ALTER TABLE `grn`
  ADD CONSTRAINT `grn_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`supplier_id`),
  ADD CONSTRAINT `grn_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `grn_items`
--
ALTER TABLE `grn_items`
  ADD CONSTRAINT `grn_items_ibfk_1` FOREIGN KEY (`grn_id`) REFERENCES `grn` (`grn_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grn_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `item` (`id`);

--
-- Constraints for table `item`
--
ALTER TABLE `item`
  ADD CONSTRAINT `fk_item_category` FOREIGN KEY (`cat_id`,`cat_sub_id`) REFERENCES `item_category` (`cat_id`, `cat_sub_id`);

--
-- Constraints for table `item_stock`
--
ALTER TABLE `item_stock`
  ADD CONSTRAINT `item_stock_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `item` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `item_supplier`
--
ALTER TABLE `item_supplier`
  ADD CONSTRAINT `item_supplier_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `item` (`id`),
  ADD CONSTRAINT `item_supplier_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`supplier_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
