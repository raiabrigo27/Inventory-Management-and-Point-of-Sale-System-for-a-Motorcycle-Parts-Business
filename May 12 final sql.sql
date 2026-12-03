-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 11:09 AM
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
-- Database: `md_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` char(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$4mEvQkJ7n4ewAAOuElsOUuZXwEp6IGGyjaYQ2eCQPcxT0qP7pYpEW');

-- --------------------------------------------------------

--
-- Table structure for table `bundles`
--

CREATE TABLE `bundles` (
  `bundle_id` int(11) NOT NULL,
  `bundle_name` varchar(100) NOT NULL,
  `bundle_discount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `bundle_status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bundles`
--

INSERT INTO `bundles` (`bundle_id`, `bundle_name`, `bundle_discount`, `bundle_status`, `created_at`) VALUES
(9001, 'Newbie Motorist Bundle', 10.00, 'active', '2025-05-04 19:40:21'),
(9003, 'Premium Bundle 1', 12.00, 'active', '2025-05-05 00:13:21');

-- --------------------------------------------------------

--
-- Table structure for table `bundle_items`
--

CREATE TABLE `bundle_items` (
  `bundle_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bundle_items`
--

INSERT INTO `bundle_items` (`bundle_id`, `prod_id`, `qty`) VALUES
(9001, 4, 1),
(9001, 5, 1),
(9001, 8, 1),
(9001, 9, 1),
(9001, 10, 1),
(9003, 1, 1),
(9003, 16, 1),
(9003, 17, 1),
(9003, 18, 1),
(9003, 20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `prod_id` int(11) NOT NULL,
  `prod_img` varchar(255) NOT NULL,
  `prod_name` varchar(100) NOT NULL,
  `prod_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `prod_qty` int(11) NOT NULL DEFAULT 0,
  `prod_brand` varchar(50) NOT NULL,
  `prod_status` enum('Available','OutOfStock') DEFAULT NULL,
  `prod_category` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`prod_id`, `prod_img`, `prod_name`, `prod_price`, `prod_qty`, `prod_brand`, `prod_status`, `prod_category`, `created_at`) VALUES
(1, 'http://localhost/images/Bolts.jpg', 'Bolts', 190.00, 25, 'No Brand', 'Available', 'Bolts', '2025-04-21 15:12:31'),
(2, 'http://localhost/images/3%20way%20switch.jpg', '3 Way Switch', 32.00, 10, 'Domino', 'Available', 'Electronics', '2025-04-21 15:12:31'),
(3, 'http://localhost/images/fuse%20box.jpg', 'Fuse box', 9.00, 10, 'No Brand', 'Available', 'Electronics', '2025-04-21 15:12:31'),
(4, '/images/halo switch.jpg', 'Halo switch', 78.00, 20, 'No Brand', 'Available', 'Wiring', '2025-04-21 15:12:31'),
(5, '/images/bracket.jpg', 'Bracket', 171.00, 18, 'CNC Machining', 'Available', 'Bracket', '2025-04-21 15:12:31'),
(6, 'http://localhost/images/automotive%20wire.jpg', 'Automotive Wire', 69.00, 11, 'No Brand', 'Available', 'Wiring', '2025-04-21 15:12:31'),
(7, 'http://localhost/images/passing%20switch.jpg', 'Passing switch', 46.00, 9, 'No Brand', 'Available', 'Wiring', '2025-04-21 15:12:31'),
(8, '/images/piaa oto style horn.jpg', 'PIAA OTO style horn', 749.00, 29, 'PIAA', 'Available', 'Horns', '2025-04-21 15:12:31'),
(9, '/images/relay.jpg', 'Relay', 40.00, 28, 'No Brand', 'Available', 'Wiring', '2025-04-21 15:12:31'),
(10, '/images/socket terminal.jpg', 'Socket terminal', 27.00, 25, 'No Brand', 'Available', 'Wiring', '2025-04-21 15:12:31'),
(11, 'http://localhost/images/senlo%20m1%20mdl%2030%20watts.webp', 'Product 11', 768.99, 9, 'LG', 'Available', 'Electronics', '2025-04-21 15:12:31'),
(12, 'http://localhost/html/product_12.jpg', 'Product 12', 409.73, 11, 'Xiaomi', 'Available', 'Accessories', '2025-04-21 15:12:31'),
(13, 'product_13.jpg', 'Product 13', 357.55, 14, 'LG', 'Available', 'Accessories', '2025-04-21 15:12:31'),
(14, 'http://localhost/html/product_14.jpg', 'Product 14', 424.03, 10, 'Sony', 'Available', 'Electronics', '2025-04-21 15:12:31'),
(15, 'product_15.jpg', 'Product 15', 184.32, 44, 'Apple', 'Available', 'Electronics', '2025-04-21 15:12:31'),
(16, 'http://localhost/html/product_16.jpg', 'Product 16', 787.09, 0, 'LG', 'OutOfStock', 'Electronics', '2025-04-21 15:12:31'),
(17, 'http://localhost/html/product_17.jpg', 'Product 17', 146.41, 11, 'Huawei', 'Available', 'Accessories', '2025-04-21 15:12:31'),
(18, 'http://localhost/html/product_18.jpg', 'Product 18', 303.42, 8, 'Huawei', 'Available', 'Accessories', '2025-04-21 15:12:31'),
(19, 'product_19.jpg', 'Product 19', 212.76, 10, 'Xiaomi', 'Available', 'Electronics', '2025-04-21 15:12:31'),
(20, 'product_20.jpg', 'Product 20', 692.89, 19, 'Xiaomi', 'Available', 'Gadgets', '2025-04-21 15:12:31'),
(21, '/images/senlo m1a plus mdl 50 watts.webp', 'senlo m1a plus mdl 50 watts', 149.99, 48, 'Senlo', 'Available', 'Battery', '2025-04-21 17:06:35'),
(22, 'http://localhost/html/motorwheel.png', 'senlo m1 mdl 30 watts', 123.00, 5, 'tiredMichelin', 'Available', 'tires', '2025-04-21 17:10:06'),
(1001, 'servicecharge.png', 'Service Charge', 850.00, 9997, '', 'Available', '', '2025-05-05 00:32:48');

--
-- Triggers `inventory`
--
DELIMITER $$
CREATE TRIGGER `product_status_notif` AFTER UPDATE ON `inventory` FOR EACH ROW BEGIN
    DECLARE threshold INT DEFAULT 10;
    DECLARE current_status ENUM('Available', 'LowStock', 'OutOfStock');
    DECLARE notif_sent BOOLEAN;

    SELECT prod_threshold, prod_status, prod_notif
    INTO threshold, current_status, notif_sent
    FROM product_notifications
    WHERE prod_id = NEW.prod_id;

    IF NEW.prod_qty <= threshold AND NEW.prod_qty > 0 THEN
        UPDATE product_notifications
        SET prod_status = 'LowStock'
        WHERE prod_id = NEW.prod_id;
        
        IF notif_sent = FALSE THEN
            UPDATE product_notifications
            SET prod_notif = TRUE
            WHERE prod_id = NEW.prod_id;
        END IF;
        
    ELSEIF NEW.prod_qty = 0 THEN
        UPDATE product_notifications
        SET prod_status = 'OutOfStock'
        WHERE prod_id = NEW.prod_id;
        
        IF notif_sent = FALSE THEN
            UPDATE product_notifications
            SET prod_notif = TRUE
            WHERE prod_id = NEW.prod_id;
        END IF;

    ELSE
        UPDATE product_notifications
        SET prod_status = 'Available',
            prod_notif = FALSE
        WHERE prod_id = NEW.prod_id;
    END IF;

END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_product_status` BEFORE UPDATE ON `inventory` FOR EACH ROW BEGIN
    IF NEW.prod_qty = 0 THEN
        SET NEW.prod_status = 'OutOfStock';
    ELSE
        SET NEW.prod_status = 'Available';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `product_notifications`
--

CREATE TABLE `product_notifications` (
  `prod_id` int(11) NOT NULL,
  `prod_status` enum('Available','LowStock','OutOfStock') DEFAULT 'Available',
  `prod_threshold` int(11) NOT NULL DEFAULT 10,
  `prod_notif` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_notifications`
--

INSERT INTO `product_notifications` (`prod_id`, `prod_status`, `prod_threshold`, `prod_notif`) VALUES
(1, 'Available', 10, 0),
(2, 'LowStock', 10, 1),
(3, 'LowStock', 10, 1),
(4, 'Available', 10, 0),
(5, 'Available', 10, 0),
(6, 'Available', 10, 0),
(7, 'LowStock', 10, 1),
(8, 'Available', 10, 0),
(9, 'Available', 10, 0),
(10, 'Available', 10, 0),
(11, 'LowStock', 10, 1),
(12, 'Available', 10, 0),
(13, 'Available', 10, 0),
(14, 'LowStock', 10, 1),
(15, 'Available', 10, 0),
(16, 'OutOfStock', 10, 1),
(17, 'Available', 10, 0),
(18, 'LowStock', 10, 1),
(19, 'LowStock', 10, 0),
(20, 'Available', 10, 0),
(21, 'Available', 10, 0),
(22, 'LowStock', 10, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sales_id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL CHECK (`quantity` > 0),
  `unit_price` decimal(10,2) NOT NULL CHECK (`unit_price` >= 0),
  `discount` decimal(10,2) DEFAULT 0.00 CHECK (`discount` >= 0),
  `subtotal` decimal(10,2) GENERATED ALWAYS AS (`quantity` * (`unit_price` - `discount`)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sales_id`, `transaction_id`, `prod_id`, `quantity`, `unit_price`, `discount`) VALUES
(1, 1, 9, 2, 269.66, 45.29),
(2, 1, 13, 2, 357.55, 13.18),
(3, 1, 18, 1, 303.42, 19.80),
(4, 1, 10, 2, 352.16, 2.16),
(5, 2, 11, 2, 768.99, 46.46),
(6, 3, 5, 1, 809.90, 23.19),
(7, 3, 11, 1, 768.99, 27.99),
(8, 3, 8, 1, 501.74, 44.18),
(9, 3, 2, 3, 921.39, 14.07),
(10, 4, 20, 2, 692.89, 1.57),
(11, 5, 8, 1, 501.74, 35.46),
(12, 5, 5, 2, 809.90, 38.82),
(13, 5, 4, 3, 585.63, 17.20),
(14, 6, 4, 2, 585.63, 24.85),
(15, 6, 13, 1, 357.55, 3.73),
(16, 6, 10, 3, 352.16, 15.69),
(17, 6, 1, 3, 136.60, 3.13),
(18, 6, 19, 1, 212.76, 36.59),
(19, 7, 1, 3, 136.60, 45.18),
(20, 7, 8, 3, 501.74, 20.88),
(21, 7, 6, 1, 798.03, 48.77),
(22, 8, 8, 2, 501.74, 42.09),
(23, 9, 14, 2, 424.03, 35.30),
(24, 9, 1, 1, 136.60, 29.47),
(25, 9, 20, 3, 692.89, 27.66),
(26, 9, 18, 2, 303.42, 37.31),
(27, 9, 7, 3, 263.90, 47.90),
(28, 10, 11, 3, 768.99, 41.59),
(29, 11, 4, 3, 585.63, 26.47),
(30, 11, 11, 3, 768.99, 20.39),
(31, 11, 20, 2, 692.89, 49.97),
(32, 12, 7, 1, 263.90, 0.50),
(33, 12, 2, 3, 921.39, 40.31),
(34, 12, 3, 1, 378.50, 43.73),
(35, 12, 5, 3, 809.90, 49.65),
(36, 13, 9, 2, 269.66, 15.74),
(37, 13, 6, 3, 798.03, 13.93),
(38, 13, 19, 2, 212.76, 6.13),
(39, 13, 1, 3, 136.60, 22.20),
(40, 14, 4, 2, 585.63, 29.41),
(41, 14, 16, 1, 787.09, 44.14),
(42, 15, 15, 1, 184.32, 36.37),
(43, 15, 5, 1, 809.90, 7.56),
(44, 15, 14, 1, 424.03, 35.71),
(45, 15, 10, 2, 352.16, 42.77),
(46, 15, 16, 3, 787.09, 42.40),
(47, 16, 8, 3, 501.74, 27.28),
(48, 16, 16, 3, 787.09, 4.88),
(49, 16, 18, 1, 303.42, 24.49),
(50, 16, 6, 1, 798.03, 24.55),
(51, 17, 12, 2, 409.73, 32.75),
(52, 17, 2, 2, 921.39, 43.51),
(53, 18, 19, 1, 212.76, 33.81),
(54, 18, 10, 2, 352.16, 28.41),
(55, 18, 4, 1, 585.63, 18.30),
(56, 18, 13, 2, 357.55, 25.95),
(57, 19, 6, 1, 798.03, 1.33),
(58, 19, 3, 2, 378.50, 44.47),
(59, 20, 11, 3, 768.99, 11.33),
(60, 20, 15, 1, 184.32, 30.09),
(61, 22, 1, 1, 136.60, 0.00),
(62, 23, 1, 1, 136.60, 0.00),
(63, 23, 14, 1, 424.03, 0.00),
(64, 23, 18, 1, 303.42, 0.00),
(65, 24, 1, 1, 136.60, 0.00),
(66, 25, 8, 1, 501.74, 0.00),
(67, 26, 21, 1, 149.99, 0.00),
(68, 27, 16, 1, 787.09, 0.00),
(69, 28, 1, 1, 136.60, 0.00),
(70, 30, 22, 1, 123.00, 0.00),
(71, 31, 4, 2, 585.63, 0.00),
(72, 32, 2, 1, 921.39, 0.00),
(73, 33, 1, 6, 136.60, 0.00),
(74, 34, 20, 2, 692.89, 0.00),
(75, 35, 15, 1, 184.32, 0.00),
(76, 36, 21, 1, 149.99, 0.00),
(77, 37, 1, 1, 136.60, 0.00),
(78, 37, 8, 1, 501.74, 0.00),
(79, 37, 10, 1, 352.16, 0.00),
(80, 38, 14, 1, 424.03, 0.00),
(81, 38, 15, 1, 184.32, 0.00),
(82, 39, 2, 1, 921.39, 0.00),
(83, 40, 2, 1, 921.39, 0.00),
(84, 41, 14, 3, 424.03, 0.00),
(85, 42, 3, 9, 378.50, 0.00),
(86, 43, 3, 2, 378.50, 0.00),
(87, 44, 1, 1, 136.60, 0.00),
(88, 45, 4, 1, 585.63, 0.00),
(89, 45, 5, 1, 809.90, 0.00),
(90, 45, 8, 1, 501.74, 0.00),
(91, 45, 9, 1, 269.66, 0.00),
(92, 45, 10, 1, 352.16, 0.00),
(93, 46, 14, 1, 424.03, 0.00),
(94, 47, 1, 1, 136.60, 0.00),
(95, 48, 1001, 1, 850.00, 0.00),
(96, 49, 4, 1, 585.63, 0.00),
(97, 49, 5, 1, 809.90, 0.00),
(98, 49, 8, 1, 501.74, 0.00),
(99, 49, 9, 1, 269.66, 0.00),
(100, 49, 10, 1, 352.16, 0.00),
(101, 49, 1001, 1, 850.00, 0.00),
(102, 50, 1, 1, 190.00, 0.00),
(103, 51, 1, 1, 190.00, 0.00),
(104, 51, 4, 1, 75.00, 0.00),
(105, 51, 5, 1, 171.00, 0.00),
(106, 51, 8, 1, 749.00, 0.00),
(107, 51, 9, 1, 40.00, 0.00),
(108, 51, 10, 1, 27.00, 0.00),
(109, 52, 2, 1, 32.00, 0.00),
(110, 52, 4, 1, 78.00, 0.00),
(111, 52, 5, 1, 171.00, 0.00),
(112, 52, 8, 1, 749.00, 0.00),
(113, 52, 9, 1, 40.00, 0.00),
(114, 52, 10, 1, 27.00, 0.00),
(115, 53, 3, 1, 9.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `transaction_number` varchar(30) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `service_charge` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) NOT NULL,
  `remarks` text DEFAULT NULL,
  `transaction_date` datetime DEFAULT current_timestamp(),
  `payment_amount` decimal(10,2) NOT NULL,
  `change_amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `transaction_number`, `total_amount`, `service_charge`, `payment_method`, `remarks`, `transaction_date`, `payment_amount`, `change_amount`) VALUES
(1, 'TXN-1001', 2126.15, 5.05, 'Cash', '', '2025-05-11 12:33:17', 0.00, 0.00),
(2, 'TXN-1002', 1493.96, 48.90, 'Cash', '', '2025-04-21 10:09:59', 0.00, 0.00),
(3, 'TXN-1003', 4744.74, 37.51, 'Card', '', '2025-04-20 19:27:52', 0.00, 0.00),
(4, 'TXN-1004', 1432.53, 49.89, 'Cash', '', '2024-02-17 12:49:19', 0.00, 0.00),
(5, 'TXN-1005', 3720.97, 7.24, 'Online', '', '2023-08-24 18:37:23', 0.00, 0.00),
(6, 'TXN-1006', 3069.27, 7.90, 'Card', '', '2023-09-04 17:22:22', 0.00, 0.00),
(7, 'TXN-1007', 2491.01, 24.91, 'Cash', '', '2024-10-21 05:18:03', 0.00, 0.00),
(8, 'TXN-1008', 955.39, 36.09, 'Card', '', '2024-07-30 04:19:41', 0.00, 0.00),
(9, 'TXN-1009', 4080.82, 20.32, 'Online', '', '2023-12-26 04:07:44', 0.00, 0.00),
(10, 'TXN-1010', 2186.61, 4.41, 'Cash', '', '2024-08-13 02:21:56', 0.00, 0.00),
(11, 'TXN-1011', 5210.84, 1.72, 'Cash', '', '2023-10-02 10:22:28', 0.00, 0.00),
(12, 'TXN-1012', 5533.72, 11.56, 'Online', '', '2023-02-10 16:39:11', 0.00, 0.00),
(13, 'TXN-1013', 3634.22, 17.62, 'Online', '', '2023-06-26 02:40:02', 0.00, 0.00),
(14, 'TXN-1014', 1879.78, 24.39, 'Card', '', '2023-03-17 16:30:47', 0.00, 0.00),
(15, 'TXN-1015', 4238.34, 46.88, 'Online', '', '2024-11-16 00:46:55', 0.00, 0.00),
(16, 'TXN-1016', 4869.87, 47.45, 'Cash', '', '2024-07-23 23:04:54', 0.00, 0.00),
(17, 'TXN-1017', 2531.32, 21.60, 'Cash', '', '2023-08-17 05:31:05', 0.00, 0.00),
(18, 'TXN-1018', 2102.92, 45.94, 'Cash', '', '2023-12-30 13:28:12', 0.00, 0.00),
(19, 'TXN-1019', 1496.73, 31.97, 'Cash', '', '2023-07-12 12:29:02', 0.00, 0.00),
(20, 'TXN-1020', 2455.03, 27.82, 'Card', '', '2023-09-29 10:14:35', 0.00, 0.00),
(22, 'TXN-00022', 136.60, 0.00, 'Cash', 'N/A', '2025-04-22 14:42:45', 0.00, 0.00),
(23, 'TXN-00023', 864.05, 0.00, 'Cash', 'N/A', '2025-04-22 14:43:41', 0.00, 0.00),
(24, 'TXN-00024', 136.60, 0.00, 'Cash', 'N/A', '2025-04-22 14:52:37', 0.00, 0.00),
(25, 'TXN-00025', 501.74, 0.00, 'Cash', 'N/A', '2025-04-22 15:03:35', 0.00, 0.00),
(26, 'TXN-00026', 149.99, 0.00, 'Cash', 'N/A', '2025-04-22 15:03:56', 0.00, 0.00),
(27, 'TXN-00027', 787.09, 0.00, 'Cash', 'N/A', '2025-04-22 15:04:47', 0.00, 0.00),
(28, 'TXN-00028', 136.60, 0.00, 'Cash', 'N/A', '2025-04-22 15:05:07', 0.00, 0.00),
(30, 'TXN-00030', 123.00, 0.00, 'Cash', 'N/A', '2025-04-22 15:09:06', 0.00, 0.00),
(31, 'TXN-00031', 1171.26, 0.00, 'Cash', 'N/A', '2025-04-22 15:13:13', 0.00, 0.00),
(32, 'TXN-00032', 921.39, 0.00, 'Cash', 'N/A', '2025-04-22 15:13:53', 0.00, 0.00),
(33, 'TXN-00033', 819.60, 0.00, 'Cash', 'N/A', '2025-04-22 15:16:56', 0.00, 0.00),
(34, 'TXN-00034', 1385.78, 0.00, 'Cash', 'N/A', '2025-04-22 15:25:29', 0.00, 0.00),
(35, 'TXN-00035', 184.32, 0.00, 'Cash', 'N/A', '2025-04-22 15:29:40', 200.00, 0.00),
(36, 'TXN-00036', 149.99, 0.00, 'Cash', 'N/A', '2025-04-22 15:33:59', 200.00, 50.01),
(37, 'TXN-00037', 990.50, 0.00, 'e-wallet', 'N/A', '2025-04-22 15:45:07', 1000.00, 9.50),
(38, 'TXN-00038', 608.35, 0.00, 'e-wallet', 'N/A', '2025-04-22 15:45:51', 620.00, 11.65),
(39, 'TXN-00039', 921.39, 0.00, 'cash', 'N/A', '2025-04-26 20:04:08', 1000.00, 78.61),
(40, 'TXN-00040', 921.39, 0.00, 'cash', 'N/A', '2025-04-26 20:10:06', 1000.00, 78.61),
(41, 'TXN-00041', 1272.09, 0.00, 'e-wallet', 'N/A', '2025-04-26 20:10:47', 1400.00, 127.91),
(42, 'TXN-00042', 3406.50, 0.00, 'banktransfer', '0', '2025-05-04 21:52:05', 3500.00, 93.50),
(43, 'TXN-00043', 757.00, 0.00, 'cash', '0', '2025-05-04 21:52:35', 800.00, 43.00),
(44, 'TXN-00044', 136.60, 0.00, 'creditcard', '0', '2025-05-05 11:23:21', 150.00, 0.00),
(45, 'TXN-00045', 2267.18, 0.00, 'creditcard', '0', '2025-05-05 11:23:56', 2500.00, 232.82),
(46, 'TXN-00046', 424.03, 0.00, 'banktransfer', '0', '2025-05-05 11:31:10', 500.00, 75.97),
(47, 'TXN-00047', 136.60, 0.00, 'e-wallet', '0', '2025-05-05 19:59:36', 140.00, 3.40),
(48, 'TXN-00048', 850.00, 0.00, 'e-wallet', '0', '2025-05-05 20:45:44', 900.00, 50.00),
(49, 'TXN-00049', 3117.18, 0.00, 'cash', '0', '2025-05-05 20:48:31', 3500.00, 382.82),
(50, 'TXN-00050', 190.00, 0.00, 'banktransfer', '0', '2025-05-10 14:30:20', 200.00, 10.00),
(51, 'TXN-00051', 1145.80, 0.00, 'cash', '0', '2025-05-11 16:55:58', 1200.00, 54.20),
(52, 'TXN-00052', 990.50, 0.00, 'banktransfer', '0', '2025-05-11 21:53:28', 1000.00, 9.50),
(53, 'TXN-00053', 9.00, 0.00, 'cash', '0', '2025-05-11 21:59:42', 10.00, 1.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminlogin`
--
ALTER TABLE `adminlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bundles`
--
ALTER TABLE `bundles`
  ADD PRIMARY KEY (`bundle_id`);

--
-- Indexes for table `bundle_items`
--
ALTER TABLE `bundle_items`
  ADD PRIMARY KEY (`bundle_id`,`prod_id`),
  ADD KEY `prod_id` (`prod_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`prod_id`);

--
-- Indexes for table `product_notifications`
--
ALTER TABLE `product_notifications`
  ADD PRIMARY KEY (`prod_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sales_id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `prod_id` (`prod_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD UNIQUE KEY `transaction_number` (`transaction_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminlogin`
--
ALTER TABLE `adminlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bundles`
--
ALTER TABLE `bundles`
  MODIFY `bundle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9010;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `prod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1004;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bundle_items`
--
ALTER TABLE `bundle_items`
  ADD CONSTRAINT `bundle_items_ibfk_1` FOREIGN KEY (`bundle_id`) REFERENCES `bundles` (`bundle_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bundle_items_ibfk_2` FOREIGN KEY (`prod_id`) REFERENCES `inventory` (`prod_id`) ON DELETE CASCADE;

--
-- Constraints for table `product_notifications`
--
ALTER TABLE `product_notifications`
  ADD CONSTRAINT `product_notifications_ibfk_1` FOREIGN KEY (`prod_id`) REFERENCES `inventory` (`prod_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`prod_id`) REFERENCES `inventory` (`prod_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
