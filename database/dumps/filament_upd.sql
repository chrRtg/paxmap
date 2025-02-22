-- MySQL dump 10.13  Distrib 8.0.34, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: laravel
-- ------------------------------------------------------
-- Server version	8.1.0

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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `categorytype_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `weight` int NOT NULL DEFAULT '0',
  `enabled` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name_de` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_fr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_category_type_id_foreign_idx` (`categorytype_id`),
  CONSTRAINT `categories_category_type_id_foreign` FOREIGN KEY (`categorytype_id`) REFERENCES `categorytypes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (2,3,'Cave','cave',NULL,NULL,0,1,'2024-06-15 16:06:33','2024-06-15 16:07:54',NULL,NULL,NULL),(3,4,'Empire','empire',NULL,NULL,0,0,'2024-06-15 16:08:07','2024-11-08 14:52:39',NULL,NULL,NULL),(4,4,'Empire Dungeon','empiredungeon',NULL,NULL,0,1,'2024-06-15 16:08:18','2025-02-20 17:32:17',NULL,NULL,'01JMJ6NQ36AD68QJCBCFN2T1ZS.png'),(5,4,'Empire Large','empirelarge',NULL,NULL,0,0,'2024-06-15 16:08:25','2024-11-12 15:53:48',NULL,NULL,NULL),(6,4,'Empire Small','empiresmall',NULL,NULL,0,0,'2024-06-15 16:08:33','2025-02-20 17:32:07',NULL,NULL,'01JMJ6ND0QQCRZF8YFY9M5ZGXW.png'),(7,3,'Gateway','gateway',NULL,NULL,0,1,'2024-06-15 16:08:42','2024-06-15 16:08:42','Tor','Porte',NULL),(8,3,'Gateway Closed','gatewayclosed',NULL,NULL,0,1,'2024-06-15 16:08:51','2024-11-09 19:04:10','Tor - geschlossen','Porte - fermée',NULL),(9,3,'Pax Dei','petradei',NULL,NULL,0,1,'2024-06-15 16:08:58','2024-11-09 19:03:48','Pax Dei','Pax Dei',NULL),(10,3,'Minicamp','minicamp',NULL,NULL,0,0,'2024-06-15 16:09:06','2024-11-09 18:38:42',NULL,NULL,NULL),(11,3,'Quarry','quarry',NULL,NULL,0,1,'2024-06-15 16:09:13','2024-06-15 16:09:13',NULL,NULL,NULL),(12,3,'Qarry Small','qarrysmall',NULL,NULL,0,1,'2024-06-15 16:09:25','2024-11-09 19:04:04',NULL,NULL,NULL),(13,3,'Respawn Shrine','respanshrine',NULL,NULL,0,1,'2024-06-15 16:09:40','2024-11-11 09:07:38',NULL,NULL,NULL),(14,4,'Ringfort','ringfortmedium',NULL,NULL,0,0,'2024-06-15 16:09:50','2025-02-20 17:32:39',NULL,NULL,'01JMJ6PCAC71RHASE70FX64GTP.png'),(15,4,'Ringfort Large','ringfortlarge',NULL,NULL,0,0,'2024-06-15 16:10:00','2024-11-12 15:54:06',NULL,NULL,NULL),(16,4,'Ringfort Small','ringfortsmall',NULL,NULL,0,0,'2024-06-15 16:10:12','2024-11-12 15:54:00',NULL,NULL,NULL),(17,4,'Site','site',NULL,NULL,0,0,'2024-06-15 16:10:26','2024-10-26 19:56:44',NULL,NULL,NULL),(18,3,'Stone Circle','stonecircle',NULL,NULL,0,1,'2024-06-15 16:10:38','2024-11-09 19:04:17',NULL,NULL,NULL),(27,9,'Alfalfa','alfalfa',NULL,NULL,0,1,NULL,NULL,'Luzerne','Luzerne',NULL),(28,1,'Tin','tin',NULL,NULL,0,1,NULL,'2025-02-20 17:24:04','Zinn',NULL,'01JMJ66N1K2B0609XZM3CF0YES.png'),(29,11,'Alpine Juniper','alpinejuniper',NULL,NULL,0,1,NULL,'2024-11-09 19:24:19',NULL,NULL,NULL),(30,10,'Amanita Regalis','amanitaregalis',NULL,NULL,0,1,NULL,'2024-11-09 19:22:59','Amanita Regalis','Amanita Regalis',NULL),(31,9,'Angelica','angelica',NULL,NULL,0,0,NULL,NULL,'Engelwurz','Angélique',NULL),(32,6,'Barley','barley',NULL,NULL,0,1,NULL,NULL,'Gerste','Orge',NULL),(33,8,'Batflower','batflower',NULL,NULL,0,1,NULL,NULL,'Fledermausblume','Fleur chauve-souris',NULL),(34,10,'Fly Agaric','flyagaric',NULL,NULL,0,1,NULL,'2024-11-12 15:49:14','Fliegenpilz','Amanite tue-mouches',NULL),(35,10,'Black Trumpet','blacktrumpet',NULL,NULL,0,1,NULL,'2024-11-09 19:23:11','Totentrompete','Trompette de la mort',NULL),(36,11,'Blackberry','blackberry',NULL,NULL,0,1,NULL,NULL,'Brombeere','Mûre',NULL),(37,10,'Bladder Campion','bladdercampion',NULL,NULL,0,1,NULL,'2024-11-09 19:23:59','Knirrkohl','Silène enflé',NULL),(38,11,'Blueberry','blueberry',NULL,NULL,0,1,NULL,NULL,'Heidelbeere','Myrtille',NULL),(39,8,'Castor Plant','castorplant',NULL,NULL,0,1,NULL,'2024-11-12 15:51:54','Wunderbaum','Ricin',NULL),(40,9,'Cat Grass','catgrass',NULL,NULL,0,0,NULL,'2024-11-12 15:50:22','Katzengras','Herbe à chat',NULL),(41,10,'Chanterelle','chanterelle',NULL,NULL,0,1,NULL,NULL,'Pfifferling','Chanterelle',NULL),(42,9,'Chives','chives',NULL,NULL,0,0,NULL,NULL,'Schnittlauch','Ciboulette',NULL),(43,10,'Chlorine','chlorine',NULL,NULL,0,1,NULL,NULL,NULL,NULL,NULL),(44,1,'Clay','clay',NULL,NULL,0,1,NULL,'2025-02-20 16:49:02','Lehm','Argile','01JMJ46GESSWN3EDM9YQ7Q6F31.png'),(45,11,'Cloudberry','cloudberry',NULL,NULL,0,1,NULL,NULL,'Moltebeere','Mûre polaire',NULL),(46,7,'Cotton','cotton',NULL,NULL,0,1,NULL,NULL,'Baumwolle','Coton',NULL),(47,8,'Crane Flower','craneflower',NULL,NULL,0,1,NULL,'2024-11-12 15:51:50','Paradiesvogelblume','Strelitzia',NULL),(48,9,'Crown Beard','crownbeard',NULL,NULL,0,1,NULL,'2024-11-12 15:50:28','Goldener Kronbart','Verbésine',NULL),(49,8,'Daisy','daisy',NULL,NULL,0,0,NULL,NULL,'Gänseblümchen','Pâquerette',NULL),(50,8,'Dandelion','dandelion',NULL,NULL,0,1,NULL,NULL,'Löwenzahn','Pissenlit',NULL),(51,10,'Dapperling','dapperling',NULL,NULL,0,1,NULL,NULL,'Schirmling','Lépiote brun-rose',NULL),(52,8,'Datura','datura',NULL,NULL,0,1,NULL,NULL,'Stechapfel','Datura',NULL),(53,8,'Deadly Nightshade','deadlynightshade',NULL,NULL,0,1,NULL,'2024-11-12 15:52:00','Tollkirsche','Belladone',NULL),(54,10,'Death Cap','deathcap',NULL,NULL,0,1,NULL,'2024-11-09 19:23:17','Knollenblätterpilz','Amanite phalloïde',NULL),(55,10,'Divine Mushroom','divinemushroom',NULL,NULL,0,1,NULL,'2024-11-09 19:23:23','Göttlicher Pilz','Champignon divin',NULL),(56,11,'Elderberry','elderberry',NULL,NULL,0,1,NULL,NULL,'Holunderbeere','Sureau',NULL),(57,10,'Elegant Stinkhorn','elegantstinkhorn',NULL,NULL,0,1,NULL,'2024-11-09 19:23:37','Vornehme Hundsrute','Satyre élégant',NULL),(58,10,'Enoki','enoki',NULL,NULL,0,1,NULL,NULL,'Enoki','Enoki',NULL),(59,9,'Fennel','fennel',NULL,NULL,0,1,NULL,NULL,'Fenchel','Fenouil',NULL),(60,7,'Flax','flax',NULL,NULL,0,1,NULL,NULL,'Flachs','Lin',NULL),(61,1,'Flint Rock','flintrock',NULL,NULL,0,1,NULL,'2025-02-20 17:24:17','Feuersteinfels','Silex','01JMJ672D372DV2VZQGYGH3099.png'),(62,10,'Fools Webcap','foolswebcap',NULL,NULL,0,1,NULL,'2024-11-09 19:23:44','Orangefuchsiger Raukopf','Cortinaire des montagnes',NULL),(63,9,'Garlic','garlic',NULL,NULL,0,1,NULL,NULL,'Knoblauch','Ail',NULL),(65,8,'Golden Poppy','goldenpoppy',NULL,NULL,0,1,NULL,'2024-11-12 15:52:06','Goldmohn','Pavot doré',NULL),(66,11,'Gooseberry','gooseberry',NULL,NULL,0,1,NULL,NULL,'Stachelbeere','Groseille à maquereau',NULL),(68,11,'White Grape','whitegrape',NULL,NULL,0,1,NULL,'2024-11-15 10:36:15','Weiße Traube','Raisin blanc',NULL),(69,8,'Hawthorn','hawthorn',NULL,NULL,0,1,NULL,NULL,'Weißdorn','Aubépine',NULL),(70,7,'Hemp','hemp',NULL,NULL,0,0,NULL,'2024-10-27 15:12:38','Hanf','Chanvre',NULL),(71,9,'High Mallow','highmallow',NULL,NULL,0,1,NULL,'2024-11-12 15:50:36','Wilde Malve','Mauve sylvestre',NULL),(72,9,'Hops','hops',NULL,NULL,0,1,NULL,NULL,'Hopfen','Houblon',NULL),(73,8,'Lavender','lavender',NULL,NULL,0,1,NULL,NULL,'Lavendel','Lavande',NULL),(74,8,'Lemongrass','lemongrass',NULL,NULL,0,1,NULL,NULL,'Zitronengras','Citronnelle',NULL),(75,8,'Lily of the Valley','lilyofthevalley',NULL,NULL,0,1,NULL,'2024-11-12 15:52:18','Maiglöckchen','Muguet',NULL),(77,8,'Loios Tears','loiostears',NULL,NULL,0,1,NULL,'2024-11-12 15:52:38',NULL,NULL,NULL),(78,8,'Meadowsweet','meadowsweet',NULL,NULL,0,1,NULL,NULL,'Mädesüß','Reine-des-prés',NULL),(79,10,'Morel','morel',NULL,NULL,0,1,NULL,NULL,'Morchel','Morille',NULL),(80,9,'Mustard','mustard',NULL,NULL,0,1,NULL,NULL,'Senf','Moutarde',NULL),(81,6,'Oat','oat',NULL,NULL,0,1,NULL,NULL,'Hafer','Avoine',NULL),(82,10,'Oyster Mushroom','oystermushroom',NULL,NULL,0,1,NULL,'2024-11-09 19:23:30','Austernpilz','Pleurote en huître',NULL),(83,9,'Parsley','parsley',NULL,NULL,0,1,NULL,NULL,'Petersilie','Persil',NULL),(84,8,'Pasque Flower','pasqueflower',NULL,NULL,0,1,NULL,'2024-11-12 15:52:25','Kuhschelle','Pulsatille',NULL),(85,10,'Penny Bun','pennybun',NULL,NULL,0,1,NULL,'2024-11-09 19:23:52','Steinpilz','Cèpe noble',NULL),(86,8,'Periwinkle','periwinkle',NULL,NULL,0,1,NULL,NULL,'Immergrün','Pervenche',NULL),(87,11,'Pineberry','pineberry',NULL,NULL,0,1,NULL,NULL,'Weiße Erdbeere','Fraise blanche',NULL),(88,9,'Plantago','plantago',NULL,NULL,0,1,NULL,NULL,'Wegerich','Plantain',NULL),(89,10,'Bay Bolete','baybolete',NULL,NULL,0,1,NULL,'2024-11-14 20:20:02','Maronen-Röhrling','Bolet bai',NULL),(91,8,'Rain Lily','rainlily',NULL,NULL,0,1,NULL,'2024-11-12 15:52:32','Zephirblume','Lys zéphyr',NULL),(92,11,'Raspberry','raspberry',NULL,NULL,0,1,NULL,NULL,'Himbeere','Framboise',NULL),(93,11,'Red Apples','redapple',NULL,NULL,0,1,NULL,'2024-11-12 15:02:16','Rote Äpfel','Pomme rouge',NULL),(94,11,'Red Currant','redcurrant',NULL,NULL,0,1,NULL,'2024-11-12 15:01:47','Rote Johannisbeere','Groseille',NULL),(95,11,'Red Onion','redonion',NULL,NULL,0,1,NULL,'2024-11-12 15:01:41','Rote Zwiebel','Oignon rouge',NULL),(96,8,'Red Poppy','redpoppy',NULL,NULL,0,1,NULL,'2024-11-12 15:52:48','Klatschmohn','Coquelicot',NULL),(97,7,'Reeds','reeds',NULL,NULL,0,1,NULL,NULL,'Schilf','Roseau',NULL),(98,11,'Rose Bush','rosebush',NULL,NULL,0,1,NULL,'2024-11-12 15:01:54','Rosenbusch','Rosier',NULL),(99,9,'Rosemary','rosemary',NULL,NULL,0,1,NULL,NULL,'Rosmarin','Romarin',NULL),(100,6,'Rye','rye',NULL,NULL,0,1,NULL,NULL,'Roggen','Seigle',NULL),(101,9,'Sage','sage',NULL,NULL,0,1,NULL,NULL,'Salbei','Sauge',NULL),(102,10,'Skullcap','skullcap',NULL,NULL,0,1,NULL,NULL,'Gifthäubling','Galère marginée',NULL),(103,8,'Soapwort','soapwort',NULL,NULL,0,1,NULL,NULL,'Seifenkraut','Saponaire',NULL),(104,8,'Sow Thistle','sowthistle',NULL,NULL,0,1,NULL,'2024-11-12 15:52:54','Gänsedistel','Laiteron',NULL),(105,9,'Starwort','starwort',NULL,NULL,0,1,NULL,NULL,'Acker-Spark','Spergule des champs',NULL),(106,11,'Strawberry','strawberry',NULL,NULL,0,1,NULL,NULL,'Erdbeere','Fraise',NULL),(107,11,'Sugarcane','sugarcane',NULL,NULL,0,0,NULL,NULL,'Zuckerrohr','Canne à sucre',NULL),(108,11,'Sweet Plums','sweetplums',NULL,NULL,0,1,NULL,'2024-11-12 15:49:34','Süße Pflaumen','Prune',NULL),(109,8,'Tansy','tansy',NULL,NULL,0,1,NULL,NULL,'Rainfarn','Tanaisie',NULL),(110,9,'Thyme','thyme',NULL,NULL,0,1,NULL,NULL,'Thymian','Thym',NULL),(111,9,'Watercress','watercress',NULL,NULL,0,1,NULL,NULL,'Brunnenkresse','Cresson',NULL),(112,6,'Wheat','wheat',NULL,NULL,0,1,NULL,'2025-02-19 13:00:43','Weizen','Blé',NULL),(113,9,'Wolfsbane','wolfsbane',NULL,NULL,0,1,NULL,NULL,'Wolfswurz','Aconit tue-loup',NULL),(114,11,'Yellow Onion','yellowonion',NULL,NULL,0,1,NULL,'2024-11-12 15:02:00','Braune Zwiebel','Oignon jaune',NULL),(115,1,'Copper','copper',NULL,NULL,0,1,NULL,'2025-02-20 17:24:33','Kupfer','Cuivre','01JMJ67H8RM6Q4GH77C7SYN3X7.png'),(116,1,'Gneiss','gneiss',NULL,NULL,0,1,NULL,'2025-02-20 17:24:45','Gneis','Gneiss','01JMJ67XDBAQY6QEGYMEVVFG0F.png'),(117,1,'Granite','granite',NULL,NULL,0,1,NULL,'2025-02-20 17:24:53','Granit','Granit','01JMJ68582AAXXHXJ88MF755BZ.png'),(118,1,'Impure Iron','impureiron',NULL,NULL,0,1,NULL,'2025-02-20 17:25:11','Unreines Eisen','Fer impur','01JMJ68PPZ9CV9HQV6ZSEFVA52.png'),(119,1,'Iron','iron',NULL,NULL,0,1,NULL,'2025-02-20 17:25:20','Eisen','Fer','01JMJ68ZQTJ7AJ9DC88TN6DBJ7.png'),(120,1,'Limestone','limestone',NULL,NULL,0,1,NULL,'2025-02-20 17:25:32','Kalkstein','Calcaire','01JMJ69AV0BART85789ZW27VQX.png'),(121,1,'Pure Iron','pureiron',NULL,NULL,0,1,NULL,'2025-02-20 17:25:46','Pures Eisen','Fer Pur','01JMJ69RR0Q2KQYRP11G6G987J.png'),(122,12,'Nice City','nicecity',NULL,NULL,0,1,'2024-10-20 19:50:57','2025-02-20 17:26:27','Stadt','Ville','01JMJ6B0ZZMP21XY3FHM0HWTQG.png'),(123,12,'Interesting Building','interestingbuilding',NULL,NULL,0,1,'2024-10-20 19:51:18','2025-02-20 17:26:37','Interessantes Gebäude','Bâtiment intéressant','01JMJ6BABM9XF6P2666A86FA26.png'),(124,12,'Bridge','bridge',NULL,NULL,0,1,'2024-10-20 19:51:30','2025-02-20 17:27:10','Brücke','Pont','01JMJ6CB1BAFPFY3BSK9SCTGJD.png'),(125,12,'Staircase','staircase',NULL,NULL,0,1,'2024-10-20 19:51:49','2025-02-20 17:27:26','Treppen','Escalier','01JMJ6CTBJR12TMZTXH7EP0M9S.png'),(126,13,'Bear','bear',NULL,NULL,0,1,'2024-10-21 15:54:08','2024-11-15 08:17:48','Bär','Ours',NULL),(127,13,'Wolf','wolf',NULL,NULL,0,1,'2024-10-21 15:54:15','2024-10-21 15:54:15','Wolf','Loup',NULL),(128,13,'Rabbit','rabbit',NULL,NULL,0,1,'2024-10-21 15:54:25','2024-10-21 15:54:25','Hase','Lapin',NULL),(129,13,'Deer','deer',NULL,NULL,0,1,'2024-10-21 15:54:37','2024-10-21 15:54:37','Reh','Chevreuil',NULL),(130,13,'Deer-Stag','deerstag',NULL,NULL,0,1,'2024-10-21 15:54:49','2024-10-21 15:54:49','Hirsch','Cerf',NULL),(131,13,'Boar','boar',NULL,NULL,0,1,'2024-10-21 15:55:03','2024-10-21 15:55:03','Wildschwein','Sanglier',NULL),(132,4,'Empire Medium','empiremedium',NULL,NULL,0,0,'2024-10-26 19:48:43','2024-11-12 15:54:22',NULL,NULL,NULL),(133,12,'Nice Castle','nicecastle',NULL,NULL,0,1,'2024-10-26 20:03:32','2025-02-20 17:26:51','Schloss','Château','01JMJ6BR5X9NNEVFRC020XEZ1S.png'),(134,3,'Eye','eye',NULL,NULL,0,1,'2024-10-26 20:11:25','2024-10-26 20:11:25',NULL,NULL,NULL),(135,12,'Vantage Point','vantagepoint',NULL,NULL,0,1,'2024-10-26 20:12:47','2025-02-20 17:26:59',NULL,NULL,'01JMJ6C09ZGXAMA6BDQF68YW0F.png'),(136,11,'Red Cabbage','redcabbage',NULL,NULL,0,1,'2024-11-07 12:37:58','2024-11-07 12:37:58','Rotkohl','Chou rouge',NULL),(137,4,'Camp Zebian','adventurezebian',NULL,NULL,0,1,'2024-11-08 14:54:20','2024-11-08 14:54:20',NULL,NULL,NULL),(138,4,'Camp Inquisition','adventureinquisition',NULL,NULL,0,1,'2024-11-08 14:54:38','2024-11-08 14:54:38',NULL,NULL,NULL),(139,4,'Camp Lost Souls','adventurelostsoul',NULL,NULL,0,1,'2024-11-08 14:55:10','2024-11-08 14:55:10',NULL,NULL,NULL),(140,4,'Ringfort Inquisition Small','ruinsmallinquisition',NULL,NULL,0,1,'2024-11-08 14:55:55','2024-11-08 14:59:29',NULL,NULL,NULL),(141,4,'Ringfort Inquisition Medium','ruinmediuminquisition',NULL,NULL,0,1,'2024-11-08 14:56:18','2024-11-08 14:59:56',NULL,NULL,NULL),(142,4,'Ringfort Inquisition Large','ruinlargeinquisition',NULL,NULL,0,1,'2024-11-08 14:56:44','2024-11-08 14:59:43',NULL,NULL,NULL),(143,4,'Ringfort Zebian Small','ruinsmallzebian',NULL,NULL,0,1,'2024-11-08 14:57:10','2024-11-08 14:59:35',NULL,NULL,NULL),(144,4,'Ringfort Zebian Medium','ruinmediumzebian',NULL,NULL,0,1,'2024-11-08 14:57:32','2024-11-08 14:59:49',NULL,NULL,NULL),(145,4,'Ringfort Lost Souls Small','ruinsmalllostsoul',NULL,NULL,0,1,'2024-11-08 14:58:00','2024-11-08 15:00:02',NULL,NULL,NULL),(146,4,'Ringfort Lost Souls Medium','ruinmediumlostsoul',NULL,NULL,0,1,'2024-11-08 14:58:23','2024-11-08 15:00:09',NULL,NULL,NULL),(147,4,'Ringfort Lost Souls Large','ruinlargelostsoul',NULL,NULL,0,1,'2024-11-08 14:58:51','2024-11-08 15:00:16',NULL,NULL,NULL),(148,4,'Ruin Inquisition Small','empireruinsinquisition',NULL,NULL,0,1,'2024-11-08 15:01:07','2024-11-08 15:01:07',NULL,NULL,NULL),(149,4,'Ruin Inquisition Medium','empireruinminquisition',NULL,NULL,0,1,'2024-11-08 15:01:40','2024-11-08 15:01:40',NULL,NULL,NULL),(150,4,'Ruin Zebian Small','empireruinszebian',NULL,NULL,0,1,'2024-11-08 15:02:08','2024-11-08 15:02:08',NULL,NULL,NULL),(151,4,'Ruin Zebian Medium','empireruinmzebian',NULL,NULL,0,1,'2024-11-08 15:02:25','2024-11-08 15:02:25',NULL,NULL,NULL),(152,4,'Ruin Zebian Large','empireruinlzebian',NULL,NULL,0,1,'2024-11-08 15:02:40','2024-11-08 15:02:40',NULL,NULL,NULL),(153,4,'Ruin Lost Souls Small','empireruinslostsoul',NULL,NULL,0,1,'2024-11-08 15:03:05','2024-11-08 15:03:32',NULL,NULL,NULL),(154,4,'Ruin Lost Souls Medium','empireruinmlostsoul',NULL,NULL,0,1,'2024-11-08 15:04:17','2024-11-08 15:04:17',NULL,NULL,NULL),(155,4,'Ruin Lost Souls Large','empireruinllostsoul',NULL,NULL,0,1,'2024-11-08 15:04:40','2024-11-08 15:04:40',NULL,NULL,NULL),(156,4,'Windmill Inquisition','windmillinquisition',NULL,NULL,0,1,'2024-11-08 15:05:07','2024-11-08 15:05:07',NULL,NULL,NULL),(157,4,'Windmill Zebian','windmillzebian',NULL,NULL,0,1,'2024-11-08 15:05:28','2024-11-08 15:05:28',NULL,NULL,NULL),(158,11,'Green Apple','greenapple',NULL,NULL,0,1,'2024-11-12 15:49:49','2024-11-12 15:49:49','Grüner Apfel','Pomme verte',NULL),(159,14,'Home','rphome',NULL,NULL,0,1,'2024-11-13 12:24:06','2024-11-13 12:24:06','Zuhause','Maison',NULL),(160,14,'Outpost','rpoutpost',NULL,NULL,0,1,'2024-11-13 12:24:23','2024-11-13 12:24:23','Außenposten','Avant-poste',NULL),(161,14,'Clan','rpclan',NULL,NULL,0,1,'2024-11-13 12:24:35','2024-11-13 12:24:35','Clan','Clan',NULL),(162,14,'Player','rpperson',NULL,NULL,0,1,'2024-11-13 12:24:52','2024-11-13 12:24:52','Spieler','Joueur',NULL),(163,14,'Settlement','rpsettlement',NULL,NULL,0,1,'2024-11-13 12:25:05','2024-11-13 12:25:05','Siedlung','Lotissement',NULL),(165,11,'Red Grape','redgrape',NULL,NULL,0,1,'2024-11-15 10:36:27','2024-11-15 10:36:27','Rote Traube','Raisin rouge',NULL),(166,4,'Empire Dungeon Backdoor','empiredungeonbackdoor',NULL,NULL,0,1,'2025-01-18 19:08:20','2025-01-18 19:08:20',NULL,NULL,NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorytypes`
--

DROP TABLE IF EXISTS `categorytypes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorytypes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `machine_name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_flat` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `mapspecific` tinyint(1) NOT NULL DEFAULT '0',
  `name_de` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_fr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_types_machine_name_unique` (`machine_name`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorytypes`
--

LOCK TABLES `categorytypes` WRITE;
/*!40000 ALTER TABLE `categorytypes` DISABLE KEYS */;
INSERT INTO `categorytypes` VALUES (1,'Minables','minables','minables',0,'2024-06-14 16:18:32','2025-02-18 20:26:44',0,'Bergbau','Mines'),(3,'Structures','PaxMap-Category','structures',0,'2024-06-15 16:02:54','2024-06-15 16:02:54',0,'Strukturen','Structures'),(4,'Sites / Dungeons','PaxMap-Category','sites-dungeons',0,'2024-06-15 16:11:09','2024-10-21 15:55:34',0,'NPC-Sites','Sites PNJ'),(6,'Cereals',NULL,'cereals',0,'2024-10-19 20:22:03','2024-10-19 20:22:03',0,'Getreide','Céréales'),(7,'Grass / Grains',NULL,'grass',0,'2024-10-19 20:22:13','2024-10-21 15:55:43',0,'Gräser','Graminées'),(8,'Flowers',NULL,'flowers',0,'2024-10-19 20:22:30','2024-10-19 20:22:30',0,'Blumen','Fleurs'),(9,'Herbs',NULL,'herbs',0,'2024-10-19 20:22:42','2024-10-19 20:22:42',0,'Kräuter','Herbes'),(10,'Mushrooms',NULL,'mushrooms',0,'2024-10-19 20:22:53','2024-10-19 20:22:53',0,'Pilze','Champignons'),(11,'Fruit / Vegetables',NULL,'fruit-vegetables',0,'2024-10-19 20:23:08','2024-10-19 20:23:08',0,'Früchte / Gemüse','Fruits / Légumes'),(12,'Points Of Interest','desc','poi',0,'2024-10-20 19:50:39','2025-02-09 16:53:56',1,'Interessante Orte','Points d\'intérêt'),(13,'Animals',NULL,'animals',0,'2024-10-21 15:53:41','2024-10-21 15:53:41',0,'Tiere','Animaux'),(14,'Roleplay','Locations for Role Play','roleplay',0,'2024-11-13 12:23:26','2025-02-09 16:51:38',1,'Rollenspiel','Jeu de rôle');
/*!40000 ALTER TABLE `categorytypes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `maps`
--

DROP TABLE IF EXISTS `maps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `maps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `machinename` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `maps`
--

LOCK TABLES `maps` WRITE;
/*!40000 ALTER TABLE `maps` DISABLE KEYS */;
INSERT INTO `maps` VALUES (8,'Ancien','ancien','2025-02-20 17:41:42','2025-02-20 17:41:42'),(9,'Kerys','kerys','2025-02-20 17:42:31','2025-02-20 17:42:31'),(10,'Inis-Gallia','inisgallia','2025-02-20 17:42:41','2025-02-20 17:42:41'),(11,'Merrie','merrie','2025-02-20 17:43:03','2025-02-20 17:43:03'),(12,'Lyonesse','lyonesse','2025-02-20 17:43:11','2025-02-20 17:43:11');
/*!40000 ALTER TABLE `maps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_categories`
--

DROP TABLE IF EXISTS `model_has_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_categories` (
  `category_id` bigint unsigned NOT NULL,
  `category_item_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_item_id` bigint unsigned DEFAULT NULL,
  KEY `model_has_categories_category_id_foreign` (`category_id`),
  KEY `model_has_categories_category_item_type_category_item_id_index` (`category_item_type`,`category_item_id`),
  CONSTRAINT `model_has_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_categories`
--

LOCK TABLES `model_has_categories` WRITE;
/*!40000 ALTER TABLE `model_has_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (7,'App\\Models\\User',1),(8,'App\\Models\\User',1),(1,'App\\Models\\User',2),(2,'App\\Models\\User',2),(5,'App\\Models\\User',2),(6,'App\\Models\\User',2),(8,'App\\Models\\User',2),(9,'App\\Models\\User',2),(5,'App\\Models\\User',3),(8,'App\\Models\\User',3),(4,'App\\Models\\User',4),(4,'App\\Models\\User',17),(4,'App\\Models\\User',58);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pdservers`
--

DROP TABLE IF EXISTS `pdservers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pdservers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pdservers`
--

LOCK TABLES `pdservers` WRITE;
/*!40000 ALTER TABLE `pdservers` DISABLE KEYS */;
INSERT INTO `pdservers` VALUES (1,'EU Central','Artemis - RP','2025-01-26 15:20:37','2025-01-26 15:20:37'),(2,'EU Central','Bran','2025-01-26 15:20:37','2025-01-26 15:20:37'),(3,'EU Central','Mimir','2025-01-26 15:20:37','2025-01-26 15:20:37'),(4,'US East','Apollo','2025-01-26 15:20:37','2025-01-26 15:20:37'),(5,'US East','Nyx - RP','2025-01-26 15:20:37','2025-01-26 15:20:37'),(6,'US East','Sif','2025-01-26 15:20:37','2025-01-26 15:20:37'),(7,'AP Southeast','Nuadu','2025-01-26 15:20:38','2025-01-26 15:20:38');
/*!40000 ALTER TABLE `pdservers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=197 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'view_categorytype','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(2,'view_any_categorytype','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(3,'view_pdlocation','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(4,'view_any_pdlocation','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(5,'view_pdserver','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(6,'view_any_pdserver','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(7,'view_any_role','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(8,'view_role','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(9,'view_user','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(10,'view_any_user','web','2025-02-19 21:01:05','2025-02-19 21:01:05'),(11,'update_categorytype','web','2025-02-19 21:10:21','2025-02-19 21:10:21'),(12,'create_categorytype','web','2025-02-19 21:10:21','2025-02-19 21:10:21'),(13,'delete_categorytype','web','2025-02-19 21:10:21','2025-02-19 21:10:21'),(14,'create_pdlocation','web','2025-02-19 21:10:48','2025-02-19 21:10:48'),(15,'update_pdlocation','web','2025-02-19 21:10:48','2025-02-19 21:10:48'),(16,'delete_pdlocation','web','2025-02-19 21:10:48','2025-02-19 21:10:48'),(17,'delete_any_pdlocation','web','2025-02-19 21:11:31','2025-02-19 21:11:31'),(18,'view_any_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(19,'view_any_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(20,'view_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(21,'view_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(22,'create_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(23,'create_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(24,'update_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(25,'update_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(26,'delete_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(27,'delete_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(28,'delete_any_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(29,'delete_any_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(30,'replicate_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(31,'replicate_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(32,'restore_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(33,'restore_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(34,'restore_any_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(35,'restore_any_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(36,'reorder_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(37,'reorder_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(38,'force-delete_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(39,'force-delete_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(40,'force-delete-any_categorie','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(41,'force-delete-any_categorie','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(42,'view_any_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(43,'view_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(44,'create_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(45,'update_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(46,'delete_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(47,'delete_any_categorytype','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(48,'delete_any_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(49,'replicate_categorytype','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(50,'replicate_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(51,'restore_categorytype','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(52,'restore_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(53,'restore_any_categorytype','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(54,'restore_any_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(55,'reorder_categorytype','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(56,'reorder_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(57,'force-delete_categorytype','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(58,'force-delete_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(59,'force-delete-any_categorytype','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(60,'force-delete-any_categorytype','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(61,'view_any_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(62,'view_any_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(63,'view_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(64,'view_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(65,'create_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(66,'create_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(67,'update_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(68,'update_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(69,'delete_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(70,'delete_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(71,'delete_any_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(72,'delete_any_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(73,'replicate_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(74,'replicate_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(75,'restore_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(76,'restore_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(77,'restore_any_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(78,'restore_any_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(79,'reorder_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(80,'reorder_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(81,'force-delete_map','web','2025-02-20 19:19:10','2025-02-20 19:19:10'),(82,'force-delete_map','api','2025-02-20 19:19:10','2025-02-20 19:19:10'),(83,'force-delete-any_map','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(84,'force-delete-any_map','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(85,'view_any_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(86,'view_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(87,'create_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(88,'update_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(89,'delete_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(90,'delete_any_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(91,'replicate_pdlocation','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(92,'replicate_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(93,'restore_pdlocation','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(94,'restore_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(95,'restore_any_pdlocation','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(96,'restore_any_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(97,'reorder_pdlocation','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(98,'reorder_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(99,'force-delete_pdlocation','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(100,'force-delete_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(101,'force-delete-any_pdlocation','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(102,'force-delete-any_pdlocation','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(103,'view_any_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(104,'view_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(105,'create_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(106,'create_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(107,'update_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(108,'update_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(109,'delete_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(110,'delete_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(111,'delete_any_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(112,'delete_any_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(113,'replicate_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(114,'replicate_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(115,'restore_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(116,'restore_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(117,'restore_any_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(118,'restore_any_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(119,'reorder_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(120,'reorder_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(121,'force-delete_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(122,'force-delete_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(123,'force-delete-any_pdserver','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(124,'force-delete-any_pdserver','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(125,'view_any_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(126,'view_any_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(127,'view_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(128,'view_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(129,'create_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(130,'create_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(131,'update_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(132,'update_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(133,'delete_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(134,'delete_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(135,'delete_any_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(136,'delete_any_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(137,'replicate_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(138,'replicate_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(139,'restore_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(140,'restore_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(141,'restore_any_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(142,'restore_any_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(143,'reorder_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(144,'reorder_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(145,'force-delete_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(146,'force-delete_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(147,'force-delete-any_permission','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(148,'force-delete-any_permission','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(149,'view_any_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(150,'view_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(151,'create_role','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(152,'create_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(153,'update_role','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(154,'update_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(155,'delete_role','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(156,'delete_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(157,'delete_any_role','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(158,'delete_any_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(159,'replicate_role','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(160,'replicate_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(161,'restore_role','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(162,'restore_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(163,'restore_any_role','web','2025-02-20 19:19:11','2025-02-20 19:19:11'),(164,'restore_any_role','api','2025-02-20 19:19:11','2025-02-20 19:19:11'),(165,'reorder_role','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(166,'reorder_role','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(167,'force-delete_role','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(168,'force-delete_role','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(169,'force-delete-any_role','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(170,'force-delete-any_role','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(171,'view_any_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(172,'view_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(173,'create_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(174,'create_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(175,'update_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(176,'update_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(177,'delete_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(178,'delete_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(179,'delete_any_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(180,'delete_any_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(181,'replicate_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(182,'replicate_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(183,'restore_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(184,'restore_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(185,'restore_any_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(186,'restore_any_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(187,'reorder_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(188,'reorder_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(189,'force-delete_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(190,'force-delete_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(191,'force-delete-any_user','web','2025-02-20 19:19:12','2025-02-20 19:19:12'),(192,'force-delete-any_user','api','2025-02-20 19:19:12','2025-02-20 19:19:12'),(193,'force_delete_map','web','2025-02-20 19:21:17','2025-02-20 19:21:17'),(194,'force_delete_any_map','web','2025-02-20 19:21:17','2025-02-20 19:21:17'),(195,'force_delete_pdserver','web','2025-02-20 19:21:17','2025-02-20 19:21:17'),(196,'force_delete_any_pdserver','web','2025-02-20 19:21:17','2025-02-20 19:21:17');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(11,1),(12,1),(13,1),(1,2),(2,2),(3,2),(4,2),(5,2),(6,2),(7,2),(8,2),(9,2),(10,2),(61,2),(63,2),(3,4),(14,4),(15,4),(16,4),(3,5),(4,5),(15,5),(3,6),(4,6),(16,6),(17,6),(5,9),(6,9),(61,9),(63,9),(65,9),(67,9),(69,9),(71,9),(73,9),(75,9),(77,9),(79,9),(105,9),(107,9),(109,9),(111,9),(113,9),(115,9),(117,9),(119,9),(193,9),(194,9),(195,9),(196,9);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Category Editor','web','2024-06-14 16:18:30','2024-11-18 15:28:54'),(2,'admin','web','2024-06-14 16:18:30','2024-06-14 16:18:30'),(4,'guest','web','2024-06-15 15:53:46','2024-11-18 15:30:13'),(5,'PDlocation Edit','web','2024-11-18 15:29:09','2024-11-18 15:29:09'),(6,'PDlocation Delete','web','2024-11-18 15:29:22','2024-11-18 15:29:22'),(7,'super_admin','web','2025-02-15 18:13:43','2025-02-15 18:13:43'),(8,'panel_user','web','2025-02-16 20:18:42','2025-02-16 20:18:42'),(9,'Maps and Servers','web','2025-02-20 19:21:16','2025-02-20 19:21:16');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('WZbZ8fATqS7oHUv5TSC2xlD57PiUXGke4I3MkmB2',1,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:135.0) Gecko/20100101 Firefox/135.0','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUTRoMzB4cE1iakZ1bEdrODQ1b2E1djY4cVhEWG5XYmZkWHR3cWx2eiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwOCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjA6IiQyeSQxMiQyWGppajRpQ1hMMUQ1ci54aDJibk8uYVQ1RW5LMTBqUkptYm83Z3F5Y0U3d2NJUnBoWTdSNiI7fQ==',1740148665),('zonl2K996k0RHEzOMDoezK8dXREaHa3PUuEKpiJH',2,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:135.0) Gecko/20100101 Firefox/135.0','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiUm83c2paQjQzWnZDNHVQRUxuUzBVamZuRmdqUU03WFBuVnlRWGJ3VyI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjIxOiJodHRwOi8vbG9jYWxob3N0OjgwMDgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjYwOiIkMnkkMTIkYjdaL2E1U3puYWViNk1XL1ZXcFA0ZUluWWtST1lSanltTFNwZi5GVTlETmV2eVB2dWRXMkMiO30=',1740146378);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-02-21 15:38:57
