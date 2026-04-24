-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2026 at 06:04 AM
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
-- Database: `shoe_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `parent_id`) VALUES
(1, 'Children Shoe', NULL),
(2, 'School Shoe Boys', 1),
(3, 'School Shoe Girls', 2),
(4, 'DSI shoes', 5),
(5, 'Running Shoe', 4),
(6, 'Football Shoe', 4),
(7, 'Basketball Shoe', 4),
(8, 'Nike Shoe', 5),
(9, 'Adidas Shoe', 5),
(10, 'Formal Shoe', NULL),
(11, 'Leather Shoe', 10),
(12, 'Office Shoe', 10),
(13, 'Kids Shoe', 1),
(14, 'Baby Shoe', 1),
(15, 'School Premium Boys', 2),
(16, 'School Premium Girls', 3),
(17, 'Indoor Sports Shoe', 4),
(18, 'Outdoor Sports Shoe', 4),
(19, 'Party Shoe', 10),
(20, 'Wedding Shoe', 10);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `cus_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `land_line` varchar(50) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fax` varchar(50) DEFAULT NULL,
  `acc_no` varchar(50) DEFAULT NULL,
  `contact_no` varchar(50) DEFAULT NULL,
  `route` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`cus_id`, `name`, `address`, `land_line`, `mobile`, `email`, `fax`, `acc_no`, `contact_no`, `route`) VALUES
(1, 'Gayathri', 'Nelligaha,Koratuwa,Godakumbura,Beliatta', '', '0710256855', 'gayathri@gmail.com', '', '789654124', '0710256855', '');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `grn_no` varchar(50) DEFAULT NULL,
  `total_sale` decimal(10,2) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `date`, `barcode`, `grn_no`, `total_sale`, `paid_amount`, `balance`) VALUES
(21, '2026-04-23', '', '', 4250.00, 5000.00, -750.00),
(22, '2026-04-23', '', '', 982.00, 1000.00, -18.00),
(23, '2026-04-23', '', '', 3100.00, 5000.00, -1900.00),
(24, '2026-04-23', '', '', 4050.00, 5000.00, -950.00),
(25, '2026-04-23', '', '', 100.00, 500.00, -400.00);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `item_code` varchar(50) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `item_code`, `qty`, `price`, `total`) VALUES
(1, 7, '565BL', 1, 1000.00, 1000.00),
(2, 7, '565BL', 1, 1000.00, 1000.00),
(3, 8, '565BL', 1, 1000.00, 1000.00),
(4, 8, '565BL', 1, 1000.00, 1000.00),
(5, 9, '565BL', 1, 1000.00, 1000.00),
(6, 10, '565BL', 1, 1000.00, 1000.00),
(7, 11, '565BL', 1, 1000.00, 1000.00),
(8, 12, '565BL', 1, 1000.00, 1000.00),
(9, 12, '565BL', 2, 1500.00, 3000.00),
(10, 13, '565BL', 1, 1000.00, 1000.00),
(11, 13, '565BL', 2, 1500.00, 3000.00),
(12, 14, '565BL', 1, 1000.00, 1000.00),
(13, 14, '565BL', 2, 1500.00, 3000.00),
(14, 15, 'AL23', 1, 1000.00, 1000.00),
(15, 15, 'AL23', 2, 1500.00, 3000.00),
(16, 16, '565BL', 1, 1000.00, 1000.00),
(17, 17, '565BL', 1, 1000.00, 1000.00),
(18, 17, '565BL', 2, 1500.00, 3000.00),
(19, 18, '3324525', 1, 1000.00, 1000.00),
(20, 19, '3324525', 1, 1000.00, 1000.00),
(21, 20, '3324525', 1, 1000.00, 1000.00),
(22, 21, '565BL', 2, 1500.00, 3000.00),
(23, 21, '565BL', 1, 1250.00, 1250.00),
(24, 22, '565BL', 1, 982.00, 982.00),
(25, 23, '565BL', 1, 100.00, 100.00),
(26, 23, '566BL', 2, 1500.00, 3000.00),
(27, 24, 'AL23', 1, 1000.00, 1000.00),
(28, 24, '23vb', 2, 850.00, 1700.00),
(29, 24, '752CC', 3, 450.00, 1350.00),
(30, 25, '566BL', 1, 100.00, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `id` int(11) NOT NULL,
  `item_barcode` varchar(50) DEFAULT NULL,
  `item_code` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `bulk_unit` varchar(50) DEFAULT NULL,
  `convert_unit` varchar(50) DEFAULT NULL,
  `convert_prop` decimal(10,2) DEFAULT NULL,
  `item_size` varchar(20) DEFAULT NULL,
  `item_brand` varchar(100) DEFAULT NULL,
  `item_colour` varchar(50) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `category_sub_id` int(11) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `sup_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`id`, `item_barcode`, `item_code`, `description`, `bulk_unit`, `convert_unit`, `convert_prop`, `item_size`, `item_brand`, `item_colour`, `category_id`, `category_sub_id`, `type`, `sup_id`) VALUES
