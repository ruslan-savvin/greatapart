-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: greatapart
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.24.04.6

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
-- Table structure for table `apartments`
--

DROP TABLE IF EXISTS `apartments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `apartments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ageChild` int DEFAULT NULL,
  `apartmentName` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bedLinenChangeInterval` int DEFAULT NULL,
  `checkInTime` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checkOutTime` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `countGuestsBasePrice` int DEFAULT NULL,
  `coordinates` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isDefault` int DEFAULT NULL,
  `isDelete` int DEFAULT NULL,
  `isGeneral` int DEFAULT NULL,
  `maxChildren` int DEFAULT NULL,
  `maxDaysArrival` int DEFAULT NULL,
  `maxGuest` int DEFAULT NULL,
  `minimumDays` int DEFAULT NULL,
  `numberDaysCalendar` int DEFAULT NULL,
  `numberDaysFreeCancellation` int DEFAULT NULL,
  `paymentDeferment` int DEFAULT NULL,
  `periodLength` int DEFAULT NULL,
  `price` int DEFAULT NULL,
  `priceAdditionalCleaning` int DEFAULT NULL,
  `priceAdditionalGuests` int DEFAULT NULL,
  `priceBedLinenChange` int DEFAULT NULL,
  `priceCleaning` int DEFAULT NULL,
  `priceForChildren` int DEFAULT NULL,
  `propKeyChanelManager` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publish` int DEFAULT NULL,
  `roomIdChanelManager` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isApartmentChanelManagerUsed` int NOT NULL DEFAULT '0',
  `telefon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=730 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `apartments`
--

LOCK TABLES `apartments` WRITE;
/*!40000 ALTER TABLE `apartments` DISABLE KEYS */;
INSERT INTO `apartments` VALUES (1,0,'General',0,NULL,NULL,0,NULL,0,0,1,0,0,0,0,0,0,0,0,0,0,0,0,0,0,NULL,0,NULL,0,''),(2,7,'Modern Riverview Apartment',7,'14-00','11-00',2,'',1,0,0,2,20,4,5,90,5,1,5,50,20,10,20,40,8,'',1,'',0,'4900000000'),(3,7,'Cozy City Center Studio',7,'14','11',2,'',0,0,0,2,20,4,6,90,5,1,5,60,18,10,0,20,0,'',0,'',0,'49000000000');
/*!40000 ALTER TABLE `apartments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `amount` decimal(10,0) NOT NULL DEFAULT '0',
  `apartmentId` int DEFAULT NULL,
  `balance_to_pay` decimal(10,0) NOT NULL DEFAULT '0',
  `baseAmount` decimal(10,0) NOT NULL DEFAULT '0',
  `bookingNumberChannelManager` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canceled` datetime DEFAULT NULL,
  `commission` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `completed` int NOT NULL DEFAULT '0',
  `correction` decimal(10,0) NOT NULL DEFAULT '0',
  `countAdditionalBedLinenChange` int NOT NULL DEFAULT '0',
  `countAdditionalCleaning` int NOT NULL DEFAULT '0',
  `countAdditionalGuests` int NOT NULL DEFAULT '0',
  `countAdultGuest` int NOT NULL DEFAULT '0',
  `countBedLinenChange` int NOT NULL DEFAULT '0',
  `countChildren` int NOT NULL DEFAULT '0',
  `countCleaning` int NOT NULL DEFAULT '0',
  `countNights` int NOT NULL DEFAULT '0',
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currencyBaseId` int NOT NULL DEFAULT '0',
  `currencyId` int DEFAULT NULL,
  `dateArrival` date DEFAULT NULL,
  `dateBooking` datetime DEFAULT NULL,
  `dateCancellation` date DEFAULT NULL,
  `dateDeparture` date DEFAULT NULL,
  `datePayment` date DEFAULT NULL,
  `isDelete` int NOT NULL DEFAULT '0',
  `languageId` int DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `reasonCancellation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `reservationSource` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `snapshot` json DEFAULT NULL,
  `surname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `total_held` decimal(10,0) NOT NULL DEFAULT '0',
  `total_paid` decimal(10,0) NOT NULL DEFAULT '0',
  `wishes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT (_utf8mb4''),
  `telegram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `viber` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `fk_bookings_apartments` (`apartmentId`),
  KEY `currencyId` (`currencyId`),
  KEY `fk_bookings_language` (`languageId`),
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`currencyId`) REFERENCES `currencies` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`apartmentId`) REFERENCES `apartments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_bookings_language` FOREIGN KEY (`languageId`) REFERENCES `languages` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2580 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (2578,488,2,0,22253,'',NULL,NULL,0,0,1,1,0,3,0,1,1,6,NULL,2,3,'2026-12-18','2026-12-17 20:11:59','2026-12-13','2026-12-24','2026-12-18',0,1,'Dmytro',45.60,'0','1','{\"cost\": {\"amount\": 488, \"children\": {\"countChildren\": 1, \"amountChildren\": 48, \"priceForChildren\": 8}, \"cleaning\": {\"countCleaning\": 1, \"priceCleaning\": 40, \"amountCleaning\": 40, \"countBedLinenChange\": 0, \"priceBedLinenChange\": 20, \"amountBedLinenChange\": 0, \"countAdditionalCleaning\": 1, \"priceAdditionalCleaning\": 20, \"amountAdditionalCleaning\": 20, \"countAdditionalBedLinenChange\": 1, \"amountAdditionalBedLinenChange\": 20}, \"adultGuest\": {\"nightsDetail\": \"• 18.12.26 — 50 USD • 19.12.26 — 50 USD • 20.12.26 — 50 USD • 21.12.26 — 50 USD • 22.12.26 — 50 USD • 23.12.26 — 50 USD\", \"countAdultGuest\": 2, \"amountBaseGuests\": 300, \"countGuestsBasePrice\": 2}, \"additionalGuests\": {\"countAdditionalGuests\": 1, \"priceAdditionalGuests\": 10, \"amountAdditionalGuests\": 60}, \"amountBeforeDiscount\": 488}, \"files\": {\"mainFoto\": \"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\"}, \"general\": {\"name\": \"Dmytro\", \"email\": \"1234@gmail.com\", \"viber\": \"\", \"wishes\": \"Wishes\", \"address\": {\"1\": \"5V Beresteiskyi Avenue, Kyiv\", \"3\": \"Київ проспект Берестейський 5В\"}, \"surname\": \"Bondarenko\", \"ageChild\": 7, \"maxGuest\": 4, \"telegram\": \"\", \"bookingId\": 2578, \"currencyId\": 3, \"languageId\": 1, \"apartmentId\": 2, \"checkInTime\": \"14-00\", \"coordinates\": \"\", \"countNights\": 6, \"dateArrival\": \"18.12.2026\", \"dateBooking\": \"17.12.2026 20:11\", \"datePayment\": \"18.12.2026\", \"description\": {\"1\": \"• Total relaxation without the hassle: we’ve already taken care of spotless cleanliness, fresh linens, high-speed Wi-Fi, and convenient 24/7 contactless check-in.\\n• Your comfort is our top priority. We’ll arrange a transfer from the train station, prepare official reporting documents, and provide hotel-grade service right in your apartment.\\n• Check in at any time of day with zero lines or waiting. A smart lock, 24/7 support, and impeccable cleanliness are already waiting for you in Kyiv.\", \"3\": \"• Повний релакс без зайвих турбот: ми вже подбали про ідеальну чистоту, свіжу постіль, швидкий Wi-Fi та зручне безконтактне заселення 24/7.\\n• Ваш комфорт — наш пріоритет. Організуємо трансфер із вокзалу, підготуємо звітні документи та забезпечимо готельний сервіс у ваших апартаментах.\\n• Заселяйтеся в будь-який час доби без черг та очікувань. Смарт-замок, цілодобова підтримка та бездоганна чистота вже чекають на вас у Києві.\"}, \"maxChildren\": 2, \"checkOutTime\": \"11-00\", \"currencyCode\": \"USD\", \"apartmentName\": \"Modern Riverview Apartment\", \"dateDeparture\": \"24.12.2026\", \"dateCancellation\": \"13.12.2026\", \"paymentDeferment\": 1, \"countGuestsBasePrice\": 2, \"bedLinenChangeInterval\": 7, \"numberDaysFreeCancellation\": 5}, \"discount\": []}','Bondarenko',0,22253,'Wishes','','','1234@gmail.com'),(2579,1416,3,2248,69738,'','2026-12-17 20:22:44',NULL,0,0,0,1,0,2,0,2,1,28,NULL,2,1,'2027-01-01','2026-12-17 20:17:02','2026-12-27','2027-01-29','2026-12-18',0,1,'Dmytro',49.25,'2','1','{\"cost\": {\"amount\": 1416, \"children\": {\"countChildren\": 2, \"amountChildren\": 0, \"priceForChildren\": 0}, \"cleaning\": {\"countCleaning\": 1, \"priceCleaning\": 18, \"amountCleaning\": 18, \"countBedLinenChange\": 4, \"priceBedLinenChange\": 0, \"amountBedLinenChange\": 0, \"countAdditionalCleaning\": 1, \"priceAdditionalCleaning\": 16, \"amountAdditionalCleaning\": 16, \"countAdditionalBedLinenChange\": 0, \"amountAdditionalBedLinenChange\": 0}, \"adultGuest\": {\"nightsDetail\": \"• 01.01.27 — 55 EUR • 02.01.27 — 55 EUR • 03.01.27 — 55 EUR • 04.01.27 — 55 EUR • 05.01.27 — 55 EUR • 06.01.27 — 55 EUR • 07.01.27 — 55 EUR • 08.01.27 — 55 EUR • 09.01.27 — 55 EUR • 10.01.27 — 55 EUR • 11.01.27 — 55 EUR • 12.01.27 — 55 EUR • 13.01.27 — 55 EUR • 14.01.27 — 55 EUR • 15.01.27 — 55 EUR • 16.01.27 — 55 EUR • 17.01.27 — 55 EUR • 18.01.27 — 55 EUR • 19.01.27 — 55 EUR • 20.01.27 — 55 EUR • 21.01.27 — 55 EUR • 22.01.27 — 55 EUR • 23.01.27 — 55 EUR • 24.01.27 — 55 EUR • 25.01.27 — 55 EUR • 26.01.27 — 55 EUR • 27.01.27 — 55 EUR • 28.01.27 — 55 EUR\", \"countAdultGuest\": 2, \"amountBaseGuests\": 1540, \"countGuestsBasePrice\": 2}, \"additionalGuests\": {\"countAdditionalGuests\": 0, \"priceAdditionalGuests\": 9, \"amountAdditionalGuests\": 0}, \"amountBeforeDiscount\": 1574}, \"files\": {\"mainFoto\": \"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\"}, \"general\": {\"name\": \"Dmytro\", \"email\": \"1234@gmail.com\", \"viber\": \"\", \"wishes\": \"Wishes\", \"surname\": \"Bondarenko\", \"ageChild\": 7, \"maxGuest\": 4, \"telegram\": \"\", \"bookingId\": 2579, \"currencyId\": 1, \"languageId\": 1, \"apartmentId\": 3, \"checkInTime\": \"14\", \"coordinates\": \"\", \"countNights\": 28, \"dateArrival\": \"01.01.2027\", \"dateBooking\": \"17.12.2026 20:17\", \"datePayment\": \"18.12.2026\", \"maxChildren\": 2, \"checkOutTime\": \"11\", \"currencyCode\": \"EUR\", \"apartmentName\": \"Cozy City Center Studio\", \"dateDeparture\": \"29.01.2027\", \"dateCancellation\": \"27.12.2026\", \"paymentDeferment\": 1, \"countGuestsBasePrice\": 2, \"bedLinenChangeInterval\": 7, \"numberDaysFreeCancellation\": 5}, \"discount\": [{\"titleDiscount\": \"Discount for length of stay (from 10 nights) 10 percent\", \"discountAmount\": 158}]}','Bondarenko',0,67490,'Wishes','','','1234@gmail.com');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_bookings_before_insert` BEFORE INSERT ON `bookings` FOR EACH ROW BEGIN
                DECLARE v_baseCode INT;
                DECLARE v_currentRate DECIMAL(10,4);
                DECLARE v_deferment INT;
                DECLARE v_freeCancelDays INT;
                SELECT id INTO v_baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
                SELECT baseCurrencyExchangeRates INTO v_currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
                SELECT paymentDeferment, numberDaysFreeCancellation INTO v_deferment, v_freeCancelDays FROM apartments WHERE id = NEW.apartmentId LIMIT 1;
                SET NEW.dateBooking = NOW();
                SET NEW.currencyBaseId = v_baseCode;
                SET NEW.rate = IFNULL(v_currentRate, 1);
                SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
                SET NEW.balance_to_pay = NEW.baseAmount - (NEW.total_paid + NEW.total_held);
                SET NEW.countNights = DATEDIFF(NEW.dateDeparture, NEW.dateArrival);
                SET NEW.datePayment = DATE_ADD(DATE(NOW()), INTERVAL IFNULL(v_deferment, 0) DAY);
                SET NEW.dateCancellation = DATE_SUB(NEW.dateArrival, INTERVAL IFNULL(v_freeCancelDays, 0) DAY);
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_bookings_price_change` BEFORE UPDATE ON `bookings` FOR EACH ROW BEGIN
                IF OLD.baseAmount <> NEW.baseAmount THEN
                    SET NEW.balance_to_pay = NEW.baseAmount - (NEW.total_paid + NEW.total_held);
                END IF;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_bookings_before_update` BEFORE UPDATE ON `bookings` FOR EACH ROW BEGIN
                IF (NEW.currencyId <> OLD.currencyId) THEN
                    SELECT id INTO @baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
                    SELECT baseCurrencyExchangeRates INTO @currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
                    SET NEW.currencyBaseId = @baseCode;
                    SET NEW.rate = IFNULL(@currentRate, 1);
                END IF;
                IF (NEW.currencyId <> OLD.currencyId OR NEW.amount <> OLD.amount OR NOT (NEW.correction <=> OLD.correction)) THEN
                    SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
                    SET NEW.balance_to_pay = NEW.baseAmount - (IFNULL(NEW.total_paid, 0) + IFNULL(NEW.total_held, 0) + IFNULL(NEW.correction, 0));
                END IF;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `calendar`
--

DROP TABLE IF EXISTS `calendar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calendar` (
  `apartmentId` int NOT NULL DEFAULT '0',
  `price` double NOT NULL DEFAULT '0',
  `dateCalendar` date NOT NULL,
  `bookingId` int NOT NULL DEFAULT '0',
  `minimumDays` int NOT NULL DEFAULT '0',
  `id` int NOT NULL AUTO_INCREMENT,
  `closed` int NOT NULL DEFAULT '0',
  `isUpdate` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_date` (`apartmentId`,`dateCalendar`),
  CONSTRAINT `fk_calendar_apartment` FOREIGN KEY (`apartmentId`) REFERENCES `apartments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=111863 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calendar`
--

