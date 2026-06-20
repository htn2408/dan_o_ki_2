-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: localhost    Database: jobfinder
-- ------------------------------------------------------
-- Server version	8.0.43

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `job_id` int NOT NULL,
  `seeker_user_id` int DEFAULT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `cv_path` varchar(255) NOT NULL,
  `cover_letter` text,
  `interviewed` tinyint(1) NOT NULL DEFAULT '0',
  `interviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `job_id` (`job_id`),
  KEY `seeker_user_id` (`seeker_user_id`),
  CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`seeker_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` VALUES (1,12,17,'HA TUAN ANH','vajzay@gmail.com','t','uploads/cv/H_NG_D_N_C_I_T_LIGHTSHOT_1758284559.docx','t',0,NULL,'2025-09-19 12:22:39');
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (3,'Finance'),(5,'Government & Public Sector'),(4,'Healthcare'),(1,'IT & Software'),(2,'Marketing');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `companies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
INSERT INTO `companies` VALUES (1,'Acme Tech','San Francisco, USA','https://acmetech.example.com'),(2,'Blue Marketing','New York, USA','https://bluemkt.example.com'),(3,'FinPro','London, UK','https://finpro.example.com');
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'HA TUAN ANH','thehieu1506@gmail.com','cờ lê đây','123','2025-09-19 12:18:56');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `feedback` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `rating` tinyint NOT NULL,
  `message` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `feedback_chk_1` CHECK ((`rating` between 1 and 5))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

