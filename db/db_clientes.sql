CREATE DATABASE  IF NOT EXISTS `db_clientes` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_clientes`;
-- MySQL dump 10.13  Distrib 9.2.0, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_clientes
-- ------------------------------------------------------
-- Server version	9.2.0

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
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `direccion` text NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `genero` enum('Hombre','Mujer') NOT NULL,
  `departamento` varchar(50) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES (1,'Fernando','Martin','fernandomartin@gmail.com','ciudad','45124578','Hombre','Guatemala','1997-05-13','2025-09-20 19:27:50'),(2,'Fernando','Martin','fernandomartin@gmail.com','ciudad','45124578','Hombre','Guatemala','1997-05-13','2025-09-20 19:27:50'),(3,'Mario','guerra','mestrada@correo.com','ciudad','458788754','Hombre','Escuintla','1995-05-17','2025-09-24 01:09:00'),(4,'Mario','Estrada','mestrada@correo.com','ciudad','458788754','Hombre','Quiché','1999-05-17','2025-09-24 01:09:00'),(6,'Maria','Garcia','mgarcia@correo.com','ciudad','56897845','Mujer','','2000-06-19','2025-09-24 01:12:34'),(7,'Maria','Garcia','mestrasda@correo.com','ciudad','443534567','Mujer','Guatemala','2000-06-19','2025-09-24 01:14:12'),(8,'Maria','Garcia','','ciudad','','Mujer','','2000-06-19','2025-09-24 01:14:12'),(9,'Kenny','Orellana','korellana@correo.com','Ciudad','68547854','Hombre','Izabal','1998-12-13','2025-09-24 01:16:44'),(10,'Kenny','Orellana','korellana@correo.com','Ciudad','68547854','Hombre','Izabal','1998-12-13','2025-09-24 01:16:44'),(11,'Mariana','Alfaro','malfaro@correo.com','mesillas altas','56874145','Mujer','Jutiapa','1995-10-18','2025-09-24 01:39:30'),(12,'Geronimo','Rulli','grulli@correo.com','ciudad','45785689','Hombre','Chiquimula','1999-03-16','2025-09-24 02:01:47'),(13,'Juna','Garcia','correo@correo.com','ciudad','45235689','Mujer','Santa Rosa','2000-12-19','2025-09-24 02:17:00'),(14,'German','Garmendia','ggarmendia@correo.com','ciudad','36547984','Hombre','Sacatepéquez','1999-05-19','2025-09-25 02:33:00'),(15,'Lisbeth','Gramajo','lgramajo@consulta.com','ciudad 1','12345678','Mujer','Escuintla','2005-12-19','2025-09-25 02:47:58'),(16,'Mishel','Lopez','mlopez@correo.com','ciudad','87654321','Mujer','Izabal','2004-09-14','2025-09-25 02:49:50'),(18,'Javier','Garrido','jgarrido@correo.com','ciudad','21354875','Hombre','Izabal','1999-05-16','2025-10-02 01:13:19'),(20,'Fernando','Martin','fmartin@correo.com','ciudad','56878954','Hombre','El Progreso','1997-05-13','2025-10-04 14:33:37');
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-06 20:13:59
