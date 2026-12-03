-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: esports_tournament
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tournament_id` bigint(20) unsigned NOT NULL,
  `organizer_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_tournament_id_foreign` (`tournament_id`),
  KEY `announcements_organizer_id_foreign` (`organizer_id`),
  CONSTRAINT `announcements_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `announcements_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `games`
--

DROP TABLE IF EXISTS `games`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `games` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `scoring_type` enum('bracket','points') NOT NULL,
  `win_placement_points` int(10) unsigned DEFAULT NULL,
  `team_size` int(10) unsigned NOT NULL,
  `icon_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `games_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `games`
--

LOCK TABLES `games` WRITE;
/*!40000 ALTER TABLE `games` DISABLE KEYS */;
INSERT INTO `games` VALUES (1,'Mobile Legends: Bang Bang','mobile-legends-bang-bang','bracket',NULL,5,NULL,'2026-11-25 02:41:57','2026-11-25 02:41:57'),(2,'Valorant','valorant','bracket',NULL,5,NULL,'2026-11-25 02:41:57','2026-11-25 02:41:57'),(3,'Free Fire','free-fire','points',12,4,NULL,'2026-11-25 02:41:57','2026-11-25 02:41:57'),(4,'PUBG Mobile','pubg-mobile','points',10,4,NULL,'2026-11-25 02:41:57','2026-11-25 02:41:57');
/*!40000 ALTER TABLE `games` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `matches`
--

DROP TABLE IF EXISTS `matches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `matches` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tournament_id` bigint(20) unsigned NOT NULL,
  `round_name` varchar(255) NOT NULL,
  `match_number` int(10) unsigned NOT NULL DEFAULT 1,
  `team_a_id` bigint(20) unsigned DEFAULT NULL,
  `team_a_source_match_id` bigint(20) unsigned DEFAULT NULL,
  `team_b_id` bigint(20) unsigned DEFAULT NULL,
  `team_b_source_match_id` bigint(20) unsigned DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `score_a` int(10) unsigned NOT NULL DEFAULT 0,
  `score_b` int(10) unsigned NOT NULL DEFAULT 0,
  `winner_team_id` bigint(20) unsigned DEFAULT NULL,
  `status` enum('scheduled','completed') NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `matches_tournament_id_foreign` (`tournament_id`),
  KEY `matches_team_a_id_foreign` (`team_a_id`),
  KEY `matches_team_b_id_foreign` (`team_b_id`),
  KEY `matches_winner_team_id_foreign` (`winner_team_id`),
  KEY `matches_team_a_source_match_id_foreign` (`team_a_source_match_id`),
  KEY `matches_team_b_source_match_id_foreign` (`team_b_source_match_id`),
  CONSTRAINT `matches_team_a_id_foreign` FOREIGN KEY (`team_a_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL,
  CONSTRAINT `matches_team_a_source_match_id_foreign` FOREIGN KEY (`team_a_source_match_id`) REFERENCES `matches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `matches_team_b_id_foreign` FOREIGN KEY (`team_b_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL,
  CONSTRAINT `matches_team_b_source_match_id_foreign` FOREIGN KEY (`team_b_source_match_id`) REFERENCES `matches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `matches_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `matches_winner_team_id_foreign` FOREIGN KEY (`winner_team_id`) REFERENCES `teams` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `matches`
--

