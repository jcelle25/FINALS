-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 28, 2025 at 04:07 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ligtasbata_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `baby_tbl`
--

CREATE TABLE `baby_tbl` (
  `baby_id` int NOT NULL,
  `parent_id` int NOT NULL,
  `parent_fname` varchar(50) DEFAULT NULL,
  `parent_lname` varchar(50) DEFAULT NULL,
  `baby_fname` varchar(50) DEFAULT NULL,
  `baby_lname` varchar(50) DEFAULT NULL,
  `birth_date` date NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `address` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `baby_tbl`
--

INSERT INTO `baby_tbl` (`baby_id`, `parent_id`, `parent_fname`, `parent_lname`, `baby_fname`, `baby_lname`, `birth_date`, `gender`, `weight`, `height`, `address`) VALUES
(1, 1, 'Danielle', 'Ramos', 'Ana', 'Santos', '2024-06-14', 'Female', NULL, NULL, 'Purok 2, Barangay Bacungan'),
(2, 1, 'Jackie', 'Santos', 'Mark', 'Santos', '2023-11-22', 'Male', NULL, NULL, 'Purok 2, Barangay Bacungan'),
(4, 7, 'Jorry', 'Aranzado', 'Trisha Jade', 'Aranzado', '2025-04-03', 'Female', 13.00, 50.00, 'bacungan,naujan'),
(6, 7, 'Rena', 'Aranzado', 'Yana', 'Aranzado', '2019-04-03', 'Female', 11.00, 27.00, 'masipit,calapan city'),
(7, 7, 'Myrna', 'Manato', 'janelle', 'manato', '2020-09-24', 'Female', 10.00, 23.00, 'tawagan,calapan city'),
(8, 7, NULL, NULL, 'Etan', 'Ramos', '2018-12-29', 'Male', 15.00, 50.00, 'tawagan,calapan city'),
(9, 7, NULL, NULL, 'maria', 'mercedes', '2025-10-13', 'Male', 13.00, 17.00, 'tawagan,calapan city');

-- --------------------------------------------------------

--
-- Table structure for table `bhw_tbl`
--

CREATE TABLE `bhw_tbl` (
  `bhw_id` int NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('bhw','midwife') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bhw_tbl`
--

INSERT INTO `bhw_tbl` (`bhw_id`, `fname`, `lname`, `contact_number`, `email`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Maria', 'Santos', NULL, NULL, 'bhw', '2025-10-25 16:13:25', NULL),
(2, 'Angela', 'Reyes', NULL, NULL, 'midwife', '2025-10-25 16:13:25', NULL),
(3, 'Liza', 'Cruz', NULL, NULL, 'bhw', '2025-10-25 16:13:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications_tbl`
--

CREATE TABLE `notifications_tbl` (
  `notif_id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text NOT NULL,
  `date_sent` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Unread','Read') DEFAULT 'Unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications_tbl`
--

INSERT INTO `notifications_tbl` (`notif_id`, `user_id`, `message`, `date_sent`, `status`) VALUES
(1, 1, 'Ana Santos is due for Hepatitis B vaccination on March 10, 2025.', '2025-10-22 06:05:38', 'Unread'),
(2, 2, 'Mark Santos is scheduled for Polio vaccination on April 5, 2025.', '2025-10-22 06:05:38', 'Unread');

-- --------------------------------------------------------

--
-- Table structure for table `records_tbl`
--

CREATE TABLE `records_tbl` (
  `record_id` int NOT NULL,
  `baby_id` int NOT NULL,
  `vaccine_id` int NOT NULL,
  `scheduled_date` date NOT NULL,
  `status` enum('Pending','Completed','Missed') DEFAULT 'Pending',
  `dosage_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports_tbl`
--

CREATE TABLE `reports_tbl` (
  `report_id` int NOT NULL,
  `report_title` varchar(150) NOT NULL,
  `report_date` date DEFAULT (curdate()),
  `total_babies` int DEFAULT '0',
  `completed_vaccinations` int DEFAULT '0',
  `pending_vaccinations` int DEFAULT '0',
  `missed_vaccinations` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reports_tbl`
--

INSERT INTO `reports_tbl` (`report_id`, `report_title`, `report_date`, `total_babies`, `completed_vaccinations`, `pending_vaccinations`, `missed_vaccinations`) VALUES
(1, 'Monthly Vaccination Summary - January 2025', '2025-01-31', 25, 15, 7, 3),
(2, 'Monthly Vaccination Summary - February 2025', '2025-02-28', 27, 18, 6, 3),
(3, 'Quarterly Vaccination Report - Q1 2025', '2025-03-31', 27, 21, 5, 1),
(4, 'Barangay Mabuhay Vaccination Overview', '2025-04-30', 30, 25, 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `users_tbl`
--

CREATE TABLE `users_tbl` (
  `user_id` int NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','BHW','Parent') NOT NULL DEFAULT 'Parent',
  `contact_number` varchar(20) DEFAULT NULL,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users_tbl`
--

INSERT INTO `users_tbl` (`user_id`, `first_name`, `last_name`, `email`, `password`, `role`, `contact_number`, `address`, `created_at`) VALUES
(1, 'Maria', 'Fajardo', 'maria@email.com', '12345', 'Parent', NULL, NULL, '2025-10-21 16:39:28'),
(2, NULL, NULL, 'juana@email.com', '12345', 'BHW', NULL, NULL, '2025-10-21 16:39:28'),
(3, 'janelle', 'fajardo', 'fajardojanelle92@gmail.com', '$2y$10$o8IOziPIzD/5mhFqEd91OOHiAnumm2AGCseQctqN6EpeIKsjfoCSi', 'Parent', '09383498947', 'bacungan,naujan', '2025-10-24 11:56:42'),
(4, 'carla', 'delara', 'carla@gmail.com', '$2y$10$mD91iQx.h7b/q/Hs9gV0BuLYSzUQ1VY1WF0w30iic7ftCNHg3QRcu', 'BHW', '09383498947', 'san agustin,naujan', '2025-10-24 12:01:12'),
(5, 'maria', 'mercedes', 'maria@gmail.com', '$2y$10$KkOP9dEz4LiKk.a02cT0/.DqlhaTT5liQiE1zy1Y.UtZdSD7gjf8G', 'Parent', '0992487901', 'tawagan,calapan city', '2025-10-24 12:20:53'),
(6, 'maria', 'mercedes', 'mariabelss@gmail.com', '$2y$10$KBtEj6sjCmdUtOi.jydjV..UJJKZpBBZ6OHbGSmIMf9KYzGHfyZgG', 'Parent', '0992487901', 'tawagan,calapan city', '2025-10-24 15:20:16'),
(7, 'elle', 'bugs', 'elle@gmail.com', '$2y$10$aavCXnJs6qNZkg0wi//qxOch3v224b.s2qu7LJT57sF1rN5MyW/JW', 'Parent', '099248953901', 'bacungan,naujan', '2025-10-24 15:35:16');

-- --------------------------------------------------------

--
-- Table structure for table `vaccination_record_tbl`
--

CREATE TABLE `vaccination_record_tbl` (
  `record_id` int NOT NULL,
  `schedule_id` int NOT NULL,
  `date_administered` date DEFAULT NULL,
  `remarks` text,
  `administered_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vaccination_record_tbl`
--

INSERT INTO `vaccination_record_tbl` (`record_id`, `schedule_id`, `date_administered`, `remarks`, `administered_by`) VALUES
(1, 1, '2025-01-10', 'Completed successfully', NULL),
(2, 2, NULL, 'Upcoming vaccination', NULL),
(3, 3, NULL, 'Scheduled for April', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vaccination_schedule_tbl`
--

CREATE TABLE `vaccination_schedule_tbl` (
  `schedule_id` int NOT NULL,
  `baby_id` int NOT NULL,
  `vaccine_id` int NOT NULL,
  `scheduled_date` date NOT NULL,
  `status` enum('Pending','Completed','Missed') DEFAULT 'Pending',
  `dosage_number` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vaccination_schedule_tbl`
--

INSERT INTO `vaccination_schedule_tbl` (`schedule_id`, `baby_id`, `vaccine_id`, `scheduled_date`, `status`, `dosage_number`) VALUES
(1, 1, 1, '2025-01-10', 'Completed', 1),
(2, 1, 2, '2025-02-10', 'Pending', 1),
(3, 1, 3, '2025-07-10', 'Pending', 2);

-- --------------------------------------------------------

--
-- Table structure for table `vaccination_sched_admin_tbl`
--

CREATE TABLE `vaccination_sched_admin_tbl` (
  `schedule_id` int NOT NULL,
  `baby_id` int NOT NULL,
  `vaccine_id` int NOT NULL,
  `scheduled_date` date NOT NULL,
  `dosage_number` int NOT NULL,
  `status` enum('Pending','Completed','Missed') DEFAULT 'Pending',
  `bhw_id` int DEFAULT NULL,
  `assigned_staff` int DEFAULT NULL,
  `assigned_staff_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vaccination_sched_admin_tbl`
--

INSERT INTO `vaccination_sched_admin_tbl` (`schedule_id`, `baby_id`, `vaccine_id`, `scheduled_date`, `dosage_number`, `status`, `bhw_id`, `assigned_staff`, `assigned_staff_name`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2025-10-27', 4, 'Pending', 1, NULL, NULL, '2025-10-26 10:36:12', NULL),
(2, 7, 1, '2025-10-25', 2, 'Completed', 2, NULL, NULL, '2025-10-26 10:37:01', NULL),
(3, 2, 1, '2025-10-24', 1, 'Completed', 3, NULL, NULL, '2025-10-26 10:42:12', NULL),
(4, 4, 2, '2025-10-28', 1, 'Pending', 2, NULL, NULL, '2025-10-26 11:09:17', NULL),
(5, 6, 1, '2025-10-29', 1, 'Pending', 3, NULL, NULL, '2025-10-26 17:15:31', NULL),
(6, 9, 3, '2025-10-29', 2, 'Pending', 2, NULL, NULL, '2025-10-27 05:45:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vaccine_tbl`
--

CREATE TABLE `vaccine_tbl` (
  `vaccine_id` int NOT NULL,
  `vaccine_name` varchar(100) NOT NULL,
  `description` text,
  `recommended_age` varchar(50) DEFAULT NULL,
  `dosage_number` int DEFAULT '1',
  `age_required_months` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `vaccine_tbl`
--

INSERT INTO `vaccine_tbl` (`vaccine_id`, `vaccine_name`, `description`, `recommended_age`, `dosage_number`, `age_required_months`) VALUES
(1, 'BCG', 'Protects against tuberculosis', NULL, 1, 0),
(2, 'Hepatitis B', 'Protects against hepatitis infection', NULL, 1, 1),
(3, 'Hepatitis B', 'Protects against hepatitis infection', NULL, 2, 6),
(4, 'Polio', 'Prevents poliomyelitis infection', NULL, 1, 2),
(5, 'Polio', 'Prevents poliomyelitis infection', NULL, 2, 4),
(6, 'Polio', 'Prevents poliomyelitis infection', NULL, 3, 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `baby_tbl`
--
ALTER TABLE `baby_tbl`
  ADD PRIMARY KEY (`baby_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `bhw_tbl`
--
ALTER TABLE `bhw_tbl`
  ADD PRIMARY KEY (`bhw_id`);

--
-- Indexes for table `notifications_tbl`
--
ALTER TABLE `notifications_tbl`
  ADD PRIMARY KEY (`notif_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `records_tbl`
--
ALTER TABLE `records_tbl`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `baby_id` (`baby_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `reports_tbl`
--
ALTER TABLE `reports_tbl`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `users_tbl`
--
ALTER TABLE `users_tbl`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccination_record_tbl`
--
ALTER TABLE `vaccination_record_tbl`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `vaccination_schedule_tbl`
--
ALTER TABLE `vaccination_schedule_tbl`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `baby_id` (`baby_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `vaccination_sched_admin_tbl`
--
ALTER TABLE `vaccination_sched_admin_tbl`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `fk_baby` (`baby_id`),
  ADD KEY `fk_vaccine` (`vaccine_id`),
  ADD KEY `bhw_id` (`bhw_id`);

--
-- Indexes for table `vaccine_tbl`
--
ALTER TABLE `vaccine_tbl`
  ADD PRIMARY KEY (`vaccine_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `baby_tbl`
--
ALTER TABLE `baby_tbl`
  MODIFY `baby_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `bhw_tbl`
--
ALTER TABLE `bhw_tbl`
  MODIFY `bhw_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications_tbl`
--
ALTER TABLE `notifications_tbl`
  MODIFY `notif_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `records_tbl`
--
ALTER TABLE `records_tbl`
  MODIFY `record_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports_tbl`
--
ALTER TABLE `reports_tbl`
  MODIFY `report_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users_tbl`
--
ALTER TABLE `users_tbl`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vaccination_record_tbl`
--
ALTER TABLE `vaccination_record_tbl`
  MODIFY `record_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vaccination_schedule_tbl`
--
ALTER TABLE `vaccination_schedule_tbl`
  MODIFY `schedule_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vaccination_sched_admin_tbl`
--
ALTER TABLE `vaccination_sched_admin_tbl`
  MODIFY `schedule_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `vaccine_tbl`
--
ALTER TABLE `vaccine_tbl`
  MODIFY `vaccine_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `baby_tbl`
--
ALTER TABLE `baby_tbl`
  ADD CONSTRAINT `baby_tbl_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `users_tbl` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications_tbl`
--
ALTER TABLE `notifications_tbl`
  ADD CONSTRAINT `notifications_tbl_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users_tbl` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `records_tbl`
--
ALTER TABLE `records_tbl`
  ADD CONSTRAINT `records_tbl_ibfk_1` FOREIGN KEY (`baby_id`) REFERENCES `baby_tbl` (`baby_id`),
  ADD CONSTRAINT `records_tbl_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccine_tbl` (`vaccine_id`);

--
-- Constraints for table `vaccination_record_tbl`
--
ALTER TABLE `vaccination_record_tbl`
  ADD CONSTRAINT `vaccination_record_tbl_ibfk_1` FOREIGN KEY (`schedule_id`) REFERENCES `vaccination_schedule_tbl` (`schedule_id`) ON DELETE CASCADE;

--
-- Constraints for table `vaccination_schedule_tbl`
--
ALTER TABLE `vaccination_schedule_tbl`
  ADD CONSTRAINT `vaccination_schedule_tbl_ibfk_1` FOREIGN KEY (`baby_id`) REFERENCES `baby_tbl` (`baby_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vaccination_schedule_tbl_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccine_tbl` (`vaccine_id`) ON DELETE CASCADE;

--
-- Constraints for table `vaccination_sched_admin_tbl`
--
ALTER TABLE `vaccination_sched_admin_tbl`
  ADD CONSTRAINT `fk_baby` FOREIGN KEY (`baby_id`) REFERENCES `baby_tbl` (`baby_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_vaccine` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccine_tbl` (`vaccine_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `vaccination_sched_admin_tbl_ibfk_1` FOREIGN KEY (`bhw_id`) REFERENCES `bhw_tbl` (`bhw_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
