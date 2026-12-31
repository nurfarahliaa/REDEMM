-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2026 at 02:50 AM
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
-- Database: `redemption_ppspm`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `role` enum('admin','cashier') NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `full_name`, `role`, `status`, `created_at`) VALUES
(11, 'admin', '$2y$10$29NWJd7Li4dJxQoPPT/Sp.tnYsjR7OhmFGt5/mEfvWFr8pDczj7vq', 'Admin', 'admin', 1, '2026-12-31 09:07:02'),
(13, 'Cashier', '$2y$10$LSo.wlaO0DfzWf5gqxeuKe00QV4pRJ8tsSstDL3Nrx9fezXa3SbHW', 'MRC TAMAN REMPAH', 'cashier', 1, '2026-12-31 09:09:39');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_code` varchar(20) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_code`, `product_name`, `description`, `status`, `created_at`) VALUES
(1, 'MRC', 'Melaka River Cruise (MRC)', NULL, 1, '2026-12-28 12:34:40'),
(2, 'TCC', 'Tasik Chin Chin (TCC)', NULL, 1, '2026-12-28 12:34:40'),
(3, 'KLPL', 'Kuala Linggi @ Paya Lebar', NULL, 1, '2026-12-28 12:34:40');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `program_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `max_pax` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `pass_label` varchar(100) NOT NULL,
  `clause` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`program_id`, `name`, `start_date`, `end_date`, `max_pax`, `pass_label`, `clause`, `status`) VALUES
(1, 'Pas Smart AI', '2026-12-01', '2027-12-31', 5, 'No. Pas Masuk Smart AI', 'Saya mengesahkan bahawa semua maklumat yang diberikan adalah benar dan tepat. Saya memahami bahawa 1 Pas Masuk Smart AI hanya sah untuk maksimum 5 Pax. Jika bilangan Pax melebihi 5 orang, saya perlu mengisi borang tambahan mengikut bilangan pas yang diperlukan. Saya juga memahami bahawa jika terdapat sebarang maklumat yang tidak sahih, PPSPM berhak untuk tidak memberi kebenaran untuk masuk ke mana-mana produk PPSPM.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `program_products`
--

CREATE TABLE `program_products` (
  `program_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `program_products`
--

INSERT INTO `program_products` (`program_id`, `product_id`) VALUES
(1, 1),
(1, 2),
(1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `redemptions`
--

CREATE TABLE `redemptions` (
  `redemption_id` int(11) NOT NULL,
  `reference_no` varchar(30) NOT NULL,
  `email` varchar(150) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `ic_number` varchar(20) NOT NULL,
  `smart_ai_pass_no` varchar(100) NOT NULL,
  `product_id` int(11) NOT NULL,
  `pax` tinyint(3) UNSIGNED NOT NULL,
  `confirmation` tinyint(1) NOT NULL,
  `privacy_consent_at` datetime NOT NULL,
  `redemption_status` enum('pending','redeemed') NOT NULL DEFAULT 'pending',
  `redeemed_at` datetime DEFAULT NULL,
  `redeemed_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `program_id` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `redemptions`
--

INSERT INTO `redemptions` (`redemption_id`, `reference_no`, `email`, `full_name`, `ic_number`, `smart_ai_pass_no`, `product_id`, `pax`, `confirmation`, `privacy_consent_at`, `redemption_status`, `redeemed_at`, `redeemed_by`, `created_at`, `updated_at`, `program_id`) VALUES
(4, 'RDM-7647B69E52', 'nurfarahliaa@gmail.com', 'Nurfarahlia', '060903040244', '12314342445', 1, 1, 1, '2026-12-31 09:33:48', 'pending', NULL, NULL, '2026-12-31 09:33:48', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `redemption_logs`
--

CREATE TABLE `redemption_logs` (
  `log_id` int(11) NOT NULL,
  `redemption_id` int(11) NOT NULL,
  `action` enum('redeemed','reverted') NOT NULL,
  `performed_by` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `social_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `platform` varchar(30) NOT NULL,
  `social_url` varchar(500) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`social_id`, `product_id`, `platform`, `social_url`, `status`) VALUES
(1, 1, 'Facebook', 'https://www.facebook.com/melakarivercruise/', 1),
(2, 1, 'Instagram', 'https://www.instagram.com/melakarivercruise?igshid=MzRlODBiNWFlZA%3D%3D', 1),
(3, 1, 'TikTok', 'https://www.tiktok.com/@melakarivercruise', 1),
(5, 1, 'Youtube', 'https://www.youtube.com/@ppspm_official', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `product_code` (`product_code`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`program_id`);

--
-- Indexes for table `program_products`
--
ALTER TABLE `program_products`
  ADD PRIMARY KEY (`program_id`,`product_id`);

--
-- Indexes for table `redemptions`
--
ALTER TABLE `redemptions`
  ADD PRIMARY KEY (`redemption_id`),
  ADD UNIQUE KEY `reference_no` (`reference_no`),
  ADD UNIQUE KEY `uq_program_pass` (`program_id`,`smart_ai_pass_no`),
  ADD KEY `idx_ic` (`ic_number`),
  ADD KEY `fk_red_cashier` (`redeemed_by`),
  ADD KEY `idx_dashboard` (`product_id`,`redemption_status`),
  ADD KEY `idx_created` (`created_at`),
  ADD KEY `idx_name` (`full_name`);

--
-- Indexes for table `redemption_logs`
--
ALTER TABLE `redemption_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `fk_log_red` (`redemption_id`),
  ADD KEY `fk_log_user` (`performed_by`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`social_id`),
  ADD UNIQUE KEY `product_id` (`product_id`,`platform`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `program_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `redemptions`
--
ALTER TABLE `redemptions`
  MODIFY `redemption_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `redemption_logs`
--
ALTER TABLE `redemption_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `social_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `redemptions`
--
ALTER TABLE `redemptions`
  ADD CONSTRAINT `fk_red_cashier` FOREIGN KEY (`redeemed_by`) REFERENCES `admins` (`admin_id`),
  ADD CONSTRAINT `fk_red_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  ADD CONSTRAINT `fk_red_program` FOREIGN KEY (`program_id`) REFERENCES `programs` (`program_id`);

--
-- Constraints for table `redemption_logs`
--
ALTER TABLE `redemption_logs`
  ADD CONSTRAINT `fk_log_red` FOREIGN KEY (`redemption_id`) REFERENCES `redemptions` (`redemption_id`),
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`performed_by`) REFERENCES `admins` (`admin_id`);

--
-- Constraints for table `social_links`
--
ALTER TABLE `social_links`
  ADD CONSTRAINT `fk_social_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