LOCK TABLES `matches` WRITE;
/*!40000 ALTER TABLE `matches` DISABLE KEYS */;
/*!40000 ALTER TABLE `matches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_25_000001_create_games_table',1),(5,'2026_11_25_000002_create_tournaments_table',1),(6,'2026_11_25_000003_create_teams_table',1),(7,'2026_11_25_000004_create_registrations_table',1),(8,'2026_11_25_000005_create_matches_table',1),(9,'2026_11_25_000006_create_round_scores_table',1),(10,'2026_11_25_000007_create_registration_logs_table',1),(11,'2026_11_25_000008_create_announcements_table',1),(12,'2026_11_27_000001_create_notifications_table',2),(13,'2026_11_26_183616_add_expired_status_to_registrations_table',3),(14,'2026_11_27_000002_add_registration_schedule_and_roster_settings',4),(15,'2026_11_29_000001_add_source_match_slots_to_matches_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES ('2abc1da3-03dd-458e-821e-d8334cc59657','App\\Notifications\\TournamentUpdateNotification','App\\Models\\User',6,'{\"event\":\"expired\",\"registration_id\":2,\"invoice_code\":\"MT-LB5ZPQAQ3I\",\"tournament\":\"Mobile Legend Premiere League\",\"reason\":null,\"url\":\"http:\\/\\/127.0.0.1:8000\\/captain\\/payments?registration=2\"}','2026-11-26 20:27:56','2026-11-26 20:21:58','2026-11-26 20:27:56'),('2d984986-1357-4386-8d17-494e4c4fba5d','App\\Notifications\\TournamentUpdateNotification','App\\Models\\User',6,'{\"event\":\"approved\",\"registration_id\":3,\"invoice_code\":\"MT-ESE8NEYAH2\",\"tournament\":\"Valorant Rush day\",\"reason\":null,\"url\":\"http:\\/\\/127.0.0.1:8000\\/captain\\/payments?registration=3\"}','2026-11-26 21:05:07','2026-11-26 21:04:33','2026-11-26 21:05:07'),('49ddb020-869f-40a9-a5c9-416657018dc6','App\\Notifications\\TournamentUpdateNotification','App\\Models\\User',6,'{\"event\":\"approved\",\"registration_id\":1,\"invoice_code\":\"MT-NLB5VWYTOO\",\"tournament\":\"Garena Youth Championship\",\"reason\":null,\"url\":\"http:\\/\\/127.0.0.1:8000\\/captain\\/payments?registration=1\"}','2026-11-26 12:56:20','2026-11-26 12:47:50','2026-11-26 12:56:20'),('5dbc4386-be0b-4ed4-991f-dd94c208c80f','App\\Notifications\\TournamentUpdateNotification','App\\Models\\User',5,'{\"event\":\"proof_uploaded\",\"registration_id\":3,\"invoice_code\":\"MT-ESE8NEYAH2\",\"tournament\":\"Valorant Rush day\",\"reason\":null,\"url\":\"http:\\/\\/127.0.0.1:8000\\/organizer\\/payments?registration=3\"}','2026-11-29 04:09:29','2026-11-26 21:00:37','2026-11-29 04:09:29'),('7394f32e-2ef6-417f-a95b-b06fece2e4c2','App\\Notifications\\TournamentUpdateNotification','App\\Models\\User',6,'{\"event\":\"rejected\",\"registration_id\":3,\"invoice_code\":\"MT-ESE8NEYAH2\",\"tournament\":\"Valorant Rush day\",\"reason\":\"kurang jelas gambarnya\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/captain\\/payments?registration=3\"}','2026-11-29 04:19:49','2026-11-29 04:09:54','2026-11-29 04:19:49'),('9ee69084-1511-42f4-a6ae-636df251502a','App\\Notifications\\TournamentUpdateNotification','App\\Models\\User',6,'{\"event\":\"verification_cancelled\",\"registration_id\":3,\"invoice_code\":\"MT-ESE8NEYAH2\",\"tournament\":\"Valorant Rush day\",\"reason\":null,\"url\":\"http:\\/\\/127.0.0.1:8000\\/captain\\/payments?registration=3\"}','2026-11-29 04:19:39','2026-11-29 04:09:35','2026-11-29 04:19:39'),('bcead583-f5c3-42ab-8901-585f6f77e5c1','App\\Notifications\\TournamentUpdateNotification','App\\Models\\User',5,'{\"event\":\"proof_uploaded\",\"registration_id\":1,\"invoice_code\":\"MT-NLB5VWYTOO\",\"tournament\":\"Garena Youth Championship\",\"reason\":null,\"url\":\"http:\\/\\/127.0.0.1:8000\\/organizer\\/payments?registration=1\"}','2026-11-26 12:48:19','2026-11-26 12:40:10','2026-11-26 12:48:19');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registration_logs`
--

DROP TABLE IF EXISTS `registration_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `registration_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `registration_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `old_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `registration_logs_registration_id_foreign` (`registration_id`),
  KEY `registration_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `registration_logs_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`),
  CONSTRAINT `registration_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registration_logs`
--

LOCK TABLES `registration_logs` WRITE;
/*!40000 ALTER TABLE `registration_logs` DISABLE KEYS */;
INSERT INTO `registration_logs` VALUES (1,1,6,NULL,'unpaid','Pendaftaran dibuat','2026-11-26 12:38:53','2026-11-26 12:38:53'),(2,1,6,'unpaid','pending','Bukti pembayaran diunggah','2026-11-26 12:40:10','2026-11-26 12:40:10'),(3,1,5,'pending','verified',NULL,'2026-11-26 12:47:50','2026-11-26 12:47:50'),(4,2,6,NULL,'unpaid','Pendaftaran dibuat','2026-11-26 12:55:50','2026-11-26 12:55:50'),(5,3,6,NULL,'unpaid','Pendaftaran dibuat','2026-11-26 20:59:56','2026-11-26 20:59:56'),(6,3,6,'unpaid','pending','Bukti pembayaran diunggah','2026-11-26 21:00:37','2026-11-26 21:00:37'),(7,3,5,'pending','verified',NULL,'2026-11-26 21:04:33','2026-11-26 21:04:33'),(8,3,5,'verified','pending','Verifikasi pembayaran dibatalkan oleh Organizer','2026-11-29 04:09:35','2026-11-29 04:09:35'),(9,3,5,'pending','rejected','kurang jelas gambarnya','2026-11-29 04:09:54','2026-11-29 04:09:54');
/*!40000 ALTER TABLE `registration_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registrations`
--

DROP TABLE IF EXISTS `registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `team_id` bigint(20) unsigned NOT NULL,
  `tournament_id` bigint(20) unsigned NOT NULL,
  `invoice_code` varchar(255) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `proof_path` varchar(255) DEFAULT NULL,
  `status` enum('unpaid','pending','verified','rejected','expired') NOT NULL DEFAULT 'unpaid',
  `rejection_note` text DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `slot_released_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registrations_team_id_unique` (`team_id`),
  UNIQUE KEY `registrations_invoice_code_unique` (`invoice_code`),
  KEY `registrations_tournament_id_foreign` (`tournament_id`),
  CONSTRAINT `registrations_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`),
  CONSTRAINT `registrations_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registrations`
--

LOCK TABLES `registrations` WRITE;
/*!40000 ALTER TABLE `registrations` DISABLE KEYS */;
INSERT INTO `registrations` VALUES (1,1,1,'MT-NLB5VWYTOO',200000.00,'payment-proofs/uGe2SxKvUElUsllygJ1FFBYQ1VPNPeBT9aYdR8ao.jpg','verified',NULL,'2026-11-26 12:47:50','2026-11-26 12:38:53','2026-11-26 12:47:50',NULL,NULL),(2,2,2,'MT-LB5ZPQAQ3I',100000.00,NULL,'expired',NULL,NULL,'2026-11-26 12:55:50','2026-11-26 20:21:58','2026-11-26 13:55:50','2026-11-26 20:21:58'),(3,3,3,'MT-ESE8NEYAH2',50000.00,'payment-proofs/44F0wtlijS4iLs7daQq4S1ptTFqMivhN0pdsge0b.png','rejected','kurang jelas gambarnya',NULL,'2026-11-26 20:59:56','2026-11-29 04:09:54',NULL,'2026-11-29 04:09:54');
/*!40000 ALTER TABLE `registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `round_scores`
--

DROP TABLE IF EXISTS `round_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `round_scores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tournament_id` bigint(20) unsigned NOT NULL,
  `team_id` bigint(20) unsigned NOT NULL,
  `round_number` int(10) unsigned NOT NULL,
  `placement_points` int(10) unsigned NOT NULL DEFAULT 0,
  `kill_points` int(10) unsigned NOT NULL DEFAULT 0,
  `total_round_points` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `round_scores_tournament_id_team_id_round_number_unique` (`tournament_id`,`team_id`,`round_number`),
  KEY `round_scores_team_id_foreign` (`team_id`),
  CONSTRAINT `round_scores_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE,
  CONSTRAINT `round_scores_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `round_scores`
--

LOCK TABLES `round_scores` WRITE;
/*!40000 ALTER TABLE `round_scores` DISABLE KEYS */;
/*!40000 ALTER TABLE `round_scores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('1um0mySDOEkH3ioDEciFFPz9mlvmKfwWGZdNqv3T',5,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQk43R3lCcUI4d1ZGc1NQS2RTMnEzajFSOHI1blhGSFk1VGdXS1p2RSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9vcmdhbml6ZXIvdG91cm5hbWVudHMvMS9lZGl0IjtzOjU6InJvdXRlIjtzOjI2OiJvcmdhbml6ZXIudG91cm5hbWVudHMuZWRpdCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjU7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImM3Mjg3Mzg3YThiYTRlY2ExNzk5NmJlOGQzM2M4MjFkY2FmOTM1MjUyZTY5ZjY2ODA2ZmE1YmMzYmU4ZjNlMWEiO30=',1796221870);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_players`
--

DROP TABLE IF EXISTS `team_players`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `team_players` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `team_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `nickname` varchar(255) NOT NULL,
  `role` varchar(80) NOT NULL,
  `player_type` enum('starter','reserve') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `team_players_team_id_player_type_index` (`team_id`,`player_type`),
  CONSTRAINT `team_players_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_players`
--

LOCK TABLES `team_players` WRITE;
/*!40000 ALTER TABLE `team_players` DISABLE KEYS */;
INSERT INTO `team_players` VALUES (1,3,'jojo','22','you','starter','2026-11-26 20:59:56','2026-11-26 20:59:56'),(2,3,'jojo','33','you','starter','2026-11-26 20:59:56','2026-11-26 20:59:56'),(3,3,'jojo','44','you','starter','2026-11-26 20:59:56','2026-11-26 20:59:56'),(4,3,'jojo','55','you','starter','2026-11-26 20:59:56','2026-11-26 20:59:56'),(5,3,'jojo','66','you','starter','2026-11-26 20:59:56','2026-11-26 20:59:56');
/*!40000 ALTER TABLE `team_players` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teams`
--

DROP TABLE IF EXISTS `teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `teams` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `captain_id` bigint(20) unsigned NOT NULL,
  `tournament_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `tag` varchar(255) NOT NULL,
  `contact_phone` varchar(255) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `roster` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `teams_tournament_id_foreign` (`tournament_id`),
  KEY `teams_captain_id_index` (`captain_id`),
  CONSTRAINT `teams_captain_id_foreign` FOREIGN KEY (`captain_id`) REFERENCES `users` (`id`),
  CONSTRAINT `teams_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teams`
--

LOCK TABLES `teams` WRITE;
/*!40000 ALTER TABLE `teams` DISABLE KEYS */;
INSERT INTO `teams` VALUES (1,6,1,'bajaj bajuri','qoqo','qoqo',NULL,'qwwe','2026-11-26 12:38:53','2026-11-26 12:38:53'),(2,6,2,'bajaj bajuri','qoqo','qoqo',NULL,'dAD','2026-11-26 12:55:50','2026-11-26 12:55:50'),(3,6,3,'bajaj bajuri','qoqo','qoqo',NULL,'22\n33\n44\n55\n66','2026-11-26 20:59:56','2026-11-26 20:59:56');
/*!40000 ALTER TABLE `teams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tournaments`
--

DROP TABLE IF EXISTS `tournaments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tournaments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `organizer_id` bigint(20) unsigned NOT NULL,
  `game_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `poster_path` varchar(255) DEFAULT NULL,
  `qris_path` varchar(255) DEFAULT NULL,
  `payment_notes` text DEFAULT NULL,
  `entry_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `prize_pool` decimal(12,2) NOT NULL DEFAULT 0.00,
  `max_slots` int(10) unsigned NOT NULL,
  `remaining_slots` int(10) unsigned NOT NULL,
  `start_date` datetime NOT NULL,
  `status` enum('open','closed','ongoing','finished') NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `closed_by_capacity` tinyint(1) NOT NULL DEFAULT 0,
  `core_players_per_team` int(10) unsigned NOT NULL DEFAULT 1,
  `max_substitutes_per_team` int(10) unsigned NOT NULL DEFAULT 0,
  `open_registration_at` datetime DEFAULT NULL,
  `close_registration_at` datetime DEFAULT NULL,
  `closed_by_schedule` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tournaments_slug_unique` (`slug`),
  KEY `tournaments_organizer_id_foreign` (`organizer_id`),
  KEY `tournaments_game_id_foreign` (`game_id`),
  CONSTRAINT `tournaments_game_id_foreign` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tournaments_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tournaments`
--

LOCK TABLES `tournaments` WRITE;
/*!40000 ALTER TABLE `tournaments` DISABLE KEYS */;
INSERT INTO `tournaments` VALUES (1,5,3,'Garena Youth Championship','garena-youth-championship','Daftarkan sekolah atau kampusmu, untuk menjadi rajanya anak sekolahan\r\nOpen Registrasion : 21 November 2026 - 27 November 2026','tournaments/H9wjXXuAofayNmUenDY7kuAH9jGL67M2oQpTmls4.jpg','tournaments/dHdPu5QL01vXCBwYXUqGtxnhPD6XZFll31XsdHgz.png','Cepat dibayar ya',200000.00,10000000.00,5,4,'2026-11-30 08:41:00','open','2026-11-26 12:36:31','2026-11-29 14:46:45',0,4,0,'2026-11-26 19:36:00','2026-11-29 23:45:00',0),(2,5,1,'Mobile Legend Premiere League','mobile-legend-premiere-league',NULL,'tournaments/4DzJB9tiRX851PVJ1l6w9c3AHGoJ6kujIsR1sA1x.jpg','tournaments/paBiP8H7ibJOoKKotOyNsx5SSSZrbWqUbPdaMfHs.png',NULL,100000.00,10000000.00,12,12,'2026-11-27 02:55:00','ongoing','2026-11-26 12:55:19','2026-11-29 12:58:35',0,5,0,'2026-11-26 19:55:19','2026-11-27 02:55:00',1),(3,5,2,'Valorant Rush day','valorant-rush-day','Daftarkan timmu menjadi tim yang terbaik di valorant rush day','tournaments/hm41drQUrYdOD7EsEyIANIWtujhLW4ynM1LNvJ0q.jpg','tournaments/7CLKtNMBEXjWzlqfT2VAKuSiy91gGYwkYi3jMa1I.jpg',NULL,50000.00,5000000.00,14,14,'2026-11-30 18:16:00','closed','2026-11-26 20:56:45','2026-11-29 14:44:04',0,5,2,'2026-11-27 00:00:00','2026-11-29 00:00:00',1);
/*!40000 ALTER TABLE `tournaments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('captain','organizer') NOT NULL DEFAULT 'captain',
  `phone` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (5,'Organizer MyTournament','organizer@mytournament.test',NULL,'$2y$12$RpM26/drwkYuVPqTPrsQBOkj19GrlQlGB/FwFC16w4hK8n9s1OPqe','organizer','081234567890','POneUcXOTgYszTmMhv5UX6hk4Ofc8nKGOXmvc0AIaLDH2KgbOqDh4okufD1E','2026-11-25 03:02:47','2026-11-25 03:02:47'),(6,'Irtadho zainul falah','irtadhozainulfalah@gmail.com',NULL,'$2y$12$5cR3aoH7J0NzSfR9nC6XYeOBq5EjQoAvDuW5ZD.fmOYmiR3IQOFwK','captain','087863451944','lDehf2KE1AU3B5DkTgTsRr3Ed7FMZcqEe1w1UdsfAoyxxyC7KitNngRJypZK','2026-11-25 03:05:54','2026-11-25 03:05:54'),(27,'faza razel','zafarzell@gmail.com',NULL,'$2y$12$OuPFxCsztVQsNkX5/CCibOaQ.PPZP4PORZ3j1k06k8DK6OYfVpXHm','captain','997977',NULL,'2026-12-02 12:22:46','2026-12-02 12:22:46');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-02 22:48:42
