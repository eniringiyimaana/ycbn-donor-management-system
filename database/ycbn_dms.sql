-- XAMPP-Lite
-- version 8.5.5
-- https://xampplite.sf.net/
--
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 23, 2026 at 12:02 PM
-- Server version: 11.4.10-MariaDB-log
-- PHP Version: 8.5.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ycbn_dms`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` enum('login','logout','create','update','delete','export','backup','restore','settings_change','password_change','permission_change','failed_login','verify','reject') NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` int(10) UNSIGNED DEFAULT NULL,
  `record_type` varchar(50) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `description` varchar(500) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `record_id`, `record_type`, `old_values`, `new_values`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(7, 1, 'logout', 'auth', NULL, 'session_timeout', NULL, NULL, '{\"reason\":\"Idle timeout\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:19:55'),
(8, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:19:57'),
(9, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:20:31'),
(10, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:20:51'),
(11, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:22:15'),
(12, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:27:36'),
(13, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:29:28'),
(14, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:29:51'),
(15, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:30:01'),
(16, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:30:33'),
(17, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:30:37'),
(18, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:30:46'),
(19, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:58:57'),
(20, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:59:01'),
(21, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:02:23'),
(22, 1, 'logout', 'auth', NULL, 'session_timeout', NULL, NULL, '{\"reason\":\"Idle timeout\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:36:55'),
(23, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:36:59'),
(24, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:37:13'),
(25, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:37:14'),
(26, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:37:16'),
(27, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin\",\"reason\":\"User not found\"}', '105.21.80.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:53:49'),
(28, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin@edungo.org\",\"reason\":\"User not found\"}', '105.21.80.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:54:05'),
(29, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"105.21.80.226\"}', '105.21.80.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:54:16'),
(30, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:56:02'),
(31, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:56:31'),
(32, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:03:17'),
(33, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:03:33'),
(34, 1, 'logout', 'auth', NULL, 'session_timeout', NULL, NULL, '{\"reason\":\"Idle timeout\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:42:42'),
(35, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:42:44'),
(36, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:42:46'),
(37, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:44:01'),
(38, 1, 'logout', 'auth', NULL, 'session_timeout', NULL, NULL, '{\"reason\":\"Idle timeout\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:43:45'),
(39, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin\",\"reason\":\"User not found\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:43:56'),
(40, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:00'),
(41, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:13'),
(42, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin\",\"reason\":\"User not found\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:15'),
(43, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin\",\"reason\":\"User not found\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:17'),
(44, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:20'),
(45, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 07:09:27'),
(46, 1, 'logout', 'auth', NULL, 'session_timeout', NULL, NULL, '{\"reason\":\"Idle timeout\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:13:04'),
(47, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:13:07'),
(48, 1, 'update', 'users', 5, 'user', NULL, NULL, '{\"name\":\"Ama Darko\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:30:27'),
(49, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:30:42'),
(50, 5, 'login', 'auth', 5, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:30:47'),
(51, 5, 'logout', 'auth', 5, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:32:04'),
(52, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:32:11'),
(53, 1, 'update', 'users', 3, 'user', NULL, NULL, '{\"name\":\"Abena Mensah\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:33:56'),
(54, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:00'),
(55, 3, 'login', 'auth', 3, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:03'),
(56, 3, 'logout', 'auth', 3, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:22'),
(57, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:26'),
(58, 1, 'update', 'users', 2, 'user', NULL, NULL, '{\"name\":\"Kwame Asante\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:52'),
(59, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:59'),
(60, 2, 'login', 'auth', 2, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:01'),
(61, 2, 'logout', 'auth', 2, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:22'),
(62, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:26'),
(63, 1, 'update', 'users', 4, 'user', NULL, NULL, '{\"name\":\"Kofi Owusu\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:39'),
(64, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:43'),
(65, 4, 'login', 'auth', 4, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:45'),
(66, 4, 'logout', 'auth', 4, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:14'),
(67, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:18'),
(68, 1, 'update', 'users', 6, 'user', NULL, NULL, '{\"name\":\"Yaw Appiah\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:37'),
(69, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:45'),
(70, 6, 'login', 'auth', 6, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:47'),
(71, 6, 'logout', 'auth', 6, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:37:13'),
(72, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:37:17'),
(73, 1, 'logout', 'auth', NULL, 'session_timeout', NULL, NULL, '{\"reason\":\"Idle timeout\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 13:21:31'),
(74, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 13:21:33'),
(75, 1, 'logout', 'auth', NULL, 'session_timeout', NULL, NULL, '{\"reason\":\"Idle timeout\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 14:53:41'),
(76, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin\",\"reason\":\"User not found\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 14:53:43'),
(77, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:09'),
(78, 1, 'update', 'users', 1, 'user', NULL, NULL, '{\"name\":\"System Administrator\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:27'),
(79, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:36'),
(80, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:45'),
(81, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:49'),
(82, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:57:54'),
(83, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 08:02:37'),
(84, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 09:38:32'),
(85, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 09:51:30'),
(86, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 09:52:09'),
(87, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 09:52:33'),
(88, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"p.nabwire@buyer.ug\",\"reason\":\"User not found\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 05:46:47'),
(89, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin@ycbn.org\",\"reason\":\"User not found\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 05:47:25'),
(90, NULL, 'failed_login', 'auth', NULL, 'user', NULL, NULL, '{\"email\":\"admin@ycbn.org\",\"reason\":\"User not found\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 05:47:29'),
(91, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 05:47:43'),
(92, 1, 'create', 'donors', 16, 'donor', NULL, NULL, '{\"donor_type\":\"individual\",\"email\":\"demo@mail.org\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 05:49:42'),
(93, 1, 'update', 'donors', 16, 'donor', NULL, NULL, '{\"donor_type\":\"individual\",\"email\":\"demo@mail.org\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:13:21'),
(94, 1, 'update', 'donors', 16, 'donor', NULL, NULL, '{\"donor_type\":\"individual\",\"email\":\"demo@mail.org\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:13:48'),
(95, 1, 'delete', 'donors', 16, 'donor', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:14:18'),
(96, 1, 'verify', 'donations', 19, 'donation', NULL, NULL, '{\"amount\":\"1500.00\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:21:54'),
(97, 1, 'reject', 'donations', 18, 'donation', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:22:08'),
(98, 1, 'create', 'donations', 21, 'donation', NULL, NULL, '{\"amount\":1000,\"donor_id\":2}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:28:55'),
(99, 1, 'verify', 'donations', 21, 'donation', NULL, NULL, '{\"amount\":\"1000.00\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:29:08'),
(100, 1, 'create', 'campaigns', 7, 'campaign', NULL, NULL, '{\"name\":\"Ivory Tech Hub\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:30:58'),
(101, 1, 'create', 'donations', 22, 'donation', NULL, NULL, '{\"amount\":10000,\"donor_id\":13}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:31:55'),
(102, 1, 'verify', 'donations', 22, 'donation', NULL, NULL, '{\"amount\":\"10000.00\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:32:07'),
(103, 1, 'update', 'campaigns', 7, 'campaign', NULL, NULL, '{\"name\":\"Ivory Tech Hub\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:38:36'),
(104, 1, 'update', 'campaigns', 7, 'campaign', NULL, NULL, '{\"name\":\"Ivory Tech Hub\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:38:57'),
(105, 1, 'create', 'partners', 8, 'partnership', NULL, NULL, '{\"name\":\"demo partner\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:40:58'),
(106, 1, 'delete', 'partners', 8, 'partnership', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:54:01'),
(107, 1, 'update', 'partners', 4, 'partnership', NULL, NULL, '{\"name\":\"Starbucks Foundation\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:57:19'),
(108, 1, 'update', 'partners', 4, 'partnership', NULL, NULL, '{\"name\":\"Starbucks Foundation\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:57:39'),
(109, 1, 'create', 'opportunities', 7, 'opportunity', NULL, NULL, '{\"title\":\"demo opportunity\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 06:58:53'),
(110, 1, 'update', 'opportunities', 7, 'opportunity', NULL, NULL, '{\"title\":\"demo opportunity\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 07:27:08'),
(111, 1, 'delete', 'opportunities', 7, 'opportunity', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 07:27:32'),
(112, 1, 'create', 'proposals', 6, 'proposal', NULL, NULL, '{\"title\":\"demo proposal\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 07:38:12'),
(113, 1, 'update', 'proposals', 6, 'proposal', NULL, NULL, '{\"title\":\"demo proposal\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 07:38:53'),
(114, 1, 'delete', 'proposals', 6, 'proposal', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 07:39:03'),
(115, 1, 'create', 'grants', 8, 'grant', NULL, NULL, '{\"title\":\"grant demo\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 07:40:35'),
(116, 1, 'delete', 'grants', 8, 'grant', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 07:56:06'),
(117, 1, 'create', 'communications', 4, 'communication', NULL, NULL, '{\"subject\":\"Demo\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:04:11'),
(118, 1, 'delete', 'communications', 4, 'communication', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:12:23'),
(119, 1, 'create', 'communications', 5, 'communication', NULL, NULL, '{\"subject\":\"Demo Mail\",\"scope\":\"internal\",\"recipient_count\":6}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:27:43'),
(120, 1, 'create', 'communications', 6, 'communication', NULL, NULL, '{\"subject\":\"Demo Mail\",\"scope\":\"external\",\"recipient_count\":15}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:44:04'),
(121, 1, 'create', 'events', 6, 'event', NULL, NULL, '{\"name\":\"Ivory Tech Hub Demo event\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:45:37'),
(122, 1, 'create', 'events', 5, 'participant', NULL, NULL, '{\"name\":\"Emma Loic\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:49:01'),
(123, 1, 'create', 'events', 6, 'participant', NULL, NULL, '{\"name\":\"Emma Loic\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:50:07'),
(124, 1, 'delete', 'events', 6, 'event', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:53:39'),
(125, 1, 'create', 'documents', 1, 'document', NULL, NULL, '{\"title\":\"Demo Report\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:54:35'),
(126, 1, 'create', 'users', 7, 'user', NULL, NULL, '{\"name\":\"Demo user\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:56:17'),
(127, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:56:39'),
(128, NULL, 'login', 'auth', 7, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:56:46'),
(129, NULL, 'logout', 'auth', 7, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:57:09'),
(130, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:57:13'),
(131, 1, 'delete', 'users', 7, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:57:24'),
(132, 1, 'permission_change', 'users', 2, 'role', NULL, NULL, '{\"permissions_count\":16}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:58:17'),
(133, 1, 'backup', 'backup', NULL, NULL, NULL, NULL, '{\"filename\":\"ycbn_backup_2026-07-23_09-01-18.sql\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:01:21'),
(134, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:02:39'),
(135, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:27:17'),
(136, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:27:38'),
(137, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:28:28'),
(138, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:28:36'),
(139, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:28:43'),
(140, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 09:48:39'),
(141, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:17:56'),
(142, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:18:01'),
(143, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:18:05'),
(144, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:24:26'),
(145, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:24:33'),
(146, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:24:38'),
(147, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:24:42'),
(148, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:24:48'),
(149, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:24:53'),
(150, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":0}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:26:14'),
(151, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:27:35'),
(152, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:27:38'),
(153, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:28:06'),
(154, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:28:10'),
(155, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:28:20'),
(156, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:28:25'),
(157, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:28:30'),
(158, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:28:49'),
(159, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:29:05'),
(160, 1, 'settings_change', 'settings', NULL, NULL, NULL, NULL, '{\"updated_count\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:29:19'),
(161, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:33:37'),
(162, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:34:50'),
(163, 1, 'logout', 'auth', 1, 'user', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:50:35'),
(164, 1, 'login', 'auth', 1, 'user', NULL, NULL, '{\"ip\":\"127.0.0.1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:50:40');

-- --------------------------------------------------------

--
-- Table structure for table `backups`
--

CREATE TABLE `backups` (
  `id` int(10) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `backup_type` enum('manual','scheduled') NOT NULL,
  `status` enum('success','failed','in_progress') NOT NULL DEFAULT 'in_progress',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `backups`
--

INSERT INTO `backups` (`id`, `filename`, `file_path`, `file_size`, `backup_type`, `status`, `created_by`, `created_at`) VALUES
(1, 'ycbn_backup_2026-07-23_09-01-18.sql', 'C:\\xampp_lite_8_5\\www\\Donor-Management-System/uploads/backups/ycbn_backup_2026-07-23_09-01-18.sql', 112437, 'manual', 'success', 1, '2026-07-23 09:01:21');

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `goal_amount` decimal(15,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `amount_raised` decimal(15,2) NOT NULL DEFAULT 0.00,
  `banner_image` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('draft','active','paused','closed') NOT NULL DEFAULT 'draft',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `communications`
--

CREATE TABLE `communications` (
  `id` int(10) UNSIGNED NOT NULL,
  `subject` varchar(200) NOT NULL,
  `recipient_type` enum('single','group','all') NOT NULL,
  `recipient_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`recipient_ids`)),
  `recipient_group` varchar(50) DEFAULT NULL,
  `communication_type` enum('general','thank_you','newsletter','announcement','reminder','internal_memo') NOT NULL,
  `communication_scope` enum('internal','external') NOT NULL DEFAULT 'external',
  `content` longtext NOT NULL,
  `status` enum('draft','scheduled','sent','failed') NOT NULL DEFAULT 'draft',
  `scheduled_at` datetime DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `communication_recipients`
