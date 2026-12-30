-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2026 at 10:50 AM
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
-- Database: `gov_hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `actor_type` varchar(30) NOT NULL DEFAULT 'guest',
  `actor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `actor_name` varchar(255) DEFAULT NULL,
  `actor_email` varchar(255) DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `module` varchar(80) NOT NULL,
  `record_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_data`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `platform` varchar(100) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `method` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `actor_type`, `actor_id`, `actor_name`, `actor_email`, `action`, `module`, `record_id`, `description`, `old_data`, `new_data`, `ip_address`, `browser`, `platform`, `user_agent`, `url`, `method`, `created_at`, `updated_at`) VALUES
(1, 'admin', 1, 'Max Cure Admin', 'admin@gmail.com', 'login', 'Auth', 1, 'Admin Max Cure Admin logged in', NULL, NULL, '127.0.0.1', 'Chrome 159', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/backoffice/login', 'POST', '2026-12-30 02:10:10', '2026-12-30 02:10:10'),
(2, 'admin', 1, 'Max Cure Admin', 'admin@gmail.com', 'created', 'Admin', 2, 'Admin #2 created', NULL, '{\"name\":\"Ankit Kumar\",\"email\":\"guptaankit11223344@gmail.com\",\"phone\":\"6396717405\",\"role\":\"sub_admin\",\"designation\":\"Manager\",\"password\":\"***HIDDEN***\",\"photo\":\"uploads\\/admins\\/staff_1798617372.jpg\",\"id\":2}', '127.0.0.1', 'Chrome 159', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/backoffice/staff-permissions', 'POST', '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(3, 'doctor', 10, 'Dr A K Singh', 'aksingh@gmail.com', 'logout', 'Auth', 10, 'Doctor Dr A K Singh logged out', NULL, NULL, '127.0.0.1', 'Chrome 159', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/doctor-portal/logout', 'POST', '2026-12-30 03:18:57', '2026-12-30 03:18:57'),
(4, 'admin', 2, 'Ankit Kumar', 'guptaankit11223344@gmail.com', 'login', 'Auth', 2, 'Admin Ankit Kumar logged in', NULL, NULL, '127.0.0.1', 'Chrome 159', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/backoffice/login', 'POST', '2026-12-30 03:19:33', '2026-12-30 03:19:33'),
(5, 'admin', 1, 'Max Cure Admin', 'admin@gmail.com', 'updated', 'WebSetting', 1, 'WebSetting #1 updated', '{\"website_qr_url\":null,\"google_review_url\":null}', '{\"website_qr_url\":\"http:\\/\\/127.0.0.1:8000\",\"google_review_url\":\"https:\\/\\/www.google.com\\/maps\\/place\\/Max+Cure+Hospital\\/@26.4367809,80.2713089,17z\\/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411\"}', '127.0.0.1', 'Chrome 159', 'Windows', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'http://127.0.0.1:8000/backoffice/settings/qr-codes', 'GET', '2026-12-30 04:03:25', '2026-12-30 04:03:25');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'sub_admin',
  `designation` varchar(255) NOT NULL DEFAULT 'Admin',
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `photo`, `role`, `designation`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Max Cure Admin', 'admin@gmail.com', NULL, 'uploads/admins/admin_1_1798462582.jfif', 'sub_admin', 'Super Admin', '$2y$12$YxAMT2SYtZGFweWOSq55ReozQ2iVSZ9uza4tGd332KHPnI2TYAgXi', NULL, '2026-12-26 05:50:26', '2026-12-28 07:31:06'),
(2, 'Ankit Kumar', 'guptaankit11223344@gmail.com', '6396717405', 'uploads/admins/staff_1798617372.jpg', 'sub_admin', 'Manager', '$2y$12$iJ3DXHwPCLJnHC4XeuS2Fuu4HiQ5AlEIuuVnTavqcLjyqO2sxG1nm', 'qQnehzyhZzef9dbDeZNTK8kkksCGWnIvlfH2GgGNPSFM1pBUcs1YZe50s3Uv', '2026-12-30 02:26:12', '2026-12-30 02:26:12');

-- --------------------------------------------------------

--
-- Table structure for table `admin_permission`
--

CREATE TABLE `admin_permission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_permission`
--

INSERT INTO `admin_permission` (`id`, `admin_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(2, 2, 10, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(3, 2, 11, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(4, 2, 12, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(5, 2, 13, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(6, 2, 16, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(7, 2, 17, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(8, 2, 22, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(9, 2, 23, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(10, 2, 24, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(11, 2, 25, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(12, 2, 26, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(13, 2, 27, '2026-12-30 02:26:12', '2026-12-30 02:26:12'),
(14, 2, 14, '2026-12-30 03:35:38', '2026-12-30 03:35:38'),
(15, 2, 15, '2026-12-30 03:35:38', '2026-12-30 03:35:38');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `patient_name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `doctor_name` varchar(255) DEFAULT NULL,
  `appointment_date` varchar(255) DEFAULT NULL,
  `time` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `visit_status` varchar(30) NOT NULL DEFAULT 'Pending',
  `visited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `patient_name`, `department`, `doctor_name`, `appointment_date`, `time`, `phone`, `email`, `message`, `status`, `visit_status`, `visited_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Rahul Verma', 'Medicine', 'Dr Mridul Bhooshan', '26/12/2026', NULL, '9876543210', NULL, NULL, 'Confirmed', 'Pending', NULL, '2026-12-26 06:58:45', '2026-12-26 06:58:45'),
(2, NULL, 'Pooja Sharma', 'Obs & Gynae (High risk pregnancy with Foetal medicine)', 'Dr Jyoti Sachan', '27/12/2026', NULL, '9876543211', NULL, NULL, 'Confirmed', 'Pending', NULL, '2026-12-26 06:58:45', '2026-12-26 06:58:45'),
(3, NULL, 'Ankit Tiwari', 'Orthopedics', 'Dr Ashok Bhateja', '27/12/2026', NULL, '9876543212', NULL, NULL, 'Pending', 'Pending', NULL, '2026-12-26 06:58:45', '2026-12-26 06:58:45'),
(4, NULL, 'Meera Devi', 'Paediatrics', 'Dr B B Singh', '28/12/2026', NULL, '9876543213', NULL, NULL, 'Confirmed', 'Pending', NULL, '2026-12-26 06:58:45', '2026-12-26 06:58:45'),
(5, NULL, 'Sandeep Singh', 'Surgery', 'Dr Abhishek Gaud', '29/12/2026', NULL, '9876543214', NULL, NULL, 'Cancelled', 'Pending', NULL, '2026-12-26 06:58:45', '2026-12-26 06:58:45'),
(6, NULL, 'Eula Kuhn', 'Anaesthesia', 'Dr A K Singh', '2026-12-26', NULL, '6655223344', NULL, 'wrwerwerwe', 'Pending', 'Pending', NULL, '2026-12-26 07:07:44', '2026-12-26 07:07:44'),
(7, NULL, 'Eula Kuhn1', 'Emergency', 'Dr A K Singh', '2026-12-26', NULL, '6655223344', NULL, 'vsddsfgdf', 'Pending', 'Pending', NULL, '2026-12-26 07:08:25', '2026-12-26 07:08:25'),
(8, NULL, 'Eula Kuhn4', 'Anaesthesia', 'Dr A K Singh', '2026-12-28', NULL, '6655223344', NULL, 'test', 'Pending', 'Pending', NULL, '2026-12-28 00:53:43', '2026-12-28 00:53:43'),
(9, NULL, 'Eula Kuhn', 'Emergency', 'Dr Abhishek Gaud', '2026-12-28', NULL, '6655223344', NULL, 'sdfsdf', 'Pending', 'Pending', NULL, '2026-12-28 03:30:05', '2026-12-28 03:30:05'),
(10, NULL, 'Eula Kuhn', 'Anaesthesia', 'Dr Abhishek Gaud', '2026-12-28', 'Midday (11:30–13:30)', '6655223344', NULL, 'xcvxcvxcv', 'Confirmed', 'Pending', NULL, '2026-12-28 03:35:13', '2026-12-28 03:35:13'),
(11, NULL, 'Eula Kuhn', 'Anaesthesia', 'Dr A K Singh', '2026-12-28', 'Morning (09:00–11:00)', '6655223344', NULL, NULL, 'Confirmed', 'Pending', NULL, '2026-12-28 03:35:48', '2026-12-28 06:59:23'),
(12, NULL, 'Eula Kuhn', 'Anaesthesia', 'Dr A K Singh', '2026-12-28', 'Midday (11:30–13:30)', '6655223344', NULL, NULL, 'Pending', 'Pending', NULL, '2026-12-28 04:57:26', '2026-12-28 04:57:26'),
(13, NULL, 'Eula Kuhn7', 'Gastrosurgery', 'Dr Aman Sachan', '2026-12-31', 'Morning (09:00–11:00)', '6655223344', NULL, NULL, 'Pending', 'Pending', NULL, '2026-12-29 04:15:56', '2026-12-29 04:15:56'),
(14, NULL, 'Eula Kuhn', 'Emergency', 'Dr Abhishek Gaud', '2026-12-29', 'Morning (09:00–11:00)', '6655223344', NULL, NULL, 'Pending', 'Pending', NULL, '2026-12-29 04:19:02', '2026-12-29 04:19:02'),
(15, NULL, 'Arvind Bhargava', 'Emergency', 'Dr A K Singh', '2026-12-30', 'Morning (09:00–11:00)', '7355066098', 'arvindbhargava91700@gmail.com', NULL, 'Confirmed', 'Visited', '2026-12-29 07:12:57', '2026-12-29 06:14:48', '2026-12-29 23:31:35'),
(16, NULL, 'Arvind Bhargava', 'Emergency', 'Dr Abhishek Gaud', '2026-12-30', 'Midday (11:30–13:30)', '7355066098', 'arvindbhargava91700@gmail.com', 'dssdas', 'Confirmed', 'Pending', NULL, '2026-12-29 06:20:43', '2026-12-29 06:25:31'),
(17, 3, 'Arvind Bhargava', 'ICU', 'Dr A K Singh', '2026-12-30', 'Afternoon (15:00–17:30)', '7355066098', 'arvindbhargava91700@gmail.com', NULL, 'Pending', 'Pending', NULL, '2026-12-29 23:11:53', '2026-12-29 23:11:54');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `category`, `author`, `image`, `content`, `is_active`, `views`, `created_at`, `updated_at`) VALUES
(1, '5 Warning Signs You Should Never Ignore for Heart Health', 'General Medicine', 'Dr Mridul Bhooshan', 'img/blog-1.jpg', '<p>Recognizing early symptoms such as chest discomfort, shortness of breath, unusual fatigue, or dizziness can save lives. Visit Max Cure Hospital for timely cardiac evaluation and 24x7 emergency care.</p>', 1, 7, '2026-12-28 05:26:39', '2026-12-28 06:56:57'),
(2, 'Importance of Regular Health Checkups for Your Family', 'Preventive Care', 'Dr Manisha Sachan', 'img/blog-2.jpg', '<p>Routine blood tests, CBC, electrolyte panels, and preventive screenings help detect health issues early. Our inbuilt laboratory provides fast and accurate diagnostic reports.</p>', 1, 2, '2026-12-28 05:26:39', '2026-12-30 01:41:39'),
(3, 'High-Risk Pregnancy Care: What Every Mother Should Know', 'Obs & Gynae', 'Dr Jyoti Sachan', 'img/blog-3.jpg', '<p>With specialized foetal medicine, regular monitoring, and dedicated operation theatres, Max Cure Hospital ensures safe maternity care for high-risk pregnancies.</p>', 1, 0, '2026-12-28 05:26:39', '2026-12-28 05:26:39'),
(4, 'Managing Joint Pain and Arthritis in Everyday Life', 'Orthopedics', 'Dr Ashok Bhateja', 'img/blog-1.jpg', '<p>Early orthopaedic consultation, physiotherapy, and modern surgical options with C-Arm support can restore mobility and reduce chronic joint pain.</p>', 1, 0, '2026-12-28 05:26:39', '2026-12-28 05:26:39'),
(5, 'Childhood Vaccinations: A Complete Guide for Parents', 'Paediatrics', 'Dr B B Singh', 'img/blog-2.jpg', '<p>Timely immunization protects infants and children from preventable diseases. Consult our paediatrics department for a complete vaccination schedule.</p>', 1, 0, '2026-12-28 05:26:39', '2026-12-28 05:26:39'),
(6, '24x7 Emergency & ICU Care: When Every Second Counts', 'Emergency & ICU', 'Dr Amit Jain', 'img/blog-3.jpg', '<p>Max Cure Hospital offers 24x7 emergency trauma care, ambulance with oxygen support, and an ICU equipped with central oxygen, suction, ventilator, BiPAP, and CPAP.</p>', 1, 0, '2026-12-28 05:26:39', '2026-12-28 05:26:39');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `comment` text NOT NULL,
  `media_path` varchar(255) DEFAULT NULL,
  `media_type` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`id`, `blog_id`, `user_id`, `parent_id`, `comment`, `media_path`, `media_type`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 'Ok sir', NULL, NULL, '2026-12-28 05:48:27', '2026-12-28 05:48:27');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'dr.Ayush Kumar', 'ayush@gmail.com', 'fghfgh', 'fdsfdf', '2026-12-28 07:06:45', '2026-12-28 07:06:45');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Emergency', 'Emergency department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(2, 'ICU', 'ICU department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(3, 'Neurosurgery', 'Neurosurgery department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(4, 'Gastrosurgery', 'Gastrosurgery department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(5, 'Orthopedics', 'Orthopedics department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(6, 'Surgery', 'Surgery department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(7, 'Obs & Gynae (High risk pregnancy with Foetal medicine)', 'Obs & Gynae (High risk pregnancy with Foetal medicine) department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(8, 'Medicine', 'Medicine department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(9, 'Paediatrics', 'Paediatrics department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(10, 'Respiratory medicine', 'Respiratory medicine department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(11, 'Anaesthesia', 'Anaesthesia department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(12, 'Pathology', 'Pathology department at Max Cure Hospital.', NULL, 1, '2026-12-26 06:39:03', '2026-12-26 06:39:03'),
(13, 'test', 'ssdfsd', 'uploads/departments/1798447393_Screenshot_7.png', 1, '2026-12-28 03:13:13', '2026-12-28 03:13:13');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `availability` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`availability`)),
  `photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `department`, `qualification`, `phone`, `email`, `password`, `remember_token`, `blood_group`, `address`, `availability`, `photo`, `bio`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Dr Manisha Sachan', 'Medicine', 'Owner', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/2.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(2, 'Dr Ashok Bhateja', 'Orthopedics', 'Ortho Surgeon', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/1.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(3, 'Dr Maneesh Mohan', 'Orthopedics', 'Ortho Surgeon', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/3.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(4, 'Dr Vijayant Sachan', 'Gastrosurgery', 'Gastrosurgeon', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/4.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(5, 'Dr S G Verma', 'Neurosurgery', 'Neurosurgeon', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/1.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(6, 'Dr Jyoti Sachan', 'Obs & Gynae (High risk pregnancy with Foetal medicine)', 'Obs & Gynae', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/2.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(7, 'Dr Mridul Bhooshan', 'Medicine', 'MD Medicine', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/3.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(8, 'Dr B B Singh', 'Paediatrics', 'Paediatrician', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/4.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(9, 'Dr Abhishek Gaud', 'Surgery', 'Surgeon', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/1.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(10, 'Dr A K Singh', 'Respiratory medicine', 'CMS Max Cure Hospital, Chest Physician', '9305196507', 'aksingh@gmail.com', '$2y$12$Z9kh3KgH1zcgZtuGjUjN4.MBQjdS8vs/6HUxltmIAIW3NxQcgcl7K', NULL, 'A+', 'Lucknow, Uttar Pradesh, 227105, India', '{\"Sunday\":{\"from\":null,\"to\":null},\"Monday\":{\"from\":null,\"to\":null},\"Tuesday\":{\"from\":null,\"to\":null},\"Wednesday\":{\"from\":null,\"to\":null},\"Thursday\":{\"from\":null,\"to\":null},\"Friday\":{\"from\":null,\"to\":null},\"Saturday\":{\"from\":null,\"to\":null}}', 'images/team/3.jpg', '<p><br></p>', 1, '2026-12-26 06:47:50', '2026-12-30 01:23:17'),
(11, 'Dr R S Verma', 'Anaesthesia', 'Anaesthesia', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/4.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(12, 'Dr R K Sachan', 'Pathology', 'Pathologist', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/1.jpg', NULL, 1, '2026-12-26 06:47:50', '2026-12-29 06:37:43'),
(13, 'Dr Amit Jain', 'Emergency', 'Medical Officer, MBBS', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/2.jpg', NULL, 1, '2026-12-26 06:50:39', '2026-12-29 06:37:43'),
(14, 'Dr Aman Sachan', 'Emergency', 'Medical Officer, MBBS', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/3.jpg', NULL, 1, '2026-12-26 06:50:39', '2026-12-29 06:37:43'),
(15, 'Dr Viswajeet', 'Emergency', 'Medical Officer, MBBS', '9305196507', NULL, '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, NULL, NULL, NULL, 'images/team/4.jpg', NULL, 1, '2026-12-26 06:50:39', '2026-12-29 06:37:43'),
(17, 'Dr.Ayush Kumar', 'Emergency', 'MBBS', '09595952525', 'ayush@gmail.com', '$2y$12$u4vL08eT/fRIkJC.FNBW1u2WrCvdrURYZ6GWs060JRb9wAxX3z962', NULL, 'A+', '4862 Palmer Road, Mumbai,', '{\"Sunday\":{\"from\":\"09:00 AM\",\"to\":\"01:00 PM\"},\"Monday\":{\"from\":\"09:00 AM\",\"to\":\"05:00 PM\"},\"Tuesday\":{\"from\":\"09:00 AM\",\"to\":\"05:00 PM\"},\"Wednesday\":{\"from\":\"11:00 AM\",\"to\":\"05:00 PM\"},\"Thursday\":{\"from\":\"09:00 AM\",\"to\":\"01:00 PM\"},\"Friday\":{\"from\":\"09:00 AM\",\"to\":\"01:00 PM\"},\"Saturday\":{\"from\":\"11:00 AM\",\"to\":\"01:00 PM\"}}', 'uploads/doctors/1798443971_SM1122873.jpg', '<p><strong>An experienced MBBS doctor dedicated to providing quality healthcare, accurate diagnosis, and compassionate patient care. </strong></p><p><strong>Skilled in general medicine, preventive healthcare, and the treatment of common medical conditions.</strong></p>', 1, '2026-12-28 02:16:11', '2026-12-29 06:37:43');

-- --------------------------------------------------------

--
-- Table structure for table `dose_durations`
--

CREATE TABLE `dose_durations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dose_durations`
--

INSERT INTO `dose_durations` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, '4 times a day', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(2, 'QID', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(3, 'TID', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(4, 'QD', '2026-12-28 23:26:57', '2026-12-28 23:26:57');

-- --------------------------------------------------------

--
-- Table structure for table `dose_intervals`
--

CREATE TABLE `dose_intervals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dose_intervals`
--

INSERT INTO `dose_intervals` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, '1 Month', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(2, 'Afternoon', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(3, 'Evening', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(4, 'Night', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(5, 'Morning', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(6, '1 Week', '2026-12-28 23:26:57', '2026-12-28 23:26:57');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `medicine_category_id` bigint(20) UNSIGNED NOT NULL,
  `company` varchar(255) NOT NULL,
  `composition` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `min_level` varchar(255) DEFAULT NULL,
  `reorder_level` varchar(255) DEFAULT NULL,
  `tax` decimal(8,2) DEFAULT NULL,
  `unit_packing` varchar(255) NOT NULL,
  `vat_account` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `available_qty` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `name`, `medicine_category_id`, `company`, `composition`, `group`, `unit`, `min_level`, `reorder_level`, `tax`, `unit_packing`, `vat_account`, `note`, `photo`, `available_qty`, `created_at`, `updated_at`) VALUES
(1, 'Sp', 2, 'Glenmark', 'Sp', 'Fever', 'Strip', '10', '10', 10.00, '10', 'Tablet', 'tuhfdngjnfdgnd', 'uploads/medicines/med_6b3342f4701ca.jfif', 95, '2026-12-28 23:49:48', '2026-12-29 03:17:23'),
(2, 'Paracetamol 500mg', 13, 'Cipla', 'Paracetamol IP 500mg', 'Analgesic / Antipyretic', 'Strip', '20', '50', 5.00, '10 Tabs / Strip', 'VAT-05', 'Fever and mild pain relief', 'uploads/medicines/med_6b335d114ad7e.jpeg', 10, '2026-12-29 01:39:56', '2026-12-29 03:19:51'),
(3, 'Amoxicillin 500mg', 2, 'Sun Pharma', 'Amoxicillin Trihydrate 500mg', 'Antibiotic', 'Strip', '15', '40', 12.00, '10 Caps / Strip', 'VAT-12', 'Broad-spectrum bacterial infections', 'uploads/medicines/med_6b335d4093919.jfif', 99, '2026-12-29 01:39:56', '2026-12-30 00:07:43'),
(4, 'Azithromycin 500mg', 13, 'Dr. Reddy\'s', 'Azithromycin IP 500mg', 'Antibiotic', 'Strip', '10', '30', 12.00, '5 Tabs / Strip', 'VAT-12', 'Respiratory tract infections', 'uploads/medicines/med_6b335d6094d06.jfif', 0, '2026-12-29 01:39:56', '2026-12-29 01:42:32'),
(5, 'Pantoprazole 40mg', 13, 'Alkem', 'Pantoprazole Sodium 40mg', 'Antacid / PPI', 'Strip', '20', '50', 5.00, '10 Tabs / Strip', 'VAT-05', 'Acidity and GERD management', 'uploads/medicines/med_6b335d7df07dc.jpg', 0, '2026-12-29 01:39:56', '2026-12-29 01:43:01'),
(6, 'Benadryl Cough Syrup', 1, 'Johnson & Johnson', 'Diphenhydramine + Ammonium Chloride', 'Cough & Cold', 'Bottle', '10', '25', 12.00, '100 ML Bottle', 'VAT-12', 'Relief from cough and sore throat', 'uploads/medicines/med_6b335da5a31ca.jfif', 0, '2026-12-29 01:39:56', '2026-12-29 01:43:41'),
(7, 'Ceftriaxone 1g IV', 3, 'Lupin', 'Ceftriaxone Sodium 1g', 'Antibiotic', 'Vial', '15', '35', 12.00, '1 Vial', 'VAT-12', 'Injectable antibiotic for hospital use', 'uploads/medicines/med_6b335dd1e69d5.jfif', 10, '2026-12-29 01:39:56', '2026-12-29 02:27:40'),
(8, 'Betadine Ointment', 4, 'Win-Medicare', 'Povidone-Iodine 5% w/w', 'Antiseptic', 'Tube', '10', '25', 12.00, '20g Tube', 'VAT-12', 'Wound disinfection and care', 'uploads/medicines/med_6b335df5a77cb.jfif', 10, '2026-12-29 01:39:56', '2026-12-29 02:29:31'),
(9, 'Refresh Tears Eye Drops', 7, 'Allergan', 'Carboxymethylcellulose Sodium 0.5%', 'Ophthalmic', 'Bottle', '10', '20', 12.00, '10 ML Dropper', 'VAT-12', 'Lubricant eye drops for dry eyes', 'uploads/medicines/med_6b335e55b98d8.jfif', 10, '2026-12-29 01:39:56', '2026-12-29 02:24:31'),
(10, 'Asthalin Inhaler', 8, 'Cipla', 'Salbutamol Sulphate 100mcg', 'Bronchodilator', 'Piece', '8', '20', 5.00, '200 MD Inhaler', 'VAT-05', 'Asthma and breathing relief', 'uploads/medicines/med_6b335e1423d6e.jfif', 4, '2026-12-29 01:39:56', '2026-12-30 00:07:43'),
(11, 'Clotrimazole Cream 1%', 5, 'Glenmark', 'Clotrimazole IP 1% w/w', 'Antifungal', 'Tube', '10', '25', 12.00, '15g Tube', 'VAT-12', 'Topical antifungal treatment', 'uploads/medicines/med_6b335e398f35a.jfif', 10, '2026-12-29 01:39:56', '2026-12-29 02:21:43');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_categories`
--

CREATE TABLE `medicine_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicine_categories`
--

INSERT INTO `medicine_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Syrup', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(2, 'Capsule', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(3, 'Injection', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(4, 'Ointment', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(5, 'Cream', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(6, 'Surgical', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(7, 'Drops', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(8, 'Inhalers', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(9, 'Implants / Patches', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(10, 'Liquid', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(11, 'Preparations', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(12, 'Diaper', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(13, 'Tablet', '2026-12-28 23:26:56', '2026-12-28 23:26:56');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_dosages`
--

CREATE TABLE `medicine_dosages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `medicine_category_id` bigint(20) UNSIGNED NOT NULL,
  `dosage` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicine_dosages`
--

INSERT INTO `medicine_dosages` (`id`, `medicine_category_id`, `dosage`, `created_at`, `updated_at`) VALUES
(1, 1, '1 (ML)', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(2, 2, '1 MG', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(3, 5, '1 (ML)', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(4, 7, '1 Day', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(5, 13, '1/2 Day', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(6, 13, '1 Hour', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(7, 3, '0.5 (ML)', '2026-12-28 23:26:57', '2026-12-28 23:26:57'),
(8, 3, '1 Day', '2026-12-28 23:26:57', '2026-12-28 23:26:57');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_purchases`
--

CREATE TABLE `medicine_purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_no` varchar(255) NOT NULL,
  `bill_no` varchar(255) DEFAULT NULL,
  `medicine_supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `purchase_date` datetime NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_mode` varchar(255) NOT NULL DEFAULT 'Cash',
  `payment_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_note` text DEFAULT NULL,
  `note` text DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicine_purchases`
--

INSERT INTO `medicine_purchases` (`id`, `purchase_no`, `bill_no`, `medicine_supplier_id`, `purchase_date`, `total_amount`, `discount_percent`, `discount_amount`, `tax_amount`, `net_amount`, `payment_mode`, `payment_amount`, `payment_note`, `note`, `document`, `created_at`, `updated_at`) VALUES
(1, 'PUR-0001', '205465', 1, '2026-12-29 05:29:00', 100.00, 10.00, 10.00, 10.00, 100.00, 'Cash', 100.00, NULL, 'rtertertert', NULL, '2026-12-29 00:00:03', '2026-12-29 00:00:03'),
(2, 'PUR-0002', NULL, NULL, '2026-12-29 06:48:00', 10000.00, 10.00, 1000.00, 1000.00, 10000.00, 'Cash', 10000.00, NULL, 'sdasd', NULL, '2026-12-29 01:19:47', '2026-12-29 01:19:47'),
(3, 'PUR-0003', NULL, NULL, '2026-12-29 07:37:00', 10000.00, 12.00, 1200.00, 1200.00, 10000.00, 'Cash', 10000.00, NULL, 'erwerwer', NULL, '2026-12-29 02:09:57', '2026-12-29 02:09:57'),
(4, 'PUR-0004', 'PBILL-0004', 1, '2026-12-29 07:50:00', 800.00, 0.00, 0.00, 96.00, 896.00, 'Cash', 896.00, NULL, 'ccccv v', NULL, '2026-12-29 02:21:43', '2026-12-29 02:21:43'),
(5, 'PUR-0005', 'PBILL-0005', 2, '2026-12-29 07:52:00', 500.00, 10.00, 50.00, 60.00, 510.00, 'Cash', 510.00, NULL, 'This is for test', NULL, '2026-12-29 02:24:31', '2026-12-29 02:24:31'),
(6, 'PUR-0006', 'PBILL-0006', 2, '2026-12-29 07:54:00', 1500.00, 5.00, 75.00, 75.00, 1500.00, 'Cash', 1500.00, NULL, 'this is for  test', NULL, '2026-12-29 02:26:36', '2026-12-29 02:26:36'),
(7, 'PUR-0007', 'PBILL-0007', 3, '2026-12-29 07:56:00', 800.00, 10.00, 80.00, 96.00, 816.00, 'Cash', 816.00, NULL, NULL, NULL, '2026-12-29 02:27:40', '2026-12-29 02:27:40'),
(8, 'PUR-0008', 'PBILL-0008', 2, '2026-12-29 07:58:00', 700.00, 12.00, 84.00, 84.00, 700.00, 'Cash', 700.00, NULL, NULL, NULL, '2026-12-29 02:29:31', '2026-12-29 02:29:31'),
(9, 'PUR-0009', 'PBILL-0009', 2, '2026-12-29 08:48:00', 600.00, 0.00, 0.00, 30.00, 630.00, 'Cash', 630.00, 'sdasd', NULL, NULL, '2026-12-29 03:19:51', '2026-12-29 03:19:51');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_purchase_items`
--

CREATE TABLE `medicine_purchase_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `medicine_purchase_id` bigint(20) UNSIGNED NOT NULL,
  `medicine_category_id` bigint(20) UNSIGNED NOT NULL,
  `medicine_id` bigint(20) UNSIGNED NOT NULL,
  `batch_no` varchar(255) NOT NULL,
  `expiry_date` date NOT NULL,
  `mrp` decimal(12,2) NOT NULL DEFAULT 0.00,
  `batch_amount` decimal(12,2) DEFAULT NULL,
  `sale_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `packing_qty` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `purchase_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicine_purchase_items`
--

INSERT INTO `medicine_purchase_items` (`id`, `medicine_purchase_id`, `medicine_category_id`, `medicine_id`, `batch_no`, `expiry_date`, `mrp`, `batch_amount`, `sale_price`, `packing_qty`, `quantity`, `purchase_price`, `tax_percent`, `amount`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, '28585875', '2030-09-29', 10.00, 10.00, 50.00, '10', 1, 100.00, 10.00, 100.00, '2026-12-29 00:00:03', '2026-12-29 00:00:03'),
(2, 2, 2, 1, '28585875', '2030-09-10', 100.00, 100.00, 10.00, '10', 100, 100.00, 10.00, 10000.00, '2026-12-29 01:19:47', '2026-12-29 01:19:47'),
(3, 3, 2, 3, '28585875', '2030-09-29', 150.00, NULL, 130.00, '10 Caps / Strip', 100, 100.00, 12.00, 10000.00, '2026-12-29 02:09:57', '2026-12-29 02:09:57'),
(4, 4, 5, 11, '28585871', '2029-10-24', 120.00, NULL, 100.00, '15g Tube', 10, 80.00, 12.00, 800.00, '2026-12-29 02:21:43', '2026-12-29 02:21:43'),
(5, 5, 7, 9, '28585811', '2034-06-15', 100.00, NULL, 70.00, '10 ML Dropper', 10, 50.00, 12.00, 500.00, '2026-12-29 02:24:31', '2026-12-29 02:24:31'),
(6, 6, 8, 10, '28585120', '2034-09-12', 500.00, NULL, 449.00, '200 MD Inhaler', 5, 300.00, 5.00, 1500.00, '2026-12-29 02:26:36', '2026-12-29 02:26:36'),
(7, 7, 3, 7, '58585875', '2029-06-06', 150.00, NULL, 120.00, '1 Vial', 10, 80.00, 12.00, 800.00, '2026-12-29 02:27:40', '2026-12-29 02:27:40'),
(8, 8, 4, 8, '28585875', '2029-01-31', 100.00, NULL, 90.00, '20g Tube', 10, 70.00, 12.00, 700.00, '2026-12-29 02:29:31', '2026-12-29 02:29:31'),
(9, 9, 13, 2, '28511175', '2034-06-29', 100.00, NULL, 85.00, '10 Tabs / Strip', 10, 60.00, 5.00, 600.00, '2026-12-29 03:19:51', '2026-12-29 03:19:51');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_suppliers`
--

CREATE TABLE `medicine_suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_contact` varchar(255) DEFAULT NULL,
  `contact_person_name` varchar(255) DEFAULT NULL,
  `contact_person_phone` varchar(255) DEFAULT NULL,
  `drug_license_number` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medicine_suppliers`
--

INSERT INTO `medicine_suppliers` (`id`, `supplier_name`, `supplier_contact`, `contact_person_name`, `contact_person_phone`, `drug_license_number`, `address`, `created_at`, `updated_at`) VALUES
(1, 'SGS Pharmacy', '7864251478', 'Nitin Viraj', '7864251478', 'RTD-74586', 'Civil lines', '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(2, 'Anant Pharmacy', '9856478521', 'Anant Singh', '9856478521', 'SFR-96-HJNFV', NULL, '2026-12-28 23:26:56', '2026-12-28 23:26:56'),
(3, 'VKS Pharmacy', '7546985214', 'Vinay Shrivastava', '9754632587', 'DFDR555--000', 'Andheri, Mumbai', '2026-12-28 23:26:57', '2026-12-28 23:26:57');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_26_111907_create_admins_table', 2),
(5, '2026_12_26_120042_create_doctors_table', 3),
(6, '2026_12_26_120551_create_departments_table', 4),
(7, '2026_12_26_122305_create_services_table', 5),
(8, '2026_12_26_122753_create_appointments_table', 6),
(9, '2026_12_26_125524_create_web_settings_table', 7),
(10, '2026_12_28_074857_add_extra_fields_to_doctors_table', 8),
(11, '2026_12_28_075245_add_availability_to_doctors_table', 9),
(12, '2026_12_28_090120_add_time_to_appointments_table', 10),
(13, '2026_12_28_091429_create_sliders_table', 11),
(14, '2026_12_28_093051_add_about_to_web_settings_table', 12),
(15, '2026_12_28_103246_add_colors_to_web_settings_table', 13),
(16, '2026_12_28_104743_create_blogs_table', 14),
(17, '2026_12_28_110721_add_views_to_blogs_table', 15),
(18, '2026_12_28_110721_create_blog_comments_table', 15),
(19, '2026_12_28_113358_add_vision_scope_to_web_settings_table', 16),
(20, '2026_12_28_115304_create_testimonials_table', 17),
(21, '2026_12_28_122220_add_seo_to_web_settings_table', 18),
(22, '2026_12_28_123340_create_contacts_table', 19),
(23, '2026_12_28_124250_add_social_links_to_web_settings_table', 20),
(24, '2026_12_28_125348_add_photo_to_admins_table', 21),
(25, '2026_12_28_125827_add_role_and_designation_to_admins_table', 22),
(26, '2026_12_29_045531_create_medicine_categories_table', 23),
(27, '2026_12_29_045532_create_medicine_suppliers_table', 23),
(28, '2026_12_29_045533_create_dose_intervals_table', 23),
(29, '2026_12_29_045533_create_medicine_dosages_table', 23),
(30, '2026_12_29_045534_create_dose_durations_table', 23),
(31, '2026_12_29_051647_create_medicines_table', 24),
(32, '2026_12_29_052644_create_medicine_purchases_table', 25),
(33, '2026_12_29_052645_create_medicine_purchase_items_table', 26),
(34, '2026_12_29_054011_create_pharmacy_bills_table', 27),
(35, '2026_12_29_054012_create_pharmacy_bill_items_table', 27),
(36, '2026_12_29_062312_add_patient_fields_to_users_table', 28),
(37, '2026_12_29_062950_add_unique_index_to_phone_on_users_table', 29),
(38, '2026_12_29_104531_add_email_settings_to_web_settings_table', 30),
(39, '2026_12_29_105219_add_whatsapp_settings_to_web_settings_table', 31),
(40, '2026_12_29_112218_add_email_enabled_to_web_settings_table', 32),
(41, '2026_12_29_114039_add_email_to_appointments_table', 33),
(42, '2026_12_29_120444_add_auth_fields_to_doctors_table', 34),
(43, '2026_12_29_123755_add_visit_status_to_appointments_table', 35),
(44, '2026_12_29_123756_create_prescriptions_table', 35),
(45, '2026_12_29_123757_create_prescription_items_table', 35),
(46, '2026_12_30_043539_add_user_id_to_appointments_table', 36),
(47, '2026_12_30_050820_add_prescription_no_to_prescriptions_table', 37),
(48, '2026_12_30_073000_create_activity_logs_table', 38),
(49, '2026_12_30_080000_create_permissions_tables', 39),
(50, '2026_12_30_082000_add_phone_to_admins_table', 40),
(51, '2026_12_30_150000_add_qr_urls_to_web_settings_table', 41);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `module` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES
(1, 'View Dashboard', 'dashboard.view', 'Dashboard', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(2, 'View Doctors', 'doctors.view', 'Doctors', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(3, 'Add Doctor', 'doctors.create', 'Doctors', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(4, 'Edit Doctor', 'doctors.edit', 'Doctors', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(5, 'Delete Doctor', 'doctors.delete', 'Doctors', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(6, 'View Departments', 'departments.view', 'Departments', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(7, 'Create / Edit / Delete', 'departments.manage', 'Departments', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(8, 'View Services', 'services.view', 'Services', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(9, 'Create / Edit / Delete', 'services.manage', 'Services', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(10, 'View Appointments', 'appointments.view', 'Appointments', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(11, 'Add Appointment', 'appointments.create', 'Appointments', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(12, 'Confirm / Cancel Status', 'appointments.status', 'Appointments', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(13, 'Delete Appointment', 'appointments.delete', 'Appointments', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(14, 'View Patients', 'patients.view', 'Patients', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(15, 'Add / Edit / Delete', 'patients.manage', 'Patients', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(16, 'View Contacts', 'contacts.view', 'Contacts', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(17, 'Delete Contacts', 'contacts.delete', 'Contacts', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(18, 'Pharmacy Bills', 'pharmacy.bills', 'Pharmacy', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(19, 'Medicines Stock', 'pharmacy.medicines', 'Pharmacy', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(20, 'Medicine Purchases', 'pharmacy.purchases', 'Pharmacy', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(21, 'Export Reports', 'pharmacy.export', 'Pharmacy', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(22, 'Manage Sliders', 'cms.sliders', 'CMS Management', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(23, 'Manage About', 'cms.about', 'CMS Management', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(24, 'Manage Blogs', 'cms.blogs', 'CMS Management', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(25, 'Mission & Vision', 'cms.vision', 'CMS Management', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(26, 'Testimonials', 'cms.testimonials', 'CMS Management', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(27, 'Social Media', 'cms.social', 'CMS Management', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(28, 'Web Setting', 'settings.web', 'Settings', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(29, 'Color Setting', 'settings.color', 'Settings', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(30, 'SEO Setting', 'settings.seo', 'Settings', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(31, 'Notification Setting', 'settings.notifications', 'Settings', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(32, 'Pharmacy Setting', 'settings.pharmacy', 'Settings', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(33, 'View Activity Logs', 'activity_logs.view', 'System', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(34, 'Manage Roles & Permissions', 'staff.manage', 'System', NULL, '2026-12-30 02:16:39', '2026-12-30 02:16:39'),
(35, 'QR Code Setting', 'settings.qr', 'Settings', NULL, '2026-12-30 04:00:58', '2026-12-30 04:00:58');

-- --------------------------------------------------------

--
-- Table structure for table `pharmacy_bills`
--

CREATE TABLE `pharmacy_bills` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bill_no` varchar(255) NOT NULL,
  `case_id` varchar(255) DEFAULT NULL,
  `prescription_no` varchar(255) DEFAULT NULL,
  `patient_name` varchar(255) NOT NULL,
  `doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `doctor_name` varchar(255) DEFAULT NULL,
  `bill_date` datetime NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_mode` varchar(255) NOT NULL DEFAULT 'Cash',
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pharmacy_bills`
--

INSERT INTO `pharmacy_bills` (`id`, `bill_no`, `case_id`, `prescription_no`, `patient_name`, `doctor_id`, `doctor_name`, `bill_date`, `total_amount`, `discount_percent`, `discount_amount`, `tax_amount`, `net_amount`, `payment_mode`, `paid_amount`, `balance_amount`, `note`, `created_at`, `updated_at`) VALUES
(1, 'BILL-0001', NULL, NULL, 'Ankit Gupta', 10, 'Dr A K Singh', '2026-12-29 06:39:00', 50.00, 10.00, 5.00, 5.00, 50.00, 'Cash', 10.00, 40.00, 'this is for teting', '2026-12-29 01:10:39', '2026-12-29 01:10:39'),
(2, 'BILL-0002', NULL, NULL, 'Ankit Gupta', 10, 'Dr A K Singh', '2026-12-29 06:50:00', 50.00, 10.00, 5.00, 5.00, 50.00, 'Cash', 50.00, 0.00, 'vxcvcx', '2026-12-29 01:21:21', '2026-12-29 01:32:43'),
(3, 'BILL-0003', NULL, 'RX-0001', 'Arvind Bhargava', 10, 'Dr A K Singh', '2026-12-30 05:37:00', 579.00, 0.00, 0.00, 38.05, 617.05, 'Cash', 617.05, 0.00, 'Need X-ray of you body', '2026-12-30 00:07:43', '2026-12-30 00:07:43');

-- --------------------------------------------------------

--
-- Table structure for table `pharmacy_bill_items`
--

CREATE TABLE `pharmacy_bill_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pharmacy_bill_id` bigint(20) UNSIGNED NOT NULL,
  `medicine_category_id` bigint(20) UNSIGNED NOT NULL,
  `medicine_id` bigint(20) UNSIGNED NOT NULL,
  `batch_no` varchar(255) NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `sale_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pharmacy_bill_items`
--

INSERT INTO `pharmacy_bill_items` (`id`, `pharmacy_bill_id`, `medicine_category_id`, `medicine_id`, `batch_no`, `expiry_date`, `quantity`, `sale_price`, `tax_percent`, `amount`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, '28585875', '2030-09-29', 1, 50.00, 10.00, 50.00, '2026-12-29 01:10:39', '2026-12-29 01:10:39'),
(2, 2, 2, 1, '28585875', '2030-09-10', 5, 10.00, 10.00, 50.00, '2026-12-29 01:21:21', '2026-12-29 01:21:21'),
(3, 3, 2, 3, '28585875', '2030-09-29', 1, 130.00, 12.00, 130.00, '2026-12-30 00:07:43', '2026-12-30 00:07:43'),
(4, 3, 8, 10, '28585120', '2034-09-12', 1, 449.00, 5.00, 449.00, '2026-12-30 00:07:43', '2026-12-30 00:07:43');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `prescription_no` varchar(50) DEFAULT NULL,
  `appointment_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `prescription_no`, `appointment_id`, `doctor_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'RX-0001', 15, 10, 'Need X-ray of you body', '2026-12-29 07:19:33', '2026-12-29 07:24:19');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_items`
--

CREATE TABLE `prescription_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `prescription_id` bigint(20) UNSIGNED NOT NULL,
  `medicine_id` bigint(20) UNSIGNED DEFAULT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `dosage` varchar(255) DEFAULT NULL,
  `dose_interval` varchar(255) DEFAULT NULL,
  `dose_duration` varchar(255) DEFAULT NULL,
  `instruction` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prescription_items`
--

INSERT INTO `prescription_items` (`id`, `prescription_id`, `medicine_id`, `medicine_name`, `dosage`, `dose_interval`, `dose_duration`, `instruction`, `created_at`, `updated_at`) VALUES
(5, 1, 3, 'Amoxicillin 500mg', '1 (ML)', '1 Week', 'QD', 'After food', '2026-12-29 07:24:19', '2026-12-29 07:24:19'),
(6, 1, 10, 'Asthalin Inhaler', '1 Hour', '1 Month', '4 times a day', 'Every day Any time', '2026-12-29 07:24:19', '2026-12-29 07:24:19');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `category`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '24 × 7 Emergency', 'Emergency Care', 'Round-the-clock 24 × 7 emergency and trauma care with dedicated medical officers.', 'images/service/service-1.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 06:53:57'),
(2, '50 Bedded Hospital', 'Inpatient Facility', 'Well-equipped 50-bedded inpatient facility with general wards, private rooms, and nursing care.', 'images/service/service-2.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 06:53:57'),
(3, 'ICU with Central Oxygen & Suction', 'Critical Care', 'Equipped with Ventilator, BiPAP, CPAP, and Oxygen Concentrator for critical patients.', 'images/service/service-3.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 06:53:57'),
(4, '2 Operation Theatres (OT)', 'Surgical Facility', '1. Surgery, Obs & Gynae OT  |  2. Super Speciality OT (Ortho OT with C-Arm).', 'images/service/service-4.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 06:53:57'),
(5, 'Inbuilt Lab', 'Laboratory Services', 'Fully equipped inbuilt lab with Analyser, CBC, Electrolyte, PT INR, and ABG testing.', 'images/service/service-6.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 06:53:57'),
(6, '24 × 7 X-Ray Facility', 'Diagnostic Services', 'Round-the-clock 24 × 7 digital X-Ray imaging for fast and accurate diagnosis.', 'images/service/service-8.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 06:53:57'),
(7, 'Pharmacy', 'In-House Pharmacy', 'Pharmacy present with all essential medicines and surgical items.', 'images/service/service-1.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 06:53:57'),
(8, 'Ambulance with Oxygen Support', 'Emergency Transport', '24/7 ambulance service equipped with oxygen support for safe patient transport.', 'uploads/services/1798288842_ambulance-car-illustration-emergency-medical-service-vehicle-isolated-on-white-background-vector.jpg', 1, '2026-12-26 06:53:57', '2026-12-26 07:10:42');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('f0ZSEDOGe0kg6Sei7juPpDI5NQwAFNvYL84fxGNK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRlZlWGVoUlJDa1ZPTVh1UzBmWENKQTlNeFlwU0Y2YjRNd0pCNVFVUiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvcGhhcm1hY3kvZXlKcGRpSTZJbkJxSzBZdlZFTmthbTkwYUhaWksyeG9OVVZDVjFFOVBTSXNJblpoYkhWbElqb2lNbFJWUmpKVWJFUnZSVU56U0d4NFQwMXdjWGxZUVQwOUlpd2liV0ZqSWpvaVlXSTBNV1l3TWpReU16SmpPVE0xTmpVNU9EYzJNV1U1TUdVMU5EQTFPR015WXpGallqUTNOek5pT0RCbE5XRTVNVE0xTURBMFlqYzVOREUxTkdKaU1DSXNJblJoWnlJNklpSjkiO3M6NToicm91dGUiO3M6MTU6InBoYXJtYWN5LmRldGFpbCI7fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE5OiJwYXNzd29yZF9oYXNoX2FkbWluIjtzOjY0OiJkMTk1YzNkOTk4NDQ1YmVlYzkxY2FlMTc1ZWM1NzNjYmU1MzczMWY3ZTU1NWYwMzA5MTE0NTQzNjYzMjJiNTdiIjt9', 1798623359),
('XJjQqTdj274KqO2bFrwAJZILZp2YVkyw3cyu8hPH', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoialIzZGhac1VVN3Z3aFluV3l4ajZHMjB5WVlabnp3ZzNFdzhuaDkwYSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9iYWNrb2ZmaWNlL3Byb2ZpbGUiO3M6NToicm91dGUiO3M6MTg6ImJhY2tvZmZpY2UucHJvZmlsZSI7fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjE5OiJwYXNzd29yZF9oYXNoX2FkbWluIjtzOjY0OiI1NTBiNTEwODFlMjk0ZTIzMDViY2Y2NDlhM2YzYTdhNGEyOTk0ZjBlZjAwZTNmZmNhNmRhNzA5ZjkzYmFiMDc5Ijt9', 1798624144);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `subtitle`, `title`, `image`, `button_text`, `button_link`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Welcome To Max Cure Hospital', 'Best Healthcare Solution In Your City', 'uploads/sliders/slider_1798450127.jpg', 'Appointment', '/appointment', 1, '2026-12-28 03:45:29', '2026-12-28 03:58:47'),
(2, 'Welcome to Baby care', 'Best Healthcare Solution In Lucknow', 'uploads/sliders/slider_1798449808.jpg', 'Appointment', '/appointment', 1, '2026-12-28 03:52:17', '2026-12-28 03:53:28');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `profession` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `patient_name`, `profession`, `message`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Rahul Verma', 'Business Owner, Kanpur', 'Max Cure Hospital provided prompt emergency care and attentive doctors. The ICU and nursing staff took great care of my father throughout his recovery.', 'img/testimonial-1.jpg', 1, '2026-12-28 06:25:10', '2026-12-28 06:25:10'),
(2, 'Pooja Sharma', 'School Teacher', 'We had a very smooth experience with Dr Jyoti Sachan in Obs & Gynae. The hospital is clean, well-equipped, and the staff is very supportive.', 'img/testimonial-2.jpg', 1, '2026-12-28 06:25:10', '2026-12-28 06:25:10'),
(3, 'Ankit Tiwari', 'Software Engineer', 'From 24x7 X-Ray to the inbuilt lab and pharmacy, everything is available under one roof. Truly reliable healthcare in Gujaini, Kanpur.', 'img/testimonial-3.jpg', 1, '2026-12-28 06:25:10', '2026-12-28 06:25:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `age` int(10) UNSIGNED DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `age`, `gender`, `phone`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Ankit', 'ankit@gmail.com', 'customer', NULL, NULL, NULL, NULL, '$2y$12$DCWJ/nykznSVs11t2sYpMu4.Pld963wfOI8ou/.L5GAbsEgHNkzkG', NULL, '2026-12-28 05:41:57', '2026-12-28 05:41:57'),
(2, 'Ankit Gupta', 'ankitgupta@gmail.com', 'patient', 40, 'Male', '9874563214', NULL, '$2y$12$UO7CF/0ujQcsjSj0D4DclOlQ9ax6AfR4IuZY1k.geGhNX0k4FqOyK', NULL, '2026-12-29 01:01:21', '2026-12-29 01:01:21'),
(3, 'Arvind Bhargava', 'arvindbhargava91700@gmail.com', 'patient', NULL, NULL, '7355066098', NULL, '$2y$12$UuX0f3SjFoeEUCTjQnX/QeA6XhM47xWD0//Hce89fsOJ7VjyT5Asm', NULL, '2026-12-29 23:11:54', '2026-12-29 23:11:54');

-- --------------------------------------------------------

--
-- Table structure for table `web_settings`
--

CREATE TABLE `web_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) NOT NULL DEFAULT 'Max Cure Hospital',
  `favicon` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `about_heading` varchar(255) DEFAULT NULL,
  `about_text` text DEFAULT NULL,
  `about_image` varchar(255) DEFAULT NULL,
  `primary_color` varchar(20) NOT NULL DEFAULT '#13c5dd',
  `secondary_color` varchar(20) NOT NULL DEFAULT '#1d2a4d',
  `vision_title` varchar(255) DEFAULT NULL,
  `vision_description` text DEFAULT NULL,
  `vision_image` varchar(255) DEFAULT NULL,
  `scope_title` varchar(255) DEFAULT NULL,
  `scope_description` text DEFAULT NULL,
  `scope_image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `whatsapp_url` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `website_qr_url` varchar(500) DEFAULT NULL,
  `google_review_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `mail_mailer` varchar(30) DEFAULT 'smtp',
  `mail_host` varchar(255) DEFAULT 'smtp.gmail.com',
  `mail_port` varchar(10) DEFAULT '587',
  `mail_username` varchar(255) DEFAULT NULL,
  `mail_password` varchar(255) DEFAULT NULL,
  `mail_encryption` varchar(20) DEFAULT 'tls',
  `mail_from_address` varchar(255) DEFAULT NULL,
  `mail_from_name` varchar(255) DEFAULT NULL,
  `whatsapp_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `whatsapp_api_url` varchar(255) DEFAULT NULL,
  `whatsapp_api_token` varchar(500) DEFAULT NULL,
  `whatsapp_instance_id` varchar(255) DEFAULT NULL,
  `whatsapp_sender_number` varchar(50) DEFAULT NULL,
  `whatsapp_country_code` varchar(10) DEFAULT '+91',
  `email_enabled` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `web_settings`
--

INSERT INTO `web_settings` (`id`, `site_name`, `favicon`, `logo`, `address`, `phone`, `email`, `about_heading`, `about_text`, `about_image`, `primary_color`, `secondary_color`, `vision_title`, `vision_description`, `vision_image`, `scope_title`, `scope_description`, `scope_image`, `meta_title`, `meta_keywords`, `meta_description`, `og_image`, `whatsapp_url`, `facebook_url`, `youtube_url`, `instagram_url`, `twitter_url`, `linkedin_url`, `website_qr_url`, `google_review_url`, `created_at`, `updated_at`, `mail_mailer`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from_address`, `mail_from_name`, `whatsapp_enabled`, `whatsapp_api_url`, `whatsapp_api_token`, `whatsapp_instance_id`, `whatsapp_sender_number`, `whatsapp_country_code`, `email_enabled`) VALUES
(1, 'Max Cure Hospital', 'uploads/settings/favicon_1798289817.webp', 'images/logo.webp', 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022', '9305196507', 'support@maxcurehospital.com', 'Best Medical Care For Yourself and Your Family', 'Max Cure Hospital is an NABH-certified healthcare centre in Kanpur providing safe, ethical, and compassionate treatment with modern facilities, 24×7 emergency care, ICU, operation theatres, inbuilt laboratory, and pharmacy in Lucknow', 'uploads/cms/about_1798450402.jpg', '#e12454', '#0b1119', 'Our Vision', 'To stand as Eastern India’s benchmark tertiary healthcare institution recognized for measurable clinical outcomes, transparent billing, medical training, and tranquil healing architecture.', 'uploads/cms/vision_1798458144.jpg', 'Our Mission of Services', 'To deliver evidence-based, minimally invasive, and deeply compassionate multispeciality care that restores health and dignity to every patient without forcing families to travel far from home.', 'uploads/cms/scope_1798458144.jpg', 'Max Cure Hospital - NABH Certified Healthcare Centre in Kanpur', 'Max Cure Hospital, Kanpur, 24x7 Emergency, ICU, Neurosurgery, Orthopedics', 'Max Cure Hospital is an NABH-certified 50-bedded hospital in Gujaini, Kanpur offering 24x7 emergency, ICU, operation theatres, inbuilt lab, X-Ray, and pharmacy.', NULL, 'https://web.whatsapp.com/', 'https://www.facebook.com/', 'https://www.youtube.com/', 'https://www.instagram.com/', 'https://x.com/?lang=en', 'https://www.linkedin.com/feed/foryou/?contentTrackingId=gbPTKt5ZTiWNjPwmrVtCAQ%3D%3D&viewName=premium-nav-upsell-text&upsellOrderOrigin=Tracking%3Av1%3Apremium_nav_upsell_text%3ANav%3AIn-Product', 'http://127.0.0.1:8000', 'https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411', '2026-12-26 07:26:09', '2026-12-30 04:03:25', 'smtp', 'smtp.gmail.com', '587', 'testinglifeinfotech@gmail.com', 'kjhuhfgpwckwuzvc', 'tls', 'testinglifeinfotech@gmail.com', 'Max Care Hospital', 1, 'https://whatsbot.tech/api/send_sms', '5cd15cbd-b1b3-48ff-88d6-545ef8357e7c', NULL, '9177033000783', '+91', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_actor_type_index` (`actor_type`),
  ADD KEY `activity_logs_actor_id_index` (`actor_id`),
  ADD KEY `activity_logs_action_index` (`action`),
  ADD KEY `activity_logs_module_index` (`module`),
  ADD KEY `activity_logs_record_id_index` (`record_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `admin_permission`
--
ALTER TABLE `admin_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_permission_admin_id_permission_id_unique` (`admin_id`,`permission_id`),
  ADD KEY `admin_permission_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_user_id_foreign` (`user_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_comments_blog_id_foreign` (`blog_id`),
  ADD KEY `blog_comments_user_id_foreign` (`user_id`),
  ADD KEY `blog_comments_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `doctors_email_unique` (`email`);

--
-- Indexes for table `dose_durations`
--
ALTER TABLE `dose_durations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dose_durations_name_unique` (`name`);

--
-- Indexes for table `dose_intervals`
--
ALTER TABLE `dose_intervals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dose_intervals_name_unique` (`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicines_medicine_category_id_foreign` (`medicine_category_id`);

--
-- Indexes for table `medicine_categories`
--
ALTER TABLE `medicine_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `medicine_categories_name_unique` (`name`);

--
-- Indexes for table `medicine_dosages`
--
ALTER TABLE `medicine_dosages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicine_dosages_medicine_category_id_foreign` (`medicine_category_id`);

--
-- Indexes for table `medicine_purchases`
--
ALTER TABLE `medicine_purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `medicine_purchases_purchase_no_unique` (`purchase_no`),
  ADD KEY `medicine_purchases_medicine_supplier_id_foreign` (`medicine_supplier_id`);

--
-- Indexes for table `medicine_purchase_items`
--
ALTER TABLE `medicine_purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicine_purchase_items_medicine_purchase_id_foreign` (`medicine_purchase_id`),
  ADD KEY `medicine_purchase_items_medicine_category_id_foreign` (`medicine_category_id`),
  ADD KEY `medicine_purchase_items_medicine_id_foreign` (`medicine_id`);

--
-- Indexes for table `medicine_suppliers`
--
ALTER TABLE `medicine_suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`),
  ADD KEY `permissions_module_index` (`module`);

--
-- Indexes for table `pharmacy_bills`
--
ALTER TABLE `pharmacy_bills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pharmacy_bills_bill_no_unique` (`bill_no`),
  ADD KEY `pharmacy_bills_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `pharmacy_bill_items`
--
ALTER TABLE `pharmacy_bill_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pharmacy_bill_items_pharmacy_bill_id_foreign` (`pharmacy_bill_id`),
  ADD KEY `pharmacy_bill_items_medicine_category_id_foreign` (`medicine_category_id`),
  ADD KEY `pharmacy_bill_items_medicine_id_foreign` (`medicine_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `prescriptions_appointment_id_unique` (`appointment_id`),
  ADD UNIQUE KEY `prescriptions_prescription_no_unique` (`prescription_no`),
  ADD KEY `prescriptions_doctor_id_foreign` (`doctor_id`);

--
-- Indexes for table `prescription_items`
--
ALTER TABLE `prescription_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_items_prescription_id_foreign` (`prescription_id`),
  ADD KEY `prescription_items_medicine_id_foreign` (`medicine_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- Indexes for table `web_settings`
--
ALTER TABLE `web_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_permission`
--
ALTER TABLE `admin_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `dose_durations`
--
ALTER TABLE `dose_durations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `dose_intervals`
--
ALTER TABLE `dose_intervals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `medicine_categories`
--
ALTER TABLE `medicine_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `medicine_dosages`
--
ALTER TABLE `medicine_dosages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `medicine_purchases`
--
ALTER TABLE `medicine_purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `medicine_purchase_items`
--
ALTER TABLE `medicine_purchase_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `medicine_suppliers`
--
ALTER TABLE `medicine_suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `pharmacy_bills`
--
ALTER TABLE `pharmacy_bills`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pharmacy_bill_items`
--
ALTER TABLE `pharmacy_bill_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prescription_items`
--
ALTER TABLE `prescription_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `web_settings`
--
ALTER TABLE `web_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_permission`
--
ALTER TABLE `admin_permission`
  ADD CONSTRAINT `admin_permission_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admin_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `blog_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `medicines_medicine_category_id_foreign` FOREIGN KEY (`medicine_category_id`) REFERENCES `medicine_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medicine_dosages`
--
ALTER TABLE `medicine_dosages`
  ADD CONSTRAINT `medicine_dosages_medicine_category_id_foreign` FOREIGN KEY (`medicine_category_id`) REFERENCES `medicine_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medicine_purchases`
--
ALTER TABLE `medicine_purchases`
  ADD CONSTRAINT `medicine_purchases_medicine_supplier_id_foreign` FOREIGN KEY (`medicine_supplier_id`) REFERENCES `medicine_suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `medicine_purchase_items`
--
ALTER TABLE `medicine_purchase_items`
  ADD CONSTRAINT `medicine_purchase_items_medicine_category_id_foreign` FOREIGN KEY (`medicine_category_id`) REFERENCES `medicine_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicine_purchase_items_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicine_purchase_items_medicine_purchase_id_foreign` FOREIGN KEY (`medicine_purchase_id`) REFERENCES `medicine_purchases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pharmacy_bills`
--
ALTER TABLE `pharmacy_bills`
  ADD CONSTRAINT `pharmacy_bills_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pharmacy_bill_items`
--
ALTER TABLE `pharmacy_bill_items`
  ADD CONSTRAINT `pharmacy_bill_items_medicine_category_id_foreign` FOREIGN KEY (`medicine_category_id`) REFERENCES `medicine_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pharmacy_bill_items_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pharmacy_bill_items_pharmacy_bill_id_foreign` FOREIGN KEY (`pharmacy_bill_id`) REFERENCES `pharmacy_bills` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prescriptions_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescription_items`
--
ALTER TABLE `prescription_items`
  ADD CONSTRAINT `prescription_items_medicine_id_foreign` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `prescription_items_prescription_id_foreign` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
