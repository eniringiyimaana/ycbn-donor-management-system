--------------------------------------
XAMPP-Lite - https://xampplite.sf.net/
Launcher for mariadb-dump.exe
--------------------------------------

/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.10-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ycbn_dms
-- ------------------------------------------------------
-- Server version	11.4.10-MariaDB-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `action` enum('login','logout','create','update','delete','export','backup','restore','settings_change','password_change','permission_change','failed_login','verify','reject') NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` int(10) unsigned DEFAULT NULL,
  `record_type` varchar(50) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `description` varchar(500) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_al_user` (`user_id`),
  KEY `idx_al_action` (`action`),
  KEY `idx_al_module` (`module`),
  KEY `idx_al_created` (`created_at`),
  KEY `idx_al_record` (`record_type`,`record_id`),
  CONSTRAINT `fk_al_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=133 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES
(1,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:28:14'),
(2,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:29:50'),
(3,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:30:12'),
(4,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:49:30'),
(5,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:49:39'),
(6,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 09:25:43'),
(7,1,'logout','auth',NULL,'session_timeout',NULL,NULL,'{\"reason\":\"Idle timeout\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:19:55'),
(8,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:19:57'),
(9,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:20:31'),
(10,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:20:51'),
(11,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:22:15'),
(12,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:27:36'),
(13,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":0}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:29:28'),
(14,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":0}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:29:51'),
(15,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:30:01'),
(16,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":0}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:30:33'),
(17,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:30:37'),
(18,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:30:46'),
(19,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:58:57'),
(20,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:59:01'),
(21,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:02:23'),
(22,1,'logout','auth',NULL,'session_timeout',NULL,NULL,'{\"reason\":\"Idle timeout\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:36:55'),
(23,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:36:59'),
(24,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:37:13'),
(25,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:37:14'),
(26,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:37:16'),
(27,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin\",\"reason\":\"User not found\"}','105.21.80.226','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:53:49'),
(28,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin@edungo.org\",\"reason\":\"User not found\"}','105.21.80.226','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:54:05'),
(29,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"105.21.80.226\"}','105.21.80.226','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:54:16'),
(30,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:56:02'),
(31,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:56:31'),
(32,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:03:17'),
(33,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:03:33'),
(34,1,'logout','auth',NULL,'session_timeout',NULL,NULL,'{\"reason\":\"Idle timeout\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:42:42'),
(35,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:42:44'),
(36,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:42:46'),
(37,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:44:01'),
(38,1,'logout','auth',NULL,'session_timeout',NULL,NULL,'{\"reason\":\"Idle timeout\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:43:45'),
(39,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:43:56'),
(40,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:00'),
(41,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:13'),
(42,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:15'),
(43,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:17'),
(44,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:20'),
(45,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 07:09:27'),
(46,1,'logout','auth',NULL,'session_timeout',NULL,NULL,'{\"reason\":\"Idle timeout\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:13:04'),
(47,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:13:07'),
(48,1,'update','users',5,'user',NULL,NULL,'{\"name\":\"Ama Darko\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:30:27'),
(49,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:30:42'),
(50,5,'login','auth',5,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:30:47'),
(51,5,'logout','auth',5,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:32:04'),
(52,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:32:11'),
(53,1,'update','users',3,'user',NULL,NULL,'{\"name\":\"Abena Mensah\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:33:56'),
(54,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:00'),
(55,3,'login','auth',3,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:03'),
(56,3,'logout','auth',3,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:22'),
(57,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:26'),
(58,1,'update','users',2,'user',NULL,NULL,'{\"name\":\"Kwame Asante\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:52'),
(59,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:59'),
(60,2,'login','auth',2,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:01'),
(61,2,'logout','auth',2,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:22'),
(62,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:26'),
(63,1,'update','users',4,'user',NULL,NULL,'{\"name\":\"Kofi Owusu\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:39'),
(64,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:43'),
(65,4,'login','auth',4,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:45'),
(66,4,'logout','auth',4,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:14'),
(67,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:18'),
(68,1,'update','users',6,'user',NULL,NULL,'{\"name\":\"Yaw Appiah\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:37'),
(69,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:45'),
(70,6,'login','auth',6,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:47'),
(71,6,'logout','auth',6,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:37:13'),
(72,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:37:17'),
(73,1,'logout','auth',NULL,'session_timeout',NULL,NULL,'{\"reason\":\"Idle timeout\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 13:21:31'),
(74,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 13:21:33'),
(75,1,'logout','auth',NULL,'session_timeout',NULL,NULL,'{\"reason\":\"Idle timeout\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 14:53:41'),
(76,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 14:53:43'),
(77,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:09'),
(78,1,'update','users',1,'user',NULL,NULL,'{\"name\":\"System Administrator\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:27'),
(79,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:36'),
(80,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:45'),
(81,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:49'),
(82,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:57:54'),
(83,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 08:02:37'),
(84,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 09:38:32'),
(85,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 09:51:30'),
(86,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 09:52:09'),
(87,1,'settings_change','settings',NULL,NULL,NULL,NULL,'{\"updated_count\":1}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 09:52:33'),
(88,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"p.nabwire@buyer.ug\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 05:46:47'),
(89,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin@ycbn.org\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 05:47:25'),
(90,NULL,'failed_login','auth',NULL,'user',NULL,NULL,'{\"email\":\"admin@ycbn.org\",\"reason\":\"User not found\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 05:47:29'),
(91,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 05:47:43'),
(92,1,'create','donors',16,'donor',NULL,NULL,'{\"donor_type\":\"individual\",\"email\":\"demo@mail.org\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 05:49:42'),
(93,1,'update','donors',16,'donor',NULL,NULL,'{\"donor_type\":\"individual\",\"email\":\"demo@mail.org\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:13:21'),
(94,1,'update','donors',16,'donor',NULL,NULL,'{\"donor_type\":\"individual\",\"email\":\"demo@mail.org\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:13:48'),
(95,1,'delete','donors',16,'donor',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:14:18'),
(96,1,'verify','donations',19,'donation',NULL,NULL,'{\"amount\":\"1500.00\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:21:54'),
(97,1,'reject','donations',18,'donation',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:22:08'),
(98,1,'create','donations',21,'donation',NULL,NULL,'{\"amount\":1000,\"donor_id\":2}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:28:55'),
(99,1,'verify','donations',21,'donation',NULL,NULL,'{\"amount\":\"1000.00\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:29:08'),
(100,1,'create','campaigns',7,'campaign',NULL,NULL,'{\"name\":\"Ivory Tech Hub\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:30:58'),
(101,1,'create','donations',22,'donation',NULL,NULL,'{\"amount\":10000,\"donor_id\":13}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:31:55'),
(102,1,'verify','donations',22,'donation',NULL,NULL,'{\"amount\":\"10000.00\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:32:07'),
(103,1,'update','campaigns',7,'campaign',NULL,NULL,'{\"name\":\"Ivory Tech Hub\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:38:36'),
(104,1,'update','campaigns',7,'campaign',NULL,NULL,'{\"name\":\"Ivory Tech Hub\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:38:57'),
(105,1,'create','partners',8,'partnership',NULL,NULL,'{\"name\":\"demo partner\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:40:58'),
(106,1,'delete','partners',8,'partnership',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:54:01'),
(107,1,'update','partners',4,'partnership',NULL,NULL,'{\"name\":\"Starbucks Foundation\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:57:19'),
(108,1,'update','partners',4,'partnership',NULL,NULL,'{\"name\":\"Starbucks Foundation\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:57:39'),
(109,1,'create','opportunities',7,'opportunity',NULL,NULL,'{\"title\":\"demo opportunity\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 06:58:53'),
(110,1,'update','opportunities',7,'opportunity',NULL,NULL,'{\"title\":\"demo opportunity\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 07:27:08'),
(111,1,'delete','opportunities',7,'opportunity',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 07:27:32'),
(112,1,'create','proposals',6,'proposal',NULL,NULL,'{\"title\":\"demo proposal\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 07:38:12'),
(113,1,'update','proposals',6,'proposal',NULL,NULL,'{\"title\":\"demo proposal\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 07:38:53'),
(114,1,'delete','proposals',6,'proposal',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 07:39:03'),
(115,1,'create','grants',8,'grant',NULL,NULL,'{\"title\":\"grant demo\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 07:40:35'),
(116,1,'delete','grants',8,'grant',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 07:56:06'),
(117,1,'create','communications',4,'communication',NULL,NULL,'{\"subject\":\"Demo\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:04:11'),
(118,1,'delete','communications',4,'communication',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:12:23'),
(119,1,'create','communications',5,'communication',NULL,NULL,'{\"subject\":\"Demo Mail\",\"scope\":\"internal\",\"recipient_count\":6}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:27:43'),
(120,1,'create','communications',6,'communication',NULL,NULL,'{\"subject\":\"Demo Mail\",\"scope\":\"external\",\"recipient_count\":15}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:44:04'),
(121,1,'create','events',6,'event',NULL,NULL,'{\"name\":\"Ivory Tech Hub Demo event\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:45:37'),
(122,1,'create','events',5,'participant',NULL,NULL,'{\"name\":\"Emma Loic\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:49:01'),
(123,1,'create','events',6,'participant',NULL,NULL,'{\"name\":\"Emma Loic\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:50:07'),
(124,1,'delete','events',6,'event',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:53:39'),
(125,1,'create','documents',1,'document',NULL,NULL,'{\"title\":\"Demo Report\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:54:35'),
(126,1,'create','users',7,'user',NULL,NULL,'{\"name\":\"Demo user\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:56:17'),
(127,1,'logout','auth',1,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:56:39'),
(128,NULL,'login','auth',7,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:56:46'),
(129,NULL,'logout','auth',7,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:57:09'),
(130,1,'login','auth',1,'user',NULL,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:57:13'),
(131,1,'delete','users',7,'user',NULL,NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:57:24'),
(132,1,'permission_change','users',2,'role',NULL,NULL,'{\"permissions_count\":16}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:58:17');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `backups`
--

DROP TABLE IF EXISTS `backups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `backups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` bigint(20) unsigned DEFAULT NULL,
  `backup_type` enum('manual','scheduled') NOT NULL,
  `status` enum('success','failed','in_progress') NOT NULL DEFAULT 'in_progress',
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_backups_type` (`backup_type`),
  KEY `idx_backups_status` (`status`),
  KEY `idx_backups_created` (`created_at`),
  KEY `fk_backups_creator` (`created_by`),
  CONSTRAINT `fk_backups_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backups`
--

LOCK TABLES `backups` WRITE;
/*!40000 ALTER TABLE `backups` DISABLE KEYS */;
/*!40000 ALTER TABLE `backups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campaigns`
--

DROP TABLE IF EXISTS `campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `campaigns` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `goal_amount` decimal(15,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `amount_raised` decimal(15,2) NOT NULL DEFAULT 0.00,
  `banner_image` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('draft','active','paused','closed') NOT NULL DEFAULT 'draft',
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_campaigns_status` (`status`),
  KEY `idx_campaigns_dates` (`start_date`,`end_date`),
  KEY `fk_campaigns_creator` (`created_by`),
  CONSTRAINT `fk_campaigns_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campaigns`
--

LOCK TABLES `campaigns` WRITE;
/*!40000 ALTER TABLE `campaigns` DISABLE KEYS */;
INSERT INTO `campaigns` VALUES
(1,'Clean Water Initiative','Providing clean drinking water to 50 rural communities in Northern Ghana through borehole construction and water purification systems.',20000.00,'USD',13400.00,NULL,'2026-01-01','2026-12-31','active',1,'2026-07-14 13:17:12','2026-07-23 06:29:08'),
(2,'Youth Scholarship Fund','Supporting 100 underprivileged youth with full scholarships for secondary and tertiary education including tuition, books, and living stipends.',50000.00,'USD',32150.00,NULL,'2026-01-15','2026-12-31','active',1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(3,'Digital Skills Bootcamp','Intensive 12-week coding and digital skills training for 200 unemployed youth in Accra and Kumasi.',35000.00,'USD',28500.00,NULL,'2026-03-01','2026-08-31','active',1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(4,'Community Health Outreach','Mobile health clinics providing free healthcare services to 30 underserved communities.',15000.00,'USD',15200.00,NULL,'2026-02-01','2026-11-30','active',1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(5,'Women Empowerment Program','Entrepreneurship training, micro-loans, and mentorship for 500 women in rural Ghana.',25000.00,'USD',10250.00,NULL,'2026-04-01','2026-12-31','active',1,'2026-07-14 13:17:12','2026-07-23 06:21:54'),
(6,'2025 End of Year Drive','Annual fundraising campaign to support all YCBN programs for the upcoming year.',100000.00,'USD',100000.00,NULL,'2025-10-01','2025-12-31','closed',1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(7,'Ivory Tech Hub','Demo Campaign',11000.00,'USD',10000.00,'b59b4c40b2b56f59a50ba740015bf0e1.png','2026-07-22','2026-07-25','active',1,'2026-07-23 06:30:58','2026-07-23 06:38:57');
/*!40000 ALTER TABLE `campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `communication_recipients`
--

DROP TABLE IF EXISTS `communication_recipients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `communication_recipients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `communication_id` int(10) unsigned NOT NULL,
  `recipient_id` int(10) unsigned NOT NULL,
  `recipient_type` enum('user','donor','partner') NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cr_communication` (`communication_id`),
  KEY `idx_cr_recipient` (`recipient_id`,`recipient_type`),
  CONSTRAINT `fk_cr_communication` FOREIGN KEY (`communication_id`) REFERENCES `communications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `communication_recipients`
--

LOCK TABLES `communication_recipients` WRITE;
/*!40000 ALTER TABLE `communication_recipients` DISABLE KEYS */;
INSERT INTO `communication_recipients` VALUES
(1,5,1,'user',1,'2026-07-23 11:43:34','2026-07-23 08:27:43'),
(2,5,2,'user',0,NULL,'2026-07-23 08:27:43'),
(3,5,3,'user',0,NULL,'2026-07-23 08:27:43'),
(4,5,4,'user',0,NULL,'2026-07-23 08:27:43'),
(5,5,5,'user',0,NULL,'2026-07-23 08:27:43'),
(6,5,6,'user',0,NULL,'2026-07-23 08:27:43'),
(7,6,1,'donor',0,NULL,'2026-07-23 08:44:04'),
(8,6,2,'donor',0,NULL,'2026-07-23 08:44:04'),
(9,6,3,'donor',0,NULL,'2026-07-23 08:44:04'),
(10,6,4,'donor',0,NULL,'2026-07-23 08:44:04'),
(11,6,5,'donor',0,NULL,'2026-07-23 08:44:04'),
(12,6,6,'donor',0,NULL,'2026-07-23 08:44:04'),
(13,6,7,'donor',0,NULL,'2026-07-23 08:44:04'),
(14,6,8,'donor',0,NULL,'2026-07-23 08:44:04'),
(15,6,9,'donor',0,NULL,'2026-07-23 08:44:04'),
(16,6,10,'donor',0,NULL,'2026-07-23 08:44:04'),
(17,6,11,'donor',0,NULL,'2026-07-23 08:44:04'),
(18,6,12,'donor',0,NULL,'2026-07-23 08:44:04'),
(19,6,13,'donor',0,NULL,'2026-07-23 08:44:04'),
(20,6,14,'donor',0,NULL,'2026-07-23 08:44:04'),
(21,6,15,'donor',0,NULL,'2026-07-23 08:44:04');
/*!40000 ALTER TABLE `communication_recipients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `communications`
--

DROP TABLE IF EXISTS `communications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `communications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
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
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_comm_status` (`status`),
  KEY `idx_comm_type` (`communication_type`),
  KEY `idx_comm_created` (`created_at`),
  KEY `fk_comm_creator` (`created_by`),
  CONSTRAINT `fk_comm_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `communications`
--

LOCK TABLES `communications` WRITE;
/*!40000 ALTER TABLE `communications` DISABLE KEYS */;
INSERT INTO `communications` VALUES
(1,'Thank You for Your Continued Support','group','[1, 2, 3, 4, 5]','active_donors','thank_you','external','<p>Dear {donor_name},</p><p>Thank you for your generous donation of {donation_amount} to YCBN. Your support is making a real difference in the lives of young people across Ghana.</p><p>With gratitude,<br>The YCBN Team</p>','sent',NULL,'2026-01-31 10:00:00',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(2,'YCBN Q1 Newsletter - Impact Report','all',NULL,'all_donors','newsletter','external','<h2>Quarterly Impact Report</h2><p>This quarter we have supported 150 students, trained 200 youth in digital skills, and provided healthcare to 5,000 community members...</p>','sent',NULL,'2026-04-01 09:00:00',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'Save the Date: Annual Gala 2026','group','[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15]','major_donors','announcement','external','<p>We are delighted to invite you to our Annual Fundraising Gala on November 15, 2026 at the Kempinski Hotel Gold Coast City, Accra.</p><p>Your presence would be an honor.</p>','sent',NULL,'2026-04-15 14:00:00',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(5,'Demo Mail','all',NULL,NULL,'reminder','internal','<p>Demo Mail</p>','sent',NULL,'2026-07-23 08:27:42','[{\"filename\":\"47f48b926618fa7cea6df820c3959335.pdf\",\"path\":\"documents\\/47f48b926618fa7cea6df820c3959335.pdf\",\"size\":34593,\"mime\":\"application\\/pdf\"}]',1,'2026-07-23 08:27:42','2026-07-23 08:27:42'),
(6,'Demo Mail','all',NULL,NULL,'thank_you','external','<p>N/A</p>','sent',NULL,'2026-07-23 08:44:04',NULL,1,'2026-07-23 08:44:04','2026-07-23 08:44:04');
/*!40000 ALTER TABLE `communications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `document_type` enum('receipt','mou','agreement','proposal_doc','report','other') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(10) unsigned DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `related_to` enum('donor','campaign','grant','partner','event','general') DEFAULT 'general',
  `related_id` int(10) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `uploaded_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_docs_type` (`document_type`),
  KEY `idx_docs_related` (`related_to`,`related_id`),
  KEY `idx_docs_created` (`created_at`),
  KEY `fk_docs_uploader` (`uploaded_by`),
  CONSTRAINT `fk_docs_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES
(1,'Demo Report','report','reports/28a718eb946f450e1a4d1902c3d3c507.pdf',34593,'application/pdf','general',NULL,'Demo',NULL,1,'2026-07-23 08:54:35');
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donations`
--

DROP TABLE IF EXISTS `donations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `donations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `receipt_number` varchar(50) NOT NULL,
  `donor_id` int(10) unsigned NOT NULL,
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
  `campaign_id` int(10) unsigned DEFAULT NULL,
  `status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `verified_by` int(10) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `receipt_sent` tinyint(1) NOT NULL DEFAULT 0,
  `receipt_sent_at` datetime DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_donations_receipt` (`receipt_number`),
  KEY `idx_donations_donor` (`donor_id`),
  KEY `idx_donations_status` (`status`),
  KEY `idx_donations_method` (`payment_method`),
  KEY `idx_donations_type` (`donation_type`),
  KEY `idx_donations_campaign` (`campaign_id`),
  KEY `idx_donations_created` (`created_at`),
  KEY `idx_donations_date_amount` (`created_at`,`amount`),
  KEY `fk_donations_verifier` (`verified_by`),
  KEY `fk_donations_creator` (`created_by`),
  CONSTRAINT `fk_donations_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_donations_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_donations_donor` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_donations_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donations`
--

LOCK TABLES `donations` WRITE;
/*!40000 ALTER TABLE `donations` DISABLE KEYS */;
INSERT INTO `donations` VALUES
(1,'RCP-2026-00001',1,500.00,'USD','one_time','bank_transfer','Chase Bank','****1234','TRX789456123',NULL,NULL,NULL,NULL,1,'verified',1,'2026-01-05 10:30:00','Clean water project donation',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(2,'RCP-2026-00002',3,1200.00,'GHS','recurring','mobile_money',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'verified',1,'2026-01-10 14:15:00','Monthly MTN Mobile Money',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'RCP-2026-00003',11,5000.00,'USD','one_time','bank_transfer','Standard Chartered','****5678','TRX456789012',NULL,NULL,NULL,NULL,2,'verified',1,'2026-01-12 09:00:00','Annual scholarship contribution',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(4,'RCP-2026-00004',2,250.00,'USD','one_time','cheque','Bank of America',NULL,'CHQ-2026-0042',NULL,NULL,NULL,NULL,2,'verified',1,'2026-01-15 11:45:00','Scholarship fund support',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(5,'RCP-2026-00005',12,10000.00,'USD','one_time','bank_transfer','Wells Fargo','****9012','TRX123789456',NULL,NULL,NULL,NULL,3,'verified',1,'2026-01-20 16:00:00','Digital skills program sponsorship',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(6,'RCP-2026-00006',4,100.00,'GHS','recurring','mobile_money',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'verified',1,'2026-02-01 08:30:00','February recurring donation',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(7,'RCP-2026-00007',5,1000.00,'GBP','one_time','bank_transfer','Barclays','****3456','TRX987654321',NULL,NULL,NULL,NULL,2,'verified',1,'2026-02-05 13:20:00','UK education support',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(8,'RCP-2026-00008',13,15000.00,'USD','one_time','bank_transfer','AfDB Treasury','****7890','TRX654321987',NULL,NULL,NULL,NULL,6,'verified',1,'2026-02-10 10:00:00','Multi-year education grant',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(9,'RCP-2026-00009',8,2000.00,'GHS','one_time','bank_transfer','Ecobank','****2345','TRX321654987',NULL,NULL,NULL,NULL,4,'verified',1,'2026-02-15 15:30:00','Health outreach major donor',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(10,'RCP-2026-00010',14,3000.00,'GHS','one_time','cheque','GCB Bank',NULL,'CHQ-2026-0088',NULL,NULL,NULL,NULL,4,'verified',1,'2026-02-20 09:45:00','Joint health program',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(11,'RCP-2026-00011',7,750.00,'AUD','one_time','bank_transfer','Commonwealth Bank','****6789','TRX159753486',NULL,NULL,NULL,NULL,2,'verified',1,'2026-03-01 11:00:00','Australia scholarship support',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(12,'RCP-2026-00012',9,2500.00,'CAD','one_time','cheque','RBC',NULL,'CHQ-2026-0099',NULL,NULL,NULL,NULL,3,'verified',1,'2026-03-05 14:00:00','Tech training sponsorship',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(13,'RCP-2026-00013',6,800.00,'EUR','one_time','bank_transfer','Societe Generale','****0123','TRX753951456',NULL,NULL,NULL,NULL,5,'verified',1,'2026-03-10 10:30:00','Women empowerment - Senegal',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(14,'RCP-2026-00014',15,8000.00,'GBP','one_time','bank_transfer','HSBC','****4567','TRX369852147',NULL,NULL,NULL,NULL,2,'verified',1,'2026-03-15 12:00:00','Education initiative UK',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(15,'RCP-2026-00015',10,50.00,'GHS','one_time','mobile_money',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'verified',1,'2026-03-20 09:00:00','Student contribution',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(16,'RCP-2026-00016',11,2500.00,'USD','recurring','bank_transfer','Standard Chartered','****5678','TRX741852963',NULL,NULL,NULL,NULL,2,'verified',1,'2026-04-01 08:00:00','Q2 scholarship installment',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(17,'RCP-2026-00017',1,300.00,'USD','one_time','bank_transfer','Chase Bank','****1234','TRX852741963',NULL,NULL,NULL,NULL,3,'verified',1,'2026-04-05 14:30:00','Digital skills follow-up',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(18,'RCP-2026-00018',12,5000.00,'USD','one_time','bank_transfer','Wells Fargo','****9012','TRX963852741',NULL,NULL,NULL,NULL,3,'rejected',1,'2026-07-23 09:22:08','Phase 2 tech sponsorship',0,NULL,1,'2026-07-14 13:17:13','2026-07-23 06:22:08'),
(19,'RCP-2026-00019',8,1500.00,'GHS','one_time','cash',NULL,NULL,NULL,NULL,NULL,NULL,NULL,5,'verified',1,'2026-07-23 09:21:54','Women program cash donation',0,NULL,1,'2026-07-14 13:17:13','2026-07-23 06:21:54'),
(20,'RCP-2026-00020',2,500.00,'USD','in_kind','other',NULL,NULL,NULL,NULL,NULL,NULL,NULL,3,'verified',1,'2026-04-10 11:00:00','Laptop donation for students',1,NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(21,'RCP-2026-99533',2,1000.00,'USD','one_time','bank_transfer','','','',NULL,NULL,NULL,NULL,1,'verified',1,'2026-07-23 09:29:08','Clean Water Initiative',0,NULL,1,'2026-07-23 06:28:55','2026-07-23 06:29:08'),
(22,'RCP-2026-98868',13,10000.00,'USD','one_time','bank_transfer','','','',NULL,NULL,NULL,NULL,7,'verified',1,'2026-07-23 09:32:07','Demo',0,NULL,1,'2026-07-23 06:31:55','2026-07-23 06:32:07');
/*!40000 ALTER TABLE `donations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donors`
--

DROP TABLE IF EXISTS `donors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `donors` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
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
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_donors_type` (`donor_type`),
  KEY `idx_donors_email` (`email`),
  KEY `idx_donors_active` (`is_active`),
  KEY `idx_donors_country` (`country`),
  KEY `idx_donors_created` (`created_at`),
  KEY `fk_donors_creator` (`created_by`),
  CONSTRAINT `fk_donors_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donors`
--

LOCK TABLES `donors` WRITE;
/*!40000 ALTER TABLE `donors` DISABLE KEYS */;
INSERT INTO `donors` VALUES
(1,'individual','John','Smith',NULL,'male','1985-03-15',NULL,NULL,'john.smith@email.com','+12025551234','123 Main St, Washington DC','United States','Software Engineer',NULL,'email','Regular donor since 2020',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(2,'individual','Sarah','Johnson',NULL,'female','1978-07-22',NULL,NULL,'sarah.j@email.com','+13035555678','456 Oak Ave, New York','United States','Marketing Director',NULL,'email','Prefers quarterly updates',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(3,'individual','Emmanuel','Addo',NULL,'male','1990-11-08',NULL,NULL,'emmanuel.addo@email.com','+233241234567','12 Independence Ave, Accra','Ghana','Banker',NULL,'phone','Mobile money preferred',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(4,'individual','Grace','Osei',NULL,'female','1982-01-30',NULL,NULL,'grace.osei@email.com','+233209876543','45 Liberation Rd, Kumasi','Ghana','Teacher',NULL,'sms','Monthly recurring donor',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(5,'individual','Michael','Brown',NULL,'male','1975-09-12',NULL,NULL,'m.brown@email.com','+447890123456','789 High Street, London','United Kingdom','Consultant',NULL,'email','UK-based supporter',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(6,'individual','Fatima','Diallo',NULL,'female','1988-05-25',NULL,NULL,'fatima.diallo@email.com','+221771234567','15 Rue de Dakar','Senegal','NGO Director',NULL,'email','Francophone partner',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(7,'individual','David','Wilson',NULL,'male','1992-12-03',NULL,NULL,'d.wilson@email.com','+61401234567','321 Harbour St, Sydney','Australia','Architect',NULL,'email','Event volunteer',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(8,'individual','Patience','Mensah',NULL,'female','1980-04-18',NULL,NULL,'patience.m@email.com','+233271112233','78 Airport Rd, Accra','Ghana','Business Owner',NULL,'phone','Major donor - VIP events',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(9,'individual','Robert','Taylor',NULL,'male','1968-08-07',NULL,NULL,'robert.taylor@email.com','+16045551234','555 Pacific Blvd, Vancouver','Canada','Retired Executive',NULL,'mail','Prefers physical receipts',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(10,'individual','Akosua','Boahen',NULL,'female','1995-02-14',NULL,NULL,'akosua.b@email.com','+233501234567','22 East Legon, Accra','Ghana','Medical Student',NULL,'email','Youth ambassador',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(11,'organization',NULL,NULL,'Global Hope Foundation',NULL,NULL,'Dr. Patricia Amoah','Executive Director','info@globalhope.org','+233302234567','100 Ring Road Central, Accra','Ghana',NULL,'https://globalhope.org','email','Annual partner since 2019',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(12,'organization',NULL,NULL,'TechCorp International',NULL,NULL,'James Anderson','CSR Manager','csr@techcorp.com','+14155559876','2000 Market St, San Francisco','United States',NULL,'https://techcorp.com','email','Corporate sponsor - tech programs',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(13,'organization',NULL,NULL,'African Development Bank',NULL,NULL,'Dr. Ousmane Fall','Program Officer','programs@afdb.org','+22520234567','01 BP 1387 Abidjan 01','Ivory Coast',NULL,'https://afdb.org','email','Multi-year grant partner',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(14,'organization',NULL,NULL,'United Way Ghana',NULL,NULL,'Nana Agyeman','Country Director','ghana@unitedway.org','+233302445566','15 Cantonments Rd, Accra','Ghana',NULL,'https://unitedway.org.gh','phone','Joint program implementation',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(15,'organization',NULL,NULL,'Educate Africa Initiative',NULL,NULL,'Prof. Maria Nkrumah','Board Chair','info@educateafrica.org','+442071234567','50 Trafalgar Square, London','United Kingdom',NULL,'https://educateafrica.org','email','Scholarship program partner',1,1,'2026-07-14 13:17:12','2026-07-14 13:17:12'),
(16,'individual','demo','Loic',NULL,'male','1989-08-09',NULL,NULL,'demo@mail.org','+1234567890','Kampala','Other','Business Man',NULL,'mail','',0,1,'2026-07-23 05:49:42','2026-07-23 06:14:18');
/*!40000 ALTER TABLE `donors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_participants`
--

DROP TABLE IF EXISTS `event_participants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_participants` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(10) unsigned NOT NULL,
  `donor_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `organization` varchar(200) DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `attended` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ep_event` (`event_id`),
  KEY `idx_ep_donor` (`donor_id`),
  CONSTRAINT `fk_ep_donor` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_ep_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_participants`
--

LOCK TABLES `event_participants` WRITE;
/*!40000 ALTER TABLE `event_participants` DISABLE KEYS */;
INSERT INTO `event_participants` VALUES
(1,5,3,'Emma Loic','demo@mail.org','+1234567890','','2026-07-23 08:49:01',1,'');
/*!40000 ALTER TABLE `event_participants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_sponsors`
--

DROP TABLE IF EXISTS `event_sponsors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_sponsors` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(10) unsigned NOT NULL,
  `name` varchar(200) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `contribution_amount` decimal(15,2) DEFAULT NULL,
  `contribution_type` enum('cash','in_kind','media','other') DEFAULT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_es_event` (`event_id`),
  CONSTRAINT `fk_es_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_sponsors`
--

LOCK TABLES `event_sponsors` WRITE;
/*!40000 ALTER TABLE `event_sponsors` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_sponsors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `event_type` enum('fundraising','awareness','workshop','conference','other') NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `max_participants` int(10) unsigned DEFAULT NULL,
  `registration_link` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `funds_raised` decimal(15,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` enum('upcoming','ongoing','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_events_status` (`status`),
  KEY `idx_events_dates` (`start_datetime`,`end_datetime`),
  KEY `idx_events_type` (`event_type`),
  KEY `fk_events_creator` (`created_by`),
  CONSTRAINT `fk_events_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES
(1,'Annual Fundraising Gala 2026','Our flagship fundraising event featuring keynote speakers, donor recognition, entertainment, and silent auction. Black tie optional.','fundraising','Kempinski Hotel Gold Coast City, Accra','2026-11-15 18:00:00','2026-11-15 23:00:00',300,'https://ycbn.org/gala-2026',NULL,0.00,'Target: $50,000. Keynote by Dr. Patrick Awuah.','upcoming',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(2,'Youth Tech Summit','A one-day conference bringing together young tech enthusiasts, industry professionals, and educators. Features workshops, panel discussions, and a hackathon.','conference','Accra Digital Center','2026-08-20 08:00:00','2026-08-20 18:00:00',500,'https://ycbn.org/tech-summit',NULL,0.00,'Sponsored by TechCorp and Andela','upcoming',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'Community Health Fair - Tamale','Free health screening, consultations, and health education for underserved communities in the Northern Region.','awareness','Tamale Sports Stadium','2026-06-10 08:00:00','2026-06-10 17:00:00',2000,NULL,NULL,0.00,'Partnership with Ghana Health Service','upcoming',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(4,'Women Entrepreneurs Workshop','Two-day intensive workshop covering business planning, financial management, marketing, and access to capital for women entrepreneurs.','workshop','Kumasi Business Resource Center','2026-07-15 09:00:00','2026-07-16 17:00:00',100,NULL,NULL,0.00,'Facilitated by banking partners','upcoming',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(5,'End of Year Donor Appreciation Dinner','An intimate dinner to thank our major donors and partners for their support throughout the year.','fundraising','Labadi Beach Hotel, Accra','2025-12-15 19:00:00','2025-12-15 22:00:00',80,NULL,NULL,25000.00,'Successfully raised $25,000 for 2026 programs','completed',1,'2026-07-14 13:17:13','2026-07-14 13:17:13');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `funding_opportunities`
--

DROP TABLE IF EXISTS `funding_opportunities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `funding_opportunities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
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
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_opp_status` (`status`),
  KEY `idx_opp_deadline` (`deadline`),
  KEY `fk_opp_creator` (`created_by`),
  CONSTRAINT `fk_opp_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `funding_opportunities`
--

LOCK TABLES `funding_opportunities` WRITE;
/*!40000 ALTER TABLE `funding_opportunities` DISABLE KEYS */;
INSERT INTO `funding_opportunities` VALUES
(1,'Youth Employment Innovation Fund','Mastercard Foundation','Funding for organizations creating innovative employment pathways for young people in Africa.','Must be registered NGO in Africa. Focus on youth aged 18-35. Minimum 3 years of operation.',250000.00,1000000.00,'USD','2026-08-15','https://mastercardfdn.org/youth-employment','Organization registration, audited financials, program proposal, M&E plan','researching','High priority - aligned with tech programs',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(2,'Digital Transformation Grant','Google.org','Supporting nonprofits using technology to address critical social challenges.','Technology-focused programs. Registered 501(c)(3) or equivalent. Global eligibility.',50000.00,500000.00,'USD','2026-09-30','https://google.org/grants','Project proposal, budget, impact metrics, technology plan','applying','Strong fit for digital skills program',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'Education in Emergencies','Education Cannot Wait','Funding for education programs in crisis-affected areas including conflict zones and disaster areas.','Must work in ECW focus countries. Education-focused programs. Rapid response capability.',100000.00,2000000.00,'USD','2026-07-01','https://educationcannotwait.org','Needs assessment, response plan, budget, partnership letters','submitted','Submitted March 2026',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(4,'Women Social Entrepreneurship','Cartier Women Initiative','Supporting women-led social enterprises and NGOs focused on women empowerment.','Women-led organization. Social impact focus. 2+ years of operation.',30000.00,100000.00,'USD','2026-06-15','https://cartierwomeninitiative.com','Business plan, impact report, leadership biography, financials','researching','Aligned with women empowerment program',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(5,'Climate Adaptation Fund','Green Climate Fund','Supporting climate adaptation and resilience projects in developing countries.','Must be accredited entity or have delivery partner. Climate adaptation focus.',1000000.00,10000000.00,'USD','2026-12-01','https://greenclimate.fund','Concept note, feasibility study, environmental assessment, co-financing plan','researching','Long-term opportunity for water program',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(6,'Community Health Workers','Johnson & Johnson Foundation','Training and supporting community health workers in underserved regions.','Health-focused programs. Community-based approach. Low/middle income countries.',75000.00,500000.00,'USD','2026-10-31','https://jnjfoundation.com','Program description, community assessment, training curriculum, sustainability plan','applying','Perfect fit for health outreach program',1,'2026-07-14 13:17:13','2026-07-14 13:17:13');
/*!40000 ALTER TABLE `funding_opportunities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grants`
--

DROP TABLE IF EXISTS `grants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `grants` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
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
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_grants_status` (`status`),
  KEY `idx_grants_deadline` (`next_reporting_deadline`),
  KEY `idx_grants_dates` (`start_date`,`end_date`),
  KEY `fk_grants_creator` (`created_by`),
  CONSTRAINT `fk_grants_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grants`
--

LOCK TABLES `grants` WRITE;
/*!40000 ALTER TABLE `grants` DISABLE KEYS */;
INSERT INTO `grants` VALUES
(1,'Youth Scholarship Program 2024-2026','Global Hope Foundation',150000.00,'USD','restricted','2024-01-01','2026-12-31','quarterly','2026-06-30','agreements/ghf_scholarship_2024.pdf','Full scholarships for 50 underprivileged students across Ghana. Covers tuition, accommodation, books, and living expenses.','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(2,'Digital Skills for Employment','TechCorp International',85000.00,'USD','project_specific','2025-06-01','2026-11-30','bi_annual','2026-06-30','agreements/techcorp_digital_2025.pdf','12-week intensive coding bootcamp for 200 unemployed youth in Accra and Kumasi. Includes job placement support.','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'Clean Water Rural Communities','African Development Bank',200000.00,'USD','project_specific','2025-03-01','2027-02-28','quarterly','2026-06-30','agreements/afdb_water_2025.pdf','Construction of 50 boreholes and water purification systems across Northern Region.','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(4,'Child Protection and Education','UNICEF Ghana',500000.00,'USD','restricted','2024-06-01','2026-12-31','quarterly','2026-06-30','agreements/unicef_child_protection_2024.pdf','Integrated child protection and education program in 20 communities. Includes school infrastructure, teacher training, and child safeguarding.','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(5,'Women Empowerment Micro-Enterprise','Melinda French Gates Foundation',300000.00,'USD','restricted','2025-01-01','2027-12-31','bi_annual','2026-06-30','agreements/gates_women_2025.pdf','Entrepreneurship training, micro-loans, and mentorship for 500 women. Focus on agribusiness and handicrafts.','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(6,'Tech Mentorship Program','Andela Learning Community',25000.00,'USD','unrestricted','2025-06-01','2026-05-31','annual','2026-05-31',NULL,'Mentorship pairing for 100 YCBN program graduates with Andela engineers. Includes career coaching and interview prep.','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(7,'Community Health Outreach 2025','United Way Ghana',45000.00,'GHS','project_specific','2025-02-01','2026-01-31','quarterly','2026-04-30','agreements/uw_health_2025.pdf','Mobile health clinics serving 30 communities. Focus on maternal health, immunization, and malaria prevention.','completed',1,'2026-07-14 13:17:13','2026-07-14 13:17:13');
/*!40000 ALTER TABLE `grants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_history`
--

DROP TABLE IF EXISTS `login_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `login_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `action` enum('login','logout','failed') NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_lh_user` (`user_id`),
  KEY `idx_lh_action` (`action`),
  KEY `idx_lh_created` (`created_at`),
  CONSTRAINT `fk_lh_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_history`
--

LOCK TABLES `login_history` WRITE;
/*!40000 ALTER TABLE `login_history` DISABLE KEYS */;
INSERT INTO `login_history` VALUES
(1,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:28:14'),
(2,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:30:12'),
(3,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:49:30'),
(4,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 08:49:39'),
(5,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 11:19:57'),
(6,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:36:59'),
(7,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:37:14'),
(8,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:37:16'),
(9,1,'login','105.21.80.226','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:54:16'),
(10,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:56:02'),
(11,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 12:56:31'),
(12,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:42:44'),
(13,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:42:46'),
(14,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 13:44:01'),
(15,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:00'),
(16,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:13'),
(17,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-16 14:44:20'),
(18,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 07:09:27'),
(19,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:13:07'),
(20,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:30:42'),
(21,5,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:30:47'),
(22,5,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:32:04'),
(23,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:32:11'),
(24,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:00'),
(25,3,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:03'),
(26,3,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:22'),
(27,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:26'),
(28,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:34:59'),
(29,2,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:01'),
(30,2,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:22'),
(31,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:26'),
(32,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:43'),
(33,4,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:35:45'),
(34,4,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:14'),
(35,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:18'),
(36,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:45'),
(37,6,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:36:47'),
(38,6,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:37:13'),
(39,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 11:37:17'),
(40,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-17 13:21:33'),
(41,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:09'),
(42,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:36'),
(43,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:45'),
(44,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:36:49'),
(45,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 07:57:54'),
(46,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 08:02:37'),
(47,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-18 09:38:32'),
(48,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 05:47:43'),
(49,1,'logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:56:39'),
(52,1,'login','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 08:57:13');
/*!40000 ALTER TABLE `login_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partnerships`
--

DROP TABLE IF EXISTS `partnerships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `partnerships` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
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
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_partnerships_status` (`status`),
  KEY `idx_partnerships_type` (`partnership_type`),
  KEY `idx_partnerships_end_date` (`end_date`),
  KEY `fk_partnerships_creator` (`created_by`),
  CONSTRAINT `fk_partnerships_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partnerships`
--

LOCK TABLES `partnerships` WRITE;
/*!40000 ALTER TABLE `partnerships` DISABLE KEYS */;
INSERT INTO `partnerships` VALUES
(1,'Ministry of Education Ghana','Dr. Yaw Osei Adutwum','Minister','info@moe.gov.gh','+233302668250','Accra, Ghana','https://moe.gov.gh','strategic','2020-01-01','2027-12-31',NULL,'National education policy alignment','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(2,'UNICEF Ghana','Anne-Claire Dufay','Representative','accra@unicef.org','+233302218500','UN House, Accra','https://unicef.org/ghana','funding','2021-06-01','2026-12-31','mous/unicef_2021.pdf','Child protection and education programs','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'Ashesi University','Patrick Awuah','President','partnerships@ashesi.edu.gh','+233302610330','1 University Avenue, Berekuso','https://ashesi.edu.gh','implementation','2022-03-01','2026-06-30','mous/ashesi_2022.pdf','Student mentorship and internship programs','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(4,'Starbucks Foundation','Virginia Tenpenny','VP Global Social Impact','foundation@starbucks.com','+1206318xxxx','Seattle, WA','https://starbucks.com/foundation','funding','2023-01-01','2026-12-31',NULL,'Youth employment programs','active',1,'2026-07-14 13:17:13','2026-07-23 06:57:39'),
(5,'Ghana Chamber of Telecommunications','Dr. Kenneth Ashigbey','CEO','info@telecomschamber.com','+233302760000','Airport City, Accra','https://telecomschamber.com','advocacy','2024-01-01','2026-12-31',NULL,'Digital inclusion advocacy','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(6,'Melinda French Gates Foundation','Global Programs','Director','info@gatesfoundation.org','+1206709xxxx','Seattle, WA','https://gatesfoundation.org','funding','2025-01-01','2028-12-31','mous/gates_2025.pdf','Women and girls empowerment','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(7,'Andela Learning Community','Christine Mugeni','Country Director','ghana@andela.com','+233201234567','Accra Digital Center','https://andela.com','implementation','2025-06-01','2026-05-31',NULL,'Tech skills training partnership','active',1,'2026-07-14 13:17:13','2026-07-14 13:17:13');
/*!40000 ALTER TABLE `partnerships` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_permissions_name` (`name`),
  KEY `idx_permissions_module` (`module`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES
(1,'dashboard_view','dashboard','View dashboard','2026-07-14 13:17:12'),
(2,'reports_view','reports','View reports','2026-07-14 13:17:12'),
(3,'reports_export','reports','Export reports','2026-07-14 13:17:12'),
(4,'donors_view','donors','View donors','2026-07-14 13:17:12'),
(5,'donors_create','donors','Create donors','2026-07-14 13:17:12'),
(6,'donors_edit','donors','Edit donors','2026-07-14 13:17:12'),
(7,'donors_delete','donors','Delete donors','2026-07-14 13:17:12'),
(8,'donors_export','donors','Export donor data','2026-07-14 13:17:12'),
(9,'donations_view','donations','View donations','2026-07-14 13:17:12'),
(10,'donations_create','donations','Record donations','2026-07-14 13:17:12'),
(11,'donations_edit','donations','Edit donations','2026-07-14 13:17:12'),
(12,'donations_delete','donations','Delete donations','2026-07-14 13:17:12'),
(13,'donations_verify','donations','Verify payments','2026-07-14 13:17:12'),
(14,'donations_export','donations','Export donation data','2026-07-14 13:17:12'),
(15,'receipts_generate','donations','Generate receipts','2026-07-14 13:17:12'),
(16,'receipts_email','donations','Email receipts','2026-07-14 13:17:12'),
(17,'campaigns_view','campaigns','View campaigns','2026-07-14 13:17:12'),
(18,'campaigns_create','campaigns','Create campaigns','2026-07-14 13:17:12'),
(19,'campaigns_edit','campaigns','Edit campaigns','2026-07-14 13:17:12'),
(20,'campaigns_delete','campaigns','Delete campaigns','2026-07-14 13:17:12'),
(21,'campaigns_close','campaigns','Close campaigns','2026-07-14 13:17:12'),
(22,'partners_view','partners','View partners','2026-07-14 13:17:12'),
(23,'partners_create','partners','Create partners','2026-07-14 13:17:12'),
(24,'partners_edit','partners','Edit partners','2026-07-14 13:17:12'),
(25,'partners_delete','partners','Delete partners','2026-07-14 13:17:12'),
(26,'opportunities_view','opportunities','View opportunities','2026-07-14 13:17:12'),
(27,'opportunities_create','opportunities','Create opportunities','2026-07-14 13:17:12'),
(28,'opportunities_edit','opportunities','Edit opportunities','2026-07-14 13:17:12'),
(29,'opportunities_delete','opportunities','Delete opportunities','2026-07-14 13:17:12'),
(30,'proposals_view','proposals','View proposals','2026-07-14 13:17:12'),
(31,'proposals_create','proposals','Create proposals','2026-07-14 13:17:12'),
(32,'proposals_edit','proposals','Edit proposals','2026-07-14 13:17:12'),
(33,'proposals_delete','proposals','Delete proposals','2026-07-14 13:17:12'),
(34,'grants_view','grants','View grants','2026-07-14 13:17:12'),
(35,'grants_create','grants','Create grants','2026-07-14 13:17:12'),
(36,'grants_edit','grants','Edit grants','2026-07-14 13:17:12'),
(37,'grants_delete','grants','Delete grants','2026-07-14 13:17:12'),
(38,'communications_view','communications','View communications','2026-07-14 13:17:12'),
(39,'communications_send','communications','Send communications','2026-07-14 13:17:12'),
(40,'communications_delete','communications','Delete communications','2026-07-14 13:17:12'),
(41,'events_view','events','View events','2026-07-14 13:17:12'),
(42,'events_create','events','Create events','2026-07-14 13:17:12'),
(43,'events_edit','events','Edit events','2026-07-14 13:17:12'),
(44,'events_delete','events','Delete events','2026-07-14 13:17:12'),
(45,'documents_view','documents','View documents','2026-07-14 13:17:12'),
(46,'documents_upload','documents','Upload documents','2026-07-14 13:17:12'),
(47,'documents_delete','documents','Delete documents','2026-07-14 13:17:12'),
(48,'users_view','users','View users','2026-07-14 13:17:12'),
(49,'users_create','users','Create users','2026-07-14 13:17:12'),
(50,'users_edit','users','Edit users','2026-07-14 13:17:12'),
(51,'users_delete','users','Delete users','2026-07-14 13:17:12'),
(52,'roles_manage','users','Manage roles','2026-07-14 13:17:12'),
(53,'permissions_manage','users','Manage permissions','2026-07-14 13:17:12'),
(54,'settings_view','settings','View settings','2026-07-14 13:17:12'),
(55,'settings_edit','settings','Edit settings','2026-07-14 13:17:12'),
(56,'backup_manage','backup','Manage backups','2026-07-14 13:17:12'),
(57,'audit_view','audit','View audit logs','2026-07-14 13:17:12');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `proposals`
--

DROP TABLE IF EXISTS `proposals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `proposals` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `opportunity_id` int(10) unsigned DEFAULT NULL,
  `status` enum('draft','submitted','under_review','approved','rejected') NOT NULL DEFAULT 'draft',
  `amount_requested` decimal(15,2) DEFAULT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `submission_date` date DEFAULT NULL,
  `proposal_document` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_proposals_status` (`status`),
  KEY `idx_proposals_opportunity` (`opportunity_id`),
  KEY `fk_proposals_creator` (`created_by`),
  CONSTRAINT `fk_proposals_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_proposals_opp` FOREIGN KEY (`opportunity_id`) REFERENCES `funding_opportunities` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proposals`
--

LOCK TABLES `proposals` WRITE;
/*!40000 ALTER TABLE `proposals` DISABLE KEYS */;
INSERT INTO `proposals` VALUES
(1,'YCBN Digital Skills Expansion 2026',2,'approved',450000.00,'USD','2026-03-15','proposals/google_digital_skills_2026.pdf','Comprehensive proposal including curriculum, trainers, equipment, and job placement metrics',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(2,'Community Health Workers Ghana',6,'submitted',350000.00,'USD','2026-04-20','proposals/jnj_health_workers_2026.pdf','30 communities, 90 community health workers, 2-year program',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'Youth Employment Innovation - Ghana',1,'draft',750000.00,'USD',NULL,'proposals/mastercard_youth_employment_draft.pdf','Tech-enabled employment pathways for 5,000 youth',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(4,'Women Empowerment Social Enterprise',4,'under_review',85000.00,'USD','2026-04-01','proposals/cartier_women_2026.pdf','Micro-enterprise development for 500 rural women',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(5,'Education in Crisis - Northern Ghana',3,'submitted',1500000.00,'USD','2026-03-30','proposals/ecw_northern_ghana_2026.pdf','Emergency education for conflict-displaced children',1,'2026-07-14 13:17:13','2026-07-14 13:17:13');
/*!40000 ALTER TABLE `proposals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_permissions` (
  `role_id` int(10) unsigned NOT NULL,
  `permission_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `fk_rp_permission` (`permission_id`),
  CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES
(1,1,'2026-07-14 13:17:12'),
(1,2,'2026-07-14 13:17:12'),
(1,3,'2026-07-14 13:17:12'),
(1,4,'2026-07-14 13:17:12'),
(1,5,'2026-07-14 13:17:12'),
(1,6,'2026-07-14 13:17:12'),
(1,7,'2026-07-14 13:17:12'),
(1,8,'2026-07-14 13:17:12'),
(1,9,'2026-07-14 13:17:12'),
(1,10,'2026-07-14 13:17:12'),
(1,11,'2026-07-14 13:17:12'),
(1,12,'2026-07-14 13:17:12'),
(1,13,'2026-07-14 13:17:12'),
(1,14,'2026-07-14 13:17:12'),
(1,15,'2026-07-14 13:17:12'),
(1,16,'2026-07-14 13:17:12'),
(1,17,'2026-07-14 13:17:12'),
(1,18,'2026-07-14 13:17:12'),
(1,19,'2026-07-14 13:17:12'),
(1,20,'2026-07-14 13:17:12'),
(1,21,'2026-07-14 13:17:12'),
(1,22,'2026-07-14 13:17:12'),
(1,23,'2026-07-14 13:17:12'),
(1,24,'2026-07-14 13:17:12'),
(1,25,'2026-07-14 13:17:12'),
(1,26,'2026-07-14 13:17:12'),
(1,27,'2026-07-14 13:17:12'),
(1,28,'2026-07-14 13:17:12'),
(1,29,'2026-07-14 13:17:12'),
(1,30,'2026-07-14 13:17:12'),
(1,31,'2026-07-14 13:17:12'),
(1,32,'2026-07-14 13:17:12'),
(1,33,'2026-07-14 13:17:12'),
(1,34,'2026-07-14 13:17:12'),
(1,35,'2026-07-14 13:17:12'),
(1,36,'2026-07-14 13:17:12'),
(1,37,'2026-07-14 13:17:12'),
(1,38,'2026-07-14 13:17:12'),
(1,39,'2026-07-14 13:17:12'),
(1,40,'2026-07-14 13:17:12'),
(1,41,'2026-07-14 13:17:12'),
(1,42,'2026-07-14 13:17:12'),
(1,43,'2026-07-14 13:17:12'),
(1,44,'2026-07-14 13:17:12'),
(1,45,'2026-07-14 13:17:12'),
(1,46,'2026-07-14 13:17:12'),
(1,47,'2026-07-14 13:17:12'),
(1,48,'2026-07-14 13:17:12'),
(1,49,'2026-07-14 13:17:12'),
(1,50,'2026-07-14 13:17:12'),
(1,51,'2026-07-14 13:17:12'),
(1,52,'2026-07-14 13:17:12'),
(1,53,'2026-07-14 13:17:12'),
(1,54,'2026-07-14 13:17:12'),
(1,55,'2026-07-14 13:17:12'),
(1,56,'2026-07-14 13:17:12'),
(1,57,'2026-07-14 13:17:12'),
(2,1,'2026-07-23 08:58:17'),
(2,2,'2026-07-23 08:58:17'),
(2,3,'2026-07-23 08:58:17'),
(2,4,'2026-07-23 08:58:17'),
(2,8,'2026-07-23 08:58:17'),
(2,14,'2026-07-23 08:58:17'),
(2,17,'2026-07-23 08:58:17'),
(2,18,'2026-07-23 08:58:17'),
(2,19,'2026-07-23 08:58:17'),
(2,20,'2026-07-23 08:58:17'),
(2,21,'2026-07-23 08:58:17'),
(2,22,'2026-07-23 08:58:17'),
(2,26,'2026-07-23 08:58:17'),
(2,30,'2026-07-23 08:58:17'),
(2,34,'2026-07-23 08:58:17'),
(2,54,'2026-07-23 08:58:17'),
(3,1,'2026-07-14 13:17:12'),
(3,4,'2026-07-14 13:17:12'),
(3,5,'2026-07-14 13:17:12'),
(3,6,'2026-07-14 13:17:12'),
(3,7,'2026-07-14 13:17:12'),
(3,8,'2026-07-14 13:17:12'),
(3,17,'2026-07-14 13:17:12'),
(3,18,'2026-07-14 13:17:12'),
(3,19,'2026-07-14 13:17:12'),
(3,20,'2026-07-14 13:17:12'),
(3,21,'2026-07-14 13:17:12'),
(3,26,'2026-07-14 13:17:12'),
(3,27,'2026-07-14 13:17:12'),
(3,28,'2026-07-14 13:17:12'),
(3,29,'2026-07-14 13:17:12'),
(3,30,'2026-07-14 13:17:12'),
(3,31,'2026-07-14 13:17:12'),
(3,32,'2026-07-14 13:17:12'),
(3,33,'2026-07-14 13:17:12'),
(3,38,'2026-07-14 13:17:12'),
(3,39,'2026-07-14 13:17:12'),
(3,40,'2026-07-14 13:17:12'),
(3,45,'2026-07-14 13:17:12'),
(3,46,'2026-07-14 13:17:12'),
(3,47,'2026-07-14 13:17:12'),
(4,1,'2026-07-14 13:17:12'),
(4,2,'2026-07-14 13:17:12'),
(4,3,'2026-07-14 13:17:12'),
(4,9,'2026-07-14 13:17:12'),
(4,10,'2026-07-14 13:17:12'),
(4,11,'2026-07-14 13:17:12'),
(4,12,'2026-07-14 13:17:12'),
(4,13,'2026-07-14 13:17:12'),
(4,14,'2026-07-14 13:17:12'),
(4,15,'2026-07-14 13:17:12'),
(4,16,'2026-07-14 13:17:12'),
(4,34,'2026-07-14 13:17:12'),
(4,54,'2026-07-14 13:17:12'),
(5,1,'2026-07-14 13:17:12'),
(5,4,'2026-07-14 13:17:12'),
(5,17,'2026-07-14 13:17:12'),
(5,34,'2026-07-14 13:17:12'),
(5,35,'2026-07-14 13:17:12'),
(5,36,'2026-07-14 13:17:12'),
(5,54,'2026-07-14 13:17:12'),
(6,1,'2026-07-14 13:17:12'),
(6,38,'2026-07-14 13:17:12'),
(6,39,'2026-07-14 13:17:12'),
(6,40,'2026-07-14 13:17:12'),
(6,41,'2026-07-14 13:17:12'),
(6,42,'2026-07-14 13:17:12'),
(6,43,'2026-07-14 13:17:12'),
(6,44,'2026-07-14 13:17:12'),
(6,54,'2026-07-14 13:17:12');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_roles_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'System Administrator','Full system access',1,'2026-07-14 13:17:12'),
(2,'Executive Director','Dashboard, reports, view access',1,'2026-07-14 13:17:12'),
(3,'Fundraising Officer','Manage donors, campaigns, proposals',1,'2026-07-14 13:17:12'),
(4,'Finance Officer','Record donations, verify payments, receipts',1,'2026-07-14 13:17:12'),
(5,'Project Officer','View projects, link grants, record progress',1,'2026-07-14 13:17:12'),
(6,'Communications Officer','Send newsletters, manage communications',1,'2026-07-14 13:17:12');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_group` varchar(50) NOT NULL,
  `setting_label` varchar(200) DEFAULT NULL,
  `setting_type` enum('text','textarea','number','select','password','file','color','boolean') NOT NULL DEFAULT 'text',
  `setting_options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`setting_options`)),
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_key` (`setting_key`),
  KEY `idx_settings_group` (`setting_group`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'org_name','Youth Capacity Building Network','organization','Organization Name','text',NULL,1,'2026-07-14 13:17:13','2026-07-16 08:38:33'),
(2,'org_reg_number','CG123456789','organization','Registration Number','text',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(3,'org_tax_exempt','Tax Exempt - No. TAX-2020-001','organization','Tax Exempt Status','text',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(4,'org_address','45 Liberation Road\r\nAirport Residential Area\r\nWakiso, Uganda','organization','Address','textarea',NULL,1,'2026-07-14 13:17:13','2026-07-18 09:51:30'),
(5,'org_phone','+233 302 123 456','organization','Phone','text',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(6,'org_email','info@ycbn.org','organization','Email','text',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(7,'org_website','https://ycbn.org','organization','Website','text',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(8,'org_mission','To empower young people in Africa through education, skills development, and economic opportunities.','organization','Mission Statement','textarea',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(9,'org_vision','An Africa where every young person has access to quality education and meaningful employment.','organization','Vision Statement','textarea',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(10,'currency_default','USD','financial','Default Currency','select','[\"USD\",\"GHS\",\"EUR\",\"GBP\",\"NGN\"]',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(11,'currency_symbol_position','before','financial','Currency Symbol Position','select','[\"before\",\"after\"]',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(12,'thousand_separator',',','financial','Thousand Separator','select','[\",\",\".\",\" \"]',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(13,'decimal_separator','.','financial','Decimal Separator','select','[\".\",\",\"]',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(14,'financial_year_start','january','financial','Financial Year Start','select','[\"january\",\"april\",\"july\",\"october\"]',1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(15,'smtp_host','smtp.gmail.com','email','SMTP Host','text',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(16,'smtp_port','587','email','SMTP Port','number',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(17,'smtp_username','notifications@ycbn.org','email','SMTP Username','text',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(18,'smtp_password','','email','SMTP Password','password',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(19,'sender_name','YCBN Donor Management','email','Sender Name','text',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(20,'sender_email','noreply@ycbn.org','email','Sender Email','text',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(21,'email_signature','<p>Best regards,<br><strong>Youth Capacity Builders Network</strong><br>45 Liberation Road, Accra, Ghana<br>Tel: +233 302 123 456<br>www.ycbn.org</p>','email','Email Signature','textarea',NULL,1,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(22,'pwd_min_length','8','security','Minimum Password Length','number',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(23,'pwd_require_uppercase','1','security','Require Uppercase','boolean',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(24,'pwd_require_lowercase','1','security','Require Lowercase','boolean',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(25,'pwd_require_numbers','1','security','Require Numbers','boolean',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(26,'pwd_require_special','1','security','Require Special Characters','boolean',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(27,'pwd_max_attempts','5','security','Maximum Login Attempts','number',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(28,'pwd_lockout_duration','30','security','Lockout Duration (minutes)','number',NULL,0,'2026-07-14 13:17:13','2026-07-14 13:17:13'),
(29,'app_theme','dark','appearance','Theme Mode','select','[\"dark\",\"light\",\"system\"]',1,'2026-07-16 09:25:29','2026-07-18 09:52:33'),
(30,'app_accent','gold','appearance','Accent Color','select','[\"gold\",\"blue\",\"green\",\"purple\",\"red\",\"orange\"]',1,'2026-07-16 09:25:29','2026-07-16 09:25:29'),
(31,'sidebar_style','default','appearance','Sidebar Style','select','[\"default\",\"compact\",\"expanded\"]',1,'2026-07-16 09:25:29','2026-07-16 09:25:29');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(10) unsigned NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `login_attempts` int(10) unsigned NOT NULL DEFAULT 0,
  `last_login` datetime DEFAULT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `idx_users_role` (`role_id`),
  KEY `idx_users_active` (`is_active`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'System Administrator','info@ycbn.org','+233201234567','$argon2id$v=19$m=65536,t=4,p=3$YjAyRWdlZlIvaTJsZ1JqdA$UzrKyQRuRxr6hcxmJ4DSY8vK9a9NAUmcUuQE3Mpae4c',1,NULL,1,0,0,'2026-07-23 11:57:13','2026-07-14 16:17:12','2026-07-14 13:17:12','2026-07-23 08:57:13'),
(2,'Kwame Asante','director@ycbn.org','+233202345678','$argon2id$v=19$m=65536,t=4,p=3$NjdUSE51Q3hLN2JLZ25LaQ$oqPLkOf4Lbdys1g8P9jew/fuM+DxlgvhHvgR34Vwr7I',2,NULL,1,0,0,'2026-07-17 14:35:01',NULL,'2026-07-14 13:17:12','2026-07-17 11:35:01'),
(3,'Abena Mensah','fundraising@ycbn.org','+233203456789','$argon2id$v=19$m=65536,t=4,p=3$bnouR1lMZ2ZUQzFiZldUSA$mmEzFx6jC4AfSZqyATNEOKBcf2R5tofkwS81YG0g8sU',3,NULL,1,0,0,'2026-07-17 14:34:03',NULL,'2026-07-14 13:17:12','2026-07-17 11:34:03'),
(4,'Kofi Owusu','finance@ycbn.org','+233204567890','$argon2id$v=19$m=65536,t=4,p=3$SjRldDR3VHhWRmJDZHVpYg$6otq4C2EV6SRAhYlRd92ZTUmPTQVXHPkPSWFtnnwqqA',4,NULL,1,0,0,'2026-07-17 14:35:45',NULL,'2026-07-14 13:17:12','2026-07-17 11:35:45'),
(5,'Ama Darko','projects@ycbn.org','+233205678901','$argon2id$v=19$m=65536,t=4,p=3$ZHZJTUxzSjdPaGFXcVlGMQ$E/IEfOlUTIpSMHLCbN18SWKEhqNEbheBniu+Xd+6XmY',5,NULL,1,0,0,'2026-07-17 14:30:47',NULL,'2026-07-14 13:17:12','2026-07-17 11:30:47'),
(6,'Yaw Appiah','comms@ycbn.org','+233206789012','$argon2id$v=19$m=65536,t=4,p=3$LkhaL1dlc29qclNwQjIzOA$jWuPibSrjhHdCP6dCZo3SlqzVpQDZtUEI6K3ZmBgII0',6,NULL,1,0,0,'2026-07-17 14:36:47',NULL,'2026-07-14 13:17:12','2026-07-17 11:36:47');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-07-23 12:01:21