--

CREATE TABLE `communication_recipients` (
  `id` int(10) UNSIGNED NOT NULL,
  `communication_id` int(10) UNSIGNED NOT NULL,
  `recipient_id` int(10) UNSIGNED NOT NULL,
  `recipient_type` enum('user','donor','partner') NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `document_type` enum('receipt','mou','agreement','proposal_doc','report','other') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(10) UNSIGNED DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `related_to` enum('donor','campaign','grant','partner','event','general') DEFAULT 'general',
  `related_id` int(10) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `uploaded_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` int(10) UNSIGNED NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `donor_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `donation_type` enum('one_time','recurring','in_kind') NOT NULL,
  `payment_method` enum('cash','bank_transfer','mobile_money','cheque','other') NOT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `transaction_reference` varchar(100) DEFAULT NULL,
  `mobile_money_provider` varchar(50) DEFAULT NULL,
  `mobile_money_number` varchar(20) DEFAULT NULL,
  `cheque_number` varchar(50) DEFAULT NULL,
  `cheque_date` date DEFAULT NULL,
  `campaign_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `verified_by` int(10) UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `receipt_sent` tinyint(1) NOT NULL DEFAULT 0,
  `receipt_sent_at` datetime DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `id` int(10) UNSIGNED NOT NULL,
  `donor_type` enum('individual','organization') NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `organization_name` varchar(200) DEFAULT NULL,
  `gender` enum('male','female','other','prefer_not_say') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `preferred_communication` enum('email','phone','sms','mail') NOT NULL DEFAULT 'email',
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `event_type` enum('fundraising','awareness','workshop','conference','other') NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `max_participants` int(10) UNSIGNED DEFAULT NULL,
  `registration_link` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `funds_raised` decimal(15,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` enum('upcoming','ongoing','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_participants`
--

CREATE TABLE `event_participants` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `donor_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `organization` varchar(200) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `attended` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_sponsors`
--

CREATE TABLE `event_sponsors` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `contribution_amount` decimal(15,2) DEFAULT NULL,
  `contribution_type` enum('cash','in_kind','media','other') DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `funding_opportunities`
--

CREATE TABLE `funding_opportunities` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `funder` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `eligibility_criteria` text DEFAULT NULL,
  `min_amount` decimal(15,2) DEFAULT NULL,
  `max_amount` decimal(15,2) DEFAULT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `deadline` date NOT NULL,
  `application_url` varchar(255) DEFAULT NULL,
  `documents_required` text DEFAULT NULL,
  `status` enum('researching','applying','submitted','awarded','not_awarded') NOT NULL DEFAULT 'researching',
  `notes` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grants`
--

CREATE TABLE `grants` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `funder` varchar(200) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `grant_type` enum('restricted','unrestricted','project_specific') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reporting_frequency` enum('monthly','quarterly','bi_annual','annual') DEFAULT NULL,
  `next_reporting_deadline` date DEFAULT NULL,
  `grant_agreement` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','completed','suspended','closed') NOT NULL DEFAULT 'active',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_history`
--

CREATE TABLE `login_history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `action` enum('login','logout','failed') NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_history`
--

INSERT INTO `login_history` (`id`, `user_id`, `action`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 08:28:14'),
(2, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 08:30:12'),
(3, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 08:49:30'),
(4, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 08:49:39'),
(5, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 11:19:57'),
(6, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:36:59'),
(7, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:37:14'),
(8, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:37:16'),
(9, 1, 'login', '105.21.80.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:54:16'),
(10, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:56:02'),
(11, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 12:56:31'),
(12, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:42:44'),
(13, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:42:46'),
(14, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 13:44:01'),
(15, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:00'),
(16, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:13'),
(17, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-16 14:44:20'),
(18, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 07:09:27'),
(19, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:13:07'),
(20, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:30:42'),
(21, 5, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:30:47'),
(22, 5, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:32:04'),
(23, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:32:11'),
(24, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:00'),
(25, 3, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:03'),
(26, 3, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:22'),
(27, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:26'),
(28, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:34:59'),
(29, 2, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:01'),
(30, 2, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:22'),
(31, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:26'),
(32, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:43'),
(33, 4, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:35:45'),
(34, 4, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:14'),
(35, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:18'),
(36, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:45'),
(37, 6, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:36:47'),
(38, 6, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:37:13'),
(39, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 11:37:17'),
(40, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-17 13:21:33'),
(41, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:09'),
(42, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:36'),
(43, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:45'),
(44, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:36:49'),
(45, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 07:57:54'),
(46, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 08:02:37'),
(47, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-18 09:38:32'),
(48, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 05:47:43'),
(49, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:56:39'),
(52, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 08:57:13'),
(53, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:33:37'),
(54, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:34:50'),
(55, 1, 'logout', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:50:35'),
(56, 1, 'login', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-23 10:50:40');

-- --------------------------------------------------------

--
-- Table structure for table `partnerships`
--

CREATE TABLE `partnerships` (
  `id` int(10) UNSIGNED NOT NULL,
  `organization_name` varchar(200) NOT NULL,
  `contact_person` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `partnership_type` enum('strategic','funding','implementation','advocacy','other') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `mou_file` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('active','expired','terminated') NOT NULL DEFAULT 'active',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `module`, `description`, `created_at`) VALUES
(1, 'dashboard_view', 'dashboard', 'View dashboard', '2026-07-14 13:17:12'),
(2, 'reports_view', 'reports', 'View reports', '2026-07-14 13:17:12'),
(3, 'reports_export', 'reports', 'Export reports', '2026-07-14 13:17:12'),
(4, 'donors_view', 'donors', 'View donors', '2026-07-14 13:17:12'),
(5, 'donors_create', 'donors', 'Create donors', '2026-07-14 13:17:12'),
(6, 'donors_edit', 'donors', 'Edit donors', '2026-07-14 13:17:12'),
(7, 'donors_delete', 'donors', 'Delete donors', '2026-07-14 13:17:12'),
(8, 'donors_export', 'donors', 'Export donor data', '2026-07-14 13:17:12'),
(9, 'donations_view', 'donations', 'View donations', '2026-07-14 13:17:12'),
(10, 'donations_create', 'donations', 'Record donations', '2026-07-14 13:17:12'),
(11, 'donations_edit', 'donations', 'Edit donations', '2026-07-14 13:17:12'),
(12, 'donations_delete', 'donations', 'Delete donations', '2026-07-14 13:17:12'),
(13, 'donations_verify', 'donations', 'Verify payments', '2026-07-14 13:17:12'),
(14, 'donations_export', 'donations', 'Export donation data', '2026-07-14 13:17:12'),
(15, 'receipts_generate', 'donations', 'Generate receipts', '2026-07-14 13:17:12'),
(16, 'receipts_email', 'donations', 'Email receipts', '2026-07-14 13:17:12'),
(17, 'campaigns_view', 'campaigns', 'View campaigns', '2026-07-14 13:17:12'),
(18, 'campaigns_create', 'campaigns', 'Create campaigns', '2026-07-14 13:17:12'),
(19, 'campaigns_edit', 'campaigns', 'Edit campaigns', '2026-07-14 13:17:12'),
(20, 'campaigns_delete', 'campaigns', 'Delete campaigns', '2026-07-14 13:17:12'),
(21, 'campaigns_close', 'campaigns', 'Close campaigns', '2026-07-14 13:17:12'),
(22, 'partners_view', 'partners', 'View partners', '2026-07-14 13:17:12'),
(23, 'partners_create', 'partners', 'Create partners', '2026-07-14 13:17:12'),
(24, 'partners_edit', 'partners', 'Edit partners', '2026-07-14 13:17:12'),
(25, 'partners_delete', 'partners', 'Delete partners', '2026-07-14 13:17:12'),
(26, 'opportunities_view', 'opportunities', 'View opportunities', '2026-07-14 13:17:12'),
(27, 'opportunities_create', 'opportunities', 'Create opportunities', '2026-07-14 13:17:12'),
(28, 'opportunities_edit', 'opportunities', 'Edit opportunities', '2026-07-14 13:17:12'),
(29, 'opportunities_delete', 'opportunities', 'Delete opportunities', '2026-07-14 13:17:12'),
(30, 'proposals_view', 'proposals', 'View proposals', '2026-07-14 13:17:12'),
(31, 'proposals_create', 'proposals', 'Create proposals', '2026-07-14 13:17:12'),
(32, 'proposals_edit', 'proposals', 'Edit proposals', '2026-07-14 13:17:12'),
(33, 'proposals_delete', 'proposals', 'Delete proposals', '2026-07-14 13:17:12'),
(34, 'grants_view', 'grants', 'View grants', '2026-07-14 13:17:12'),
(35, 'grants_create', 'grants', 'Create grants', '2026-07-14 13:17:12'),
(36, 'grants_edit', 'grants', 'Edit grants', '2026-07-14 13:17:12'),
(37, 'grants_delete', 'grants', 'Delete grants', '2026-07-14 13:17:12'),
(38, 'communications_view', 'communications', 'View communications', '2026-07-14 13:17:12'),
(39, 'communications_send', 'communications', 'Send communications', '2026-07-14 13:17:12'),
(40, 'communications_delete', 'communications', 'Delete communications', '2026-07-14 13:17:12'),
(41, 'events_view', 'events', 'View events', '2026-07-14 13:17:12'),
(42, 'events_create', 'events', 'Create events', '2026-07-14 13:17:12'),
(43, 'events_edit', 'events', 'Edit events', '2026-07-14 13:17:12'),
(44, 'events_delete', 'events', 'Delete events', '2026-07-14 13:17:12'),
(45, 'documents_view', 'documents', 'View documents', '2026-07-14 13:17:12'),
(46, 'documents_upload', 'documents', 'Upload documents', '2026-07-14 13:17:12'),
(47, 'documents_delete', 'documents', 'Delete documents', '2026-07-14 13:17:12'),
(48, 'users_view', 'users', 'View users', '2026-07-14 13:17:12'),
(49, 'users_create', 'users', 'Create users', '2026-07-14 13:17:12'),
(50, 'users_edit', 'users', 'Edit users', '2026-07-14 13:17:12'),
(51, 'users_delete', 'users', 'Delete users', '2026-07-14 13:17:12'),
(52, 'roles_manage', 'users', 'Manage roles', '2026-07-14 13:17:12'),
(53, 'permissions_manage', 'users', 'Manage permissions', '2026-07-14 13:17:12'),
(54, 'settings_view', 'settings', 'View settings', '2026-07-14 13:17:12'),
(55, 'settings_edit', 'settings', 'Edit settings', '2026-07-14 13:17:12'),
(56, 'backup_manage', 'backup', 'Manage backups', '2026-07-14 13:17:12'),
(57, 'audit_view', 'audit', 'View audit logs', '2026-07-14 13:17:12');

-- --------------------------------------------------------

--
-- Table structure for table `proposals`
--

CREATE TABLE `proposals` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `opportunity_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('draft','submitted','under_review','approved','rejected') NOT NULL DEFAULT 'draft',
  `amount_requested` decimal(15,2) DEFAULT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `submission_date` date DEFAULT NULL,
  `proposal_document` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `is_active`, `created_at`) VALUES
(1, 'System Administrator', 'Full system access', 1, '2026-07-14 13:17:12'),
(2, 'Executive Director', 'Dashboard, reports, view access', 1, '2026-07-14 13:17:12'),
(3, 'Fundraising Officer', 'Manage donors, campaigns, proposals', 1, '2026-07-14 13:17:12'),
(4, 'Finance Officer', 'Record donations, verify payments, receipts', 1, '2026-07-14 13:17:12'),
(5, 'Project Officer', 'View projects, link grants, record progress', 1, '2026-07-14 13:17:12'),
(6, 'Communications Officer', 'Send newsletters, manage communications', 1, '2026-07-14 13:17:12');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES
(1, 1, '2026-07-14 13:17:12'),
(1, 2, '2026-07-14 13:17:12'),
(1, 3, '2026-07-14 13:17:12'),
(1, 4, '2026-07-14 13:17:12'),
(1, 5, '2026-07-14 13:17:12'),
(1, 6, '2026-07-14 13:17:12'),
(1, 7, '2026-07-14 13:17:12'),
(1, 8, '2026-07-14 13:17:12'),
(1, 9, '2026-07-14 13:17:12'),
(1, 10, '2026-07-14 13:17:12'),
(1, 11, '2026-07-14 13:17:12'),
(1, 12, '2026-07-14 13:17:12'),
(1, 13, '2026-07-14 13:17:12'),
(1, 14, '2026-07-14 13:17:12'),
(1, 15, '2026-07-14 13:17:12'),
(1, 16, '2026-07-14 13:17:12'),
(1, 17, '2026-07-14 13:17:12'),
(1, 18, '2026-07-14 13:17:12'),
(1, 19, '2026-07-14 13:17:12'),
(1, 20, '2026-07-14 13:17:12'),
(1, 21, '2026-07-14 13:17:12'),
(1, 22, '2026-07-14 13:17:12'),
(1, 23, '2026-07-14 13:17:12'),
(1, 24, '2026-07-14 13:17:12'),
(1, 25, '2026-07-14 13:17:12'),
(1, 26, '2026-07-14 13:17:12'),
(1, 27, '2026-07-14 13:17:12'),
(1, 28, '2026-07-14 13:17:12'),
(1, 29, '2026-07-14 13:17:12'),
(1, 30, '2026-07-14 13:17:12'),
(1, 31, '2026-07-14 13:17:12'),
(1, 32, '2026-07-14 13:17:12'),
(1, 33, '2026-07-14 13:17:12'),
(1, 34, '2026-07-14 13:17:12'),
(1, 35, '2026-07-14 13:17:12'),
(1, 36, '2026-07-14 13:17:12'),
(1, 37, '2026-07-14 13:17:12'),
(1, 38, '2026-07-14 13:17:12'),
(1, 39, '2026-07-14 13:17:12'),
(1, 40, '2026-07-14 13:17:12'),
(1, 41, '2026-07-14 13:17:12'),
(1, 42, '2026-07-14 13:17:12'),
(1, 43, '2026-07-14 13:17:12'),
(1, 44, '2026-07-14 13:17:12'),
(1, 45, '2026-07-14 13:17:12'),
(1, 46, '2026-07-14 13:17:12'),
(1, 47, '2026-07-14 13:17:12'),
(1, 48, '2026-07-14 13:17:12'),
(1, 49, '2026-07-14 13:17:12'),
(1, 50, '2026-07-14 13:17:12'),
(1, 51, '2026-07-14 13:17:12'),
(1, 52, '2026-07-14 13:17:12'),
(1, 53, '2026-07-14 13:17:12'),
(1, 54, '2026-07-14 13:17:12'),
(1, 55, '2026-07-14 13:17:12'),
(1, 56, '2026-07-14 13:17:12'),
(1, 57, '2026-07-14 13:17:12'),
(2, 1, '2026-07-23 08:58:17'),
(2, 2, '2026-07-23 08:58:17'),
(2, 3, '2026-07-23 08:58:17'),
(2, 4, '2026-07-23 08:58:17'),
(2, 8, '2026-07-23 08:58:17'),
(2, 14, '2026-07-23 08:58:17'),
(2, 17, '2026-07-23 08:58:17'),
(2, 18, '2026-07-23 08:58:17'),
(2, 19, '2026-07-23 08:58:17'),
(2, 20, '2026-07-23 08:58:17'),
(2, 21, '2026-07-23 08:58:17'),
(2, 22, '2026-07-23 08:58:17'),
(2, 26, '2026-07-23 08:58:17'),
(2, 30, '2026-07-23 08:58:17'),
(2, 34, '2026-07-23 08:58:17'),
(2, 54, '2026-07-23 08:58:17'),
(3, 1, '2026-07-14 13:17:12'),
(3, 4, '2026-07-14 13:17:12'),
(3, 5, '2026-07-14 13:17:12'),
(3, 6, '2026-07-14 13:17:12'),
(3, 7, '2026-07-14 13:17:12'),
(3, 8, '2026-07-14 13:17:12'),
(3, 17, '2026-07-14 13:17:12'),
(3, 18, '2026-07-14 13:17:12'),
(3, 19, '2026-07-14 13:17:12'),
(3, 20, '2026-07-14 13:17:12'),
(3, 21, '2026-07-14 13:17:12'),
(3, 26, '2026-07-14 13:17:12'),
(3, 27, '2026-07-14 13:17:12'),
(3, 28, '2026-07-14 13:17:12'),
(3, 29, '2026-07-14 13:17:12'),
(3, 30, '2026-07-14 13:17:12'),
(3, 31, '2026-07-14 13:17:12'),
(3, 32, '2026-07-14 13:17:12'),
(3, 33, '2026-07-14 13:17:12'),
(3, 38, '2026-07-14 13:17:12'),
(3, 39, '2026-07-14 13:17:12'),
(3, 40, '2026-07-14 13:17:12'),
(3, 45, '2026-07-14 13:17:12'),
(3, 46, '2026-07-14 13:17:12'),
(3, 47, '2026-07-14 13:17:12'),
(4, 1, '2026-07-14 13:17:12'),
(4, 2, '2026-07-14 13:17:12'),
(4, 3, '2026-07-14 13:17:12'),
(4, 9, '2026-07-14 13:17:12'),
(4, 10, '2026-07-14 13:17:12'),
(4, 11, '2026-07-14 13:17:12'),
(4, 12, '2026-07-14 13:17:12'),
(4, 13, '2026-07-14 13:17:12'),
(4, 14, '2026-07-14 13:17:12'),
(4, 15, '2026-07-14 13:17:12'),
(4, 16, '2026-07-14 13:17:12'),
(4, 34, '2026-07-14 13:17:12'),
(4, 54, '2026-07-14 13:17:12'),
(5, 1, '2026-07-14 13:17:12'),
(5, 4, '2026-07-14 13:17:12'),
(5, 17, '2026-07-14 13:17:12'),
(5, 34, '2026-07-14 13:17:12'),
(5, 35, '2026-07-14 13:17:12'),
(5, 36, '2026-07-14 13:17:12'),
(5, 54, '2026-07-14 13:17:12'),
(6, 1, '2026-07-14 13:17:12'),
(6, 38, '2026-07-14 13:17:12'),
(6, 39, '2026-07-14 13:17:12'),
(6, 40, '2026-07-14 13:17:12'),
(6, 41, '2026-07-14 13:17:12'),
(6, 42, '2026-07-14 13:17:12'),
(6, 43, '2026-07-14 13:17:12'),
(6, 44, '2026-07-14 13:17:12'),
(6, 54, '2026-07-14 13:17:12');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_group` varchar(50) NOT NULL,
  `setting_label` varchar(200) DEFAULT NULL,
  `setting_type` enum('text','textarea','number','select','password','file','color','boolean') NOT NULL DEFAULT 'text',
  `setting_options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`setting_options`)),
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_group`, `setting_label`, `setting_type`, `setting_options`, `is_public`, `created_at`, `updated_at`) VALUES
(1, 'org_name', 'Youth Capacity Building Network', 'organization', 'Organization Name', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-16 08:38:33'),
(2, 'org_reg_number', 'CG123456789', 'organization', 'Registration Number', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(3, 'org_tax_exempt', 'Tax Exempt - No. TAX-2020-001', 'organization', 'Tax Exempt Status', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(4, 'org_address', '45 Liberation Road\r\nAirport Residential Area\r\nWakiso, Uganda', 'organization', 'Address', 'textarea', NULL, 1, '2026-07-14 13:17:13', '2026-07-18 09:51:30'),
(5, 'org_phone', '+233 302 123 456', 'organization', 'Phone', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(6, 'org_email', 'info@ycbn.org', 'organization', 'Email', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(7, 'org_website', 'https://ycbn.org', 'organization', 'Website', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(8, 'org_mission', 'To empower young people in Africa through education, skills development, and economic opportunities.', 'organization', 'Mission Statement', 'textarea', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(9, 'org_vision', 'An Africa where every young person has access to quality education and meaningful employment.', 'organization', 'Vision Statement', 'textarea', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(10, 'currency_default', 'USD', 'financial', 'Default Currency', 'select', '[\"USD\",\"GHS\",\"EUR\",\"GBP\",\"NGN\"]', 1, '2026-07-14 13:17:13', '2026-07-23 10:18:05'),
(11, 'currency_symbol_position', 'before', 'financial', 'Currency Symbol Position', 'select', '[\"before\",\"after\"]', 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(12, 'thousand_separator', ',', 'financial', 'Thousand Separator', 'select', '[\",\",\".\",\" \"]', 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(13, 'decimal_separator', ',', 'financial', 'Decimal Separator', 'select', '[\".\",\",\"]', 1, '2026-07-14 13:17:13', '2026-07-23 10:24:26'),
(14, 'financial_year_start', 'january', 'financial', 'Financial Year Start', 'select', '[\"january\",\"april\",\"july\",\"october\"]', 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(15, 'smtp_host', 'smtp.gmail.com', 'email', 'SMTP Host', 'text', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(16, 'smtp_port', '587', 'email', 'SMTP Port', 'number', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(17, 'smtp_username', 'notifications@ycbn.org', 'email', 'SMTP Username', 'text', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(18, 'smtp_password', '', 'email', 'SMTP Password', 'password', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(19, 'sender_name', 'YCBN Donor Management', 'email', 'Sender Name', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(20, 'sender_email', 'noreply@ycbn.org', 'email', 'Sender Email', 'text', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(21, 'email_signature', '<p>Best regards,<br><strong>Youth Capacity Builders Network</strong><br>45 Liberation Road, Accra, Ghana<br>Tel: +233 302 123 456<br>www.ycbn.org</p>', 'email', 'Email Signature', 'textarea', NULL, 1, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(22, 'pwd_min_length', '8', 'security', 'Minimum Password Length', 'number', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(23, 'pwd_require_uppercase', '1', 'security', 'Require Uppercase', 'boolean', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(24, 'pwd_require_lowercase', '1', 'security', 'Require Lowercase', 'boolean', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(25, 'pwd_require_numbers', '1', 'security', 'Require Numbers', 'boolean', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(26, 'pwd_require_special', '1', 'security', 'Require Special Characters', 'boolean', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(27, 'pwd_max_attempts', '5', 'security', 'Maximum Login Attempts', 'number', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(28, 'pwd_lockout_duration', '30', 'security', 'Lockout Duration (minutes)', 'number', NULL, 0, '2026-07-14 13:17:13', '2026-07-14 13:17:13'),
(29, 'app_theme', 'system', 'appearance', 'Theme Mode', 'select', '[\"dark\",\"light\",\"system\"]', 1, '2026-07-16 09:25:29', '2026-07-23 10:28:06'),
(30, 'app_accent', 'gold', 'appearance', 'Accent Color', 'select', '[\"gold\",\"blue\",\"green\",\"purple\",\"red\",\"orange\"]', 1, '2026-07-16 09:25:29', '2026-07-16 09:25:29'),
(31, 'sidebar_style', 'default', 'appearance', 'Sidebar Style', 'select', '[\"default\",\"compact\",\"expanded\"]', 1, '2026-07-16 09:25:29', '2026-07-23 10:29:19'),
(32, 'currencies', '{\"USD\":{\"name\":\"US Dollar\",\"symbol\":\"$\"},\"UGX\":{\"name\":\"Ugandan Shilling\",\"symbol\":\"USh\"},\"GHS\":{\"name\":\"Ghana Cedi\",\"symbol\":\"GH₵\"},\"EUR\":{\"name\":\"Euro\",\"symbol\":\"€\"},\"GBP\":{\"name\":\"British Pound\",\"symbol\":\"£\"},\"NGN\":{\"name\":\"Nigerian Naira\",\"symbol\":\"₦\"},\"KES\":{\"name\":\"Kenyan Shilling\",\"symbol\":\"KSh\"},\"TZS\":{\"name\":\"Tanzanian Shilling\",\"symbol\":\"TSh\"},\"CAD\":{\"name\":\"Canadian Dollar\",\"symbol\":\"C$\"},\"AUD\":{\"name\":\"Australian Dollar\",\"symbol\":\"A$\"},\"ZAR\":{\"name\":\"South African Rand\",\"symbol\":\"R\"},\"RWF\":{\"name\":\"Rwandan Franc\",\"symbol\":\"FRw\"},\"ETB\":{\"name\":\"Ethiopian Birr\",\"symbol\":\"Br\"}}', 'financial', 'Currencies', 'textarea', NULL, 0, '2026-07-23 09:14:50', '2026-07-23 09:14:50'),
(34, 'default_currency', 'UGX', 'financial', 'Default Currency', 'text', NULL, 1, '2026-07-23 10:27:11', '2026-07-23 10:27:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `login_attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password_hash`, `role_id`, `avatar`, `is_active`, `is_locked`, `login_attempts`, `last_login`, `password_changed_at`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'info@ycbn.org', '+233201234567', '$argon2id$v=19$m=65536,t=4,p=3$NHowaTlZVWpLbXFuUmZzNg$MUApXEmru3F66IhXfi592Itgk6Kpy7J+V0QbDlZ0p0M', 1, NULL, 1, 0, 0, '2026-07-23 13:50:40', '2026-07-14 16:17:12', '2026-07-14 13:17:12', '2026-07-23 10:50:40'),
(2, 'Kwame Asante', 'director@ycbn.org', '+233202345678', '$argon2id$v=19$m=65536,t=4,p=3$NjdUSE51Q3hLN2JLZ25LaQ$oqPLkOf4Lbdys1g8P9jew/fuM+DxlgvhHvgR34Vwr7I', 2, NULL, 1, 0, 0, '2026-07-17 14:35:01', NULL, '2026-07-14 13:17:12', '2026-07-17 11:35:01'),
(3, 'Abena Mensah', 'fundraising@ycbn.org', '+233203456789', '$argon2id$v=19$m=65536,t=4,p=3$bnouR1lMZ2ZUQzFiZldUSA$mmEzFx6jC4AfSZqyATNEOKBcf2R5tofkwS81YG0g8sU', 3, NULL, 1, 0, 0, '2026-07-17 14:34:03', NULL, '2026-07-14 13:17:12', '2026-07-17 11:34:03'),
(4, 'Kofi Owusu', 'finance@ycbn.org', '+233204567890', '$argon2id$v=19$m=65536,t=4,p=3$SjRldDR3VHhWRmJDZHVpYg$6otq4C2EV6SRAhYlRd92ZTUmPTQVXHPkPSWFtnnwqqA', 4, NULL, 1, 0, 0, '2026-07-17 14:35:45', NULL, '2026-07-14 13:17:12', '2026-07-17 11:35:45'),
(5, 'Ama Darko', 'projects@ycbn.org', '+233205678901', '$argon2id$v=19$m=65536,t=4,p=3$ZHZJTUxzSjdPaGFXcVlGMQ$E/IEfOlUTIpSMHLCbN18SWKEhqNEbheBniu+Xd+6XmY', 5, NULL, 1, 0, 0, '2026-07-17 14:30:47', NULL, '2026-07-14 13:17:12', '2026-07-17 11:30:47'),
(6, 'Yaw Appiah', 'comms@ycbn.org', '+233206789012', '$argon2id$v=19$m=65536,t=4,p=3$LkhaL1dlc29qclNwQjIzOA$jWuPibSrjhHdCP6dCZo3SlqzVpQDZtUEI6K3ZmBgII0', 6, NULL, 1, 0, 0, '2026-07-17 14:36:47', NULL, '2026-07-14 13:17:12', '2026-07-17 11:36:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_al_user` (`user_id`),
  ADD KEY `idx_al_action` (`action`),
  ADD KEY `idx_al_module` (`module`),
  ADD KEY `idx_al_created` (`created_at`),
  ADD KEY `idx_al_record` (`record_type`,`record_id`);

--
-- Indexes for table `backups`
--
ALTER TABLE `backups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_backups_type` (`backup_type`),
  ADD KEY `idx_backups_status` (`status`),
  ADD KEY `idx_backups_created` (`created_at`),
  ADD KEY `fk_backups_creator` (`created_by`);

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_campaigns_status` (`status`),
  ADD KEY `idx_campaigns_dates` (`start_date`,`end_date`),
  ADD KEY `fk_campaigns_creator` (`created_by`);

--
-- Indexes for table `communications`
--
ALTER TABLE `communications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_comm_status` (`status`),
  ADD KEY `idx_comm_type` (`communication_type`),
  ADD KEY `idx_comm_created` (`created_at`),
  ADD KEY `fk_comm_creator` (`created_by`);

--
-- Indexes for table `communication_recipients`
--
ALTER TABLE `communication_recipients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cr_communication` (`communication_id`),
  ADD KEY `idx_cr_recipient` (`recipient_id`,`recipient_type`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_docs_type` (`document_type`),
  ADD KEY `idx_docs_related` (`related_to`,`related_id`),
  ADD KEY `idx_docs_created` (`created_at`),
  ADD KEY `fk_docs_uploader` (`uploaded_by`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_donations_receipt` (`receipt_number`),
  ADD KEY `idx_donations_donor` (`donor_id`),
  ADD KEY `idx_donations_status` (`status`),
  ADD KEY `idx_donations_method` (`payment_method`),
  ADD KEY `idx_donations_type` (`donation_type`),
  ADD KEY `idx_donations_campaign` (`campaign_id`),
  ADD KEY `idx_donations_created` (`created_at`),
  ADD KEY `idx_donations_date_amount` (`created_at`,`amount`),
  ADD KEY `fk_donations_verifier` (`verified_by`),
  ADD KEY `fk_donations_creator` (`created_by`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_donors_type` (`donor_type`),
  ADD KEY `idx_donors_email` (`email`),
  ADD KEY `idx_donors_active` (`is_active`),
  ADD KEY `idx_donors_country` (`country`),
  ADD KEY `idx_donors_created` (`created_at`),
  ADD KEY `fk_donors_creator` (`created_by`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_events_status` (`status`),
  ADD KEY `idx_events_dates` (`start_datetime`,`end_datetime`),
  ADD KEY `idx_events_type` (`event_type`),
  ADD KEY `fk_events_creator` (`created_by`);

--
-- Indexes for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ep_event` (`event_id`),
  ADD KEY `idx_ep_donor` (`donor_id`);

--
-- Indexes for table `event_sponsors`
--
ALTER TABLE `event_sponsors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_es_event` (`event_id`);

--
-- Indexes for table `funding_opportunities`
--
ALTER TABLE `funding_opportunities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_opp_status` (`status`),
  ADD KEY `idx_opp_deadline` (`deadline`),
  ADD KEY `fk_opp_creator` (`created_by`);

--
-- Indexes for table `grants`
--
ALTER TABLE `grants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_grants_status` (`status`),
  ADD KEY `idx_grants_deadline` (`next_reporting_deadline`),
  ADD KEY `idx_grants_dates` (`start_date`,`end_date`),
  ADD KEY `fk_grants_creator` (`created_by`);

--
-- Indexes for table `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_lh_user` (`user_id`),
  ADD KEY `idx_lh_action` (`action`),
  ADD KEY `idx_lh_created` (`created_at`);

--
-- Indexes for table `partnerships`
--
ALTER TABLE `partnerships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_partnerships_status` (`status`),
  ADD KEY `idx_partnerships_type` (`partnership_type`),
  ADD KEY `idx_partnerships_end_date` (`end_date`),
  ADD KEY `fk_partnerships_creator` (`created_by`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_permissions_name` (`name`),
  ADD KEY `idx_permissions_module` (`module`);

--
-- Indexes for table `proposals`
--
ALTER TABLE `proposals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_proposals_status` (`status`),
  ADD KEY `idx_proposals_opportunity` (`opportunity_id`),
  ADD KEY `fk_proposals_creator` (`created_by`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_roles_name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `fk_rp_permission` (`permission_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_settings_key` (`setting_key`),
  ADD KEY `idx_settings_group` (`setting_group`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_users_email` (`email`),
  ADD KEY `idx_users_role` (`role_id`),
  ADD KEY `idx_users_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `backups`
--
ALTER TABLE `backups`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `communications`
--
ALTER TABLE `communications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `communication_recipients`
--
ALTER TABLE `communication_recipients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_participants`
--
ALTER TABLE `event_participants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_sponsors`
--
ALTER TABLE `event_sponsors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `funding_opportunities`
--
ALTER TABLE `funding_opportunities`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grants`
--
ALTER TABLE `grants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_history`
--
ALTER TABLE `login_history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `partnerships`
--
ALTER TABLE `partnerships`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `proposals`
--
ALTER TABLE `proposals`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_al_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `backups`
--
ALTER TABLE `backups`
  ADD CONSTRAINT `fk_backups_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `fk_campaigns_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `communications`
--
ALTER TABLE `communications`
  ADD CONSTRAINT `fk_comm_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `communication_recipients`
--
ALTER TABLE `communication_recipients`
  ADD CONSTRAINT `fk_cr_communication` FOREIGN KEY (`communication_id`) REFERENCES `communications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `fk_docs_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `fk_donations_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_donations_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_donations_donor` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_donations_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `donors`
--
ALTER TABLE `donors`
  ADD CONSTRAINT `fk_donors_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_events_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD CONSTRAINT `fk_ep_donor` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ep_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `event_sponsors`
--
ALTER TABLE `event_sponsors`
  ADD CONSTRAINT `fk_es_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `funding_opportunities`
--
ALTER TABLE `funding_opportunities`
  ADD CONSTRAINT `fk_opp_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `grants`
--
ALTER TABLE `grants`
  ADD CONSTRAINT `fk_grants_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `login_history`
--
ALTER TABLE `login_history`
  ADD CONSTRAINT `fk_lh_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `partnerships`
--
ALTER TABLE `partnerships`
  ADD CONSTRAINT `fk_partnerships_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `proposals`
--
ALTER TABLE `proposals`
  ADD CONSTRAINT `fk_proposals_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_proposals_opp` FOREIGN KEY (`opportunity_id`) REFERENCES `funding_opportunities` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
