-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 23, 2025 at 07:08 PM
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
-- Database: `job_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'n123@gmail.com', 'n123');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `hr_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `notification` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `company_name`, `hr_name`, `email`, `address`, `logo`, `password`, `verified`, `notification`) VALUES
(1, 'rfg', 'fg', 'dfg@g.vom', 'dfgfdg\r\n\r\nf\r\n', 'WhatsApp Image 2025-07-23 at 4.24.39 PM.jpeg', '$2y$10$qNfCJ8g3Dm.UudEtNxK4beCnLX8hLxExQSvos9ZKAR300jiZBP9ZK', 1, 'You are now verified and can post jobs.'),
(2, 'Tech Innovators Pvt. Ltd.', 'Ravi patel', 'hr@techinnovators.com', 'ahamadabad', 'william-warby-ld4wZGqlLF4-unsplash.jpg', '$2y$10$jYWtdaEhByONixHlpmPTfOUa/SnvPAr1YJqeSCc7tfL8K/j87bgOu', 1, 'You are now verified and can post jobs.');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'avani', 'avani@gmail.com', 'hello good morning', '2025-07-31 16:22:03'),
(2, 'meera', 'mera@gmail.com', 'hello! how are you? which job is avalable for fresers', '2025-08-01 09:44:12'),
(3, 'aarya', 'aarya12@gmail.com', 'hii i need to job i have a part time worker', '2025-08-20 10:40:16');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `job_type` varchar(100) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `requirement` varchar(255) NOT NULL,
  `experience` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `company_id`, `job_title`, `location`, `job_type`, `qualification`, `requirement`, `experience`, `description`, `created_at`) VALUES
(1, 2, 'accuntant', 'ahamdabad', 'abcd', 'df', '2', '2', 'ghgfhgfhg', '2025-08-01 10:33:44'),
(2, 2, 'hr', 'edf', 'abcd', 'gfhggfff', 'ghgdd', 'fgf', 'dgfgdgfd\r\n\r\n', '2025-08-01 10:48:51'),
(3, 2, 'clark', 'mumbai', 'manager', 'bcom', '2years', '3', 'hello...', '2025-08-01 14:24:35'),
(4, 2, 'accuntant', 'mumbai', 'fgfd', 'ret', 'edf', 'werertge', 'etrytryt', '2025-08-02 11:12:41'),
(5, 2, 'clark', 'vadodara', 'df', 'bcom', '2', 'fgf', 'fhkjehfhf', '2025-08-20 10:52:35');

-- --------------------------------------------------------

--
-- Table structure for table `job_seekers`
--

CREATE TABLE `job_seekers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_seekers`
--

INSERT INTO `job_seekers` (`id`, `full_name`, `email`, `mobile`, `password`, `gender`, `birthdate`, `age`, `profile_photo`, `created_at`) VALUES
(1, 'mehul', 'mehul@gmail.com', '9234578909', '$2y$10$AEgHZgxd.UVI/4hbjmglg.NpAiCn0PUdKNJoL8y.2F768VA8ZfTEO', 'male', '2025-07-02', 23, 'waranont-joe-T7qyLNPwgKA-unsplash.jpg', '2025-07-24 11:17:59'),
(3, 'savi chahvan', 'savi@gmail.com', '9234578909', '$2y$10$H6jlofHawpebNCUIsLTQgOdnGeVcJ4EaZdDsoCrrtAc0.0s5bomAW', 'female', '2025-07-18', 23, 'william-warby-ld4wZGqlLF4-unsplash.jpg', '2025-07-29 10:41:00'),
(7, 'aaradhna', 'aarya12@gmail.com', '1233456664', '$2y$10$0coMpyqZt4xvBV6LIdgDKeE11gpYAJdiwiPesc5..NmC9lK/vA7Sa', 'male', '2025-08-12', 23, 'Shivling Wallpaper.jpg', '2025-08-23 16:58:37');

-- --------------------------------------------------------

--
-- Table structure for table `job_seekers_notifications`
--

CREATE TABLE `job_seekers_notifications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_seekers_notifications`
--

INSERT INTO `job_seekers_notifications` (`id`, `job_id`, `message`, `created_at`) VALUES
(1, 4, '📢 New job posted: accuntant in mumbai', '2025-08-02 11:12:41'),
(2, 5, '📢 New job posted: clark in vadodara', '2025-08-20 10:52:35');

-- --------------------------------------------------------

--
-- Table structure for table `resumes`
--

CREATE TABLE `resumes` (
  `id` int(11) NOT NULL,
  `jobseeker_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `education` text NOT NULL,
  `experience` text NOT NULL,
  `skills` varchar(255) NOT NULL,
  `projects` text NOT NULL,
  `resume_file` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resumes`
--

INSERT INTO `resumes` (`id`, `jobseeker_id`, `name`, `email`, `education`, `experience`, `skills`, `projects`, `resume_file`, `created_at`, `updated_at`) VALUES
(1, 1, 'fjhh', 'n123@gmail.com', 'qqqqq', 'rttt\r\n', 'e', 'zzzz', '1755967599_Screenshot 2025-08-20 161620.png', '2025-08-23 16:19:35', '2025-08-23 16:56:48'),
(2, 7, 'er', 'aarya12@gmail.com', 'fdfg\r\n', 'fgfg', 'dff', 'dfg\r\n', '', '2025-08-23 16:59:23', '2025-08-23 16:59:23');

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
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indexes for table `job_seekers`
--
ALTER TABLE `job_seekers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `job_seekers_notifications`
--
ALTER TABLE `job_seekers_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `resumes`
--
ALTER TABLE `resumes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jobseeker_resume` (`jobseeker_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `job_seekers`
--
ALTER TABLE `job_seekers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `job_seekers_notifications`
--
ALTER TABLE `job_seekers_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `resumes`
--
ALTER TABLE `resumes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_seekers_notifications`
--
ALTER TABLE `job_seekers_notifications`
  ADD CONSTRAINT `job_seekers_notifications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`);

--
-- Constraints for table `resumes`
--
ALTER TABLE `resumes`
  ADD CONSTRAINT `fk_jobseeker_resume` FOREIGN KEY (`jobseeker_id`) REFERENCES `job_seekers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