LOCK TABLES `feedback` WRITE;
/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
INSERT INTO `feedback` VALUES (1,NULL,1,'ttt','2025-09-17 17:23:24'),(2,NULL,2,'hello','2025-09-19 12:09:54'),(3,NULL,4,'rrr','2025-09-19 12:13:24');
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `company_id` int NOT NULL,
  `category_id` int NOT NULL,
  `posted_by_user_id` int DEFAULT NULL,
  `location` varchar(150) NOT NULL,
  `salary_min` int DEFAULT NULL,
  `salary_max` int DEFAULT NULL,
  `experience_level` enum('intern','junior','mid','senior','lead') NOT NULL,
  `job_type` enum('full-time','part-time','internship','contract') NOT NULL,
  `is_remote` tinyint(1) NOT NULL DEFAULT '0',
  `skills` text,
  `perks` text,
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `category_id` (`category_id`),
  KEY `fk_jobs_posted_by` (`posted_by_user_id`),
  CONSTRAINT `fk_jobs_posted_by` FOREIGN KEY (`posted_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jobs_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
INSERT INTO `jobs` VALUES (1,'Frontend Developer','Build responsive UIs with HTML, CSS, JavaScript, React.',1,1,NULL,'Remote',1200,1800,'junior','full-time',1,'HTML,CSS,JavaScript,React','Health Insurance, Remote Stipend','2025-10-15','2025-09-15 12:14:50'),(2,'Digital Marketing Specialist','Plan and execute campaigns across social and search.',2,2,NULL,'New York, USA',1000,1600,'mid','full-time',0,'SEO,SEM,Analytics,Content','Gym membership, Bonus','2025-10-30','2025-09-15 12:14:50'),(3,'Financial Analyst','Forecasting, financial modeling, reporting for stakeholders.',3,3,NULL,'London, UK',1500,2300,'senior','contract',0,'Excel,PowerBI,Modeling,GAAP/IFRS','Flexible hours','2025-10-05','2025-09-15 12:14:50'),(4,'IT & Software Intern #1','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',2,1,NULL,'Remote',841,1221,'intern','part-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-15','2025-09-15 12:38:06'),(5,'Government & Public Sector Junior #2','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',1,5,NULL,'Berlin, DE',1543,2431,'junior','part-time',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-03','2025-09-15 12:38:06'),(6,'Government & Public Sector Senior #3','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',1,5,NULL,'Remote',2126,2427,'senior','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-02','2025-09-15 12:38:06'),(7,'Finance Junior #4','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',3,3,NULL,'Remote',1597,2127,'junior','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-15','2025-09-15 12:38:06'),(8,'Healthcare Senior #5','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Remote',1707,2763,'senior','part-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-09','2025-09-15 12:38:06'),(9,'Finance Lead #6','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',3,3,NULL,'Remote',1057,2368,'lead','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-21','2025-09-15 12:38:06'),(10,'Finance Intern #7','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',1,3,NULL,'San Francisco, USA',2482,3134,'intern','part-time',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-23','2025-09-15 12:38:06'),(11,'IT & Software Senior #8','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',2,1,NULL,'Remote',887,1756,'senior','part-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-11','2025-09-15 12:38:06'),(12,'Finance Intern #9','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',2,3,NULL,'Ho Chi Minh City, VN',1092,1418,'intern','internship',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-15','2025-09-15 12:38:06'),(13,'Marketing Lead #10','Auto-generated job: working on Marketing tasks. Responsibilities include collaboration, implementation, and documentation.',2,2,NULL,'Ho Chi Minh City, VN',1739,2564,'lead','contract',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-10','2025-09-15 12:38:06'),(14,'Healthcare Lead #11','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',2,4,NULL,'Remote',2278,3059,'lead','full-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-27','2025-09-15 12:38:06'),(15,'IT & Software Junior #12','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',3,1,NULL,'Remote',1173,2278,'junior','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-14','2025-09-15 12:38:06'),(16,'Finance Lead #13','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',1,3,NULL,'Remote',2322,3457,'lead','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-22','2025-09-15 12:38:06'),(17,'Healthcare Senior #14','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',1,4,NULL,'Hanoi, VN',2285,2785,'senior','contract',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-14','2025-09-15 12:38:06'),(18,'Healthcare Senior #15','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Remote',2332,2566,'senior','full-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-09-30','2025-09-15 12:38:06'),(19,'IT & Software Junior #16','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',2,1,NULL,'Remote',1595,2956,'junior','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-07','2025-09-15 12:38:06'),(20,'IT & Software Senior #17','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',2,1,NULL,'Remote',898,1754,'senior','full-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-20','2025-09-15 12:38:06'),(21,'Government & Public Sector Lead #18','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',1,5,NULL,'Hanoi, VN',1722,2655,'lead','contract',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-02','2025-09-15 12:38:06'),(22,'Finance Junior #19','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',3,3,NULL,'Remote',1708,2538,'junior','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-29','2025-09-15 12:38:06'),(23,'Finance Junior #20','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',2,3,NULL,'Remote',1325,2820,'junior','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-20','2025-09-15 12:38:06'),(24,'IT & Software Junior #21','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',1,1,NULL,'Ho Chi Minh City, VN',1350,2020,'junior','internship',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-07','2025-09-15 12:38:06'),(25,'Finance Senior #22','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',2,3,NULL,'Remote',2192,3271,'senior','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-06','2025-09-15 12:38:06'),(26,'Marketing Intern #23','Auto-generated job: working on Marketing tasks. Responsibilities include collaboration, implementation, and documentation.',3,2,NULL,'New York, USA',2362,3302,'intern','full-time',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-28','2025-09-15 12:38:06'),(27,'Healthcare Lead #24','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Remote',2171,2615,'lead','part-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-30','2025-09-15 12:38:06'),(28,'Finance Mid #25','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',1,3,NULL,'Berlin, DE',1344,2184,'mid','internship',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-12','2025-09-15 12:38:06'),(29,'IT & Software Mid #26','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',1,1,NULL,'Berlin, DE',2456,3244,'mid','internship',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-28','2025-09-15 12:38:06'),(30,'Healthcare Lead #27','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',1,4,NULL,'Remote',1511,2951,'lead','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-28','2025-09-15 12:38:06'),(31,'Government & Public Sector Intern #28','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',1,5,NULL,'Remote',1652,2220,'intern','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-11','2025-09-15 12:38:06'),(32,'IT & Software Lead #29','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',3,1,NULL,'Remote',1539,2209,'lead','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-10','2025-09-15 12:38:06'),(33,'Healthcare Lead #30','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',2,4,NULL,'Remote',1699,3103,'lead','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-08','2025-09-15 12:38:06'),(34,'Marketing Lead #31','Auto-generated job: working on Marketing tasks. Responsibilities include collaboration, implementation, and documentation.',2,2,NULL,'Remote',2091,2381,'lead','part-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-14','2025-09-15 12:38:06'),(35,'Government & Public Sector Senior #32','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',1,5,NULL,'Remote',819,1529,'senior','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-22','2025-09-15 12:38:06'),(36,'Government & Public Sector Senior #33','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',2,5,NULL,'Remote',1165,2502,'senior','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-11','2025-09-15 12:38:06'),(37,'IT & Software Mid #34','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',1,1,NULL,'Remote',1545,2519,'mid','part-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-04','2025-09-15 12:38:06'),(38,'Government & Public Sector Senior #35','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',2,5,NULL,'Remote',883,1718,'senior','full-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-01','2025-09-15 12:38:06'),(39,'Healthcare Senior #36','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Remote',2253,3354,'senior','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-03','2025-09-15 12:38:06'),(40,'IT & Software Mid #37','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',1,1,NULL,'Remote',2484,3071,'mid','full-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-06','2025-09-15 12:38:06'),(41,'Marketing Lead #38','Auto-generated job: working on Marketing tasks. Responsibilities include collaboration, implementation, and documentation.',3,2,NULL,'Berlin, DE',1022,1453,'lead','part-time',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-15','2025-09-15 12:38:06'),(42,'Government & Public Sector Junior #39','Auto-generated job: working on Government & Public Sector tasks. Responsibilities include collaboration, implementation, and documentation.',3,5,NULL,'Remote',1817,2256,'junior','part-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-11','2025-09-15 12:38:06'),(43,'IT & Software Lead #40','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',2,1,NULL,'Remote',2152,2460,'lead','full-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-11','2025-09-15 12:38:06'),(44,'Healthcare Intern #41','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Remote',1472,1990,'intern','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-06','2025-09-15 12:38:06'),(45,'IT & Software Lead #42','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',2,1,NULL,'San Francisco, USA',1814,2051,'lead','internship',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-12-12','2025-09-15 12:38:06'),(46,'Healthcare Intern #43','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Remote',1859,2214,'intern','contract',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-03','2025-09-15 12:38:06'),(47,'IT & Software Lead #44','Auto-generated job: working on IT & Software tasks. Responsibilities include collaboration, implementation, and documentation.',2,1,NULL,'Remote',992,1653,'lead','internship',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-20','2025-09-15 12:38:06'),(48,'Finance Intern #45','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',2,3,NULL,'Remote',2265,3394,'intern','full-time',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-20','2025-09-15 12:38:06'),(49,'Healthcare Junior #46','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Remote',2135,2633,'junior','internship',1,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-18','2025-09-15 12:38:06'),(50,'Healthcare Lead #47','Auto-generated job: working on Healthcare tasks. Responsibilities include collaboration, implementation, and documentation.',3,4,NULL,'Berlin, DE',2026,2970,'lead','part-time',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-05','2025-09-15 12:38:06'),(51,'Marketing Junior #48','Auto-generated job: working on Marketing tasks. Responsibilities include collaboration, implementation, and documentation.',3,2,NULL,'Remote',1661,2631,'junior','contract',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-16','2025-09-15 12:38:06'),(52,'Finance Intern #49','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',2,3,NULL,'New York, USA',1554,2650,'intern','contract',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-11-28','2025-09-15 12:38:06'),(53,'Finance Mid #50','Auto-generated job: working on Finance tasks. Responsibilities include collaboration, implementation, and documentation.',1,3,NULL,'Berlin, DE',1003,2418,'mid','internship',0,'Teamwork,Communication,Problem Solving','Health Insurance,Flexible Hours','2025-10-25','2025-09-15 12:38:06'),(54,'rrr','tttt',1,3,16,'tttt',2222,3333,'intern','full-time',1,'ttt','tttt','2025-09-17','2025-09-19 12:40:13');
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','employer','seeker') NOT NULL DEFAULT 'seeker',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (14,'admin','admin@jobfinder.com','123456','admin'),(15,'user1','user1@jobfinder.com','123456','seeker'),(16,'user2','user2@jobfinder.com','123456','employer'),(17,'phuong','thehieu1506@gmail.com','123456','seeker'),(18,'hieu','motlanthoivnt@gmail.com','123456','employer'),(19,'phuong1','motlan1thoivnt@gmail.com','123456','seeker');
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

-- Dump completed on 2025-09-19 19:59:53
