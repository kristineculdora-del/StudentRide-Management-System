-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 12:04 PM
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
-- Database: `studentride`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(140) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_admin','admin') NOT NULL DEFAULT 'admin',
  `phone` varchar(40) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`, `updated_at`, `profile_image`) VALUES
(1, 'Juan Camingue', 'juan@gmail.com', '$2y$10$kNcEf6PLMytNGetu5cVsB.LZn0qZTdTPQywy0h9NsfRjGNncRMGxu', 'super_admin', '09876543210', 1, '2026-12-01 04:26:50', '2026-12-03 02:17:48', 'uploads/profiles/admin-1-54095ec6e984791e.png');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `body` text NOT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'general',
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'published',
  `publish_at` datetime DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attendance_date` date NOT NULL,
  `trip_period` enum('morning','noon','afternoon') NOT NULL,
  `status` enum('present','absent','late','excused') NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rode` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `trip_id`, `attendance_date`, `trip_period`, `status`, `remarks`, `recorded_by`, `created_at`, `rode`) VALUES
(1, 1, NULL, '2026-12-01', 'morning', 'present', NULL, 1, '2026-12-01 04:47:56', 1),
(2, 2, NULL, '2026-12-01', 'morning', 'absent', NULL, 1, '2026-12-01 04:47:56', 0);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity` varchar(80) NOT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `admin_id`, `action`, `entity`, `entity_id`, `created_at`) VALUES
(1, 1, 'login', 'admin', 1, '2026-12-01 04:27:51'),
(2, 1, 'approved', 'registration', 1, '2026-12-01 04:33:18'),
(3, 1, 'approved', 'registration', 2, '2026-12-01 04:40:11'),
(4, 1, 'login', 'admin', 1, '2026-12-01 04:45:54'),
(5, 1, 'create', 'attendance', 1, '2026-12-01 04:47:56'),
(6, 1, 'create', 'attendance', 2, '2026-12-01 04:47:56'),
(7, 1, 'create', 'attendance', 1, '2026-12-01 04:48:35'),
(8, 1, 'create', 'attendance', 0, '2026-12-01 04:48:35'),
(9, 1, 'update', 'payments', 1, '2026-12-01 04:50:16'),
(10, 1, 'update', 'payments', 2, '2026-12-01 04:50:24'),
(11, 1, 'login', 'admin', 1, '2026-12-03 02:04:39'),
(12, 1, 'update', 'profile', 1, '2026-12-03 02:17:48'),
(13, 1, 'login', 'admin', 1, '2026-12-03 08:40:42'),
(14, 1, 'login', 'admin', 1, '2026-12-03 08:58:02'),
(15, 1, 'login', 'admin', 1, '2026-12-03 09:12:25'),
(16, 1, 'login', 'admin', 1, '2026-12-03 09:22:04'),
(17, 1, 'update', 'payments', 3, '2026-12-03 09:23:17'),
(18, 1, 'update', 'payments', 4, '2026-12-03 09:23:39'),
(19, 1, 'login', 'admin', 1, '2026-12-09 06:44:19'),
(20, 1, 'login', 'admin', 1, '2026-12-09 07:30:56'),
(21, 1, 'login', 'admin', 1, '2026-12-09 07:32:44');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `sender_role` enum('admin','student') NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `student_id`, `sender_role`, `sender_id`, `message`, `created_at`, `read_at`) VALUES
(1, 2, 'student', 2, 'kol', '2026-12-01 04:40:58', NULL),
(2, 2, 'admin', 1, 'mo sakay kaw kuman?', '2026-12-01 04:46:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `message_conversation_clears`
--

CREATE TABLE `message_conversation_clears` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `viewer_role` enum('admin','student') NOT NULL,
  `viewer_id` bigint(20) UNSIGNED NOT NULL,
  `cleared_through_message_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `cleared_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `message_conversation_clears`
--

INSERT INTO `message_conversation_clears` (`id`, `student_id`, `viewer_role`, `viewer_id`, `cleared_through_message_id`, `cleared_at`) VALUES
(1, 2, 'admin', 1, 2, '2026-12-03 08:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','gcash','bank_transfer','other') NOT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `billing_month` char(7) NOT NULL,
  `status` enum('paid','partial','unpaid','void') NOT NULL DEFAULT 'paid',
  `notes` text DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `student_id`, `amount`, `payment_method`, `reference_no`, `payment_date`, `billing_month`, `status`, `notes`, `recorded_by`, `created_at`) VALUES
