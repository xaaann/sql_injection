-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 09, 2025 at 02:23 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sirMau`
--

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL,
  `enrollment_date` date DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `program_id`, `enrollment_date`, `year_level`, `status`) VALUES
(5, 5, 19, '2025-12-08', '1st Year', 'active'),
(6, 6, 19, '2025-12-08', '4th Year', 'active'),
(7, 7, 19, '2025-12-08', '4th Year', 'active'),
(8, 8, 20, '2025-12-08', '3rd Year', 'active'),
(9, 9, 20, '2025-12-08', '4th Year', 'active'),
(10, 10, 19, '2025-12-08', '1st Year', 'active'),
(11, 11, 19, '2025-12-08', '1st Year', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `program_code` varchar(20) NOT NULL,
  `program_name` varchar(100) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `duration_years` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `program_code`, `program_name`, `department`, `duration_years`, `description`) VALUES
(19, 'BSCS', 'Bachelor of Science in Computer Science', 'College of Engineering', 4, 'Computer Science Program'),
(20, 'BSIT', 'Bachelor of Science in Information Technology', 'College of Engineering', 4, 'Information Technology Program'),
(21, 'BSCE', 'Bachelor of Science in Civil Engineering', 'College of Engineering', 4, 'Civil Engineering Program'),
(22, 'BSME', 'Bachelor of Science in Mechanical Engineering', 'College of Engineering', 4, 'Mechanical Engineering Program'),
(23, 'BSEE', 'Bachelor of Science in Electrical Engineering', 'College of Engineering', 4, 'Electrical Engineering Program'),
(24, 'BSMarE', 'Bachelor of Science in Marine Engineering', 'College of Engineering', 4, 'Marine Engineering Program'),
(25, 'BSBA', 'Bachelor of Science in Business Administration', 'College of Business', 4, 'Business Administration Program');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstName`, `lastName`, `email`, `password`, `created_at`) VALUES
(1, 'roxanne', 'fama', 'roxanne@gmail.com', 'e8b61d5e9e22d58e97ba1c7827aa8864', '2025-12-08 10:40:07'),
(2, 'roxanne', 'fama', 'roxanne1@gmail.com', 'e8b61d5e9e22d58e97ba1c7827aa8864', '2025-12-08 10:43:18'),
(3, 'mingyu', 'kim', 'mingyukim@gmail.com', '50ef692f37c7163d7bddc90e84c3fa24', '2025-12-08 10:49:39'),
(4, 'meka', 'cantero', 'mekac@gmail.com', '32e7eb369de74f424e5f91684a735fec', '2025-12-08 10:58:42'),
(5, 'hyun', 'jin', 'hyunj@gmail.com', 'efe6398127928f1b2e9ef3207fb82663', '2025-12-08 11:13:08'),
(6, 'mingoo', 'kim', 'mingoo@gmail.com', 'e8b61d5e9e22d58e97ba1c7827aa8864', '2025-12-08 11:19:55'),
(7, 'taehyung', 'v', 'v@gmail.com', '04e42ab67fc05cecfc63282944894c51', '2025-12-08 11:29:59'),
(8, 'ashley', 'qwe', 'ashley@gmail.com', '8fa190645ec0028163f834b7a934f907', '2025-12-08 11:35:01'),
(9, 'mau', 'espina', 'maue@gmail.com', '26f6bd393df766642c4e6215573c6059', '2025-12-08 11:41:19'),
(10, 'guenn', 'ashley', 'guenna@gmail.com', '76d80224611fc919a5d54f0ff9fba446', '2025-12-08 11:42:36'),
(11, 'wren', 'myrrh', 'myrrh@gmail.com', '76d80224611fc919a5d54f0ff9fba446', '2025-12-08 11:45:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_code` (`program_code`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
