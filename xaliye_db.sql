-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2026 at 07:40 PM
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
-- Database: `xaliye_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `phone`, `address`) VALUES
(49, 'maxamed', '0634441295', 'berbera'),
(50, 'nuur cismaan', '0634545923', NULL),
(51, 'muuse', '06345555446', NULL),
(52, 'ssass', '34343434', NULL),
(53, 'hoodo', '0634559234', 'berbera');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `buying_price` decimal(10,2) DEFAULT 0.00,
  `price_per_unit` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `quantity`, `buying_price`, `price_per_unit`, `description`, `created_at`) VALUES
(13, 'LCD  A12', 5, 8.00, 12.00, NULL, '2026-02-04 14:17:43'),
(14, 'Battery', 0, 8.00, 12.00, NULL, '2026-02-04 14:25:28'),
(15, 'iphone 12', 0, 20.00, 35.00, NULL, '2026-02-04 18:44:45'),
(16, 'LCD 104E', 2, 8.00, 12.00, NULL, '2026-02-07 17:36:01');

-- --------------------------------------------------------

--
-- Table structure for table `propertie`
--

CREATE TABLE `propertie` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `price` varchar(50) NOT NULL,
  `property_type` enum('Buy','Rent','Sell','Commercial') DEFAULT 'Buy',
  `beds` int(11) DEFAULT 0,
  `baths` int(11) DEFAULT 0,
  `sqft` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `price` varchar(50) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `beds` int(11) DEFAULT NULL,
  `baths` int(11) DEFAULT NULL,
  `sqft` varchar(50) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `title`, `location`, `price`, `image_url`, `beds`, `baths`, `sqft`, `is_featured`, `created_at`) VALUES
(1, 'The Azure Modern Villa', 'Beverly Hills, California', '$2,450,000', 'https://images.unsplash.com/photo-1613490493576-7fde63acd811', 5, 4, '4.5k', 1, '2026-02-02 06:28:22'),
(2, 'Skyline Penthouse', 'Downtown District', '$850k', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750', 3, 2, '1.2k', 0, '2026-02-02 06:28:22'),
(3, 'Modern Family Home', 'Greenwood Suburb', '$1.2M', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c', 4, 3, '2.1k', 0, '2026-02-02 06:28:22');

-- --------------------------------------------------------

--
-- Table structure for table `repairs`
--

CREATE TABLE `repairs` (
  `id` int(11) NOT NULL,
  `customer_id` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `device_model` varchar(100) DEFAULT NULL,
  `problem_description` text DEFAULT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `issue_description` text DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `deposit` decimal(10,2) DEFAULT 0.00,
  `status` enum('Pending','In Progress','Ready','Delivered') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` decimal(10,2) DEFAULT 0.00,
  `balance_amount` decimal(10,2) DEFAULT 0.00,
  `created_by` varchar(100) DEFAULT NULL,
  `created_by_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repairs`
--

INSERT INTO `repairs` (`id`, `customer_id`, `customer_phone`, `device_model`, `problem_description`, `serial_number`, `issue_description`, `cost`, `deposit`, `status`, `created_at`, `price`, `balance_amount`, `created_by`, `created_by_id`) VALUES
(50, '49', NULL, 'a12', 'battery', '', NULL, 10.00, 0.00, 'In Progress', '2026-02-08 06:55:44', 10.00, 10.00, 'maxamed', 2),
(51, '50', NULL, 'a12', 'Service: gacan', '', NULL, 3.00, 0.00, 'Pending', '2026-02-08 08:26:09', 3.00, 3.00, 'maxamed', 2),
(52, '51', NULL, 'A12', 'Spare: LCD  A12', '', NULL, 6.00, 0.00, 'Pending', '2026-02-08 08:28:26', 6.00, 6.00, 'maxamed', 2),
(53, '52', NULL, 'a13', 'Spare: LCD 104E', '', NULL, 12.00, 0.00, 'Pending', '2026-02-08 08:33:00', 12.00, 12.00, 'maxamed', 2),
(54, '53', NULL, 'iphone 12', 'Spare: iphone 12', '', NULL, 36.00, 0.00, 'Ready', '2026-02-08 10:17:03', 28.00, 36.00, 'shaaici', 1);

-- --------------------------------------------------------

--
-- Table structure for table `software_services`
--

CREATE TABLE `software_services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `service_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT 'default.png',
  `profile_image` varchar(255) DEFAULT NULL,
  `reset_code` varchar(6) DEFAULT NULL,
  `reset_expire` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','user') DEFAULT 'admin',
  `verification_code` varchar(10) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `status` enum('pending','active','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `image`, `profile_image`, `reset_code`, `reset_expire`, `created_at`, `role`, `verification_code`, `is_verified`, `status`) VALUES
(1, NULL, 'shaaici', 'shaafici@gmail.com', '$2y$10$BMGPOU.pwmhuEPPJBYRyoev6diB5Ksk7jeDh1WZ4iH7HgwagoHT7q', 'default.png', '1770187452_download.jpg', '324655', '2026-02-09 18:18:12', '2026-02-04 05:55:16', 'user', NULL, 0, 'active'),
(2, NULL, 'maxamed cabdilaaahi xasan', 'maxamedabdulahi095@gmail.com', '$2y$10$zoKX0OAqZWaI2Q7Lo1DnMuC/Yen/G6EQHIKLpNFTcxmWUDxHwR7fe', 'default.png', '1770194145_download.jpg', '323975', '2026-02-04 10:14:49', '2026-02-04 07:12:00', 'admin', 'active', 1, 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `propertie`
--
ALTER TABLE `propertie`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `repairs`
--
ALTER TABLE `repairs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `software_services`
--
ALTER TABLE `software_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `propertie`
--
ALTER TABLE `propertie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `repairs`
--
ALTER TABLE `repairs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `software_services`
--
ALTER TABLE `software_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
