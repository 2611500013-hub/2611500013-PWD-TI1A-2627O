-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_pwd_2611500013
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `db_pwd_2611500013`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_pwd_2611500013` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_pwd_2611500013`;

--
-- Table structure for table `tbl_db_2611500013`
--

DROP TABLE IF EXISTS `tbl_db_2611500013`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_db_2611500013` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_db_2611500013`
--

LOCK TABLES `tbl_db_2611500013` WRITE;
/*!40000 ALTER TABLE `tbl_db_2611500013` DISABLE KEYS */;
INSERT INTO `tbl_db_2611500013` VALUES (1,'Andi','andi@example.com',2,'2026-11-15','pertanyaan','HTML, CSS','TI','Saya ingin belajar pemrograman web.'),(2,'RickoFerdian','rickoferdian2@gmail.com',1,'2026-11-16','saran','HTML','TI','Test123'),(3,'RickoFerdian','rickoferdian2@gmail.com',1,'2026-11-29','pertanyaan','HTML','TI','aaaa'),(4,'RickoFerdian','rickoferdian2@gmail.com',1,'2026-11-29','pertanyaan','HTML','TI','aaaaaaa');
/*!40000 ALTER TABLE `tbl_db_2611500013` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_kontak_2611500013`
--

DROP TABLE IF EXISTS `tbl_kontak_2611500013`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_kontak_2611500013` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nim` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `minat` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kontak_2611500013_nim` (`nim`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_kontak_2611500013`
--

LOCK TABLES `tbl_kontak_2611500013` WRITE;
/*!40000 ALTER TABLE `tbl_kontak_2611500013` DISABLE KEYS */;
INSERT INTO `tbl_kontak_2611500013` VALUES (0,'000002611500001','Andi','andi@example.com',2,'2026-11-15','pertanyaan','HTML, CSS','TI','Saya ingin belajar pemrograman web.'),(1,'000002611500013','Ricko Ferdian','2611500013@atmaluhur.ac.id',3,'2026-12-20','pertanyaan','HTML, CSS','SI','Pengujian valid Pertemuan 12');
/*!40000 ALTER TABLE `tbl_kontak_2611500013` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 20:03:19