(4, '1806', '565BL', 'fhfgghghhj', 'KG', '9', 1000.00, '', 'CPI', 'Black', 4, 3, 'One', 40),
(5, '1806', '565BL', 'fhfgghghhj', 'KG', '9', 1000.00, '', 'CPI', 'Black', 4, 3, 'One', 40),
(6, '', '', '', 'Kg', 'g', 1000.00, '', '', '', 0, 0, '', 0),
(7, '', '', '', 'Kg', 'g', 1000.00, '', '', '', 0, 0, '', 0),
(8, '', '', '', 'Kg', 'g', 1000.00, '', '', '', 0, 0, '', 0),
(9, '', '566BL', 'Alex Brand ', 'box', '12', 1000.00, '', 'SUPER SPORT', '', 0, 0, 'One', 0),
(10, '', '', '', '', '', 0.00, '', '', '', 0, 0, '', 0),
(11, '', '', '', '', '', 0.00, '', '', '', 0, 0, '', 0),
(12, '', '', '', '', '', 0.00, '', '', '', 0, 0, '', 0),
(13, '', '', '', '', '', 0.00, '', '', '', 0, 0, '', 0),
(14, '', '', '', '', '', 0.00, '', '', '', 0, 0, '', 0),
(15, '1809', '565BL', 'bata', 'Kg', 'g', 1000.00, '', '', 'Black', 5, 0, '', 1),
(16, '', '', '', 'box', 'Pairs', 24.00, '', '', '', 0, 0, NULL, NULL),
(17, '', '', '', 'box', 'pair', 32.00, '', '', '', 0, 0, NULL, NULL),
(18, '', '', '', 'box', 'pcs', 32.00, '', '', '', 0, 0, NULL, NULL),
(19, '', '', '', 'Meter', 'cm', 100.00, '', '', '', 0, 0, NULL, NULL),
(20, '1809', '565BL', 'dghgfjy', 'box', '', 0.00, '', '', '', 0, 0, NULL, NULL),
(21, 'B001', '3324525', 'djjykjhk', 'g', '', 0.00, '', '', '', 0, 0, NULL, NULL),
(22, 'B001', '3324525', 'suger', 'g', 'Pcs', 32.00, '8', 'other', 'Black', 4, 3, NULL, NULL),
(23, '', '566BL', 'Alex Brand ', 'box', '12', 1000.00, NULL, 'SUPER SPORT', NULL, 0, 0, NULL, NULL),
(24, '', '566BL', 'Alex Brand ', 'box', '12', 1000.00, NULL, 'SUPER SPORT', NULL, 1, 1, NULL, NULL),
(25, '', '566BL', 'Alex Brand ', 'KG', 'g', 1000.00, '', '', '', 0, 0, NULL, NULL),
(26, '', '23vb', 'Niche new Brand ', 'box', '1', 1000.00, '', 'Niche', '', 0, 0, NULL, NULL),
(27, '', '23vv', 'Niche new Brand ', 'box', '10', 1000.00, '', 'Niche', '', 0, 0, NULL, NULL),
(28, '', '23vv', 'Niche new Brand ', 'box', '10', 1000.00, '', 'Niche', '', 0, 0, NULL, NULL),
(31, '', 'AL23', 'Allinex brand', 'box', '10', 1000.00, '', '', '', 10, 11, NULL, NULL),
(32, '', 'AL23', 'Allinex brand', 'box', '10', 1000.00, '', '', '', 10, 11, NULL, NULL),
(33, '', 'AL23', 'Allinex brand', 'box', '10', 1000.00, '', '', '', 10, 11, NULL, NULL),
(34, '', 'AL23', 'Allinex brand', 'box', '10', 1000.00, '', '', '', 10, 11, NULL, NULL),
(36, '', '752CC', 'Ceck', 'box', '10', 1250.00, '', 'SUPER SPORT', '', 0, 13, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `item_category`
--

CREATE TABLE `item_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL,
  `category_sub_id` int(11) DEFAULT NULL,
  `category_sub_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_category`
--

INSERT INTO `item_category` (`category_id`, `category_name`, `category_sub_id`, `category_sub_name`) VALUES
(1, '', 1, 'cghj'),
(2, '', 1, 'cghj'),
(3, '', 1, 'cghj'),
(4, '', 1, 'cghj'),
(5, '10', 0, 'cghj');

-- --------------------------------------------------------

--
-- Table structure for table `purcharse_acc_check`
--

CREATE TABLE `purcharse_acc_check` (
  `id` int(11) NOT NULL,
  `cus_id` varchar(50) DEFAULT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `net_amount` decimal(12,2) DEFAULT NULL,
  `check_pay` decimal(12,2) DEFAULT NULL,
  `date_check` date DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `check_no` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purcharse_acc_check`
--

INSERT INTO `purcharse_acc_check` (`id`, `cus_id`, `invoice_no`, `net_amount`, `check_pay`, `date_check`, `status`, `check_no`, `created_at`) VALUES
(1, '1', 'INV1773911949', 200.00, 120.00, '2026-04-09', 'Pending', '123', '2026-04-07 05:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `purcharse_acc_credit`
--

CREATE TABLE `purcharse_acc_credit` (
  `id` int(11) NOT NULL,
  `cus_id` varchar(50) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `net_amount` decimal(10,2) NOT NULL,
  `check_pay` decimal(10,2) NOT NULL,
  `credit_pay` decimal(10,2) NOT NULL,
  `date_credit` date NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purcharse_acc_credit`
--

INSERT INTO `purcharse_acc_credit` (`id`, `cus_id`, `invoice_no`, `net_amount`, `check_pay`, `credit_pay`, `date_credit`, `status`) VALUES
(1, '3', 'gr', 1000.00, 2000.00, 300.00, '2026-03-12', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `purcharse_detail`
--

CREATE TABLE `purcharse_detail` (
  `id` int(11) NOT NULL,
  `purcharce_order_no` varchar(50) NOT NULL,
  `item_barcode` varchar(100) NOT NULL,
  `item_no` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `Qty` int(11) NOT NULL,
  `Cost` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_normal` decimal(10,2) DEFAULT 0.00,
  `discount_normal_rate` decimal(5,2) DEFAULT 0.00,
  `total` decimal(10,2) DEFAULT 0.00,
  `discount_special` decimal(10,2) DEFAULT 0.00,
  `disc_cash` decimal(10,2) DEFAULT 0.00,
  `discount_other` decimal(10,2) DEFAULT 0.00,
  `grand_cost` decimal(10,2) DEFAULT 0.00,
  `grand_profit` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purcharse_detail`
--

INSERT INTO `purcharse_detail` (`id`, `purcharce_order_no`, `item_barcode`, `item_no`, `description`, `size`, `Qty`, `Cost`, `price`, `discount_normal`, `discount_normal_rate`, `total`, `discount_special`, `disc_cash`, `discount_other`, `grand_cost`, `grand_profit`) VALUES
(1, 'cvv', '1809', '13', 'dghgfjy', '12', 6, 500.00, 1000.00, 100.00, 10.00, 5400.00, 300.00, 200.00, 400.00, 3900.00, 1500.00),
(2, '', '', '', '', '12', 1, 0.00, 1000.00, 0.00, 0.00, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(3, '', '', '', 'Allinex brand', '10', 1, 0.00, 1000.00, 0.00, 0.00, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(4, '', '', '', 'Allinex brand', '10', 1, 0.00, 1000.00, 0.00, 0.00, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(5, '', '', '', 'Alex Brand ', '10', 1, 0.00, 1000.00, 0.00, 0.00, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(6, '', '', '', 'Alex Brand ', '10', 1, 0.00, 1000.00, 0.00, 0.00, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `purcharse_detail_temp`
--

CREATE TABLE `purcharse_detail_temp` (
  `id` int(11) NOT NULL,
  `porder_no` varchar(50) DEFAULT NULL,
  `item_no` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `size1` int(11) DEFAULT 0,
  `size2` int(11) DEFAULT 0,
  `size3` int(11) DEFAULT 0,
  `size4` int(11) DEFAULT 0,
  `size5` int(11) DEFAULT 0,
  `size6` int(11) DEFAULT 0,
  `size7` int(11) DEFAULT 0,
  `size8` int(11) DEFAULT 0,
  `size9` int(11) DEFAULT 0,
  `size10` int(11) DEFAULT 0,
  `size11` int(11) DEFAULT 0,
  `size12` int(11) DEFAULT 0,
  `tqty` int(11) DEFAULT NULL,
  `tcost_price` decimal(12,2) DEFAULT NULL,
  `disc_normal` decimal(5,2) DEFAULT NULL,
  `tdisc_normal` decimal(12,2) DEFAULT NULL,
  `ttotal` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purcharse_detail_temp`
--

INSERT INTO `purcharse_detail_temp` (`id`, `porder_no`, `item_no`, `description`, `cost`, `price`, `size1`, `size2`, `size3`, `size4`, `size5`, `size6`, `size7`, `size8`, `size9`, `size10`, `size11`, `size12`, `tqty`, `tcost_price`, `disc_normal`, `tdisc_normal`, `ttotal`, `created_at`) VALUES
(1, '12', 'jhtjk', 'dghgfjy', 200.00, 200.00, 2, 3, 2, 4, 3, 3, 2, 4, 6, 5, 5, 3, 42, 8400.00, 20.00, 1680.00, 6720.00, '2026-04-07 05:08:09');

-- --------------------------------------------------------

--
-- Table structure for table `purcharse_master`
--

CREATE TABLE `purcharse_master` (
  `id` int(11) NOT NULL,
  `pOrder_no` varchar(50) NOT NULL,
  `pDate` date NOT NULL,
  `sup_id` int(11) NOT NULL,
  `subtotal` decimal(10,2) DEFAULT 0.00,
  `disc_special` decimal(10,2) DEFAULT 0.00,
  `disc_cash` decimal(10,2) DEFAULT 0.00,
  `disc_other` decimal(10,2) DEFAULT 0.00,
  `disc_cash_rate` decimal(5,2) DEFAULT 0.00,
  `disc_special_rate` decimal(5,2) DEFAULT 0.00,
  `noOfitem` int(11) DEFAULT 0,
  `noOfQty` int(11) DEFAULT 0,
  `recDate` date DEFAULT NULL,
  `total_Sale_value` decimal(10,2) DEFAULT 0.00,
  `expected_profit` decimal(10,2) DEFAULT 0.00,
  `net_amount` decimal(10,2) DEFAULT 0.00,
  `cash_pay` decimal(10,2) DEFAULT 0.00,
  `check_pay` decimal(10,2) DEFAULT 0.00,
  `credit_pay` decimal(10,2) DEFAULT 0.00,
  `date_check` date DEFAULT NULL,
  `date_credit` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `check_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purcharse_master`
--

INSERT INTO `purcharse_master` (`id`, `pOrder_no`, `pDate`, `sup_id`, `subtotal`, `disc_special`, `disc_cash`, `disc_other`, `disc_cash_rate`, `disc_special_rate`, `noOfitem`, `noOfQty`, `recDate`, `total_Sale_value`, `expected_profit`, `net_amount`, `cash_pay`, `check_pay`, `credit_pay`, `date_check`, `date_credit`, `status`, `check_no`) VALUES
(1, '12', '0000-00-00', 0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, '0000-00-00', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, '0000-00-00', '0000-00-00', 'Pending', ''),
(2, '', '2026-04-21', 0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'Pending', NULL),
(3, '', '2026-04-21', 0, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'Pending', NULL),
(4, '', '2026-04-21', 0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'Pending', NULL),
(5, '', '2026-04-21', 0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'Pending', NULL),
(6, '', '2026-04-21', 0, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'Pending', NULL),
(7, '', '2026-04-21', 0, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'Pending', NULL),
(8, '', '2026-04-21', 0, 1000.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0, 0, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, 'Pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purcharse_return_details`
--

CREATE TABLE `purcharse_return_details` (
  `id` int(11) NOT NULL,
  `purcharce_order_no` varchar(50) NOT NULL,
  `item_no` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `Qty` int(11) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `return_sale` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) DEFAULT 0.00,
  `grand_cost` decimal(10,2) DEFAULT 0.00,
  `grand_profit` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purcharse_return_master`
--

CREATE TABLE `purcharse_return_master` (
  `id` int(11) NOT NULL,
  `return_no` varchar(50) NOT NULL,
  `return_date` date NOT NULL,
  `sup_id` int(11) NOT NULL,
  `total_cost_value` decimal(10,2) DEFAULT 0.00,
  `subtotal` decimal(10,2) DEFAULT 0.00,
  `loss_profit` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_adjust`
--

CREATE TABLE `stock_adjust` (
  `id` int(11) NOT NULL,
  `item_no` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `previous_qty` int(11) DEFAULT NULL,
  `grand_cost` decimal(10,2) DEFAULT NULL,
  `grand_value` decimal(10,2) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_adjust`
--

INSERT INTO `stock_adjust` (`id`, `item_no`, `description`, `qty`, `cost_price`, `sale_price`, `date`, `previous_qty`, `grand_cost`, `grand_value`, `size`, `reference_no`, `status`) VALUES
(2, '12', 'dghgfjy', 25, 1000.00, 3000.00, '2026-03-19', 10, 25000.00, 75000.00, '5', 'REF1773900177', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `stock_current`
--

CREATE TABLE `stock_current` (
  `id` int(11) NOT NULL,
  `item_barcode` varchar(100) DEFAULT NULL,
  `item_no` varchar(100) DEFAULT NULL,
  `item_size` varchar(20) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `grand_cost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_current`
--

INSERT INTO `stock_current` (`id`, `item_barcode`, `item_no`, `item_size`, `description`, `qty`, `cost_price`, `sale_price`, `grand_cost`) VALUES
(1, '', '', '', '', 200, 200.00, 500.00, 40000.00);

-- --------------------------------------------------------

--
-- Table structure for table `stock_generate`
--

CREATE TABLE `stock_generate` (
  `id` int(11) NOT NULL,
  `item_no` varchar(100) DEFAULT NULL,
  `item_brand` varchar(100) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_generate`
--

INSERT INTO `stock_generate` (`id`, `item_no`, `item_brand`, `cost_price`, `sale_price`, `size`, `qty`) VALUES
(3, '12', 'CPI', 200.00, 500.00, '1', 5),
(4, '13', 'CPI', 13000.00, 15000.00, '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(100) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `account_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `supplier_name`, `contact`, `email`, `address`, `account_no`) VALUES
(2, 'W.T.Shakya', '0745623211', 'digsc815@edudept.sp.gov.lk', 'Nuwansiri,Depalakatuwa,Tangalle', '123456987');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$rKS1AM/ZfHKFHdbC64g8EOFtrXEaxg6D.HlTPVfqMeyMH5BFcKGfO', '2026-04-23 07:50:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`cus_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_category`
--
ALTER TABLE `item_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `purcharse_acc_check`
--
ALTER TABLE `purcharse_acc_check`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purcharse_acc_credit`
--
ALTER TABLE `purcharse_acc_credit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purcharse_detail`
--
ALTER TABLE `purcharse_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purcharse_detail_temp`
--
ALTER TABLE `purcharse_detail_temp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purcharse_master`
--
ALTER TABLE `purcharse_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purcharse_return_details`
--
ALTER TABLE `purcharse_return_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purcharse_return_master`
--
ALTER TABLE `purcharse_return_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_adjust`
--
ALTER TABLE `stock_adjust`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_current`
--
ALTER TABLE `stock_current`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_generate`
--
ALTER TABLE `stock_generate`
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
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `cus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `item_category`
--
ALTER TABLE `item_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `purcharse_acc_check`
--
ALTER TABLE `purcharse_acc_check`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purcharse_acc_credit`
--
ALTER TABLE `purcharse_acc_credit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purcharse_detail`
--
ALTER TABLE `purcharse_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `purcharse_detail_temp`
--
ALTER TABLE `purcharse_detail_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purcharse_master`
--
ALTER TABLE `purcharse_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `purcharse_return_details`
--
ALTER TABLE `purcharse_return_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purcharse_return_master`
--
ALTER TABLE `purcharse_return_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_adjust`
--
ALTER TABLE `stock_adjust`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stock_current`
--
ALTER TABLE `stock_current`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock_generate`
--
ALTER TABLE `stock_generate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
