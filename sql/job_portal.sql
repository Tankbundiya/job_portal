-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 04, 2025 at 04:55 PM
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
(1, 'Nisha@gmail.com', 'Nisha@123');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `jobseeker_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `resume` varchar(255) NOT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `job_id`, `company_id`, `jobseeker_id`, `full_name`, `email`, `resume`, `applied_at`, `status`) VALUES
(1, 5, 2, 2, 'Priya Patel', 'priya.patel@gmail.com', 'resumes/1756739247_2  =  REPORT ON Gadgetstore.pdf', '2025-09-01 15:07:27', 'pending'),
(2, 2, 1, 2, 'rahul sharma', 'rahul.sharma@gmail.com', 'resumes/1756739295_1  =  STARTING_PAGES.pdf', '2025-09-01 15:08:15', 'pending');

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
  `notification` text DEFAULT NULL,
  `status` enum('active','blocked') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `company_name`, `hr_name`, `email`, `address`, `logo`, `password`, `verified`, `notification`, `status`) VALUES
(1, 'TechVision Pvt Ltd', 'Amit Sharma', 'hr@techvision.com', '101, IT Park, Ahmedabad, Gujarat', 'valentin-muller-bWtd1ZyEy6w-unsplash.jpg', '$2y$10$0/ggNa4gISPe0Y/Y2W79xef2i6XCNvSKmogD5Yd4D/Thb7TsvDu8e', 1, 'You are now verified and can post jobs.', 'active'),
(2, 'InnoSoft Solutions', 'Priya Mehta', 'careers@innosoft.com', '5th Floor, ABC Tower, Pune, Maharashtra', 'johannes-plenio-RwHv7LgeC7s-unsplash.jpg', '$2y$10$OFONwn1OA9LZLQJkB2.I8ukD.f3Y85adPfZVWtVvJZHvcoDnl.Vbm', 1, 'You are now verified and can post jobs.', 'active'),
(3, 'Bright Future Ltd', 'Rahul Verma', 'jobs@brightfuture.com', 'Sector 22, Noida, Uttar Pradesh', 'casey-horner-k5wvrWws8MQ-unsplash.jpg', '$2y$10$zrzZLOS6IGqtlEDwRgUNku4xgRLxq/SonXW/Cqs760BmjR52y7daa', 0, NULL, 'active');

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
(1, 1, 'Software Engineer', 'Ahmedabad', 'Full Time', 'B.Tech IT', 'Strong coding skills', '2 Years', 'Develop and maintain web applications', '2025-08-31 17:03:21'),
(2, 1, 'Web Developer', 'Ahmedabad', 'Full-Time', 'B.Tech IT', 'Strong PHP & MySQL knowledge', '2 Years', 'Responsible for developing job portal modules', '2025-09-01 15:00:47'),
(3, 3, 'UI/UX Designer', 'Rajkot', 'Part-Time', 'Any Graduate', 'Expert in Figma, Adobe XD', '1 Year', 'Design user-friendly web & mobile UI', '2025-09-01 15:02:35'),
(4, 2, 'Digital Marketing Executive', 'Vadodara', 'Internship', 'MBA Marketing', 'SEO, Social Media Knowledge', 'Fresher', 'Assist in digital marketing campaigns', '2025-09-01 15:02:35'),
(5, 2, 'Accountant', 'Ahmedabad', 'Full-Time', 'B.Com', 'Knowledge of Tally & GST', '2 Years', 'Manage company accounts and taxation', '2025-09-01 15:02:35');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','blocked') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_seekers`
--

INSERT INTO `job_seekers` (`id`, `full_name`, `email`, `mobile`, `password`, `gender`, `birthdate`, `age`, `profile_photo`, `created_at`, `status`) VALUES
(1, 'Rahul Sharma', 'rahul.sharma@gmail.com', '9876543210', '$2y$10$B2hrbY7MEsEVVUT/xvujO.20MnGrivvE06BnvwNy/Rz8yIIv9CewC', 'male', '1998-06-09', 25, 'waranont-joe-T7qyLNPwgKA-unsplash.jpg', '2025-08-31 16:32:10', 'active'),
(2, 'Priya Patel', 'priya.patel@gmail.com', '5233456789', '$2y$10$K6e4yHizNUfC4bk9JRgZTu/UeOqhIw2da2JaRWhgGxx.M4Q1XcptG', 'Male', '2001-09-23', 21, 'william-warby-ld4wZGqlLF4-unsplash.jpg', '2025-08-31 16:33:48', 'active'),
(3, 'Neha Gupta', 'neha.gupta@gmail.com', '3452389567', '$2y$10$7aNqnYQlk7lNTxz5oDHkyu61uC2NzKjJqI/VyDDzrXOyM1VyolFuu', 'female', '1999-05-22', 23, 'joshua-sortino-f3uWi9G-lus-unsplash.jpg', '2025-08-31 16:35:23', 'active');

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
(1, 2, 'Priya Patel', 'priya.patel@gmail.com', 'MBA in HR, Gujarat University, 2022; BBA, GLS College, 2020', 'HR Executive at Bright Future Ltd (1 year); Internship at TechVision Pvt Ltd (3 months)', 'Recruitment, Communication, MS Excel, HRMS', 'Employee Onboarding System (academic project); HR Analytics Dashboard (internship project)', 'priya_resume.pdf', '2025-08-31 16:48:18', '2025-09-01 15:04:28'),
(2, 3, 'Rahul Sharma', 'rahul.sharma@gmail.com', 'B.Tech in Computer Science, Nirma University, 2021', 'Software Engineer at Infosys (2 years)', 'Java, PHP, MySQL, HTML, CSS, JavaScript', 'Online Library Management System (college project); E-commerce Website (freelance)', 'rahul_resume.pdf', '2025-08-31 16:49:00', '2025-08-31 16:49:00');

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
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `jobseeker_id` (`jobseeker_id`),
  ADD UNIQUE KEY `jobseeker_id_2` (`jobseeker_id`),
  ADD UNIQUE KEY `jobseeker_id_3` (`jobseeker_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `job_seekers`
--
ALTER TABLE `job_seekers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `job_seekers_notifications`
--
ALTER TABLE `job_seekers_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resumes`
--
ALTER TABLE `resumes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
