-- IBIS School Management Database Schema
-- Optimized for PHPMyAdmin

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- 1. Database Creation (Manual step if not exists)
-- CREATE DATABASE IF NOT EXISTS `ibis_school`;
-- USE `ibis_school`;
-- --------------------------------------------------------

-- 2. Users Table (Authentication)
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','staff') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Students Table (Academic Records)
CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sch_id` varchar(20) NOT NULL UNIQUE,
  `full_name` varchar(100) NOT NULL,
  `grade` varchar(20) NOT NULL,
  `gpa` decimal(3,2) DEFAULT 0.00,
  `attendance` int(3) DEFAULT 100,
  `status` enum('active','honor','suspended') DEFAULT 'active',
  `parent_contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Teachers Table (Faculty Directory)
CREATE TABLE `teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `status` enum('active','on_leave') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Admissions Table (Inquiries)
CREATE TABLE `admissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_name` varchar(100) NOT NULL,
  `target_grade` varchar(20) NOT NULL,
  `parent_name` varchar(100) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('pending','reviewed','interviewed','waitlisted') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Announcements Table (Bulletins)
CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` enum('academic','event','general') DEFAULT 'general',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- SEEDING DATA (Sample Records)
-- --------------------------------------------------------

-- 1. Users (Admin Login: hamid@gmail.com / hamid123)
-- Note: Password hashed using bcrypt for security.
INSERT INTO `users` (`full_name`, `email`, `password`, `role`) VALUES
('Hamid Admin', 'hamid@gmail.com', '$2y$10$8W3j6HjYnE7GkH4Q8U9RxeiFwA6D2X.kY6I3U.p7X8Y.nF.k/lJmC', 'admin'),
('Institutional Admin', 'admin@ibis.edu.pk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- 2. Students (Elite Scholars)
INSERT INTO `students` (`sch_id`, `full_name`, `grade`, `gpa`, `attendance`, `status`) VALUES
('IBIS-101', 'Muhammad Ali', 'Grade 6', 4.00, 99, 'honor'),
('IBIS-102', 'Sara Khan', 'Grade 4', 3.85, 98, 'active'),
('IBIS-103', 'Zaid Ahmed', 'Grade 8', 3.92, 97, 'honor'),
('IBIS-104', 'Eshal Fatima', 'Grade 2', 3.50, 95, 'active'),
('IBIS-105', 'Omar Sheikh', 'Grade 10', 3.75, 100, 'active');

-- 3. Teachers (Faculty Experts)
INSERT INTO `teachers` (`full_name`, `email`, `specialization`, `status`) VALUES
('Ms. Samreen Ali', 'samreenali@ibis.edu.pk', 'English & Humanities', 'active'),
('Mr. Adnan Qureshi', 'adnanq@ibis.edu.pk', 'Mathematics & Logic', 'active'),
('Dr. Hina Khan', 'hinak@ibis.edu.pk', 'Natural Sciences', 'active'),
('Mr. Bilal Shah', 'bilals@ibis.edu.pk', 'Physical Education', 'on_leave');

-- 4. Admissions (Elite Pipeline)
INSERT INTO `admissions` (`student_name`, `target_grade`, `parent_name`, `phone`, `status`) VALUES
('Zainab Sheikh', 'Grade 6', 'Adnan Sheikh', '0300-1234567', 'pending'),
('Hassan Raza', 'Playgroup', 'Fahad Raza', '0321-9876543', 'reviewed'),
('Ayesha Malik', 'Grade 1', 'Malik Usman', '0333-5556667', 'waitlisted');

-- 5. Announcements (Institutional Bulletins)
INSERT INTO `announcements` (`title`, `content`, `category`) VALUES
('Annual Sports Day', 'The IBIS Annual Sports Day is scheduled for the last week of March.', 'event'),
('Mid-term Examination', 'Mid-term schedules have been uploaded to the student portal.', 'academic'),
('New Campus Wing', 'We are proud to announce the opening of our new Science Wing.', 'general');

COMMIT;