(1, 1, 20.00, 'cash', NULL, '2026-12-01', '2026-12', 'paid', 'Cash partial payment request submitted for admin verification', NULL, '2026-12-01 04:49:20'),
(2, 1, 700.00, 'cash', NULL, '2026-12-01', '2027-01', 'paid', 'Cash advance payment request submitted for admin verification', NULL, '2026-12-01 04:49:51'),
(3, 2, 1.00, 'cash', NULL, '2026-12-03', '2026-12', 'paid', 'Cash partial payment request submitted for admin verification', NULL, '2026-12-03 08:58:29'),
(4, 1, 600.00, 'cash', NULL, '2026-12-03', '2027-01', 'paid', 'Cash advance payment request submitted for admin verification', NULL, '2026-12-03 09:22:59');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_name` varchar(200) NOT NULL,
  `student_no` varchar(60) DEFAULT NULL,
  `grade_level` varchar(30) DEFAULT NULL,
  `section` varchar(80) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `preferred_trip` varchar(30) DEFAULT NULL,
  `registration_month` char(7) DEFAULT NULL,
  `parent_name` varchar(150) DEFAULT NULL,
  `parent_phone` varchar(40) DEFAULT NULL,
  `pickup_address` text DEFAULT NULL,
  `monthly_fare` decimal(10,2) NOT NULL DEFAULT 1100.00,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` datetime DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `account_email` varchar(190) DEFAULT NULL,
  `parent_email` varchar(190) DEFAULT NULL,
  `route_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `student_id`, `student_name`, `student_no`, `grade_level`, `section`, `school_year`, `preferred_trip`, `registration_month`, `parent_name`, `parent_phone`, `pickup_address`, `monthly_fare`, `status`, `submitted_at`, `reviewed_at`, `reviewed_by`, `account_email`, `parent_email`, `route_name`) VALUES
(1, 1, 'Kristine Culdora', '2024-0030', '4th Year', '3B', '2026-2027', 'All trips', '2026-12', 'Mary cris Culdora', '09123456789', 'Purok 4 Emmanuel', 1100.00, 'approved', '2026-12-01 04:32:47', '2026-12-01 12:33:18', 1, 'kristineculdora@gmail.com', 'marycrisculdora@gmail.com', 'Morning & Afternoon'),
(2, 2, 'Diony Escopete', '2026-0031', 'Grade 10', 'Jose Rizal', NULL, 'All trips', '2026-12', 'Edna Escopete', '09234567891', 'Purok 1', 1100.00, 'approved', '2026-12-01 04:39:38', '2026-12-01 12:40:11', 1, 'dionyescopete@gmail.com', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_no` varchar(60) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `grade_level` varchar(30) DEFAULT NULL,
  `section` varchar(80) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `parent_name` varchar(150) DEFAULT NULL,
  `parent_phone` varchar(40) DEFAULT NULL,
  `parent_email` varchar(190) DEFAULT NULL,
  `pickup_address` text DEFAULT NULL,
  `route_name` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `graduating` tinyint(1) NOT NULL DEFAULT 0,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_no`, `first_name`, `last_name`, `grade_level`, `section`, `school_year`, `parent_name`, `parent_phone`, `parent_email`, `pickup_address`, `route_name`, `status`, `created_at`, `updated_at`, `graduating`, `profile_image`) VALUES
(1, '2024-0030', 'Kristine', 'Culdora', '4th Year', '3B', '2026-2027', 'Mary cris Culdora', '09123456789', 'marycrisculdora@gmail.com', 'Purok 4 Emmanuel', 'Morning & Afternoon', 'active', '2026-12-01 04:33:18', '2026-12-09 08:00:03', 1, 'uploads/profiles/student-1-d58d9ddec05fed47.png'),
(2, '2026-0031', 'Diony', 'Escopete', 'Grade 10', 'Jose Rizal', NULL, 'Edna Escopete', '09234567891', NULL, 'Purok 1', NULL, 'active', '2026-12-01 04:40:11', '2026-12-03 08:42:32', 0, 'uploads/profiles/student-2-b708e61e240a3824.png');

-- --------------------------------------------------------

--
-- Table structure for table `student_accounts`
--

CREATE TABLE `student_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(180) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `grade_level` varchar(30) DEFAULT NULL,
  `section` varchar(80) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `parent_name` varchar(150) DEFAULT NULL,
  `parent_phone` varchar(40) DEFAULT NULL,
  `pickup_address` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_accounts`
--

INSERT INTO `student_accounts` (`id`, `full_name`, `email`, `password_hash`, `student_id`, `grade_level`, `section`, `school_year`, `parent_name`, `parent_phone`, `pickup_address`, `is_active`, `created_at`, `updated_at`, `profile_image`) VALUES
(1, 'Kristine Culdora', 'kristineculdora@gmail.com', '$2y$10$kub.ia8ZG6O03i4dz7sbmeEBUu8g7ENiG.tK79OSjuch4ogYNEqFe', 1, '4th Year', '3B', '2026-2027', 'Mary cris Culdora', '09123456789', 'Purok 4 Emmanuel', 1, '2026-12-01 04:28:44', '2026-12-09 08:00:03', 'uploads/profiles/student-1-d58d9ddec05fed47.png'),
(2, 'Diony Escopete', 'dionyescopete@gmail.com', '$2y$10$LADItgXfmwsDAuBFvsfaaOI/X70HuMtdMIVTMLpTNydTZEddSxNkG', 2, '', '', '', '', '', '', 1, '2026-12-01 04:37:42', '2026-12-03 08:42:32', 'uploads/profiles/student-2-b708e61e240a3824.png'),
(3, 'Aimee Jane Asebias', 'jane@gmail.com', '$2y$10$6530Jxp8Dx.rUD5SeY8VHeDIh90T19e0pHkPbArRZZ8iLzaV36Lam', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-09 08:03:58', '2026-12-09 08:03:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_notification_dismissals`
--

