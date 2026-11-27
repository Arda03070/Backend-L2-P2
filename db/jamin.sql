-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: jamin
-- ------------------------------------------------------
-- Server version	8.4.7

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
-- Current Database: `jamin`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `jamin` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `jamin`;

--
-- Table structure for table `allergeen`
--

DROP TABLE IF EXISTS `allergeen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `allergeen` (
  `Id` int unsigned NOT NULL AUTO_INCREMENT,
  `Naam` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Omschrijving` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `allergeen`
--

LOCK TABLES `allergeen` WRITE;
/*!40000 ALTER TABLE `allergeen` DISABLE KEYS */;
INSERT INTO `allergeen` VALUES (1,'Gluten','Dit product bevat gluten',_binary '',NULL,'2026-11-27 10:08:45.856681','2026-11-27 10:08:45.856681'),(2,'Gelatine','Dit product bevat gelatine',_binary '',NULL,'2026-11-27 10:08:45.856681','2026-11-27 10:08:45.856681'),(3,'AZO-Kleurstof','Dit product bevat AZO-kleurstoffen',_binary '',NULL,'2026-11-27 10:08:45.856681','2026-11-27 10:08:45.856681'),(4,'Lactose','Dit product bevat lactose',_binary '',NULL,'2026-11-27 10:08:45.856681','2026-11-27 10:08:45.856681'),(5,'Soja','Dit product bevat soja',_binary '',NULL,'2026-11-27 10:08:45.856681','2026-11-27 10:08:45.856681');
/*!40000 ALTER TABLE `allergeen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact`
--

DROP TABLE IF EXISTS `contact`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact` (
  `Id` int unsigned NOT NULL AUTO_INCREMENT,
  `Straat` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Huisnummer` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Postcode` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Stad` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact`
--

LOCK TABLES `contact` WRITE;
/*!40000 ALTER TABLE `contact` DISABLE KEYS */;
INSERT INTO `contact` VALUES (1,'Van Gilslaan','34','1045CB','Hilvarenbeek',_binary '',NULL,'2026-11-27 10:08:45.873023','2026-11-27 10:08:45.873023'),(2,'Den Dolderpad','2','1067RC','Utrecht',_binary '',NULL,'2026-11-27 10:08:45.873023','2026-11-27 10:08:45.873023'),(3,'Fredo Raalteweg','257','1236OP','Nijmegen',_binary '',NULL,'2026-11-27 10:08:45.873023','2026-11-27 10:08:45.873023'),(4,'Bertrand Russellhof','21','2034AP','Den Haag',_binary '',NULL,'2026-11-27 10:08:45.873023','2026-11-27 10:08:45.873023'),(5,'Leon van Bonstraat','213','145XC','Lunteren',_binary '',NULL,'2026-11-27 10:08:45.873023','2026-11-27 10:08:45.873023'),(6,'Bea van Lingenlaan','234','2197FG','Sint Pancras',_binary '',NULL,'2026-11-27 10:08:45.873023','2026-11-27 10:08:45.873023');
/*!40000 ALTER TABLE `contact` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leverancier`
--

DROP TABLE IF EXISTS `leverancier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leverancier` (
  `Id` int unsigned NOT NULL AUTO_INCREMENT,
  `Naam` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ContactPersoon` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `LeverancierNummer` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Mobiel` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ContactId` int unsigned NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  UNIQUE KEY `UC_Leverancier_LeverancierNummer` (`LeverancierNummer`),
  UNIQUE KEY `UC_Leverancier_ContactId` (`ContactId`),
  CONSTRAINT `FK_Leverancier_ContactId_Contact_Id` FOREIGN KEY (`ContactId`) REFERENCES `contact` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leverancier`
--

LOCK TABLES `leverancier` WRITE;
/*!40000 ALTER TABLE `leverancier` DISABLE KEYS */;
INSERT INTO `leverancier` VALUES (1,'Venco','Bert van Linge','L1029384719','06-28493827',1,_binary '',NULL,'2026-11-27 10:08:45.911613','2026-11-27 10:08:45.911613'),(2,'Astra Sweets','Jasper del Monte','L1029284315','06-39398734',2,_binary '',NULL,'2026-11-27 10:08:45.911613','2026-11-27 10:08:45.911613'),(3,'Haribo','Sven Stalman','L1029324748','06-24383291',3,_binary '',NULL,'2026-11-27 10:08:45.911613','2026-11-27 10:08:45.911613'),(4,'Basset','Joyce Stelterberg','L1023845773','06-48293823',4,_binary '',NULL,'2026-11-27 10:08:45.911613','2026-11-27 10:08:45.911613'),(5,'De Bron','Remco Veenstra','L1023857736','06-34291234',5,_binary '',NULL,'2026-11-27 10:08:45.911613','2026-11-27 10:08:45.911613'),(6,'Quality Street','Johan Nooij','L1029234586','06-23458456',6,_binary '',NULL,'2026-11-27 10:08:45.911613','2026-11-27 10:08:45.911613');
/*!40000 ALTER TABLE `leverancier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `magazijn`
--

DROP TABLE IF EXISTS `magazijn`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `magazijn` (
  `Id` int unsigned NOT NULL AUTO_INCREMENT,
  `ProductId` int unsigned NOT NULL,
  `VerpakkingsEenheid` decimal(5,2) NOT NULL,
  `AantalAanwezig` int DEFAULT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  UNIQUE KEY `UC_Magazijn_ProductId` (`ProductId`),
  CONSTRAINT `FK_Magazijn_ProductId_Product_Id` FOREIGN KEY (`ProductId`) REFERENCES `product` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `magazijn`
--

LOCK TABLES `magazijn` WRITE;
/*!40000 ALTER TABLE `magazijn` DISABLE KEYS */;
INSERT INTO `magazijn` VALUES (1,1,5.00,453,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(2,2,2.50,400,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(3,3,5.00,1,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(4,4,1.00,800,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(5,5,3.00,234,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(6,6,2.00,345,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(7,7,1.00,795,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(8,8,10.00,233,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(9,9,2.50,123,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(10,10,3.00,NULL,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(11,11,2.00,367,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(12,12,1.00,467,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443'),(13,13,5.00,20,_binary '',NULL,'2026-11-27 10:08:45.943443','2026-11-27 10:08:45.943443');
/*!40000 ALTER TABLE `magazijn` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product` (
  `Id` int unsigned NOT NULL AUTO_INCREMENT,
  `Naam` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Barcode` char(13) COLLATE utf8mb4_unicode_ci NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  UNIQUE KEY `UC_Product_Barcode` (`Barcode`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
INSERT INTO `product` VALUES (1,'Mintnopjes','8719587231278',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(2,'Schoolkrijt','8719587326713',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(3,'Honingdrop','8719587327836',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(4,'Zure Beren','8719587321441',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(5,'Cola Flesjes','8719587321237',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(6,'Turtles','8719587322245',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(7,'Witte Muizen','8719587328256',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(8,'Reuzen Slangen','8719587325641',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(9,'Zoute Rijen','8719587322739',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(10,'Winegums','8719587327527',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(11,'Drop Munten','8719587322345',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(12,'Kruis Drop','8719587322265',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955'),(13,'Zoute Ruitjes','8719587323256',_binary '',NULL,'2026-11-27 10:08:45.839955','2026-11-27 10:08:45.839955');
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productperallergeen`
--

DROP TABLE IF EXISTS `productperallergeen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productperallergeen` (
  `Id` int unsigned NOT NULL AUTO_INCREMENT,
  `ProductId` int unsigned NOT NULL,
  `AllergeenId` int unsigned NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  UNIQUE KEY `UC_ProductPerAllergeen_ProductId_AllergeenId` (`ProductId`,`AllergeenId`),
  KEY `FK_ProductPerAllergeen_AllergeenId_Allergeen_Id` (`AllergeenId`),
  CONSTRAINT `FK_ProductPerAllergeen_AllergeenId_Allergeen_Id` FOREIGN KEY (`AllergeenId`) REFERENCES `allergeen` (`Id`),
  CONSTRAINT `FK_ProductPerAllergeen_ProductId_Product_Id` FOREIGN KEY (`ProductId`) REFERENCES `product` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productperallergeen`
--

LOCK TABLES `productperallergeen` WRITE;
/*!40000 ALTER TABLE `productperallergeen` DISABLE KEYS */;
INSERT INTO `productperallergeen` VALUES (1,1,2,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(2,1,1,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(3,1,3,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(4,3,4,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(5,6,5,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(6,9,2,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(7,9,5,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(8,10,2,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(9,12,4,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(10,13,1,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(11,13,4,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815'),(12,13,5,_binary '',NULL,'2026-11-27 10:08:45.977815','2026-11-27 10:08:45.977815');
/*!40000 ALTER TABLE `productperallergeen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productperleverancier`
--

DROP TABLE IF EXISTS `productperleverancier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productperleverancier` (
  `Id` int unsigned NOT NULL AUTO_INCREMENT,
  `LeverancierId` int unsigned NOT NULL,
  `ProductId` int unsigned NOT NULL,
  `DatumLevering` date NOT NULL,
  `Aantal` int unsigned NOT NULL,
  `DatumEerstVolgendeLevering` date DEFAULT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  KEY `FK_ProductPerLeverancier_LeverancierId_Leverancier_Id` (`LeverancierId`),
  KEY `FK_ProductPerLeverancier_ProductId_Product_Id` (`ProductId`),
  CONSTRAINT `FK_ProductPerLeverancier_LeverancierId_Leverancier_Id` FOREIGN KEY (`LeverancierId`) REFERENCES `leverancier` (`Id`),
  CONSTRAINT `FK_ProductPerLeverancier_ProductId_Product_Id` FOREIGN KEY (`ProductId`) REFERENCES `product` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productperleverancier`
--

LOCK TABLES `productperleverancier` WRITE;
/*!40000 ALTER TABLE `productperleverancier` DISABLE KEYS */;
INSERT INTO `productperleverancier` VALUES (1,1,1,'2023-04-09',23,'2023-04-16',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(2,1,1,'2023-04-18',21,'2023-04-25',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(3,1,2,'2023-04-09',12,'2023-04-16',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(4,1,3,'2023-04-10',11,'2023-04-17',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(5,2,4,'2023-04-14',16,'2023-04-21',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(6,2,4,'2023-04-21',23,'2023-04-28',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(7,2,5,'2023-04-14',45,'2023-04-21',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(8,2,6,'2023-04-14',30,'2023-04-21',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(9,3,7,'2023-04-12',12,'2023-04-19',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(10,3,7,'2023-04-19',23,'2023-04-26',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(11,3,8,'2023-04-10',12,'2023-04-17',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(12,3,9,'2023-04-11',1,'2023-04-18',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(13,4,10,'2023-04-16',24,'2023-04-30',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(14,5,11,'2023-04-10',47,'2023-04-17',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(15,5,11,'2023-04-19',60,'2023-04-26',_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(16,5,12,'2023-04-11',45,NULL,_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857'),(17,5,13,'2023-04-12',23,NULL,_binary '',NULL,'2026-11-27 10:08:46.018857','2026-11-27 10:08:46.018857');
/*!40000 ALTER TABLE `productperleverancier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`id`),
  UNIQUE KEY `UC_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Manager Jamin','manager@jamin.nl','2026-11-27 09:08:46','$2y$12$eoLdGckzKTNj8QXJZWGAM.SA79a144Ik5CwnrZhR4mQoZiCstP8JK',NULL,'2026-11-27 09:08:46','2026-11-27 09:08:46',_binary '',NULL,'2026-11-27 10:08:46.052293','2026-11-27 10:08:46.052293');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'jamin'
--
/*!50003 DROP PROCEDURE IF EXISTS `sp_GetLeverancierDetails` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetLeverancierDetails`(
    IN pId INT UNSIGNED
)
BEGIN
    SELECT
         l.Id
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
        ,c.Straat
        ,c.Huisnummer
        ,c.Postcode
        ,c.Stad
    FROM Leverancier AS l
    INNER JOIN Contact AS c
        ON c.Id = l.ContactId
    WHERE l.Id = pId;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_GetLeveranciersOverzicht` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_GetLeveranciersOverzicht`(
    IN pLimit INT,
    IN pOffset INT
)
BEGIN
    SELECT
         l.Id
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
    FROM Leverancier AS l
    ORDER BY l.Naam ASC
    LIMIT pOffset, pLimit;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_TelLeveranciers` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_TelLeveranciers`()
BEGIN
    SELECT COUNT(*) AS Totaal
    FROM Leverancier;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_WijzigLeverancier` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_WijzigLeverancier`(
    IN pId INT UNSIGNED,
    IN pNaam VARCHAR(100),
    IN pContactPersoon VARCHAR(100),
    IN pLeverancierNummer VARCHAR(20),
    IN pMobiel VARCHAR(20),
    IN pStraat VARCHAR(100),
    IN pHuisnummer VARCHAR(10),
    IN pPostcode VARCHAR(6),
    IN pStad VARCHAR(100)
)
BEGIN
    DECLARE vContactId INT UNSIGNED;

    IF pPostcode NOT REGEXP '^[1-9][0-9]{3}[A-Za-z]{2}$' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Ongeldige postcode: wijziging is afgebroken';
    END IF;

    SELECT ContactId
    INTO vContactId
    FROM Leverancier
    WHERE Id = pId;

    IF vContactId IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Leverancier niet gevonden';
    END IF;

    START TRANSACTION;

    UPDATE Leverancier
    SET
         Naam = pNaam
        ,ContactPersoon = pContactPersoon
        ,LeverancierNummer = pLeverancierNummer
        ,Mobiel = pMobiel
        ,DatumGewijzigd = NOW(6)
    WHERE Id = pId;

    UPDATE Contact
    SET
         Straat = pStraat
        ,Huisnummer = pHuisnummer
        ,Postcode = UPPER(pPostcode)
        ,Stad = pStad
        ,DatumGewijzigd = NOW(6)
    WHERE Id = vContactId;

    COMMIT;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-27 10:08:46