LOCK TABLES `calendar` WRITE;
/*!40000 ALTER TABLE `calendar` DISABLE KEYS */;
INSERT INTO `calendar` VALUES (2,50,'2026-12-17',0,5,111683,0,1),(2,50,'2026-12-18',2578,5,111684,0,1),(2,50,'2026-12-19',2578,5,111685,0,1),(2,50,'2026-12-20',2578,5,111686,0,1),(2,50,'2026-12-21',2578,5,111687,0,1),(2,50,'2026-12-22',2578,5,111688,0,1),(2,50,'2026-12-23',2578,5,111689,0,1),(2,50,'2026-12-24',2578,5,111690,0,1),(2,50,'2026-12-25',0,5,111691,0,1),(2,50,'2026-12-26',0,5,111692,0,1),(2,50,'2026-12-27',0,5,111693,0,1),(2,50,'2026-12-28',0,5,111694,0,1),(2,50,'2026-12-29',0,5,111695,0,1),(2,50,'2026-12-30',0,5,111696,0,1),(2,50,'2026-12-31',0,5,111697,0,1),(2,50,'2027-01-01',0,5,111698,0,1),(2,50,'2027-01-02',0,5,111699,0,1),(2,50,'2027-01-03',0,5,111700,0,1),(2,50,'2027-01-04',0,5,111701,0,1),(2,50,'2027-01-05',0,5,111702,0,1),(2,50,'2027-01-06',0,5,111703,0,1),(2,50,'2027-01-07',0,5,111704,0,1),(2,50,'2027-01-08',0,5,111705,0,1),(2,50,'2027-01-09',0,5,111706,0,1),(2,50,'2027-01-10',0,5,111707,0,1),(2,50,'2027-01-11',0,5,111708,0,1),(2,50,'2027-01-12',0,5,111709,0,1),(2,50,'2027-01-13',0,5,111710,0,1),(2,50,'2027-01-14',0,5,111711,0,1),(2,50,'2027-01-15',0,5,111712,0,1),(2,50,'2027-01-16',0,5,111713,0,1),(2,50,'2027-01-17',0,5,111714,0,1),(2,50,'2027-01-18',0,5,111715,0,1),(2,50,'2027-01-19',0,5,111716,0,1),(2,50,'2027-01-20',0,5,111717,0,1),(2,50,'2027-01-21',0,5,111718,0,1),(2,50,'2027-01-22',0,5,111719,0,1),(2,50,'2027-01-23',0,5,111720,0,1),(2,50,'2027-01-24',0,5,111721,0,1),(2,50,'2027-01-25',0,5,111722,0,1),(2,50,'2027-01-26',0,5,111723,0,1),(2,50,'2027-01-27',0,5,111724,0,1),(2,50,'2027-01-28',0,5,111725,0,1),(2,50,'2027-01-29',0,5,111726,0,1),(2,50,'2027-01-30',0,5,111727,0,1),(2,50,'2027-01-31',0,5,111728,0,1),(2,50,'2027-02-01',0,5,111729,0,1),(2,50,'2027-02-02',0,5,111730,0,1),(2,50,'2027-02-03',0,5,111731,0,1),(2,50,'2027-02-04',0,5,111732,0,1),(2,50,'2027-02-05',0,5,111733,0,1),(2,50,'2027-02-06',0,5,111734,0,1),(2,50,'2027-02-07',0,5,111735,0,1),(2,50,'2027-02-08',0,5,111736,0,1),(2,50,'2027-02-09',0,5,111737,0,1),(2,50,'2027-02-10',0,5,111738,0,1),(2,50,'2027-02-11',0,5,111739,0,1),(2,50,'2027-02-12',0,5,111740,0,1),(2,50,'2027-02-13',0,5,111741,0,1),(2,50,'2027-02-14',0,5,111742,0,1),(2,50,'2027-02-15',0,5,111743,0,1),(2,50,'2027-02-16',0,5,111744,0,1),(2,50,'2027-02-17',0,5,111745,0,1),(2,50,'2027-02-18',0,5,111746,0,1),(2,50,'2027-02-19',0,5,111747,0,1),(2,50,'2027-02-20',0,5,111748,0,1),(2,50,'2027-02-21',0,5,111749,0,1),(2,50,'2027-02-22',0,5,111750,0,1),(2,50,'2027-02-23',0,5,111751,0,1),(2,50,'2027-02-24',0,5,111752,0,1),(2,50,'2027-02-25',0,5,111753,0,1),(2,50,'2027-02-26',0,5,111754,0,1),(2,50,'2027-02-27',0,5,111755,0,1),(2,50,'2027-02-28',0,5,111756,0,1),(2,50,'2027-03-01',0,5,111757,0,1),(2,50,'2027-03-02',0,5,111758,0,1),(2,50,'2027-03-03',0,5,111759,0,1),(2,50,'2027-03-04',0,5,111760,0,1),(2,50,'2027-03-05',0,5,111761,0,1),(2,50,'2027-03-06',0,5,111762,0,1),(2,50,'2027-03-07',0,5,111763,0,1),(2,50,'2027-03-08',0,5,111764,0,1),(2,50,'2027-03-09',0,5,111765,0,1),(2,50,'2027-03-10',0,5,111766,0,1),(2,50,'2027-03-11',0,5,111767,0,1),(2,50,'2027-03-12',0,5,111768,0,1),(2,50,'2027-03-13',0,5,111769,0,1),(2,50,'2027-03-14',0,5,111770,0,1),(2,50,'2027-03-15',0,5,111771,0,1),(2,50,'2027-03-16',0,5,111772,0,1),(3,60,'2026-12-17',0,6,111773,0,1),(3,60,'2026-12-18',0,6,111774,0,1),(3,60,'2026-12-19',0,6,111775,0,1),(3,60,'2026-12-20',0,6,111776,0,1),(3,60,'2026-12-21',0,6,111777,0,1),(3,60,'2026-12-22',0,6,111778,0,1),(3,60,'2026-12-23',0,6,111779,0,1),(3,60,'2026-12-24',0,6,111780,0,1),(3,60,'2026-12-25',0,6,111781,0,1),(3,60,'2026-12-26',0,6,111782,0,1),(3,60,'2026-12-27',0,6,111783,0,1),(3,60,'2026-12-28',0,6,111784,0,1),(3,60,'2026-12-29',0,6,111785,0,1),(3,60,'2026-12-30',0,6,111786,0,1),(3,60,'2026-12-31',0,6,111787,0,1),(3,60,'2027-01-01',0,6,111788,0,1),(3,60,'2027-01-02',0,6,111789,0,1),(3,60,'2027-01-03',0,6,111790,0,1),(3,60,'2027-01-04',0,6,111791,0,1),(3,60,'2027-01-05',0,6,111792,0,1),(3,60,'2027-01-06',0,6,111793,0,1),(3,60,'2027-01-07',0,6,111794,0,1),(3,60,'2027-01-08',0,6,111795,0,1),(3,60,'2027-01-09',0,6,111796,0,1),(3,60,'2027-01-10',0,6,111797,0,1),(3,60,'2027-01-11',0,6,111798,0,1),(3,60,'2027-01-12',0,6,111799,0,1),(3,60,'2027-01-13',0,6,111800,0,1),(3,60,'2027-01-14',0,6,111801,0,1),(3,60,'2027-01-15',0,6,111802,0,1),(3,60,'2027-01-16',0,6,111803,0,1),(3,60,'2027-01-17',0,6,111804,0,1),(3,60,'2027-01-18',0,6,111805,0,1),(3,60,'2027-01-19',0,6,111806,0,1),(3,60,'2027-01-20',0,6,111807,0,1),(3,60,'2027-01-21',0,6,111808,0,1),(3,60,'2027-01-22',0,6,111809,0,1),(3,60,'2027-01-23',0,6,111810,0,1),(3,60,'2027-01-24',0,6,111811,0,1),(3,60,'2027-01-25',0,6,111812,0,1),(3,60,'2027-01-26',0,6,111813,0,1),(3,60,'2027-01-27',0,6,111814,0,1),(3,60,'2027-01-28',0,6,111815,0,1),(3,60,'2027-01-29',0,6,111816,0,1),(3,60,'2027-01-30',0,6,111817,0,1),(3,60,'2027-01-31',0,6,111818,0,1),(3,60,'2027-02-01',0,6,111819,0,1),(3,60,'2027-02-02',0,6,111820,0,1),(3,60,'2027-02-03',0,6,111821,0,1),(3,60,'2027-02-04',0,6,111822,0,1),(3,60,'2027-02-05',0,6,111823,0,1),(3,60,'2027-02-06',0,6,111824,0,1),(3,60,'2027-02-07',0,6,111825,0,1),(3,60,'2027-02-08',0,6,111826,0,1),(3,60,'2027-02-09',0,6,111827,0,1),(3,60,'2027-02-10',0,6,111828,0,1),(3,60,'2027-02-11',0,6,111829,0,1),(3,60,'2027-02-12',0,6,111830,0,1),(3,60,'2027-02-13',0,6,111831,0,1),(3,60,'2027-02-14',0,6,111832,0,1),(3,60,'2027-02-15',0,6,111833,0,1),(3,60,'2027-02-16',0,6,111834,0,1),(3,60,'2027-02-17',0,6,111835,0,1),(3,60,'2027-02-18',0,6,111836,0,1),(3,60,'2027-02-19',0,6,111837,0,1),(3,60,'2027-02-20',0,6,111838,0,1),(3,60,'2027-02-21',0,6,111839,0,1),(3,60,'2027-02-22',0,6,111840,0,1),(3,60,'2027-02-23',0,6,111841,0,1),(3,60,'2027-02-24',0,6,111842,0,1),(3,60,'2027-02-25',0,6,111843,0,1),(3,60,'2027-02-26',0,6,111844,0,1),(3,60,'2027-02-27',0,6,111845,0,1),(3,60,'2027-02-28',0,6,111846,0,1),(3,60,'2027-03-01',0,6,111847,0,1),(3,60,'2027-03-02',0,6,111848,0,1),(3,60,'2027-03-03',0,6,111849,0,1),(3,60,'2027-03-04',0,6,111850,0,1),(3,60,'2027-03-05',0,6,111851,0,1),(3,60,'2027-03-06',0,6,111852,0,1),(3,60,'2027-03-07',0,6,111853,0,1),(3,60,'2027-03-08',0,6,111854,0,1),(3,60,'2027-03-09',0,6,111855,0,1),(3,60,'2027-03-10',0,6,111856,0,1),(3,60,'2027-03-11',0,6,111857,0,1),(3,60,'2027-03-12',0,6,111858,0,1),(3,60,'2027-03-13',0,6,111859,0,1),(3,60,'2027-03-14',0,6,111860,0,1),(3,60,'2027-03-15',0,6,111861,0,1),(3,60,'2027-03-16',0,6,111862,0,1);
/*!40000 ALTER TABLE `calendar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cookies`
--

DROP TABLE IF EXISTS `cookies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cookies` (
  `idCookies` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires` datetime DEFAULT NULL,
  `id` int NOT NULL AUTO_INCREMENT,
  `userId` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_cookies_idCookies` (`idCookies`),
  KEY `fk_cookies_users` (`userId`),
  CONSTRAINT `fk_cookies_users` FOREIGN KEY (`userId`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=542 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cookies`
--

LOCK TABLES `cookies` WRITE;
/*!40000 ALTER TABLE `cookies` DISABLE KEYS */;
INSERT INTO `cookies` VALUES ('4390a374ff948b1a5287496aad19e15c75977a511fbc7c507981e4daecdbc98a','2026-12-27 18:40:08',540,1),('dd9241abf89045b669c22df364a8c6ed06fc8ee2546a6f0a4e10e76babb82347','2026-12-27 19:15:05',541,1);
/*!40000 ALTER TABLE `cookies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `currencies`
--

DROP TABLE IF EXISTS `currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `currencies` (
  `currencyCode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `currencySign` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `currencyExchangeRates` double DEFAULT NULL,
  `currencyDate` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `baseCurrencyExchangeRates` double DEFAULT NULL,
  `baseForCalculations` int NOT NULL DEFAULT '0',
  `baseWebsite` int NOT NULL DEFAULT '0',
  `id` int NOT NULL AUTO_INCREMENT,
  `isDelete` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currencies`
--

LOCK TABLES `currencies` WRITE;
/*!40000 ALTER TABLE `currencies` DISABLE KEYS */;
INSERT INTO `currencies` VALUES ('EUR','€',0.93,'2026-12-16 21:00:02',49.25,0,0,1,0),('UAH','₴',45.6,'2026-12-16 21:00:02',1,1,0,2,0),('USD','$',1,'2026-12-16 21:00:02',45.6,0,1,3,0);
/*!40000 ALTER TABLE `currencies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discounts`
--

DROP TABLE IF EXISTS `discounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discounts` (
  `minimumDaysDiscount` int NOT NULL DEFAULT '0',
  `discount` int NOT NULL DEFAULT '0',
  `apartmentId` int NOT NULL DEFAULT '0',
  `id` int NOT NULL AUTO_INCREMENT,
  `isDelete` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_discounts_apartments` (`apartmentId`),
  CONSTRAINT `discounts_ibfk_1` FOREIGN KEY (`apartmentId`) REFERENCES `apartments` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discounts`
--

LOCK TABLES `discounts` WRITE;
/*!40000 ALTER TABLE `discounts` DISABLE KEYS */;
INSERT INTO `discounts` VALUES (10,10,2,5,0),(30,15,2,6,0);
/*!40000 ALTER TABLE `discounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `generalSettings`
--

DROP TABLE IF EXISTS `generalSettings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `generalSettings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `bed24ApiKey` text,
  `domain` varchar(255) DEFAULT NULL,
  `isPaymentSystemUsed` int NOT NULL DEFAULT '0',
  `mailHost` varchar(50) DEFAULT NULL,
  `mailPass` varchar(50) DEFAULT NULL,
  `mailUser` varchar(50) DEFAULT NULL,
  `paymentProviderAccount` varchar(50) NOT NULL DEFAULT '',
  `paymentProviderAccountTest` varchar(50) NOT NULL DEFAULT '',
  `paymentProviderPassword` varchar(50) NOT NULL DEFAULT '',
  `paymentProviderPasswordTest` varchar(50) NOT NULL DEFAULT '',
  `paymentProviderTestMode` int NOT NULL DEFAULT '0',
  `telegramBotIp` varchar(60) DEFAULT NULL,
  `testDomain` varchar(255) NOT NULL DEFAULT '',
  `viberBotIp` varchar(50) DEFAULT NULL,
  `isChanelManagerUsed` int NOT NULL DEFAULT '0',
  `bed24ApiKeyInviteCode` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `generalSettings`
--

LOCK TABLES `generalSettings` WRITE;
/*!40000 ALTER TABLE `generalSettings` DISABLE KEYS */;
INSERT INTO `generalSettings` VALUES (1,'','',0,'','','','','','','',0,'','','',0,'');
/*!40000 ALTER TABLE `generalSettings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `imageDetails`
--

DROP TABLE IF EXISTS `imageDetails`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `imageDetails` (
  `id` int NOT NULL AUTO_INCREMENT,
  `alt` varchar(255) NOT NULL,
  `imageId` int NOT NULL DEFAULT '0',
  `languageId` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_image_lang` (`imageId`,`languageId`),
  KEY `fk_image_details_language` (`languageId`),
  CONSTRAINT `imagedetails_ibfk_1` FOREIGN KEY (`imageId`) REFERENCES `images` (`id`) ON DELETE CASCADE,
  CONSTRAINT `imagedetails_ibfk_2` FOREIGN KEY (`languageId`) REFERENCES `languages` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `imageDetails`
--

LOCK TABLES `imageDetails` WRITE;
/*!40000 ALTER TABLE `imageDetails` DISABLE KEYS */;
INSERT INTO `imageDetails` VALUES (65,'Кухня',2029,3),(66,'Kitchen',2029,1),(67,'Кухня-вітальня',2032,3),(68,'Kitchen-living room',2032,1),(69,'Bedroom',2038,1),(70,'Спальня',2038,3),(71,'Вид на місто',2035,3),(72,'City view',2035,1);
/*!40000 ALTER TABLE `imageDetails` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `imageResizes`
--

DROP TABLE IF EXISTS `imageResizes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `imageResizes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `resize` int NOT NULL DEFAULT '0',
  `sendPhoto` int NOT NULL DEFAULT '0' COMMENT 'Фото для отправки',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_resize` (`resize`)
) ENGINE=InnoDB AUTO_INCREMENT=328 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `imageResizes`
--

LOCK TABLES `imageResizes` WRITE;
/*!40000 ALTER TABLE `imageResizes` DISABLE KEYS */;
INSERT INTO `imageResizes` VALUES (325,-1,0),(326,400,1),(327,800,0);
/*!40000 ALTER TABLE `imageResizes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `images`
--

DROP TABLE IF EXISTS `images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `images` (
  `ordering` int NOT NULL DEFAULT '0',
  `id` int NOT NULL AUTO_INCREMENT,
  `resizeId` int NOT NULL DEFAULT '0',
  `apartmentId` int NOT NULL DEFAULT '0',
  `size` int NOT NULL DEFAULT '0',
  `originalId` int DEFAULT NULL,
  `type` varchar(10) DEFAULT NULL,
  `width` int NOT NULL DEFAULT '0',
  `height` int NOT NULL DEFAULT '0',
  `tmp_name` varchar(255) DEFAULT NULL,
  `fullPath` varchar(255) DEFAULT NULL,
  `main` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `apartmentId` (`apartmentId`,`resizeId`,`id`),
  KEY `fk_images_apartment` (`apartmentId`),
  KEY `fk_images_resize` (`resizeId`),
  KEY `fk_images_original` (`originalId`),
  CONSTRAINT `images_ibfk_1` FOREIGN KEY (`apartmentId`) REFERENCES `apartments` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `images_ibfk_2` FOREIGN KEY (`originalId`) REFERENCES `images` (`id`) ON DELETE CASCADE,
  CONSTRAINT `images_ibfk_3` FOREIGN KEY (`resizeId`) REFERENCES `imageResizes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `images_ibfk_4` FOREIGN KEY (`originalId`) REFERENCES `images` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2041 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `images`
--

LOCK TABLES `images` WRITE;
/*!40000 ALTER TABLE `images` DISABLE KEYS */;
INSERT INTO `images` VALUES (0,2029,325,2,1271068,2029,'webp',1680,1120,'','2c304f67-bc52-41d4-9f92-3c5baf3a145d',0),(0,2030,326,2,8670,2029,'webp',400,266,'','2c304f67-bc52-41d4-9f92-3c5baf3a145d',0),(0,2031,327,2,23280,2029,'webp',800,533,'','2c304f67-bc52-41d4-9f92-3c5baf3a145d',0),(0,2032,325,2,1417268,2032,'webp',1680,1120,'','c8f1c6b9-27b8-43dd-b1b0-a0e268600709',1),(0,2033,326,2,15454,2032,'webp',400,266,'','c8f1c6b9-27b8-43dd-b1b0-a0e268600709',1),(0,2034,327,2,40266,2032,'webp',800,533,'','c8f1c6b9-27b8-43dd-b1b0-a0e268600709',1),(0,2035,325,3,1818364,2035,'webp',1680,1120,'','b4a55b45-8457-4746-afad-38e6b315d50f',0),(0,2036,326,3,17108,2035,'webp',400,266,'','b4a55b45-8457-4746-afad-38e6b315d50f',0),(0,2037,327,3,46802,2035,'webp',800,533,'','b4a55b45-8457-4746-afad-38e6b315d50f',0),(0,2038,325,3,1538122,2038,'webp',1680,1120,'','429fe84e-b4a7-46c8-9cbf-0021be9b8d32',1),(0,2039,326,3,10108,2038,'webp',400,266,'','429fe84e-b4a7-46c8-9cbf-0021be9b8d32',1),(0,2040,327,3,23622,2038,'webp',800,533,'','429fe84e-b4a7-46c8-9cbf-0021be9b8d32',1);
/*!40000 ALTER TABLE `images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `amount` int NOT NULL DEFAULT '0',
  `date` datetime NOT NULL,
  `currencyId` int NOT NULL DEFAULT '0',
  `bookingId` int NOT NULL DEFAULT '0',
  `languageId` int NOT NULL DEFAULT '0',
  `invoiceLink` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `baseAmount` int NOT NULL DEFAULT '0',
  `total_paid` int NOT NULL DEFAULT '0',
  `total_held` int NOT NULL DEFAULT '0',
  `balance_to_pay` int NOT NULL DEFAULT '0',
  `rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `currencyBaseId` int NOT NULL DEFAULT '0',
  `invoiceType` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_invoice_currencie` (`currencyId`),
  KEY `fk_invoice_booking` (`bookingId`),
  KEY `languageId` (`languageId`),
  KEY `currencyBaseId` (`currencyBaseId`),
  CONSTRAINT `fk_invoice_booking` FOREIGN KEY (`bookingId`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_invoice_currencie` FOREIGN KEY (`currencyId`) REFERENCES `currencies` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_invoice_currency_base` FOREIGN KEY (`currencyBaseId`) REFERENCES `currencies` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_invoice_language` FOREIGN KEY (`languageId`) REFERENCES `languages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=193 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` VALUES (189,488,'2026-12-17 20:12:54',3,2578,1,'',22253,22253,0,0,45.60,2,1),(190,1000,'2026-12-17 20:18:56',1,2579,1,'',49250,49250,0,0,49.25,2,1),(191,400,'2026-12-17 20:18:56',3,2579,1,'',18240,18240,0,0,45.60,2,1),(192,2248,'2026-12-17 20:21:38',2,2579,1,'',2248,0,0,2248,1.00,2,1);
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_invoices_before_insert` BEFORE INSERT ON `invoices` FOR EACH ROW BEGIN
                
            SELECT id INTO @baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
            SELECT baseCurrencyExchangeRates INTO @currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
            
            SET NEW.currencyBaseId = @baseCode;
            SET NEW.rate = IFNULL(@currentRate, 1);
            SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
            SET NEW.balance_to_pay = NEW.baseAmount - (NEW.total_paid + NEW.total_held);
        
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `languages`
--

DROP TABLE IF EXISTS `languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages` (
  `languageCode` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `languageName` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `base` int NOT NULL DEFAULT '0',
  `flag` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id` int NOT NULL AUTO_INCREMENT,
  `ordering` int NOT NULL DEFAULT '0',
  `adminPanel` int NOT NULL DEFAULT '0',
  `isDefault` int NOT NULL DEFAULT '0',
  `isDelete` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `languageValue` (`languageCode`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `languages`
--

LOCK TABLES `languages` WRITE;
/*!40000 ALTER TABLE `languages` DISABLE KEYS */;
INSERT INTO `languages` VALUES ('EN','English',0,'england',1,1,1,0,0),('UA','Українська',1,'ukraine',3,0,1,1,0);
/*!40000 ALTER TABLE `languages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `localization`
--

DROP TABLE IF EXISTS `localization`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `localization` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `textKey` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `languageId` int NOT NULL DEFAULT '0',
  `textValue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apartmentId` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_textkey_lang_id` (`textKey`,`languageId`,`apartmentId`),
  KEY `apartmentId` (`apartmentId`),
  KEY `languageId` (`languageId`),
  CONSTRAINT `localization_ibfk_4` FOREIGN KEY (`apartmentId`) REFERENCES `apartments` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `localization_ibfk_5` FOREIGN KEY (`languageId`) REFERENCES `languages` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=1502 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `localization`
--

LOCK TABLES `localization` WRITE;
/*!40000 ALTER TABLE `localization` DISABLE KEYS */;
INSERT INTO `localization` VALUES (1,'table.bookings.col.date',1,'Date',1),(2,'table.bookings.col.cost',1,'Price',1),(3,'table.bookings.col.costAdjustment',1,'Adjustment',1),(4,'table.bookings.col.payments',1,'Payments',1),(5,'table.bookings.col.balance',1,'Balance',1),(6,'table.bookings.col.cancellationDeadline',1,'Free Cancellation',1),(7,'table.bookings.col.guestName',1,'Guest Name',1),(8,'table.bookings.col.stayDates',1,'Stay Dates',1),(9,'table.bookings.col.quantity',1,'Quantity',1),(10,'table.bookings.col.chat',1,'Chat',1),(11,'table.bookings.col.wishes',1,'Wishes',1),(13,'table.bookings.col.date',3,'Дата',1),(14,'table.bookings.col.cost',3,'Вартість',1),(15,'table.bookings.col.costAdjustment',3,'Корегування',1),(16,'table.bookings.col.payments',3,'Платежи',1),(17,'table.bookings.col.balance',3,'Баланс',1),(18,'table.bookings.col.cancellationDeadline',3,'Можно скасувати',1),(19,'table.bookings.col.guestName',3,'Імя/Прізвище',1),(20,'table.bookings.col.stayDates',3,'Приїзд/виїзд',1),(21,'table.bookings.col.quantity',3,'Кількість',1),(22,'table.bookings.col.chat',3,'Чат',1),(23,'table.bookings.col.wishes',3,'Побажання',1),(25,'table.bookings.menu.cancelBooking',1,'Cancel Booking',1),(26,'table.bookings.menu.sendConfirmation',1,'Send Confirmation',1),(27,'table.bookings.menu.sendMessageGuest',1,'Message Guest',1),(29,'table.bookings.menu.cancelBooking',3,'Скасувати бронювання',1),(30,'table.bookings.menu.sendConfirmation',3,'Надіслати підтвердження',1),(31,'table.bookings.menu.sendMessageGuest',3,'Написати гостю',1),(33,'table.bookings.editor.isCompleted',1,'Completed Status',1),(34,'table.bookings.editor.amount',1,'Amount',1),(35,'table.bookings.editor.currencyId',1,'Currency',1),(36,'table.bookings.editor.reasonCancellation',1,'Cancellation Reason',1),(37,'table.bookings.editor.countAdditionalBedLinenChange',1,'Extra bed linen',1),(38,'table.bookings.editor.wishes',1,'Wishes',1),(39,'table.bookings.editor.isCompleted',3,'Бронюванння завершено',1),(40,'table.bookings.editor.amount',3,'Вартість',1),(41,'table.bookings.editor.currencyId',3,'Валюта',1),(42,'table.bookings.editor.reasonCancellation',3,'Причина скасування',1),(43,'table.bookings.editor.countAdditionalBedLinenChange',3,'Додаткова зміна постілі',1),(44,'table.bookings.editor.wishes',3,'Побажання',1),(45,'table.bookings.menu.bookingIncomplete',1,'Not yet completed',1),(46,'table.bookings.menu.bookingIncomplete',3,'Не завершено',1),(49,'table.invoices.menu.save',1,'Save',1),(53,'table.invoices.menu.sendInvoice',1,'Send Invoice',1),(54,'table.invoices.menu.sendInvoice',3,'Надіслати рахунок',1),(55,'table.invoices.col.date',1,'Date',1),(56,'table.invoices.col.date',3,'Дата',1),(57,'table.invoices.col.cost',1,'Amount',1),(58,'table.invoices.col.cost',3,'Вартість',1),(59,'table.invoices.col.payments',1,'Payments',1),(60,'table.invoices.col.payments',3,'Платежи',1),(61,'table.invoices.col.balance',1,'Balance',1),(62,'table.invoices.col.balance',3,'Баланс',1),(63,'table.invoices.editor.languageId',1,'Invoice Language',1),(64,'table.invoices.editor.languageId',3,'Мова рахунку',1),(65,'table.invoices.editor.amount',1,'Amount',1),(66,'table.invoices.editor.amount',3,'Вартість',1),(67,'table.invoices.editor.currencyId',1,'Currency',1),(68,'table.invoices.editor.currencyId',3,'Валюта',1),(91,'global.menu.add',1,'Add',1),(92,'global.menu.add',3,'Додати',1),(93,'global.menu.save',1,'Save',1),(94,'global.menu.save',3,'Зберегти',1),(95,'global.menu.delete',1,'Delete',1),(96,'global.menu.delete',3,'Видалити',1),(97,'global.menu.edit',1,'Edit',1),(98,'global.menu.edit',3,'Редагувати',1),(99,'table.payments.menu.sendReceipt',1,'Send Receipt',1),(100,'table.payments.menu.sendReceipt',3,'Надіслати чек',1),(101,'table.payments.col.typeAndStatus',1,'Type/Status',1),(102,'table.payments.col.typeAndStatus',3,'Тип/Статус',1),(103,'table.payments.col.payments',1,'Payments',1),(104,'table.payments.col.payments',3,'Платежі',1),(105,'table.payments.col.fiscalReceipt',1,'Fiscal Receipt',1),(106,'table.payments.col.fiscalReceipt',3,'Фіскальний чек',1),(107,'table.payments.editor.fiscalReceipt',1,'Fiscal Receipt Number',1),(108,'table.payments.editor.fiscalReceipt',3,'Фіскальний чек',1),(109,'global.editor.amount',1,'Amount',1),(110,'global.editor.amount',3,'Вартість',1),(111,'global.editor.currencyId',1,'Currency',1),(112,'global.editor.currencyId',3,'Валюта',1),(113,'global.editor.paymentType',1,'Payment Type',1),(114,'global.editor.paymentType',3,'Тип оплати',1),(115,'global.editor.status',1,'Status',1),(116,'global.editor.status',3,'Статус',1),(117,'table.bookings.editor.correction',1,'Correction',1),(118,'table.bookings.editor.correction',3,'Корегування',1),(119,'table.bookings.editor.language',1,'Language',1),(120,'table.bookings.editor.language',3,'Мова',1),(121,'table.bookings.editor.guest',1,'Guest',1),(122,'table.bookings.editor.guest',3,'Гість',1),(123,'table.bookings.editor.name',1,'Name',1),(124,'table.bookings.editor.name',3,'Ім`я',1),(125,'table.bookings.editor.surname',1,'Surname',1),(126,'table.bookings.editor.surname',3,'Прізвище',1),(127,'table.bookings.editor.dateArrival',1,'Date arrival',1),(128,'table.bookings.editor.dateArrival',3,'Дата приїзду',1),(129,'table.bookings.editor.dateDeparture',1,'Date departure',1),(130,'table.bookings.editor.dateDeparture',3,'Дата виїзду',1),(131,'table.bookings.editor.countAdultGuest',1,'Adult guest',1),(132,'table.bookings.editor.countAdultGuest',3,'Дорослі',1),(133,'table.bookings.editor.children',1,'Children',1),(134,'table.bookings.editor.countChildren',3,'Діти',1),(135,'table.bookings.editor.countAdditionalCleaning',1,'Extra cleaning',1),(136,'table.bookings.editor.countAdditionalCleaning',3,'Додаткове прибирання',1),(137,'table.currencies.col.delete',1,'Delete',1),(138,'table.currencies.col.delete',3,'Видалена',1),(139,'table.currencies.col.currencyCode',1,'Currency Code',1),(140,'table.currencies.col.currencyCode',3,'Код валюти',1),(141,'table.currencies.col.currencyExchangeRates',1,'Exchange Rate',1),(142,'table.currencies.col.currencyExchangeRates',3,'Курс валюти',1),(143,'table.currencies.col.baseWebsite',1,'Base Website',1),(144,'table.currencies.col.baseWebsite',3,'Основна для сайту',1),(145,'table.currencies.col.currencyDate',1,'Date updated',1),(146,'table.currencies.col.currencyDate',3,'Дата оновлення',1),(147,'table.currencies.col.currencySign',1,'Currency Sign',1),(148,'table.currencies.col.currencySign',3,'Знак валюти',1),(149,'table.currencies.col.currencyRoundingAccuracy',1,'Rounding Accuracy',1),(150,'table.currencies.col.currencyRoundingAccuracy',3,'Точність округлення',1),(151,'table.currencies.col.baseCurrencyExchangeRates',1,'Base Exchange Rate',1),(152,'table.currencies.col.baseCurrencyExchangeRates',3,'Базовий курс валюти',1),(153,'table.currencies.col.baseForCalculations',1,'Base for Calculations',1),(154,'table.currencies.col.baseForCalculations',3,'Основна для розрахунків',1),(155,'table.currencies.editor.delete',1,'Delete',1),(156,'table.currencies.editor.delete',3,'Видалена',1),(157,'table.currencies.editor.currencyCode',1,'Currency Code',1),(158,'table.currencies.editor.currencyCode',3,'Код валюти',1),(159,'table.currencies.editor.baseWebsite',1,'Base Website',1),(160,'table.currencies.editor.baseWebsite',3,'Основна для сайту',1),(161,'table.currencies.editor.currencySign',1,'Currency Sign',1),(162,'table.currencies.editor.currencySign',3,'Знак валюти',1),(163,'table.currencies.editor.currencyRoundingAccuracy',1,'Rounding Accuracy',1),(164,'table.currencies.editor.currencyRoundingAccuracy',3,'Точність округлення',1),(165,'table.currencies.editor.baseForCalculations',1,'Base for Calculations',1),(166,'table.currencies.editor.baseForCalculations',3,'Основна для розрахунків',1),(167,'global.menu.up',1,'Move Up',1),(168,'global.menu.up',3,'Вгору',1),(169,'global.menu.down',1,'Move Down',1),(170,'global.menu.down',3,'Вниз',1),(171,'table.languages.col.delete',1,'Deleted',1),(172,'table.languages.col.delete',3,'Видалена',1),(173,'table.languages.col.languageCode',1,'Language Code',1),(174,'table.languages.col.languageCode',3,'Код мови',1),(175,'table.languages.col.languageName',1,'Language Name',1),(176,'table.languages.col.languageName',3,'Назва мови',1),(177,'table.languages.col.base',1,'Base',1),(178,'table.languages.col.base',3,'Основна',1),(179,'table.languages.col.flag',1,'Flag',1),(180,'table.languages.col.flag',3,'Прапор',1),(181,'table.languages.col.ordering',1,'Ordering',1),(182,'table.languages.col.ordering',3,'Порядок',1),(183,'table.languages.col.adminPanel',1,'Admin Panel',1),(184,'table.languages.col.adminPanel',3,'Панель адміністратора',1),(185,'table.languages.editor.delete',1,'Deleted',1),(186,'table.languages.editor.delete',3,'Видалена',1),(187,'table.languages.editor.languageCode',1,'Language Code',1),(188,'table.languages.editor.languageCode',3,'Код мови',1),(189,'table.languages.editor.languageName',1,'Language Name',1),(190,'table.languages.editor.languageName',3,'Назва мови',1),(191,'table.languages.editor.base',1,'Base',1),(192,'table.languages.editor.base',3,'Основна',1),(193,'table.languages.editor.flag',1,'Flag',1),(194,'table.languages.editor.flag',3,'Прапор',1),(195,'table.languages.editor.adminPanel',1,'Admin Panel',1),(196,'table.languages.editor.adminPanel',3,'Панель адміністратора',1),(197,'table.apartments.col.delete',1,'Deleted',1),(198,'table.apartments.col.delete',3,'Видалена',1),(199,'table.apartments.col.isDefault',1,'Default',1),(200,'table.apartments.col.isDefault',3,'За замовчуванням',1),(201,'table.apartments.col.isGeneral',1,'General',1),(202,'table.apartments.col.isGeneral',3,'Загальна',1),(203,'table.apartments.col.apartmentName',1,'Apartment Name',1),(204,'table.apartments.col.apartmentName',3,'Назва мови',1),(205,'table.apartments.editor.delete',1,'Deleted',1),(206,'table.apartments.editor.delete',3,'Видалена',1),(207,'table.apartments.editor.isDefault',1,'Default',1),(208,'table.apartments.editor.isDefault',3,'За замовчуванням',1),(209,'table.apartments.editor.isGeneral',1,'General',1),(210,'table.apartments.editor.isGeneral',3,'Загальна',1),(211,'table.apartments.editor.apartmentName',1,'Apartment Name',1),(212,'table.apartments.editor.apartmentName',3,'Назва мови',1),(213,'table.users.menu.userInvite',1,'Send invite',1),(214,'table.users.menu.userInvite',3,'Надіслати запрошення',1),(215,'table.users.col.delete',1,'Deleted',1),(216,'table.users.col.delete',3,'Видалена',1),(217,'table.users.col.token',1,'Token',1),(218,'table.users.col.token',3,'Токен',1),(219,'table.users.col.name',1,'Name',1),(220,'table.users.col.name',3,'Ім`я',1),(221,'table.users.col.role',1,'Role',1),(222,'table.users.col.role',3,'Роль',1),(223,'table.users.col.chat',1,'Chat',1),(224,'table.users.col.chat',3,'Чат',1),(225,'table.users.col.languageId',1,'Language',1),(226,'table.users.col.languageId',3,'Мова',1),(227,'table.users.editor.delete',1,'Deleted',1),(228,'table.users.editor.delete',3,'Видалена',1),(229,'table.users.editor.token',1,'Token',1),(230,'table.users.editor.token',3,'Токен',1),(231,'table.users.editor.name',1,'First Name',1),(232,'table.users.editor.name',3,'Ім`я',1),(233,'table.users.editor.surname',1,'Surname',1),(234,'table.users.editor.surname',3,'Прізвище',1),(235,'table.users.editor.role',1,'Role',1),(236,'table.users.editor.role',3,'Роль',1),(237,'table.users.editor.languageId',1,'Language',1),(238,'table.users.editor.languageId',3,'Мова',1),(239,'table.tasks.col.delete',1,'Deleted',1),(240,'table.tasks.col.delete',3,'Видалена',1),(241,'table.tasks.col.userId',1,'User',1),(242,'table.tasks.col.userId',3,'Користувач',1),(243,'table.tasks.col.task',1,'Task',1),(244,'table.tasks.col.task',3,'Завдання',1),(245,'table.tasks.editor.delete',1,'Deleted',1),(246,'table.tasks.editor.delete',3,'Видалена',1),(247,'table.tasks.editor.userId',1,'User',1),(248,'table.tasks.editor.userId',3,'Користувач',1),(249,'table.tasks.editor.task',1,'Task',1),(250,'table.tasks.editor.task',3,'Завдання',1),(251,'table.calendar.menu.changeBasePrice',1,'Base price',1),(252,'table.calendar.menu.changeBasePrice',3,'Базова ціна',1),(253,'table.calendar.menu.changeMinimumStayDays',1,'Minimum stay',1),(254,'table.calendar.menu.changeMinimumStayDays',3,'Мінімальна кількість днів',1),(255,'table.calendar.menu.closeDate',1,'Close / open date',1),(256,'table.calendar.menu.closeDate',3,'Закрити / відкрити дату',1),(257,'table.discounts.col.minimumDaysDiscount',1,'Minimum days',1),(258,'table.discounts.col.minimumDaysDiscount',3,'Мінімум днів',1),(259,'table.discounts.col.discount',1,'Discount (%)',1),(260,'table.discounts.col.discount',3,'Знижка (%)',1),(261,'table.discounts.editor.minimumDaysDiscount',1,'Minimum days',1),(262,'table.discounts.editor.minimumDaysDiscount',3,'Мінімум днів',1),(263,'table.discounts.editor.discount',1,'Discount (%)',1),(264,'table.discounts.editor.discount',3,'Знижка (%)',1),(265,'table.prices.col.delete',1,'Deleted',1),(266,'table.prices.col.delete',3,'Видалена',1),(267,'table.prices.col.bookingSystemName',1,'Booking system',1),(268,'table.prices.col.bookingSystemName',3,'Система бронювання',1),(269,'table.prices.col.currencyId',1,'Currency',1),(270,'table.prices.col.currencyId',3,'Валюта',1),(271,'table.prices.col.percent',1,'Markup percent (%)',1),(272,'table.prices.col.percent',3,'Відсоток націнки (%)',1),(273,'table.prices.col.discount',1,'Discount (%)',1),(274,'table.prices.col.discount',3,'Знижка (%)',1),(275,'table.prices.col.minimumStay',1,'Minimum days',1),(276,'table.prices.col.minimumStay',3,'Мінімум днів',1),(277,'table.prices.col.maximumStay',1,'Maximum days',1),(278,'table.prices.col.maximumStay',3,'Максимум днів',1),(279,'table.prices.col.channelPriceName',1,'Rate plan name',1),(280,'table.prices.col.channelPriceName',3,'Назва тарифного плану',1),(281,'table.prices.editor.delete',1,'Deleted',1),(282,'table.prices.editor.delete',3,'Видалена',1),(283,'table.prices.editor.bookingSystemName',1,'Booking system',1),(284,'table.prices.editor.bookingSystemName',3,'Система бронювання',1),(285,'table.prices.editor.currencyId',1,'Currency',1),(286,'table.prices.editor.currencyId',3,'Валюта',1),(287,'table.prices.editor.percent',1,'Markup percent (%)',1),(288,'table.prices.editor.percent',3,'Відсоток націнки (%)',1),(289,'table.prices.editor.discount',1,'Discount (%)',1),(290,'table.prices.editor.discount',3,'Знижка (%)',1),(291,'table.prices.editor.minimumStay',1,'Minimum days',1),(292,'table.prices.editor.minimumStay',3,'Мінімум днів',1),(293,'table.prices.editor.maximumStay',1,'Maximum days',1),(294,'table.prices.editor.maximumStay',3,'Максимум днів',1),(295,'table.prices.editor.channelPriceName',1,'Rate plan name',1),(296,'table.prices.editor.channelPriceName',3,'Назва тарифного плану',1),(297,'table.imageResizes.col.resize',1,'Resolution',1),(298,'table.imageResizes.col.resize',3,'Роздільна здатність',1),(299,'table.imageResizes.editor.resize',1,'Resolution',1),(300,'table.imageResizes.editor.resize',3,'Роздільна здатність',1),(301,'table.images.col.image',1,'Image',1),(302,'table.images.col.image',3,'Зображення',1),(303,'table.images.col.apartmentId',1,'Apartment',1),(304,'table.images.col.apartmentId',3,'Апартаменти',1),(305,'table.images.col.info',1,'File info',1),(306,'table.images.col.info',3,'Інформація про файл',1),(307,'table.images.col.resize',1,'Resolution',1),(308,'table.images.col.resize',3,'Роздільна здатність',1),(309,'table.images.col.ordering',1,'Ordering',1),(310,'table.images.col.ordering',3,'Порядок',1),(311,'table.images.editor.apartmentId',1,'Apartment',1),(312,'table.images.editor.apartmentId',3,'Апартаменти',1),(313,'table.images.col.detail',1,'Details',1),(314,'table.images.col.detail',3,'Деталі',1),(315,'table.imageDetails.col.alt',1,'Alternative text (Alt)',1),(316,'table.imageDetails.col.alt',3,'Альтернативний текст (Alt)',1),(317,'table.imageDetails.col.languageId',1,'Language',1),(318,'table.imageDetails.col.languageId',3,'Мова',1),(319,'table.imageDetails.editor.alt',1,'Alternative text (Alt)',1),(320,'table.imageDetails.editor.alt',3,'Альтернативний текст (Alt)',1),(321,'table.imageDetails.editor.languageId',1,'Language',1),(322,'table.imageDetails.editor.languageId',3,'Мова',1),(323,'global.nav.page0',1,'Booking',1),(324,'global.nav.page0',3,'Бронювання',1),(325,'global.nav.page10',1,'Localization',1),(326,'global.nav.page10',3,'Локалізація',1),(327,'global.nav.page4',1,'Photos',1),(328,'global.nav.page4',3,'Фотографії',1),(329,'global.nav.subApartments',1,'Apartment settings',1),(330,'global.nav.subApartments',3,'Налаштування апартаментів',1),(331,'global.nav.subSettings',1,'General settings',1),(332,'global.nav.subSettings',3,'Загальні налаштування',1),(333,'global.nav.page1',1,'Booking settings',1),(334,'global.nav.page1',3,'Налаштування бронювання',1),(335,'global.nav.page3',1,'Channel manager',1),(336,'global.nav.page3',3,'Канал менеджер',1),(337,'global.nav.page5',1,'Settings',1),(338,'global.nav.page5',3,'Налаштування',1),(339,'global.nav.page6',1,'Reference',1),(340,'global.nav.page6',3,'Довідники',1),(341,'global.nav.page9',1,'System',1),(342,'global.nav.page9',3,'Система',1),(350,'table.logs.col.date',1,'Date',1),(351,'table.logs.col.date',3,'Дата',1),(352,'table.logs.col.information',1,'Information',1),(353,'table.logs.col.information',3,'Інформація',1),(354,'global.menu.refresh',1,'Refresh',1),(355,'global.menu.refresh',3,'Оновити',1),(356,'table.localizations.col.languageId',1,'Language',1),(357,'table.localizations.col.languageId',3,'Мова',1),(360,'table.localizations.col.textKey',1,'Key',1),(361,'table.localizations.col.textKey',3,'Ключ',1),(362,'table.localizations.col.textValue',1,'Value / Text',1),(363,'table.localizations.col.textValue',3,'Значення / Текст',1),(368,'table.calendar.cellLabel.weekdays',1,'[\"Mo\",\"Tu\",\"We\",\"Th\",\"Fr\",\"Sa\",\"Su\"]',1),(369,'table.calendar.cellLabel.weekdays',3,'[\"Пн\",\"Вт\",\"Ср\",\"Чт\",\"Пт\",\"Сб\",\"Нд\"]',1),(370,'table.calendar.cellLabel.months',1,'[\"January\",\"February\",\"March\",\"April\",\"May\",\"June\",\"July\",\"August\",\"September\",\"October\",\"November\",\"December\"]',1),(371,'table.calendar.cellLabel.months',3,'[\"Січень\",\"Лютий\",\"Березень\",\"Квітень\",\"Травень\",\"Червень\",\"Липень\",\"Серпень\",\"Вересень\",\"Жовтень\",\"Листопад\",\"Грудень\"]',1),(372,'enumeration.yesNo.no',1,'No',1),(373,'enumeration.yesNo.no',3,'Ні',1),(374,'enumeration.yesNo.yes',1,'Yes',1),(375,'enumeration.yesNo.yes',3,'Так',1),(376,'global.button.no',1,'No',1),(377,'global.button.no',3,'Ні',1),(378,'global.button.yes',1,'Yes',1),(379,'global.button.yes',3,'Так',1),(380,'enumeration.reasonCancellation.request',1,'At the request of the client',1),(381,'enumeration.reasonCancellation.request',3,'За бажанням клієнта',1),(382,'enumeration.reasonCancellation.prepayment',1,'Prepayment not made',1),(383,'enumeration.reasonCancellation.prepayment',3,'Передоплата не внесена',1),(384,'modalWindow.inscription.changeData',1,'Change data',1),(385,'modalWindow.inscription.changeData',3,'Зміна даних',1),(386,'forma.bookingSettings.inscription.priceForChildren',1,'Child accommodation cost',1),(387,'forma.bookingSettings.inscription.priceForChildren',3,'Вартість проживання дитини',1),(396,'forma.bookingSettings.inscription.priceAdditionalGuests',1,'For each additional guest beyond base price - Price per person / night',1),(397,'forma.bookingSettings.inscription.priceAdditionalGuests',3,'За кожного наступного гостя поза базовим прайсом - Ціна за особу / ніч',1),(398,'forma.bookingSettings.inscription.countGuestsBasePrice',1,'Number of guests in base price',1),(399,'forma.bookingSettings.inscription.countGuestsBasePrice',3,'Кількість гостей у базовому прайсі',1),(400,'forma.bookingSettings.message.minimumDays',1,'Minimum days',1),(401,'forma.bookingSettings.message.minimumDays',3,'Мінімальна кількість днів',1),(402,'forma.bookingSettings.inscription.price',1,'Price',1),(403,'forma.bookingSettings.inscription.price',3,'Ціна',1),(404,'forma.bookingSettings.inscription.numberDaysCalendar',1,'Number of available days in calendar',1),(405,'forma.bookingSettings.inscription.numberDaysCalendar',3,'Кількість доступних днів в календарі',1),(406,'forma.bookingSettings.inscription.periodLength',1,'Number of months to display in calendar',1),(407,'forma.bookingSettings.inscription.periodLength',3,'Кількість місяців виводити у календар',1),(408,'forma.bookingSettings.inscription.priceAdditionalCleaning',1,'Additional cleaning cost',1),(409,'forma.bookingSettings.inscription.priceAdditionalCleaning',3,'Вартість додаткового прибирання',1),(410,'forma.bookingSettings.inscription.priceCleaning',1,'Cleaning cost upon check-out',1),(411,'forma.bookingSettings.inscription.priceCleaning',3,'Вартість прибирання під час виселення',1),(412,'forma.bookingSettings.message.maxChildren',1,'Maximum children',1),(413,'forma.bookingSettings.message.maxChildren',3,'Максимальна кількість дітей',1),(414,'forma.bookingSettings.message.maxGuest',1,'Maximum guests',1),(415,'forma.bookingSettings.message.maxGuest',3,'Максимальна кількість гостей',1),(416,'forma.bookingSettings.inscription.bedLinenChangeInterval',1,'Bed linen change interval - days',1),(417,'forma.bookingSettings.inscription.bedLinenChangeInterval',3,'Інтервал зміни постільної білизни - днів',1),(418,'forma.bookingSettings.inscription.costChangingBedlinen',1,'Bed linen change cost',1),(419,'forma.bookingSettings.inscription.costChangingBedlinen',3,'Вартість зміни постільної білизни',1),(420,'forma.bookingSettings.inscription.paymentDeferment',1,'Payment deferment days',1),(421,'forma.bookingSettings.inscription.paymentDeferment',3,'Відстрочка платежу днів',1),(422,'forma.bookingSettings.inscription.numberDaysFreeCancellation',1,'Number of days before arrival for free cancellation',1),(423,'forma.bookingSettings.inscription.numberDaysFreeCancellation',3,'Кількість днів до заїзду можливе безкоштовне скасування',1),(424,'forma.bookingSettings.inscription.ageChild',1,'Maximum child age',1),(425,'forma.bookingSettings.inscription.ageChild',3,'Максимальний вік дитини',1),(426,'forma.bookingSettings.inscription.checkOutTime',1,'Check-out time',1),(427,'forma.bookingSettings.inscription.checkOutTime',3,'Час виселення',1),(428,'forma.bookingSettings.inscription.checkInTime',1,'Check-in time',1),(429,'forma.bookingSettings.inscription.checkInTime',3,'Час заселення',1),(430,'forma.bookingSettings.inscription.maxDaysArrival',1,'Maximum days from booking to check-in date',1),(431,'forma.bookingSettings.inscription.maxDaysArrival',3,'Максимальна кількість днів від бронювання до дати заселення',1),(432,'forma.bookingSettings.inscription.coordinates',1,'Coordinates',1),(433,'forma.bookingSettings.inscription.coordinates',3,'Координати',1),(434,'forma.bookingSettings.inscription.googleMaps',1,'Google Maps (Share)',1),(435,'forma.bookingSettings.inscription.googleMaps',3,'Карта Google(Поділитися)',1),(436,'forma.bookingSettings.inscription.publish',1,'Publish',1),(437,'forma.bookingSettings.inscription.publish',3,'Публікувати',1),(438,'forma.bookingSettings.inscription.channel',1,'Also used in Channel manager',1),(439,'forma.bookingSettings.inscription.channel',3,'Використовується також в Channel manager',1),(440,'forma.global.button.save',1,'Save settings',1),(441,'forma.global.button.save',3,'Зберегти налаштування',1),(442,'forma.systemSettings.inscription.paymentProviderAccount',1,'Merchant login',1),(443,'forma.systemSettings.inscription.paymentProviderAccount',3,'Логін продавця',1),(444,'forma.systemSettings.inscription.paymentProviderPassword',1,'Merchant key',1),(445,'forma.systemSettings.inscription.paymentProviderPassword',3,'Ключ продавця',1),(446,'forma.systemSettings.inscription.mailHost',1,'Outgoing mail server (SMTP)',1),(447,'forma.systemSettings.inscription.mailHost',3,'Сервер вихідної пошти',1),(448,'forma.systemSettings.inscription.mailUser',1,'Outgoing mail server login',1),(449,'forma.systemSettings.inscription.mailUser',3,'Логін сервера вихідної пошти',1),(450,'forma.systemSettings.inscription.mailPass',1,'Outgoing mail server password',1),(451,'forma.systemSettings.inscription.mailPass',3,'Пароль сервера вихідної пошти',1),(452,'forma.bookingSettings.inscription.telefon',1,'Phone number',1),(453,'forma.bookingSettings.inscription.telefon',3,'Телефон',1),(454,'forma.systemSettings.inscription.telegramBotIp',1,'Telegram Bot IP',1),(455,'forma.systemSettings.inscription.telegramBotIp',3,'Telegram Bot Ip',1),(456,'forma.systemSettings.inscription.captchaSecret',1,'reCAPTCHA (Secret key)',1),(457,'forma.systemSettings.inscription.captchaSecret',3,'Captcha (secret)',1),(458,'forma.systemSettings.inscription.captchaSitekey',1,'reCAPTCHA (Site key)',1),(459,'forma.systemSettings.inscription.captchaSitekey',3,'Captcha (site key)',1),(460,'forma.systemSettings.inscription.viberBotIp',1,'Viber token',1),(461,'forma.systemSettings.inscription.viberBotIp',3,'Viber token',1),(462,'forma.systemSettings.inscription.viberSendName',1,'Viber sender name',1),(463,'forma.systemSettings.inscription.viberSendName',3,'Viber name',1),(464,'forma.systemSettings.inscription.bed24ApiKey',1,'Beds24 API key',1),(465,'forma.systemSettings.inscription.bed24ApiKey',3,'Bed 24 api key',1),(466,'forma.systemSettings.inscription.domain',1,'Domain',1),(467,'forma.systemSettings.inscription.domain',3,'Домен',1),(468,'forma.systemSettings.inscription.testDomain',1,'Test domain',1),(469,'forma.systemSettings.inscription.testDomain',3,'Тестовий домен',1),(470,'forma.systemSettings.inscription.isPaymentSystemUsed',1,'Use payment system',1),(471,'forma.systemSettings.inscription.isPaymentSystemUsed',3,'Використовувати платіжну систему',1),(472,'forma.systemSettings.inscription.paymentProviderAccountTest',1,'Test Merchant login',1),(473,'forma.systemSettings.inscription.paymentProviderAccountTest',3,'Тестовий логін продавця',1),(474,'forma.systemSettings.inscription.paymentProviderPasswordTest',1,'Test Merchant key',1),(475,'forma.systemSettings.inscription.paymentProviderPasswordTest',3,'Тестовий ключ продавця',1),(476,'forma.systemSettings.inscription.paymentProviderTestMode',1,'Payment provider test mode',1),(477,'forma.systemSettings.inscription.paymentProviderTestMode',3,'Тестовий режим платіжного провайдера',1),(478,'forma.systemSettings.inscription.c1',1,'1C System',1),(479,'forma.systemSettings.inscription.c1',3,'1С',1),(480,'forma.systemSettings.inscription.settings',1,'General settings',1),(481,'forma.systemSettings.inscription.settings',3,'Загальні налаштування',1),(482,'forma.reference.inscription.tasks',1,'Tasks',1),(483,'forma.reference.inscription.tasks',3,'Завдання',1),(484,'forma.reference.inscription.users',1,'Users',1),(485,'forma.reference.inscription.users',3,'Користувачі',1),(486,'forma.reference.inscription.apartments',1,'Apartments',1),(487,'forma.reference.inscription.apartments',3,'Апартаменти',1),(488,'forma.reference.inscription.languages',1,'Languages',1),(489,'forma.reference.inscription.languages',3,'Мова',1),(490,'forma.reference.inscription.currencies',1,'Currencies',1),(491,'forma.reference.inscription.currencies',3,'Валюта',1),(492,'forma.calendar.button.setData',1,'Set calendar data',1),(493,'forma.calendar.button.setData',3,'Встановити дані календаря',1),(494,'global.nav.action',1,'Action',1),(495,'global.nav.action',3,'Дія',1),(496,'global.nav.chooseApartments',1,'Select apartments',1),(497,'global.nav.chooseApartments',3,'Вибрати апартаменти',1),(498,'global.nav.out',1,'Log out',1),(499,'global.nav.out',3,'Вихід',1),(500,'forma.authorization.inscription.login',1,'Login',1),(501,'forma.authorization.inscription.login',3,'Логін',1),(502,'forma.authorization.button.login',1,'Get dynamic password',1),(503,'forma.authorization.button.login',3,'Отримати динамічний пароль',1),(504,'forma.channel.inscription.tableName',1,'Channel manager calendar price',1),(505,'forma.channel.inscription.tableName',3,'Channel manager calendar price',1),(506,'forma.channel.inscription.use',1,'Use a channel manager for apartments',1),(507,'forma.channel.inscription.use',3,'Використовувати Chanel manager для апартаментів',1),(508,'forma.channel.inscription.key',1,'Property key <Channel manager>',1),(509,'forma.channel.inscription.key',3,' Об`єкт <Channel manager>',1),(510,'forma.channel.inscription.roomNumer',1,'Room number <Channel manager>',1),(511,'forma.channel.inscription.roomNumer',3,'Номер кімнати <Channel manager>',1),(512,'forma.authorization.inscription.dynamicPassword',1,'Dynamic password',1),(513,'forma.authorization.inscription.dynamicPassword',3,'Динамічний пароль',1),(514,'forma.authorization.button.authorize',1,'Log in',1),(515,'forma.authorization.button.authorize',3,'Авторизуватися',1),(516,'forma.authorization.button.didNotReceivePassword',1,'Did not receive dynamic password',1),(517,'forma.authorization.button.didNotReceivePassword',3,'Не отримали динамічний пароль',1),(622,'modalWindow.inscription.info',1,'Information',1),(623,'modalWindow.inscription.info',3,'Інформація',1),(624,'forma.calendar.modalWindow.setBasePrice',1,'Set base price?',1),(625,'forma.calendar.modalWindow.setBasePrice',3,'Встановити базову вартість?',1),(626,'forma.calendar.editor.minimumDays',1,'Minimum number of nights',1),(627,'forma.calendar.editor.minimumDays',3,'Мінімальна кількість ночей',1),(628,'forma.calendar.modalWindow.setMinimumDays',1,'Set minimum number of nights?',1),(629,'forma.calendar.modalWindow.setMinimumDays',3,'Встановити мінімальну кількість ночей?',1),(630,'forma.calendar.modalWindow.noDatesSelected',1,'No dates selected in the calendar',1),(631,'forma.calendar.modalWindow.noDatesSelected',3,'Не обрані дати в календарі',1),(632,'modalWindow.inscription.technicalProblems',1,'Sorry. It looks like we are experiencing technical difficulties.',1),(633,'modalWindow.inscription.technicalProblems',3,'Вибачте. Схоже, у нас виникли технічні проблеми.',1),(634,'modalWindow.inscription.noDataToSave',1,'No data to save',1),(635,'modalWindow.inscription.noDataToSave',3,'Немає даних для збереження',1),(636,'forma.editor.price',1,'Cost',1),(637,'forma.editor.price',3,'Вартість',1),(638,'modalWindow.inscription.fillRequiredFields',1,'Please fill in the fields highlighted in red.',1),(639,'modalWindow.inscription.fillRequiredFields',3,'Заповніть поля, виділені червоним кольором.',1),(640,'modalWindow.button.ok',1,'OK',1),(641,'modalWindow.button.ok',3,'Добре',1),(642,'modalWindow.inscription.error',1,'Error',1),(643,'modalWindow.inscription.error',3,'Помилка',1),(644,'modalWindow.inscription.question',1,'Question',1),(645,'modalWindow.inscription.question',3,'Питання',1),(646,'modalWindow.inscription.saveSettings',1,'Save settings?',1),(647,'modalWindow.inscription.saveSettings',3,'Зберегти налаштування?',1),(650,'forma.calendar.modalWindow.dateIsClosed',1,'The date is closed?',1),(651,'forma.calendar.modalWindow.dateIsClosed',3,'Дата закрита?',1),(654,'message.bed24.exportError',1,'Error exporting booking to channel manager: %s\"',1),(655,'message.bed24.exportError',3,'Помилка експорту бронювання в менеджер каналів: %s\"',1),(656,'message.bed24.uploadSuccessful',1,'Upload to channel calendar successful!',1),(657,'message.bed24.uploadSuccessful',3,'Завантаження в календар каналу успішне!',1),(658,'message.authorization.dynamicPasswordNotSpecified',1,'Dynamic password is not specified',1),(659,'message.authorization.dynamicPasswordNotSpecified',3,'Динамічний пароль не вказано',1),(660,'message.authorization.invalidPassword',1,'Invalid password',1),(661,'message.authorization.invalidPassword',3,'Невірний пароль',1),(662,'message.authorization.invalidLogin',1,'Invalid login',1),(663,'message.authorization.invalidLogin',3,'Невірний логін',1),(664,'message.system.unexpectedError',1,'Something went wrong on our end. Please try again or contact support if the issue persists.',1),(665,'message.system.unexpectedError',3,'Щось пішло не так. Будь ласка, спробуйте ще раз або зверніться до підтримки, якщо проблема не зникає.',1),(666,'message.bookingManager.noData',1,'No data to process',1),(667,'message.bookingManager.noData',3,'Немає даних для обробки',1),(668,'message.bookingManager.changesSaved',1,'Changes saved successfully',1),(669,'message.bookingManager.changesSaved',3,'Зміни успішно збережено',1),(670,'message.bookingManager.importedPaymentDeleteError',1,'Payment %s was imported from the payment system and cannot be deleted.',1),(671,'message.bookingManager.importedPaymentDeleteError',3,'Платіж %s був імпортований з платіжної системи і не може бути видалений.',1),(672,'message.bookingManager.paymentDeleteSuccess',1,'Payment %s has been successfully deleted.',1),(673,'message.bookingManager.paymentDeleteSuccess',3,'Платіж %s успішно видалено.',1),(686,'message.bookingManager.paymentAddSuccess',1,'Payment %s has been successfully added.',1),(687,'message.bookingManager.paymentAddSuccess',3,'Платіж %s успішно додано.',1),(688,'message.bookingManager.fiscalCheckUploadError',1,'Fiscal check upload error',1),(689,'message.bookingManager.fiscalCheckUploadError',3,'Помилка завантаження фіскального чека',1),(690,'message.bookingManager.guestMessageSent',1,'Message sent successfully.',1),(691,'message.bookingManager.guestMessageSent',3,'Повідомлення успішно надіслано.',1),(692,'message.bookingManager.bookingConflict',1,'Sorry, these dates have already been booked.',1),(693,'message.bookingManager.bookingConflict',3,'Вибачте, але ці дати вже хтось забронював.',1),(694,'message.bookingManager.bookingCreated',1,'Booking has been successfully created.',1),(695,'message.bookingManager.bookingCreated',3,'Бронювання сформоване.',1),(696,'message.bookingManager.reservationCanceled',1,'Reservation canceled!',1),(697,'message.bookingManager.reservationCanceled',3,'Бронювання скасовано!',1),(698,'message.system.gitPullSuccess',1,'Git pull successfully completed.',1),(699,'message.system.gitPullSuccess',3,'Завантаження з git успішне.',1),(700,'message.system.gitPushSuccess',1,'Git push successfully completed.',1),(701,'message.system.gitPushSuccess',3,'Вигрузка в git успішна.',1),(702,'message.system.rebuildSiteSuccess',1,'Site rebuild successfully completed.',1),(703,'message.system.rebuildSiteSuccess',3,'Перебудування сайта успішне.',1),(704,'message.system.apartmentDaysEmpty',1,'Apartment %s: Apartment settings -> Booking settings -> Number of available days in the calendar is empty.',1),(705,'message.system.apartmentDaysEmpty',3,'Апартаменти %s: Налаштування апартаментів -> Налаштування бронювання -> Кількість доступних днів у календарі не заповнено.',1),(706,'message.system.apartmentMinDaysEmpty',1,'Apartment %s: Apartment settings -> Booking settings -> Minimum days is empty.',1),(707,'message.system.apartmentMinDaysEmpty',3,'Апартаменти %s: Налаштування апартаментів -> Налаштування бронювання -> Мінімум днів не заповнено.',1),(708,'message.system.apartmentPriceEmpty',1,'Apartment %s: Apartment settings -> Booking settings -> Price is empty.',1),(709,'message.system.apartmentPriceEmpty',3,'Апартаменти %s: Налаштування апартаментів -> Налаштування бронювання -> Ціна не заповнена.',1),(710,'message.system.calendarPartiallyUploaded',1,'Calendar partially uploaded',1),(711,'message.system.calendarPartiallyUploaded',3,'Календар завантажено частково.',1),(712,'message.system.calendarUploaded',1,'Calendar uploaded',1),(713,'message.system.calendarUploaded',3,'Календар завантажено.',1),(714,'message.system.calendarNotUploaded',1,'Calendar not uploaded',1),(715,'message.system.calendarNotUploaded',3,'Календар не завантажено.',1),(716,'message.system.channelPriceTableNotFilled',1,'Apartment %s: Apartment settings -> Channel manager -> Channel manager calendar price table is not filled.',1),(717,'message.system.channelPriceTableNotFilled',3,'Апартаменти %s: Налаштування апартаментів -> Менеджер каналів -> Таблиця цін календаря менеджера каналів не заповнена.',1),(718,'message.system.channelRoomIdEmpty',1,'Apartment %s: Apartment settings -> Channel manager -> Room number <Channel manager> is empty.',1),(719,'message.system.channelRoomIdEmpty',3,'Апартаменти %s: Налаштування апартаментів -> Менеджер каналів -> Номер кімнати <Менеджер каналів> порожній.',1),(720,'message.system.noApartmentsForChannelSync',1,'No apartments found with active Apartment settings -> Channel manager -> Use a channel manager for apartments',1),(721,'message.system.noApartmentsForChannelSync',3,'Не знайдено апартаментів з активними Налаштуваннями апартаментів -> Менеджер каналів -> Використовувати Chanel manager для апартаментів',1),(722,'message.system.channelExchangeFailed',1,'Exchange with channel manager failed. Fill in the data or disable Apartment settings -> Channel manager -> Upload reservation to chanel_manager.',1),(723,'message.system.channelExchangeFailed',3,'Обмін з менеджером каналів завершився помилкою. Заповніть дані або вимкніть Налаштування апартаментів -> Менеджер каналів -> Вивантаження бронювань у менеджер каналів.',1),(724,'message.system.pullProhibited',1,'Pull is prohibited on the development server!',1),(725,'message.system.pullProhibited',3,'Pull заборонено на сервері розробки (development)!',1),(726,'message.system.pushProhibited',1,'Push is prohibited on the production server!',1),(727,'message.system.pushProhibited',3,'Push заборонено на робочому сервері (production)!',1),(728,'message.system.save',1,'Saved!',1),(729,'message.system.save',3,'Сбережено!',1),(730,'message.system.errorResizeDeleteOriginal',1,'You cannot delete the original resize because other resizes still remain',1),(731,'message.system.errorResizeDeleteOriginal',3,'Ви не можете видалити оригінальний розмір, оскільки інші змінені розміри все ще залишаються',1),(732,'message.dataProvider.NoDataToSave',1,'No data to save',1),(733,'message.dataProvider.NoDataToSave',3,'Немає даних для збереження',1),(734,'message.system.EmailSuccessfullySent',1,'Email successfully sent %s',1),(735,'message.system.EmailSuccessfullySent',3,'Email успішно надіслано %s',1),(738,'message.system.NoMessengersAvailableToSendMessage',1,'No messengers available to send message',1),(739,'message.system.NoMessengersAvailableToSendMessage',3,'Немає доступних месенджерів для надсилання повідомлення',1),(740,'message.system.MessageWasNotSentThroughAnyCommunicationChannel',1,'Message was not sent through any communication channel.',1),(741,'message.system.MessageWasNotSentThroughAnyCommunicationChannel',3,'Повідомлення не було надіслано через жоден канал звʼязку.',1),(798,'message.system.ViberSuccessfullySent',1,'Viber successfully sent',1),(799,'message.system.ViberSuccessfullySent',3,'Viber успішно надіслано',1),(800,'message.system.ViberFileSuccessfullySent',1,'Viber file successfully sent',1),(801,'message.system.ViberFileSuccessfullySent',3,'Файл у Viber успішно надіслано',1),(802,'message.system.UnknownViberError',1,'Unknown Viber Error: %s',1),(803,'message.system.UnknownViberError',3,'Невідома помилка Viber: %s',1),(804,'message.system.CurlError',1,'cURL Error: %s',1),(805,'message.system.CurlError',3,'Помилка cURL: %s',1),(806,'message.system.TelegramSuccessfullySent',1,'Telegram successfully sent',1),(807,'message.system.TelegramSuccessfullySent',3,'Telegram успішно надіслано',1),(808,'message.system.TelegramFileSuccessfullySent',1,'Telegram file successfully sent',1),(809,'message.system.TelegramFileSuccessfullySent',3,'Файл у Telegram успішно надіслано',1),(810,'message.messengerBot.unknownTelegramError',1,'Unknown Telegram Error: %s',1),(811,'message.messengerBot.unknownTelegramError',3,'Невідома помилка Telegram: %s',1),(812,'message.messengerBot.successConnected',1,'Thank you, you are connected! 🎉',1),(813,'message.messengerBot.successConnected',3,'Дякуємо, ви підключені! 🎉',1),(814,'message.phinxRunner.migrationCompleted',1,'Database migration successfully completed.',1),(815,'message.phinxRunner.migrationCompleted',3,'Міграцію бази даних успішно завершено.',1),(816,'message.wayForPay.PaymentSystemDisabled',1,'Payment system is disabled : <General settings><Settings><Create invoices for payment>',1),(817,'message.wayForPay.PaymentSystemDisabled',3,'Платіжна система вимкнена : <Загальні налаштування><Налаштування><Формувати рахунки на оплату>',1),(818,'message.wayForPay.FieldsNotFilledTestMode',1,'Payment system (TEST MODE). Fields are not filled: <General settings><Settings><Merchant login / Merchant key>',1),(819,'message.wayForPay.FieldsNotFilledTestMode',3,'Платіжна система (ТЕСТОВИЙ РЕЖИМ). Поля не заповнені: <Загальні налаштування><Налаштування><Логін продавця / Ключ продавця>',1),(820,'message.wayForPay.fieldsNotFilledLiveMode',1,'Payment system. Fields are not filled: <General settings><Settings><Merchant login / Merchant key>',1),(821,'message.wayForPay.fieldsNotFilledLiveMode',3,'Платіжна система. Поля не заповнені: <Загальні налаштування><Налаштування><Логін продавця / Ключ продавця>',1),(822,'message.wayForPay.currenciesNotUpdated',1,'Currencies NOT updated: %s',1),(823,'message.wayForPay.currenciesNotUpdated',3,'Валюти НЕ оновлено: %s',1),(824,'message.wayForPay.currenciesNotUpdatedTableNotFilled',1,'Currencies NOT updated. Table not filled: <General settings><References> Currency',1),(825,'message.wayForPay.currenciesNotUpdatedTableNotFilled',3,'Валюти НЕ оновлено. Таблиця не заповнена: <Загальні налаштування><Довідники> Валюта',1),(828,'message.wayForPay.attributeNotSetBaseForSite',1,'Attribute not set: Base for site <General settings><References> Table Currency',1),(829,'message.wayForPay.attributeNotSetBaseForSite',3,'Атрибут не вказано: База для сайта <Загальні налаштування><Довідники> Таблиця Валюта',1),(830,'message.wayForPay.currenciesUpdated',1,'Currencies updated',1),(831,'message.wayForPay.currenciesUpdated',3,'Валюти оновлено',1),(832,'message.wayForPay.currenciesPartiallyUpdated',1,'Currencies partially updated',1),(833,'message.wayForPay.currenciesPartiallyUpdated',3,'Валюти оновлено частково',1),(834,'message.wayForPay.noDataToSave',1,'No data to save',1),(835,'message.wayForPay.noDataToSave',3,'Немає даних для збереження',1),(836,'message.wayForPay.invoiceNotGenerated',1,'Invoice %s has not been generated: %s',1),(837,'message.wayForPay.invoiceNotGenerated',3,'Рахунок %s не було згенеровано: %s',1),(838,'message.wayForPay.invoiceSuccessfullyGenerated',1,'Invoice %s successfully generated',1),(839,'message.wayForPay.invoiceSuccessfullyGenerated',3,'Рахунок %s успішно згенеровано',1),(840,'message.wayForPay.invoiceCannotBeDeletedWithTransactions',1,'Invoice %s cannot be deleted as it contains associated payment transactions.',1),(841,'message.wayForPay.invoiceCannotBeDeletedWithTransactions',3,'Рахунок %s не може бути видалений, оскільки він містить пов’язані платіжні транзакції.',1),(842,'message.wayForPay.invoiceNotDeleted',1,'Invoice %s has not been deleted: %s',1),(843,'message.wayForPay.invoiceNotDeleted',3,'Рахунок %s не було видалено: %s',1),(848,'message.wayForPay.invoiceSuccessfullyDeleted',1,'Invoice %s successfully deleted',1),(849,'message.wayForPay.invoiceSuccessfullyDeleted',3,'Рахунок %s успішно видалено',1),(850,'message.wayForPay.invalidLogin',1,'Invalid login',1),(851,'message.wayForPay.invalidLogin',3,'Невірний логін',1),(852,'message.wayForPay.fundsForInvoiceNotRefunded',1,'Funds for invoice %s have not been refunded. %s',1),(853,'message.wayForPay.fundsForInvoiceNotRefunded',3,'Кошти за рахунком %s не було повернено. %s',1),(854,'message.wayForPay.fundsForInvoiceSuccessfullyRefunded',1,'Funds for invoice %s have been successfully refunded.',1),(855,'message.wayForPay.fundsForInvoiceSuccessfullyRefunded',3,'Кошти за рахунком %s успішно повернено.',1),(856,'table.bookings.val.countNights',1,'Number nights ',1),(857,'table.bookings.val.countNights',3,'Кількість ночей ',1),(858,'table.bookings.val.countAdultGuest',1,'Adult guest ',1),(859,'table.bookings.val.countAdultGuest',3,'Дорослих гостей ',1),(860,'table.bookings.val.countChildren',1,'Children ',1),(861,'table.bookings.val.countChildren',3,'Дітей ',1),(874,'table.bookings.val.rate',1,'Rate',1),(875,'table.bookings.val.rate',3,'Курс',1),(876,'table.bookings.val.hold',1,'Hold',1),(877,'table.bookings.val.hold',3,'Утримано',1),(878,'table.bookings.val.paid',1,'Paid',1),(879,'table.bookings.val.paid',3,'Оплачено',1),(880,'enumeration.paymentType.hold',1,'Hold',1),(881,'enumeration.paymentType.hold',3,'Утримання (Hold)',1),(882,'enumeration.paymentType.available',1,'Non-cash payment',1),(883,'enumeration.paymentType.available',3,'Безготівковий платіж',1),(884,'enumeration.paymentType.cash',1,'Cash',1),(885,'enumeration.paymentType.cash',3,'Готівка',1),(886,'enumeration.paymentsStatus.approved',1,'Paid',1),(887,'enumeration.paymentsStatus.approved',3,'Отримано',1),(888,'enumeration.paymentsStatus.waitingAuthComplete',1,'Waiting Auth',1),(889,'enumeration.paymentsStatus.waitingAuthComplete',3,'Очікує авторизації',1),(890,'enumeration.paymentsStatus.voided',1,'Voided',1),(891,'enumeration.paymentsStatus.voided',3,'Анульовано',1),(892,'enumeration.paymentsStatus.refunded',1,'Refunded',1),(893,'enumeration.paymentsStatus.refunded',3,'Повернено',1),(894,'enumeration.resize.original',1,'Original',1),(895,'enumeration.resize.original',3,'Оригінал',1),(896,'enumeration.reasonCancellation.notCanceled',1,'Not canceled',1),(897,'enumeration.reasonCancellation.notCanceled',3,'Не скасовано',1),(898,'enumeration.role.guest',1,'Guest',1),(899,'enumeration.role.guest',3,'Гість',1),(900,'enumeration.role.manager',1,'Manager',1),(901,'enumeration.role.manager',3,'Менеджер',1),(902,'enumeration.role.anonymous',1,'Anonymous',1),(903,'enumeration.role.anonymous',3,'Анонім',1),(904,'enumeration.reservationSource.site',1,'Site',1),(905,'enumeration.reservationSource.site',3,'Сайт',1),(906,'enumeration.reservationSource.adminPanel',1,'Admin panel',1),(907,'enumeration.reservationSource.adminPanel',3,'Адмін-панель',1),(908,'enumeration.reservationSource.channel',1,'Channel Manager',1),(909,'enumeration.reservationSource.channel',3,'Менеджер каналов',1),(910,'table.bookings.val.countAdditionalBedLinenChange',1,'Additional change of bed linen',1),(911,'table.bookings.val.countAdditionalBedLinenChange',3,'Додаткова зміна постілі',1),(912,'table.bookings.val.countAdditionalCleaning',1,'Additional cleaning',1),(913,'table.bookings.val.countAdditionalCleaning',3,'Додаткове прибирання',1),(914,'table.bookings.val.completed',1,'Completed',1),(915,'table.bookings.val.completed',3,'Завершено',1),(916,'table.calendar.inscription',1,'Please fill in the `Number of months to display in the calendar` field in the booking settings.',1),(917,'table.calendar.inscription',3,'Будь ласка, заповніть поле «Кількість місяців для відображення в календарі» в налаштуваннях бронювання.',1),(918,'global.message',1,'List of unsaved data',1),(919,'global.message',3,'Список не збереженних данних',1),(936,'templates.templatesContactConfirmation.emailConfirmationRequest.title',1,'Email Verification',1),(937,'templates.templatesContactConfirmation.emailConfirmationRequest.title',3,'Підтвердження Email',1),(938,'templates.templatesContactConfirmation.emailConfirmationRequest.description',1,'Welcome! To unlock and complete your booking form on the <strong>%s</strong> website, please confirm your email address.',1),(939,'templates.templatesContactConfirmation.emailConfirmationRequest.description',3,'Ласкаво просимо! Щоб розблокувати та заповнити форму бронювання на сайті <strong>%s</strong>, будь ласка, підтвердьте свою електронну адресу.',1),(940,'templates.templatesContactConfirmation.emailConfirmationRequest.button_text',1,'Confirm Email & Proceed',1),(941,'templates.templatesContactConfirmation.emailConfirmationRequest.button_text',3,'Підтвердити Email та продовжити',1),(942,'templates.templatesContactConfirmation.emailConfirmationRequest.warning',1,'* Please note: this link is valid for single use only and expires in <strong>%s hour.</strong>',1),(943,'templates.templatesContactConfirmation.emailConfirmationRequest.warning',3,'* Будь ласка, зверніть увагу: це посилання дійсне лише для одноразового використання та анулюється через <strong>%s годину.</strong>.',1),(944,'templates.templatesContactConfirmation.emailConfirmationRequest.alternative_link',1,'If the button above does not work, copy and paste this link into your browser address bar:',1),(945,'templates.templatesContactConfirmation.emailConfirmationRequest.alternative_link',3,'Якщо кнопка вище не працює, скопіюйте та вставте це посилання в адресний рядок вашого браузера:',1),(946,'templates.templatesContactConfirmation.successConfirmationPage.heading',1,'Successfully Confirmed!',1),(947,'templates.templatesContactConfirmation.successConfirmationPage.description',1,'Your email has been activated. You can now close this tab and return to your booking.',1),(948,'templates.templatesContactConfirmation.successConfirmationPage.heading',3,'Успішно підтверджено!',1),(949,'templates.templatesContactConfirmation.successConfirmationPage.description',3,'Ваш email було активовано. Тепер ви можете закрити цю вкладку та повернутися до вашого бронювання.',1),(950,'templates.templatesTelegram.message.connect_request',1,'Click the button below to connect',1),(951,'templates.templatesTelegram.message.connect_request',3,'Натисніть кнопку для підключення',1),(952,'templates.templatesTelegram.button.connect',1,'Connect 🔗',1),(953,'templates.templatesTelegram.button.connect',3,'Підключитись 🔗',1),(954,'templates.templatesViber.message.connect_request',1,'Click the button below to connect to Viber',1),(955,'templates.templatesViber.message.connect_request',3,'Натисніть кнопку для підключення до Viber',1),(956,'templates.templatesViber.button.connect',1,'Connect 💜',1),(957,'templates.templatesViber.button.connect',3,'Підключитись 💜',1),(960,'message.system.webhookSetSuccessfully',1,'Webhook has been set successfully',1),(961,'message.system.webhookSetSuccessfully',3,'Вебхук успішно встановлено',1),(962,'templates.TemplatesContactConfirmation.formaVerification.identityVerification',3,'Підтвердження особи',1),(963,'templates.TemplatesContactConfirmation.formaVerification.emailInstruction',3,'Будь ласка, підтвердіть ваш Email або підпишіться на один із месенджерів для доступу до сторінки бронювання.',1),(964,'templates.TemplatesContactConfirmation.formaVerification.buttonEmailLink',3,'Отримати посилання на Email',1),(965,'templates.TemplatesContactConfirmation.formaVerification.dividerText',3,'АБО ЧЕРЕЗ МЕСЕНДЖЕР',1),(966,'templates.TemplatesContactConfirmation.formaVerification.buttonTelegram',3,'Підключити Telegram',1),(967,'templates.TemplatesContactConfirmation.formaVerification.buttonViber',3,'Підключити Viber',1),(968,'templates.TemplatesContactConfirmation.formaVerification.wrongRecipientWarning',3,'Якщо ви отримали цей лист помилково, просто проігноруйте його.',1),(969,'templates.TemplatesContactConfirmation.formaVerification.identityVerification',1,'Identity Verification',1),(970,'templates.TemplatesContactConfirmation.formaVerification.emailInstruction',1,'Please confirm your Email or subscribe to one of the messengers to access the booking page.',1),(971,'templates.TemplatesContactConfirmation.formaVerification.buttonEmailLink',1,'Get link via Email',1),(972,'templates.TemplatesContactConfirmation.formaVerification.dividerText',1,'OR VIA MESSENGER',1),(973,'templates.TemplatesContactConfirmation.formaVerification.buttonTelegram',1,'Connect Telegram',1),(974,'templates.TemplatesContactConfirmation.formaVerification.buttonViber',1,'Connect Viber',1),(975,'templates.TemplatesContactConfirmation.formaVerification.wrongRecipientWarning',1,'If you received this email by mistake, please ignore it.',1),(976,'message.PhinxRunner.file_generated',1,'File is generated',1),(977,'message.PhinxRunner.file_generated',3,'Файл сформован',1),(980,'message.phinxRunner.fileGenerated',1,'File is generated',1),(981,'message.phinxRunner.fileGenerated',3,'Файл сформован',1),(982,'global.nav.calendarPage',1,'Calendar',1),(983,'global.nav.calendarPage',3,'Календар',1),(984,'templates.TemplatesContactConfirmation.formaVerification.inputTokenLabel',1,'Enter token',1),(985,'templates.TemplatesContactConfirmation.formaVerification.inputTokenLabel',3,'Введіть токен',1),(987,'userManagementService.message.emailNotProvided',3,'Емаіл не вказан.',1),(988,'userManagementService.message.tokenDoesNotBelongToDevice',1,'The token does not belong to the device.',1),(989,'userManagementService.message.tokenDoesNotBelongToDevice',3,'Токен не належить пристрою.',1),(990,'userManagementService.message.emailNotProvided',1,'You must provide at least one recipient email address.',1),(991,'generalFunctions.message.emailNotProvided',3,'Необхідно вказати хоча б одну адресу електронної пошти одержувача.',1),(992,'table.bookings.col.source',1,'Source',1),(993,'table.bookings.col.source',3,'Источник',1),(994,'templates.booking.confirmation.title',1,'Booking Confirmation',1),(995,'templates.booking.confirmation.title',3,'Підтвердження бронювання',1),(996,'templates.booking.confirmation.bookingId',1,'Booking ID',1),(997,'templates.booking.confirmation.bookingId',3,'ID бронювання',1),(998,'templates.booking.confirmation.guest',1,'Guest',1),(999,'templates.booking.confirmation.guest',3,'Гість',1),(1000,'templates.booking.confirmation.dates',1,'Dates',1),(1001,'templates.booking.confirmation.dates',3,'Дати',1),(1002,'templates.booking.confirmation.guestsCount',1,'Guests count',1),(1003,'templates.booking.confirmation.guestsCount',3,'Кількість гостей',1),(1004,'templates.booking.confirmation.adultsCount',1,'adults',1),(1005,'templates.booking.confirmation.adultsCount',3,'дорослих',1),(1006,'templates.booking.confirmation.childrenCount',1,'Children',1),(1007,'templates.booking.confirmation.childrenCount',3,'Дітей',1),(1008,'templates.booking.confirmation.nightsCount',1,'nights',1),(1009,'templates.booking.confirmation.nightsCount',3,'ночей',1),(1010,'templates.booking.confirmation.paymentDetailsTitle',1,'Payment Details',1),(1011,'templates.booking.confirmation.paymentDetailsTitle',3,'Деталі оплати',1),(1012,'templates.booking.confirmation.baseAmount',1,'Base amount',1),(1013,'templates.booking.confirmation.baseAmount',3,'Базова вартість',1),(1014,'templates.booking.confirmation.cleaningExtra',1,'Extra cleaning',1),(1015,'templates.booking.confirmation.cleaningExtra',3,'Додаткове прибирання',1),(1016,'templates.booking.confirmation.beddingExtra',1,'Extra bedding',1),(1017,'templates.booking.confirmation.beddingExtra',3,'Додаткова білизна',1),(1018,'templates.booking.confirmation.exchangeRate',1,'Exchange rate',1),(1019,'templates.booking.confirmation.exchangeRate',3,'Курс обміну',1),(1020,'templates.booking.confirmation.totalAmount',1,'Total amount',1),(1021,'templates.booking.confirmation.totalAmount',3,'Загальна сума',1),(1022,'templates.booking.confirmation.datePayment',1,'Payment date',1),(1023,'templates.booking.confirmation.datePayment',3,'Дата оплати',1),(1024,'templates.booking.confirmation.wishesTitle',1,'Special requests / Wishes',1),(1025,'templates.booking.confirmation.wishesTitle',3,'Особливі побажання',1),(1026,'templates.booking.confirmation.canceledTitle',1,'Cancellation date',1),(1027,'templates.booking.confirmation.canceledTitle',3,'Дата скасування',1),(1028,'templates.booking.confirmation.sourceId',1,'Source ID',1),(1029,'templates.booking.confirmation.sourceId',3,'ID джерела',1),(1030,'templates.booking.confirmation.languageCode',1,'Language',1),(1031,'templates.booking.confirmation.languageCode',3,'Мова',1),(1032,'templates.booking.confirmation.createdAt',1,'Booking date',1),(1033,'templates.booking.confirmation.createdAt',3,'Дата створення',1),(1034,'table.imageResizes.editor.sendPhoto',1,'Photo for sending',1),(1035,'table.imageResizes.editor.sendPhoto',3,'Фото для відправки',1),(1036,'templates.booking.confirmation.aboveBasePrice',1,'Number of persons %s × cost %s %s per night × %s {plural:night}.',1),(1037,'templates.booking.confirmation.aboveBasePrice',3,'Кількість осіб %s × вартість %s %s за ніч × %s {plural:night}.',1),(1038,'bookingManager.createBooking.titleDiscount',1,'Discount for length of stay (from %s {plural:nightGen}) %s {plural:percent}',1),(1039,'bookingManager.createBooking.titleDiscount',3,'Знижка за тривалість проживання (від %s {plural:nightGen}) %s {plural:percent}',1),(1042,'forma.bookingSettings.inscription.priceAdditionalBedLinenChange',1,'Cost of additional bed linen change',1),(1043,'forma.bookingSettings.inscription.priceAdditionalBedLinenChange',3,'Вартість додаткової зміни білизни',1),(1044,'forma.bookingSettings.inscription.priceBedLinenChange',1,'Cost bed linen change',1),(1045,'forma.bookingSettings.inscription.priceBedLinenChange',3,'Вартість зміни білизни',1),(1046,'forma.systemSettings.inscription.paymentProviderWayForPay',1,'Payment provider - WayForPay',1),(1047,'forma.systemSettings.inscription.paymentProviderWayForPay',3,'Платіжний провайдер - WayForPay',1),(1048,'forma.bookingSettings.inscription.calendar',1,'Calendar',1),(1049,'forma.bookingSettings.inscription.calendar',3,'Календар',1),(1052,'paymentInvoice.productName',1,'Accommodation payment in apartments %s. Number of nights: %s. (from %s to %s)',1),(1053,'paymentInvoice.productName',3,'Оплата проживання в апартаментах %s. Кількість ночей: %s. (з %s по %s)',1),(1056,'paymentInvoice.touristTax',1,'Tourist tax',1),(1057,'paymentInvoice.touristTax',3,'Туристичний збір',1),(1058,'message.bookingManager.sendInvoice',1,'Invoice successfully sent',1),(1059,'message.bookingManager.sendInvoice',3,'Рахунок успішно відправлено',1),(1060,'modalWindow.inscription.sendingMail',1,'Sending email',1),(1061,'modalWindow.inscription.sendingMail',3,'Відправка пошти',1),(1062,'modalWindow.inscription.selectSubject',1,'Select subject',1),(1063,'modalWindow.inscription.selectSubject',3,'Вибір теми',1),(1064,'modalWindow.inscription.subject',1,'Subject',1),(1065,'modalWindow.inscription.subject',3,'Тема',1),(1066,'modalWindow.inscription.message',1,'Message',1),(1067,'modalWindow.inscription.message',3,'Повідомлення',1),(1068,'enumeration.guestNotification.bookingConfirmation',1,'Booking confirmation',1),(1069,'enumeration.guestNotification.bookingConfirmation',3,'Підтвердження бронювання',1),(1070,'enumeration.guestNotification.checkInInstructions',1,'Check-in instructions',1),(1071,'enumeration.guestNotification.checkInInstructions',3,'Інструкції до заїзду',1),(1072,'enumeration.guestNotification.welcomeStay',1,'Welcome note (Wi-Fi, etc.)',1),(1073,'enumeration.guestNotification.welcomeStay',3,'Привітання (Wi-Fi тощо)',1),(1074,'enumeration.guestNotification.checkOutReminder',1,'Check-out reminder',1),(1075,'enumeration.guestNotification.checkOutReminder',3,'Нагадування про виїзд',1),(1076,'enumeration.guestNotification.thankYouFeedback',1,'Thank you & feedback request',1),(1077,'enumeration.guestNotification.thankYouFeedback',3,'Подяка та відгук',1),(1078,'enumeration.guestNotification.customSubject',1,'Custom message',1),(1079,'enumeration.guestNotification.customSubject',3,'Довільне повідомлення',1),(1080,'enumeration.guestNotification.invoiceForPayment',1,'Invoice for payment',1),(1081,'enumeration.guestNotification.invoiceForPayment',3,'Рахунок на оплату',1),(1084,'enumeration.guestNotification.autoGeneratedMessage',1,'The message will be generated automatically',1),(1085,'enumeration.guestNotification.autoGeneratedMessage',3,'Повідомлення буде сформоване автоматично',1),(1086,'table.bookings.col.canceled',1,'Canceled',1),(1087,'table.bookings.col.canceled',3,'Скасовано',1),(1088,'table.bookings.col.additionalServices',1,'Additional services',1),(1089,'table.bookings.col.additionalServices',3,'Додаткові послуги',1),(1090,'table.bookings.editor.saveBooking',1,'Save booking',1),(1091,'table.bookings.editor.saveBooking',3,'Зберегти бронювання',1),(1092,'message.bookingManager.bookingChanged',1,'Booking changed',1),(1093,'message.bookingManager.bookingChanged',3,'Бронювання змінено.',1),(1094,'table.bookings.editor.saveInvoice',1,'Save invoice',1),(1095,'table.bookings.editor.saveInvoice',3,'Зберегти інвойс',1),(1096,'apartments.individualTranslations.address',1,'5V Beresteiskyi Avenue, Kyiv',2),(1097,'apartments.individualTranslations.address',3,'Київ проспект Берестейський 5В',2),(1099,'table.localizations.col.apartments',1,'Apartments',1),(1100,'table.localizations.col.apartments',3,'Апартаменти',1),(1101,'forma.bookingSettings.inscription.address',1,'Address',1),(1102,'forma.bookingSettings.inscription.address',3,'Адрес',1),(1103,'forma.bookingSettings.inscription.description',1,'Description',1),(1104,'forma.bookingSettings.inscription.description',3,'Опис',1),(1107,'apartments.individualTranslations.description',1,'• Total relaxation without the hassle: we’ve already taken care of spotless cleanliness, fresh linens, high-speed Wi-Fi, and convenient 24/7 contactless check-in.\n• Your comfort is our top priority. We’ll arrange a transfer from the train station, prepare official reporting documents, and provide hotel-grade service right in your apartment.\n• Check in at any time of day with zero lines or waiting. A smart lock, 24/7 support, and impeccable cleanliness are already waiting for you in Kyiv.',2),(1108,'apartments.individualTranslations.description',3,'• Повний релакс без зайвих турбот: ми вже подбали про ідеальну чистоту, свіжу постіль, швидкий Wi-Fi та зручне безконтактне заселення 24/7.\n• Ваш комфорт — наш пріоритет. Організуємо трансфер із вокзалу, підготуємо звітні документи та забезпечимо готельний сервіс у ваших апартаментах.\n• Заселяйтеся в будь-який час доби без черг та очікувань. Смарт-замок, цілодобова підтримка та бездоганна чистота вже чекають на вас у Києві.',2),(1109,'templates.booking.confirmation.maps',1,'Maps',1),(1110,'templates.booking.confirmation.maps',3,'Карти',1),(1111,'templates.booking.confirmation.countAdditionalCleaning',3,'Додаткове прибирання',1),(1112,'templates.booking.confirmation.countAdditionalCleaning',1,'Additional cleaning',1),(1113,'templates.booking.confirmation.additionalServices',1,'Additional services',1),(1114,'templates.booking.confirmation.additionalServices',3,'Додаткові послуги',1),(1167,'enumeration.сancellation',1,'Cancellation',1),(1168,'enumeration.сancellation',3,'Скасовано',1),(1169,'templates.booking.confirmation.reasonCancellation',1,'Cancellation Reason',1),(1170,'templates.booking.confirmation.reasonCancellation',3,'Причина скасування',1),(1171,'templates.booking.confirmation.dateArrival',1,'Date arrival',1),(1172,'templates.booking.confirmation.dateArrival',3,'Дата приїзду',1),(1173,'templates.booking.confirmation.checkInTime',1,'Check-in time',1),(1174,'templates.booking.confirmation.checkInTime',3,'Час заселення',1),(1175,'templates.booking.confirmation.dateDeparture',1,'Date departure',1),(1176,'templates.booking.confirmation.dateDeparture',3,'Дата виїзду',1),(1177,'templates.booking.confirmation.checkOutTime',1,'Check-out time',1),(1178,'templates.booking.confirmation.checkOutTime',3,'Час виселення',1),(1179,'templates.booking.confirmation.countAdultGuest',1,'Adult guest',1),(1180,'templates.booking.confirmation.countAdultGuest',3,'Дорослі',1),(1181,'templates.booking.confirmation.bedLinenChangeInterval',1,'Free bed linen change interval %s {plural:night}',1),(1182,'templates.booking.confirmation.bedLinenChangeInterval',3,'Інтервал безкоштовної зміни постільної білизни %s {plural:night}',1),(1183,'templates.booking.confirmation.costChangingBedlinen',1,'Extra bed linen change fee ',1),(1184,'templates.booking.confirmation.costChangingBedlinen',3,'Вартість додаткової зміни постільної білизни',1),(1185,'templates.booking.confirmation.priceCleaning',1,'Cleaning cost upon check-out',1),(1186,'templates.booking.confirmation.priceCleaning',3,'Вартість прибирання під час виселення',1),(1187,'templates.booking.confirmation.priceAdditionalCleaning',1,'Additional cleaning cost',1),(1188,'templates.booking.confirmation.priceAdditionalCleaning',3,'Вартість додаткового прибирання',1),(1193,'templates.booking.confirmation.numberDaysFreeCancellation',1,'Free cancellation is available up to %s days before check-in. Until',1),(1194,'templates.booking.confirmation.numberDaysFreeCancellation',3,'За %s днів до заїзду можливе безкоштовне скасування. До дати ',1),(1197,'templates.booking.confirmation.additionalGuestsAmount',3,'Вартість проживання гостя понад базовий тариф',1),(1198,'templates.booking.confirmation.additionalGuestsAmount',1,'Additional guest fee (above base rate)',1),(1199,'templates.booking.confirmation.childrenAmount',3,'Вартість проживання дитини',1),(1200,'templates.booking.confirmation.childrenAmount',1,'Child accommodation fee ',1),(1201,'templates.booking.confirmation.amountBeforeDiscount',3,'Загальна вартість',1),(1202,'templates.booking.confirmation.amountBeforeDiscount',1,'Total amount',1),(1203,'templates.booking.confirmation.paymentInfo',3,'Оплата та скасування бронювання',1),(1204,'templates.booking.confirmation.paymentInfo',1,'Payment and booking cancellation',1),(1205,'templates.booking.confirmation.accommodationLimits',1,'Accommodation limits',1),(1206,'templates.booking.confirmation.accommodationLimits',3,'Умови розміщення',1),(1207,'templates.booking.confirmation.ageChild',1,'Maximum child age',1),(1208,'templates.booking.confirmation.ageChild',3,'Максимальний вік дитини',1),(1209,'templates.booking.confirmation.maxGuest',1,'Maximum number of guests',1),(1210,'templates.booking.confirmation.maxGuest',3,'Максимальна кількість гостей',1),(1211,'templates.booking.confirmation.maxChildren',1,'Maximum number of children',1),(1212,'templates.booking.confirmation.maxChildren',3,'Максимальна кількість дітей',1),(1213,'templates.booking.confirmation.cleaning',1,'Cleaning upon check-out',1),(1214,'templates.booking.confirmation.cleaning',3,'Прибирання при виселенні',1),(1215,'templates.booking.confirmation.costCalculation',3,'Розрахунок вартості',1),(1216,'templates.booking.confirmation.costCalculation',1,'Cost calculation',1),(1217,'message.bookingManager.photoGroupNotSelected',3,'Розділ фото. Не обрана група фото для відправки',1),(1218,'message.bookingManager.photoGroupNotSelected',1,'Photos section. No photo group selected for sending.',1),(1219,'templates.booking.confirmation.bedLinenChangeFree',3,'Зміна постільної білизни',1),(1220,'templates.booking.confirmation.bedLinenChangeFree',1,'Bed linen change',1),(1221,'templates.booking.confirmation.bedLinenChangeAdditional',3,'Вартість додаткової зміни білизни',1),(1222,'templates.booking.confirmation.bedLinenChangeAdditional',1,'Extra bed linen change fee',1),(1223,'templates.booking.confirmation.greeting',3,'Дякуємо за бронювання! Деталі вашого замовлення у прикріпленому файлі.',1),(1224,'templates.booking.confirmation.greeting',1,'Thank you for your booking! Your reservation details are in the attached file',1),(1225,'enumeration.guestNotification.autoGeneratedSubject',3,'Тема повідомлення буде сформована автоматично',1),(1226,'enumeration.guestNotification.autoGeneratedSubject',1,'The message subject will be generated automatically',1),(1227,'forma.bookingSettings.inscription.name',3,'Им`я адміністратора',1),(1229,'forma.bookingSettings.inscription.surname',3,'Прізвище адміністратора',1),(1231,'templates.booking.invoiceMessage',3,'Вітаю, %s!\nНадсилаю посилання на інвойс для \nоплати за проживання в апартаментах\n%s.\nБуду вдячний за оплату до %s.\nЯкщо виникнуть запитання, звертайтеся.\n(WhatsApp / Telegram / Viber)\nЗ повагою,\n%s',1),(1234,'templates.booking.invoiceMessage',1,'Hello, %s!\nPlease find the link to the invoice for your stay at %s Apartments.\nI would appreciate it if payment could be made by %s.\nPlease feel free to reach out if you have any questions.\n(WhatsApp / Telegram / Viber)\nBest regards,\n%s',1),(1235,'apartments.individualTranslations.nameAdmin',1,'Ruslan Savvin',2),(1236,'apartments.individualTranslations.nameAdmin',3,'Руслан Саввін',2),(1237,'apartments.checkInInstructions.subject',3,'Інструкція із заселення %s',1),(1238,'apartments.checkInInstructions.subject',1,'Check-in instructions: %s',1),(1239,'apartments.individualTranslations.checkInInstructions.message',3,'Вітаємо, %s!\nЗаселення доступне цілодобово (24/7) у зручний для вас час згідно з правилами та умовами вашого бронювання. Ключі від апартаментів ви можете отримати на стійці охорони на першому поверсі. Зверніть увагу, що доступ до ліфта здійснюється за допомогою електронного ключа.\nЯкщо у вас виникнуть запитання, ми готові відповісти на них у будь-який час.\nБажаємо вам приємного відпочинку та комфортного перебування!\nЗ повагою, %s',2),(1242,'apartments.individualTranslations.checkInInstructions.message',1,'Welcome, %s!\nCheck-in is available 24/7 at your convenience, in accordance with the terms and conditions of your stay. You can pick up the apartment keys from the security desk on the ground floor. Please note that elevator access requires the electronic key.\nShould you have any questions, we are ready to assist you at any time.\nWe wish you a pleasant and comfortable stay!\nBest regards, %s',2),(1244,'apartments.individualTranslations.checkInInstructions.message',1,'Welcome, %s!\nCheck-in is available 24/7 at your convenience, in accordance with the terms and conditions of your stay. You can pick up the apartment keys from the security desk on the ground floor. Please note that elevator access requires the electronic key.\nShould you have any questions, we are ready to assist you at any time.\nWe wish you a pleasant and comfortable stay!\nBest regards, %s',3),(1246,'apartments.individualTranslations.checkInInstructions.message',3,'Вітаємо, %s!\nЗаселення доступне цілодобово (24/7) у зручний для вас час згідно з правилами та умовами вашого бронювання. Ключі від апартаментів ви можете отримати на стійці охорони на першому поверсі. Зверніть увагу, що доступ до ліфта здійснюється за допомогою електронного ключа.\nЯкщо у вас виникнуть запитання, ми готові відповісти на них у будь-який час.\nБажаємо вам приємного відпочинку та комфортного перебування!\nЗ повагою, %s',3),(1247,'apartments.welcomeStay.subject',3,'Ласкаво просимо %s ! ',1),(1248,'apartments.welcomeStay.subject',1,'Welcome %s !',1),(1249,'apartments.individualTranslations.welcomeStay.message',3,'Ласкаво просимо %s! Ми щиро раді бачити вас у наших апартаментах і сподіваємося, що ваше перебування буде максимально комфортним та приємним.\nОсь основна інформація, яка знадобиться вам у першу чергу:\n• Wi-Fi:\n	• Мережа: Назва мережі\n	• Пароль: Пароль\n• Контакти: Якщо у вас виникнуть запитання або знадобиться допомога, ми завжди на зв’язку за номером (WhatsApp / Telegram / Viber).\nБажаємо чудового відпочинку та приємних вражень!\n%s',2),(1252,'apartments.individualTranslations.welcomeStay.message',1,'Welcome %s! We are delighted to have you at our apartments and hope your stay will be as comfortable and enjoyable as possible.\nHere is the essential information you will need first:\n• Wi-Fi:\n• Network: Network Name\n• Password: Password\n• Contacts: If you have any questions or need assistance, we are always available at (WhatsApp / Telegram / Viber).\nWe wish you a wonderful stay and pleasant impressions!\n%s',2),(1253,'apartments.individualTranslations.checkOutReminder.message',3,'Вітаємо, %s!\nСподіваємося, вам сподобалося перебування в наших апартаментах.\nНагадуємо, що виїзд відбувається %s до %s.\nПеред виїздом, будь ласка:\n• Перевірте, чи не забули ви особисті речі та документи.\n• Вимкніть світло та електроприлади.\n• Залиште ключі на охороні на першому поверсі.\n\nБудемо раді бачити вас знову!\n%s',2),(1254,'apartments.individualTranslations.checkOutReminder.message',1,'Hello %s!\nWe hope you enjoyed your stay at our apartments.\nThis is a friendly reminder that check-out is on %s by %s.\nBefore leaving, please:\n• Make sure you haven`t left any personal belongings or documents behind.\n• Turn off the lights and electrical appliances.\n• Leave the keys at the security desk on the ground floor.\n\nWe look forward to welcoming you again!\n%s',2),(1255,'apartments.checkOutReminder.subject',3,'Нагадування про виїзд — %s',1),(1256,'apartments.checkOutReminder.subject',1,'Check-out reminder — %s',1),(1257,'apartments.thankYouFeedback.subject',3,'Дякуємо за візит — %s',1),(1258,'apartments.thankYouFeedback.subject',1,'Thank you for your stay — %s',1),(1259,'apartments.individualTranslations.thankYouFeedback.message',3,'Вітаємо, %s!\nЩиро дякуємо, що обрали наші апартаменти для свого відпочинку. Сподіваємося, ви чудово провели час і залишилися задоволені проживанням.\n\nНам буде дуже приємно, якщо ви поділитеся своїми враженнями та залишите короткий відгук — це допомагає нам ставати ще кращими для майбутніх гостей.\n\nБудемо раді бачити вас знову!\n%s',2),(1260,'apartments.individualTranslations.thankYouFeedback.message',1,'Hello %s!\nThank you very much for choosing our apartments for your stay. We hope you had a wonderful time and enjoyed everything.\n\nWe would truly appreciate it if you could share your impressions and leave a short review — it helps us improve and welcome future guests even better.\n\nWe look forward to seeing you again!\n%s',2),(1261,'table.payments.menu.openReceipt',3,'Відкрити чек',1),(1262,'table.payments.menu.openReceipt',1,'Open receipt',1),(1263,'templates.invoice.title',1,'Payment Invoice',1),(1264,'templates.invoice.statusPending',1,'Pending payment',1),(1265,'templates.invoice.invoiceNumber',1,'Invoice number',1),(1266,'templates.invoice.createdAt',1,'Created at',1),(1267,'templates.invoice.payer',1,'Payer',1),(1268,'templates.invoice.detailsTitle',1,'Billing details',1),(1269,'templates.invoice.totalAmount',1,'Total amount',1),(1270,'templates.invoice.paymentDetails',1,'IBAN: UA473220010000026008340091527\nRecipient: FOP Melnyk Andrii Serhiiovych\nCard number: 5375 4141 2894 6032\nCardholder: Andrii Melnyk',3),(1271,'templates.invoice.ibanLabel',1,'Bank account (IBAN)',1),(1272,'templates.invoice.cardLabel',1,'Bank card number',1),(1273,'templates.invoice.title',3,'Рахунок на оплату',1),(1274,'templates.invoice.statusPending',3,'Очікує оплати',1),(1275,'templates.invoice.invoiceNumber',3,'Номер рахунку',1),(1276,'templates.invoice.createdAt',3,'Дата формування',1),(1277,'templates.invoice.payer',3,'Платник',1),(1278,'templates.invoice.detailsTitle',3,'Деталі нарахування',1),(1279,'templates.invoice.totalAmount',3,'До сплати',1),(1280,'templates.invoice.paymentDetails',3,'IBAN: UA473220010000026008340091527\nОтримувач: ФОП Мельник Андрій Сергійович\nНомер картки: 5375 4141 2894 6032\nВласник картки: Андрій Мельник',3),(1281,'templates.invoice.ibanLabel',3,'Розрахунковий рахунок (IBAN)',1),(1282,'templates.invoice.cardLabel',3,'Номер банківської картки',1),(1291,'templates.invoice.paymentDetails',1,'IBAN: UA213223130000026007233566001\nRecipient: FOP Kovalenko Oleksandr Petrovych\nCard number: 5168 7422 8901 3456\nCardholder: Oleksandr Kovalenko',2),(1292,'templates.invoice.paymentDetails',3,'IBAN: UA213223130000026007233566001\nОтримувач: ФОП Коваленко Олександр Петрович\nНомер картки: 5168 7422 8901 3456\nВласник картки: Олександр Коваленко',2),(1293,'apartments.individualTranslations.nameAdmin',1,'Volodymyr Petrenko',3),(1294,'apartments.individualTranslations.nameAdmin',3,'Петренко Володимир',3),(1295,'templates.invoice.paymentDetailsTitle',3,'Реквізити для оплати',1),(1296,'templates.invoice.paymentDetailsTitle',1,'Bank details',1),(1299,'message.wayForPay.paymentSkipped',1,'Payment for invoice {0} skipped due to unknown payment type',1),(1300,'message.wayForPay.paymentSkipped',3,'Платіж за рахунком {0} пропущено через невідомий тип оплати',1),(1301,'message.bookingManager.paymentSystemDisabledSkipped',1,'Online payment skipped because the payment system is disabled',1),(1302,'message.bookingManager.paymentSystemDisabledSkipped',3,'Онлайн-платіж пропущено, оскільки платіжна система вимкнена',1),(1305,'global.menu.addReceipt',1,'Add fiscal receipt',1),(1306,'global.menu.addReceipt',3,'Додати фіскальний чек',1),(1307,'message.wayForPay.internalInvoiceSuccessfullyGenerated',1,'Since the payment system is disabled, an internal invoice {0} was generated',1),(1308,'message.wayForPay.internalInvoiceSuccessfullyGenerated',3,'У зв’язку з тим, що платіжна система вимкнена, було згенеровано внутрішній рахунок {0}',1),(1309,'message.wayForPay.fundsForInvoiceSuccessfullySettled',1,'Funds for invoice successfully charged',1),(1310,'message.wayForPay.fundsForInvoiceSuccessfullySettled',3,'Кошти за рахунком успішно списано',1),(1311,'message.wayForPay.fundsForInvoiceNotSettled',1,'Failed to charge funds for invoice %s %s',1),(1312,'message.wayForPay.fundsForInvoiceNotSettled',3,'Не вдалося списати кошти за рахунком %s %s',1),(1313,'forma.systemSettings.inscription.isChanelManagerUsed',3,'Використовувати chanel_manager',1),(1314,'forma.systemSettings.inscription.isChanelManagerUsed',1,'Use chanel_manager',1),(1317,'message.system.taskSuccessfully',3,'Заплановане завдання виконано %s',1),(1318,'message.system.taskSuccessfully',1,'The planned task has been completed %s',1),(1319,'message.system.noDataToSaveChannelCalendar',3,'Немає змін у календарі для відправки в канал-менеджер',1),(1320,'message.system.noDataToSaveChannelCalendar',1,'No calendar updates to send to the channel manager',1),(1321,'message.system.channelApartmentNotUsed',3,'Апартаменти %s не підключені до роботи з Channel Manager.\nМеню -> Налаштування апартаментів -> Channel Manager->\nВикористовувати Channel manager для апартаментів',1),(1322,'message.system.channelApartmentNotUsed',1,'The apartment %s is not connected to the Channel Manager.\nMenu -> Apartment Settings -> Channel Manager -> Use Channel Manager for apartment',1),(1325,'enumeration.InvoiceType.internal',3,'Внутрішній',1),(1326,'enumeration.InvoiceType.internal',1,'Internal',1),(1327,'enumeration.InvoiceType.paymentSystem',3,'Платіжна система',1),(1328,'enumeration.InvoiceType.paymentSystem',1,'Payment system',1),(1329,'forma.systemSettings.inscription.bed24ApiKeyInviteCode',3,'Код запрошення',1),(1330,'forma.systemSettings.inscription.bed24ApiKeyInviteCode',1,'Invite code',1),(1333,'forma.booking.button.inscription.backToCalendar',1,'Go to calendar',1),(1334,'forma.booking.button.inscription.backToCalendar',3,'Перейти до календаря',1),(1339,'forma.bookingSettings.message.apartment',3,'Не обрані апартаменти',1),(1342,'forma.bookingSettings.message.apartment',1,'No apartment selected',1),(1343,'forma.bookingSettings.message.currency',3,'Не обрана валюта',1),(1344,'forma.bookingSettings.message.currency',1,'No currency selected',1),(1345,'forma.bookingSettings.message.language',3,'Не обрана мова',1),(1346,'forma.bookingSettings.message.language',1,'No language selected',1),(1347,'forma.booking.button.inscription.booking',3,'Забронювати',1),(1348,'forma.booking.button.inscription.booking',1,'Book',1),(1349,'forma.bookingSettings.message.arrival',3,'Оберіть дату заїзду',1),(1350,'forma.bookingSettings.message.arrival',1,'Select a check-in date',1),(1351,'forma.bookingSettings.message.departure',3,'Оберіть дату виїзду',1),(1352,'forma.bookingSettings.message.departure',1,'Select a check-out date',1),(1357,'forma.bookingSettings.message.completed',3,'Бронювання виконано',1),(1358,'forma.bookingSettings.message.completed',1,'Booking completed',1),(1363,'forma.booking.button.inscription.backToBooking',3,'Перейти до бронювання',1),(1364,'forma.booking.button.inscription.backToBooking',1,'Go to booking',1),(1365,'forma.bookingSettings.inscription.periodstay',3,'Дата заїзда / виїзда',1),(1366,'forma.bookingSettings.inscription.periodstay',1,'Check-in / check-out date',1),(1367,'table.bookings.editor.countChildren',1,'Children',1),(1368,'forma.bookingSettings.inscription.maxGuest',3,'Максимум гостей',1),(1369,'forma.bookingSettings.inscription.maxGuest',1,'Maximum guests',1),(1370,'forma.bookingSettings.inscription.maxChildren',3,'Максимум дітей',1),(1371,'forma.bookingSettings.inscription.maxChildren',1,'Maximum children',1),(1372,'forma.bookingSettings.inscription.minimumDays',3,'Mінімум ночей',1),(1373,'forma.bookingSettings.inscription.minimumDays',1,' Min nights',1),(1376,'forma.bookingSettings.message.countAdultGuest',3,'Оберіть кількість дорослих гостей.',1),(1377,'forma.bookingSettings.message.countAdultGuest',1,'Select the number of adult guests',1),(1378,'forma.bookingSettings.message.countChildren',3,'Оберіть кількість дітей',1),(1379,'forma.bookingSettings.message.countChildren',1,'Select the number of children',1),(1380,'forma.bookingSettings.message.guestNameRequired',3,'Вкажіть ім`я та прізвище',1),(1381,'forma.bookingSettings.message.guestNameRequired',1,'Enter your first and last name',1),(1404,'forma.bookingSettings.message.nameSurname',1,'Enter your last and first name',1),(1405,'forma.bookingSettings.message.nameSurname',3,'Вкажіть прізвище та ім`я',1),(1406,'forma.bookingSettings.inscription.nameGest',3,'Ім`я',1),(1407,'forma.bookingSettings.inscription.nameGest',1,'Name',1),(1408,'forma.bookingSettings.inscription.surnameGest',3,'Прізвище',1),(1409,'forma.bookingSettings.inscription.surnameGest',1,'Last name',1),(1410,'forma.authorization.inscription.oneTimeCode',3,'Одноразовий код',1),(1411,'forma.authorization.inscription.oneTimeCode',1,'One-time code',1),(1428,'forma.bookingSettings.message.emailNotSelected',3,'Вкажіть email',1),(1429,'forma.bookingSettings.message.emailNotSelected',1,'Enter your email',1),(1434,'forma.bookingSettings.message.oneTimeCodeNotFilled',3,'Вкажіть  одноразовий код',1),(1435,'forma.bookingSettings.message.oneTimeCodeNotFilled',1,'Enter the one-time code',1),(1436,'forma.bookingSettings.message.emailSent',3,'Код надіслано. Перевірте поштову скриньку',1),(1437,'forma.bookingSettings.message.emailSent',1,'Code sent. Check your inbox',1),(1439,'forma.bookingSettings.message.emailSubject',3,'Ваш одноразовий код',1),(1440,'forma.bookingSettings.message.emailSubject',1,'Your one-time code',1),(1441,'forma.authorization.inscription.wishes',3,'Побажання',1),(1445,'forma.authorization.inscription.wishes',1,'Wishes',1),(1446,'message.bookingManager.invalidOneTimeCode',3,'Невірний одноразовий код',1),(1447,'message.bookingManager.invalidOneTimeCode',1,'Invalid one-time code',1),(1448,'message.bookingManager.editOnlyInChannelManager',3,'Бронювання з канал-менеджера можна скасовувати лише в менеджері каналів',1),(1449,'message.bookingManager.editOnlyInChannelManager',1,'Channel manager bookings can only be canceled in the channel manager',1),(1450,'message.bookingManager.noReasonCancellation',3,'Оберіть причину скасування бронювання',1),(1451,'message.bookingManager.noReasonCancellation',1,'Please select a reason for canceling the booking',1),(1452,'message.bookingManager.sendPhotoNotFound',3,'Головне фото апартаментів для відправки не знайдено. Перевірте, чи є в таблиці ресайзів розмір з ознакою «Фото для відправки = Так», або чи є фото з таким ресайзом та встановленою ознакою «Main photo = Так».',1),(1453,'message.bookingManager.sendPhotoNotFound',1,'Main apartment photo for sending was not found. Please check if there is a size in the resizes table with the flag \"Photo for sending = Yes\", or if there is a photo with this resize and the \"Main photo = Yes\" flag enabled.',1),(1454,'message.bookingManager.sendPhotoFileNotFound',3,'Файл головного фото %s відсутній на сервері в папці images/gallery/',1),(1455,'message.bookingManager.sendPhotoFileNotFound',1,'The main photo file %s is missing on the server in the images/gallery/ folder',1),(1462,'message.system.footerContacts',1,'<span style=\"display:block;text-align:center;\">\n  <a href=\"https://t.me/+%s\" target=\"_blank\" style=\"display:inline-block;box-sizing:border-box;width:44px;height:44px;border-radius:50%;background:#229ed9;border:2px solid #229ed9;color:#fff !important;font:bold 12px/40px Arial,sans-serif;text-align:center;text-decoration:none;margin:0 5px;\">TG</a><a href=\"https://greatapart.com/viber.php?phone=%s\" target=\"_blank\" style=\"display:inline-block;box-sizing:border-box;width:44px;height:44px;border-radius:50%;background:#7360f2;border:2px solid #7360f2;color:#fff !important;font:bold 12px/40px Arial,sans-serif;text-align:center;text-decoration:none;margin:0 5px;\">VB</a><a href=\"https://wa.me/%s\" target=\"_blank\" style=\"display:inline-block;box-sizing:border-box;width:44px;height:44px;border-radius:50%;background:#25D366;border:2px solid #25D366;color:#fff !important;font:bold 12px/40px Arial,sans-serif;text-align:center;text-decoration:none;margin:0 5px;\">WA</a>\n</span>',1),(1463,'message.system.footerContacts',3,'<span style=\"display:block;text-align:center;\">\n  <a href=\"https://t.me/+%s\" target=\"_blank\" style=\"display:inline-block;box-sizing:border-box;width:44px;height:44px;border-radius:50%;background:#229ed9;border:2px solid #229ed9;color:#fff !important;font:bold 12px/40px Arial,sans-serif;text-align:center;text-decoration:none;margin:0 5px;\">TG</a><a href=\"https://greatapart.com/viber.php?phone=%s\" target=\"_blank\" style=\"display:inline-block;box-sizing:border-box;width:44px;height:44px;border-radius:50%;background:#7360f2;border:2px solid #7360f2;color:#fff !important;font:bold 12px/40px Arial,sans-serif;text-align:center;text-decoration:none;margin:0 5px;\">VB</a><a href=\"https://wa.me/%s\" target=\"_blank\" style=\"display:inline-block;box-sizing:border-box;width:44px;height:44px;border-radius:50%;background:#25D366;border:2px solid #25D366;color:#fff !important;font:bold 12px/40px Arial,sans-serif;text-align:center;text-decoration:none;margin:0 5px;\">WA</a>\n</span>',1),(1464,'apartments.individualTranslations.welcomeStay.message',3,'Ласкаво просимо %s! Ми щиро раді бачити вас у наших апартаментах і сподіваємося, що ваше перебування буде максимально комфортним та приємним.\nОсь основна інформація, яка знадобиться вам у першу чергу:\n• Wi-Fi:\n	• Мережа: Назва мережі\n	• Пароль: Пароль\n• Контакти: Якщо у вас виникнуть запитання або знадобиться допомога, ми завжди на зв’язку за номером (WhatsApp / Telegram / Viber).\nБажаємо чудового відпочинку та приємних вражень!\n%s',3),(1465,'apartments.individualTranslations.welcomeStay.message',1,'Welcome %s! We are delighted to have you at our apartments and hope your stay will be as comfortable and enjoyable as possible.\nHere is the essential information you will need first:\n• Wi-Fi:\n• Network: Network Name\n• Password: Password\n• Contacts: If you have any questions or need assistance, we are always available at (WhatsApp / Telegram / Viber).\nWe wish you a wonderful stay and pleasant impressions!\n%s',3),(1466,'apartments.individualTranslations.checkOutReminder.message',1,'Hello %s!\nWe hope you enjoyed your stay at our apartments.\nThis is a friendly reminder that check-out is on %s by %s.\nBefore leaving, please:\n• Make sure you haven`t left any personal belongings or documents behind.\n• Turn off the lights and electrical appliances.\n• Leave the keys at the security desk on the ground floor.\n\nWe look forward to welcoming you again!\n%s',3),(1467,'apartments.individualTranslations.checkOutReminder.message',3,'Вітаємо, %s!\nСподіваємося, вам сподобалося перебування в наших апартаментах.\nНагадуємо, що виїзд відбувається %s до %s.\nПеред виїздом, будь ласка:\n• Перевірте, чи не забули ви особисті речі та документи.\n• Вимкніть світло та електроприлади.\n• Залиште ключі на охороні на першому поверсі.\n\nБудемо раді бачити вас знову!\n%s',3),(1468,'apartments.individualTranslations.thankYouFeedback.message',3,'Вітаємо, %s!\nЩиро дякуємо, що обрали наші апартаменти для свого відпочинку. Сподіваємося, ви чудово провели час і залишилися задоволені проживанням.\n\nНам буде дуже приємно, якщо ви поділитеся своїми враженнями та залишите короткий відгук — це допомагає нам ставати ще кращими для майбутніх гостей.\n\nБудемо раді бачити вас знову!\n%s',3),(1469,'apartments.individualTranslations.thankYouFeedback.message',1,'Hello %s!\nThank you very much for choosing our apartments for your stay. We hope you had a wonderful time and enjoyed everything.\n\nWe would truly appreciate it if you could share your impressions and leave a short review — it helps us improve and welcome future guests even better.\n\nWe look forward to seeing you again!\n%s',3),(1472,'templates.booking.invoiceUpload',3,'Завантажити рахунок',1),(1473,'templates.booking.invoiceUpload',1,'Download invoice',1),(1476,'message.bookingManager.dataUpdated',1,'Data updated',1),(1477,'message.bookingManager.dataUpdated',3,'Дані змінені',1),(1490,'message.fiscalReceipt.send',1,'Hello, %s!\nThank you for your payment. Here is your fiscal receipt.\nShould you have any questions regarding your payment or booking, I am ready to assist you at any time.\n(WhatsApp / Telegram / Viber)\nI wish you a pleasant and comfortable stay!\nBest regards,\n%s',1),(1491,'message.fiscalReceipt.send',3,'Вітаю, %s!\nДякую за оплату. Надсилаю вам фіскальний чек.\nЯкщо у вас виникнуть будь-які запитання щодо оплати чи бронювання, я готовий допомогти вам у будь-який час.\n(WhatsApp / Telegram / Viber)\nБажаю приємного та комфортного відпочинку!\nЗ найкращими побажаннями,\n%s',1),(1492,'message.subject.fiscalReceipt',1,'Ваш фіскальний чек ',1),(1493,'message.subject.fiscalReceipt',3,'Your fiscal receipt',1),(1496,'message.bookingManager.bookingCreatedClient',3,'Дякую за бронювання %s! \nВашу заявку успішно оформлено.\nНайближчим часом я надішлю вам підтвердження бронювання, рахунок на оплату та всю необхідну інформацію щодо заселення на вказані контакти.\nЯкщо у вас виникнуть запитання, я завжди на зв`язку і готовий допомогти.\nБажаю приємного та комфортного відпочинку!\n%s',1),(1497,'message.bookingManager.bookingCreatedClient',1,'Thank you for booking %s!\nYour reservation has been successfully created.\nI will shortly send you the booking confirmation, payment invoice, and all necessary check-in details to your provided contact information.\nShould you have any questions, I am always available and ready to help.\nI wish you a pleasant and comfortable stay!\n%s',1),(1498,'table.invoices.col.invoiceType',1,'Invoice type',1),(1499,'table.invoices.col.invoiceType',3,'Тип інвойсу',1),(1500,'templates.booking.mainTitle',1,'Apartment Booking',1),(1501,'templates.booking.mainTitle',3,'Бронювання апартаментів',1);
/*!40000 ALTER TABLE `localization` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messengers`
--

DROP TABLE IF EXISTS `messengers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messengers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` enum('T','V','E','W') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_token_type` (`token`,`type`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messengers`
--

LOCK TABLES `messengers` WRITE;
/*!40000 ALTER TABLE `messengers` DISABLE KEYS */;
INSERT INTO `messengers` VALUES (21,'E','1111','1234@gmail.com','2026-12-17 19:04:56');
/*!40000 ALTER TABLE `messengers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `invoiceId` int NOT NULL DEFAULT '0',
  `currencyId` int NOT NULL DEFAULT '0',
  `amount` int NOT NULL DEFAULT '0',
  `baseAmount` int NOT NULL DEFAULT '0',
  `date` datetime NOT NULL,
  `status` int NOT NULL DEFAULT '0',
  `fiscalReceiptNumer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `isManual` int NOT NULL DEFAULT '0',
  `bookingId` int NOT NULL DEFAULT '0',
  `rate` decimal(5,2) NOT NULL DEFAULT '0.00',
  `currencyBaseId` int NOT NULL DEFAULT '0',
  `paymentType` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_payment_currency` (`currencyId`),
  KEY `bookId` (`bookingId`),
  KEY `invoiceId` (`invoiceId`),
  CONSTRAINT `fk_payment_booking` FOREIGN KEY (`bookingId`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_payment_currency` FOREIGN KEY (`currencyId`) REFERENCES `currencies` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`invoiceId`) REFERENCES `invoices` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=253 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (248,189,3,200,9120,'2026-12-17 20:14:00',1,'',1,2578,45.60,2,3),(249,189,3,300,13680,'2026-12-17 20:14:36',1,'',1,2578,45.60,2,3),(250,189,2,547,547,'2026-12-17 20:15:11',4,'',1,2578,1.00,2,3),(251,190,1,1000,49250,'2026-12-17 20:19:41',1,'',1,2579,49.25,2,3),(252,191,3,400,18240,'2026-12-17 20:21:01',1,'',1,2579,45.60,2,3);
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_payments_before_insert` BEFORE INSERT ON `payments` FOR EACH ROW BEGIN
            SELECT id INTO @baseCode FROM currencies WHERE baseForCalculations = 1 LIMIT 1;
            SELECT baseCurrencyExchangeRates INTO @currentRate FROM currencies WHERE id = NEW.currencyId LIMIT 1;
            SET NEW.currencyBaseId = @baseCode;
            SET NEW.rate = IFNULL(@currentRate, 1);
            SET NEW.baseAmount = IFNULL(NEW.amount, 0) * NEW.rate;
        END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_payments_full_recalc` AFTER INSERT ON `payments` FOR EACH ROW BEGIN 
                UPDATE invoices i SET 
                    i.total_paid = (
                        SELECT IFNULL(SUM(CASE 
                            WHEN status = 1 THEN baseAmount 
                            WHEN status = 4 THEN -baseAmount 
                            ELSE 0 END), 0)
                        FROM payments WHERE invoiceId = i.id
                    ),
                    i.total_held = (
                        SELECT GREATEST(IFNULL(SUM(CASE 
                            WHEN status = 2 THEN baseAmount 
                            WHEN status IN (1, 3) THEN -baseAmount 
                            ELSE 0 END), 0), 0)
                        FROM payments WHERE invoiceId = i.id
                    ),
                    i.balance_to_pay = i.baseAmount - (i.total_paid + i.total_held)
                WHERE i.id = NEW.invoiceId;

                UPDATE bookings b SET 
                    b.total_paid = (SELECT IFNULL(SUM(total_paid), 0) FROM invoices WHERE bookingId = b.id),
                    b.total_held = (SELECT IFNULL(SUM(total_held), 0) FROM invoices WHERE bookingId = b.id),
                    b.balance_to_pay = b.baseAmount - (SELECT IFNULL(SUM(total_paid + total_held), 0) FROM invoices WHERE bookingId = b.id)
                WHERE b.id = (SELECT bookingId FROM invoices WHERE id = NEW.invoiceId LIMIT 1);
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_payments_full_recalc_update` AFTER UPDATE ON `payments` FOR EACH ROW BEGIN 
                UPDATE invoices i SET 
                    i.total_paid = (
                        SELECT IFNULL(SUM(CASE 
                            WHEN status = 1 THEN baseAmount 
                            WHEN status = 4 THEN -baseAmount 
                            ELSE 0 END), 0)
                        FROM payments WHERE invoiceId = i.id
                    ),
                    i.total_held = (
                        SELECT GREATEST(IFNULL(SUM(CASE 
                            WHEN status = 2 THEN baseAmount 
                            WHEN status IN (1, 3) THEN -baseAmount 
                            ELSE 0 END), 0), 0)
                        FROM payments WHERE invoiceId = i.id
                    ),
                    i.balance_to_pay = i.baseAmount - (i.total_paid + i.total_held)
                WHERE i.id = NEW.invoiceId;
                UPDATE bookings b SET 
                    b.total_paid = (SELECT IFNULL(SUM(total_paid), 0) FROM invoices WHERE bookingId = b.id),
                    b.total_held = (SELECT IFNULL(SUM(total_held), 0) FROM invoices WHERE bookingId = b.id),
                    b.balance_to_pay = b.baseAmount - (SELECT IFNULL(SUM(total_paid + total_held), 0) FROM invoices WHERE bookingId = b.id)
                WHERE b.id = (SELECT bookingId FROM invoices WHERE id = NEW.invoiceId LIMIT 1);
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`greatapart`@`localhost`*/ /*!50003 TRIGGER `tr_payments_full_recalc_delete` AFTER DELETE ON `payments` FOR EACH ROW BEGIN 
                UPDATE invoices i SET 
                    i.total_paid = (
                        SELECT IFNULL(SUM(CASE 
                            WHEN status = 1 THEN baseAmount 
                            WHEN status = 4 THEN -baseAmount 
                            ELSE 0 END), 0)
                        FROM payments WHERE invoiceId = i.id
                    ),
                    i.total_held = (
                        SELECT GREATEST(IFNULL(SUM(CASE 
                            WHEN status = 2 THEN baseAmount 
                            WHEN status IN (1, 3) THEN -baseAmount 
                            ELSE 0 END), 0), 0)
                        FROM payments WHERE invoiceId = i.id
                    ),
                    i.balance_to_pay = i.baseAmount - (i.total_paid + i.total_held)
                WHERE i.id = OLD.invoiceId;

                UPDATE bookings b SET 
                    b.total_paid = (SELECT IFNULL(SUM(total_paid), 0) FROM invoices WHERE bookingId = b.id),
                    b.total_held = (SELECT IFNULL(SUM(total_held), 0) FROM invoices WHERE bookingId = b.id),
                    b.balance_to_pay = b.baseAmount - (SELECT IFNULL(SUM(total_paid + total_held), 0) FROM invoices WHERE bookingId = b.id)
                WHERE b.id = (SELECT bookingId FROM invoices WHERE id = OLD.invoiceId LIMIT 1);
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `prices`
--

DROP TABLE IF EXISTS `prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `prices` (
  `minimumStay` int NOT NULL DEFAULT '0',
  `maximumStay` int NOT NULL DEFAULT '0',
  `channelPriceName` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bookingSystemName` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apartmentId` int NOT NULL DEFAULT '0',
  `percent` int NOT NULL DEFAULT '0',
  `discount` int NOT NULL DEFAULT '0',
  `currencyId` int NOT NULL DEFAULT '0',
  `id` int NOT NULL AUTO_INCREMENT,
  `isDelete` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prices`
--

LOCK TABLES `prices` WRITE;
/*!40000 ALTER TABLE `prices` DISABLE KEYS */;
INSERT INTO `prices` VALUES (1,365,'price1','Airbnb',2,18,0,3,1,0),(1,365,'price2','Booking',2,18,0,2,2,0),(2,365,'price1','Airbnb',3,20,0,3,3,0),(1,365,'price2','Booking',3,20,0,2,4,0);
/*!40000 ALTER TABLE `prices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `userId` int NOT NULL DEFAULT '0',
  `task` int NOT NULL DEFAULT '0',
  `id` int NOT NULL AUTO_INCREMENT,
  `isDelete` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `fk_task_user` (`userId`,`task`) USING BTREE,
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
INSERT INTO `tasks` VALUES (1,1,9,0);
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `token` bigint unsigned NOT NULL,
  `pass` int NOT NULL DEFAULT '0',
  `id` int NOT NULL AUTO_INCREMENT,
  `languageId` int NOT NULL DEFAULT '0',
  `isDelete` int NOT NULL DEFAULT '0',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telegram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `viber` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_users_user` (`token`),
  KEY `fk_user_language` (`languageId`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`languageId`) REFERENCES `languages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `check_min_token_length` CHECK ((`token` >= 1000000000))
) ENGINE=InnoDB AUTO_INCREMENT=415 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1234567891,0,1,1,0,'Name','Surname','','','');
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

-- Dump completed on 2026-12-17 20:34:43