CREATE TABLE `student_notification_dismissals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_account_id` bigint(20) UNSIGNED NOT NULL,
  `announcement_id` bigint(20) UNSIGNED NOT NULL,
  `dismissed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`setting_value`)),
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_key`, `setting_value`, `updated_by`, `updated_at`) VALUES
('registration_control', '{\"is_open\":true,\"max_passengers\":20}', 1, '2026-12-09 08:06:00');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trip_name` varchar(100) NOT NULL,
  `trip_period` enum('morning','noon','afternoon') NOT NULL,
  `departure_time` time NOT NULL,
  `pickup_location` varchar(255) DEFAULT NULL,
  `dropoff_location` varchar(255) DEFAULT NULL,
  `route_name` varchar(100) DEFAULT NULL,
  `trip_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trip_locations`
--

CREATE TABLE `trip_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `trip_status` enum('active','ended') NOT NULL DEFAULT 'active',
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `accuracy` decimal(10,2) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `ended_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trip_locations`
--

INSERT INTO `trip_locations` (`id`, `admin_id`, `trip_status`, `latitude`, `longitude`, `accuracy`, `recorded_at`, `ended_at`) VALUES
(1, 1, 'ended', 9.8721641, 125.9709546, 222.00, '2026-12-01 04:34:09', '2026-12-01 12:34:24'),
(2, 1, 'ended', 9.8677058, 125.9702401, 116.00, '2026-12-03 09:25:16', '2026-12-03 17:25:19'),
(3, 1, 'ended', 9.8683623, 125.9704690, 141.00, '2026-12-03 09:25:38', '2026-12-03 17:25:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attendance` (`student_id`,`attendance_date`,`trip_period`),
  ADD KEY `trip_id` (`trip_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_messages_student` (`student_id`,`created_at`);

--
-- Indexes for table `message_conversation_clears`
--
ALTER TABLE `message_conversation_clears`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_message_clear_viewer` (`student_id`,`viewer_role`,`viewer_id`),
  ADD KEY `idx_message_clear_viewer` (`viewer_role`,`viewer_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reg_student` (`student_id`),
  ADD KEY `fk_reg_admin` (`reviewed_by`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_no` (`student_no`);

--
-- Indexes for table `student_accounts`
--
ALTER TABLE `student_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_account_student` (`student_id`);

--
-- Indexes for table `student_notification_dismissals`
--
ALTER TABLE `student_notification_dismissals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_notice` (`student_account_id`,`announcement_id`),
  ADD KEY `fk_notice_announcement` (`announcement_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trip_locations`
--
ALTER TABLE `trip_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_trip_active` (`trip_status`,`recorded_at`),
  ADD KEY `admin_id` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `message_conversation_clears`
--
ALTER TABLE `message_conversation_clears`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student_accounts`
--
ALTER TABLE `student_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student_notification_dismissals`
--
ALTER TABLE `student_notification_dismissals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trip_locations`
--
ALTER TABLE `trip_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `fk_reg_admin` FOREIGN KEY (`reviewed_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_reg_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_accounts`
--
ALTER TABLE `student_accounts`
  ADD CONSTRAINT `fk_account_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_notification_dismissals`
--
ALTER TABLE `student_notification_dismissals`
  ADD CONSTRAINT `fk_notice_announcement` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notice_student` FOREIGN KEY (`student_account_id`) REFERENCES `student_accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `system_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `trip_locations`
--
ALTER TABLE `trip_locations`
  ADD CONSTRAINT `trip_locations_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
