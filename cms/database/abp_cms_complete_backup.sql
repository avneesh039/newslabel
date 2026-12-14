-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: abp_cms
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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(40) NOT NULL DEFAULT 'superadmin',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'ABP Master Admin','admin@abplive.com','$2y$12$2OvrcJ9VTZrjs7AWeDYE2Oqz6cheRut0wQGQ6WBX0zLeo0Gd5a5LS','superadmin','2026-12-14 13:46:22');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `title` varchar(300) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `summary` text DEFAULT NULL,
  `body` mediumtext NOT NULL,
  `author` varchar(120) NOT NULL DEFAULT 'ABP à¤¨à¥à¤¯à¥‚à¤œà¤¼ à¤¬à¥à¤¯à¥‚à¤°à¥‹',
  `location_name` varchar(100) NOT NULL DEFAULT 'à¤¨à¤ˆ à¤¦à¤¿à¤²à¥à¤²à¥€',
  `gradient_css` varchar(255) NOT NULL DEFAULT 'linear-gradient(135deg, #3E6472, #12134c)',
  `image_path` varchar(255) DEFAULT NULL,
  `is_lead` tinyint(1) NOT NULL DEFAULT 0,
  `is_breaking` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `likes` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_articles_category` (`category_id`),
  CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,1,'डिजिटल बुनियादी ढांचे और हरित ऊर्जा निवेश के लिए नई राष्ट्रीय नीति का ऐलान','digital-infra-green-energy-policy','राजधानी में आयोजित उच्च-स्तरीय बैठक के बाद औद्योगिक गलियारों, सेमीकंडक्टर विनिर्माण और स्वच्छ ऊर्जा परियोजनाओं के लिए समयबद्ध रोडमैप जारी किया गया।','<p>राजधानी में आयोजित उच्च-स्तरीय बैठक के बाद औद्योगिक गलियारों, सेमीकंडक्टर विनिर्माण और स्वच्छ ऊर्जा परियोजनाओं के लिए समयबद्ध रोडमैप जारी किया गया।</p><p>नई नीति के तहत राज्यों के बीच डिजिटल कनेक्टिविटी को मजबूत करने, सौर ऊर्जा पार्कों के विस्तार और स्थानीय विनिर्माण को प्रोत्साहन देने के लिए विशेष फंड का प्रावधान किया गया है।</p>','ABP न्यूज़ ब्यूरो','नई दिल्ली','linear-gradient(135deg, #3E6472, #12134c)','/uploads/articles/news-infra.jpg',1,1,1,42,'2026-12-14 13:51:20'),(2,7,'What If ₹20,000/Month Invested for 10 Years Could Have Grown Into ₹3.95 Cr* Over 20 Years? Customized Investment Plan','customized-investment-plan-sip','नियमित मासिक निवेश (SIP) और कंपाउंडिंग की शक्ति के माध्यम से लंबी अवधि में बड़ा कॉर्पस तैयार किया जा सकता है।','नियमित मासिक निवेश (SIP) और कंपाउंडिंग की शक्ति के माध्यम से लंबी अवधि में बड़ा कॉर्पस तैयार किया जा सकता है।\n\nवित्तीय सलाहकारों के अनुसार, लक्ष्य आधारित पोर्टफोलियो में इक्विटी और डेट का संतुलन जोखिम को कम करते हुए बेहतर रिटर्न दे सकता है।','बिज़नेस डेस्क','मुंबई','linear-gradient(135deg, #8A6D3E, #4B0505)','/uploads/articles/news-business.jpg',0,0,1,19,'2026-12-14 13:51:20'),(3,8,'प्रमुख महानगरों में वायु गुणवत्ता सूचकांक (AQI) की ताज़ा स्थिति और सुधार के उपाय','aqi-update-metro-cities','सर्दियों के मौसम में हवा की रफ्तार कम होने से महानगरों में वायु गुणवत्ता पर असर पड़ा है।','सर्दियों के मौसम में हवा की रफ्तार कम होने से महानगरों में वायु गुणवत्ता पर असर पड़ा है।\n\nप्रशासन ने निर्माण स्थलों पर धूल नियंत्रण और सार्वजनिक परिवहन के उपयोग को बढ़ावा देने के लिए विशेष अभियान शुरू किया है।','पर्यावरण डेस्क','नई दिल्ली','linear-gradient(135deg, #0075A2, #12134c)','/uploads/articles/news-aqi.jpg',0,1,1,15,'2026-12-14 13:51:20'),(4,9,'बोर्ड परीक्षा 2027 और प्रतियोगी परीक्षाओं के नए शेड्यूल से जुड़े महत्वपूर्ण दिशा-निर्देश','board-exam-2027-guidelines','परीक्षा बोर्ड ने विद्यार्थियों की सुविधा के लिए प्रैक्टिकल और मुख्य परीक्षाओं की तिथियों का प्रारूप जारी किया है।','परीक्षा बोर्ड ने विद्यार्थियों की सुविधा के लिए प्रैक्टिकल और मुख्य परीक्षाओं की तिथियों का प्रारूप जारी किया है।\n\nछात्र आधिकारिक पोर्टल पर जाकर मॉडल प्रश्नपत्र और सैंपल गाइडलाइंस डाउनलोड कर सकते हैं।','शिक्षा डेस्क','लखनऊ','linear-gradient(135deg, #3E6472, #01AD1B)','/uploads/articles/news-tech.jpg',0,0,1,28,'2026-12-14 13:51:20'),(5,5,'वीकेंड बॉक्स ऑफिस पर नई फिल्मों की शानदार शुरुआत, दर्शकों की सकारात्मक प्रतिक्रिया','weekend-box-office-collection','इस शुक्रवार रिलीज हुई पारिवारिक और थ्रिलर फिल्मों ने पहले दो दिनों में मजबूत कलेक्शन दर्ज किया है।','इस शुक्रवार रिलीज हुई पारिवारिक और थ्रिलर फिल्मों ने पहले दो दिनों में मजबूत कलेक्शन दर्ज किया है।\n\nमल्टीप्लेक्स के साथ-साथ सिंगल स्क्रीन थिएटरों में भी दर्शकों की अच्छी भीड़ देखी जा रही है।','मनोरंजन डेस्क','मुंबई','linear-gradient(135deg, #6622BB, #E13282)','/uploads/articles/news-cinema.jpg',0,0,1,31,'2026-12-14 13:51:20'),(6,4,'बैंकिंग और आईटी शेयरों में खरीदारी से घरेलू बाज़ार में सकारात्मक बढ़त','banking-it-stocks-rally','विदेशी निवेशकों की लिवाली और तिमाही नतीजों की उम्मीदों से प्रमुख सूचकांकों में मजबूती दर्ज की गई।','विदेशी निवेशकों की लिवाली और तिमाही नतीजों की उम्मीदों से प्रमुख सूचकांकों में मजबूती दर्ज की गई।','मार्केट डेस्क','मुंबई','linear-gradient(135deg, #8A6D3E, #D95324)','/uploads/articles/news-business.jpg',0,1,1,22,'2026-12-14 13:51:20'),(7,3,'टेस्ट सीरीज से पहले भारतीय टीम का अभ्यास सत्र, युवा गेंदबाजों पर खास नज़र','team-india-practice-session','टीम प्रबंधन ने नेट्स में स्विंग और बाउंस पर काम करने के लिए विशेष सत्र आयोजित किया।','टीम प्रबंधन ने नेट्स में स्विंग और बाउंस पर काम करने के लिए विशेष सत्र आयोजित किया।','स्पोर्ट्स डेस्क','बेंगलुरु','linear-gradient(135deg, #6B4A42, #10044a)','/uploads/articles/news-sports.jpg',0,0,1,37,'2026-12-14 13:51:20'),(8,6,'एआई आधारित क्षेत्रीय भाषा अनुवाद उपकरणों के नए संस्करण लॉन्च','ai-regional-language-tools-launch','नए वॉइस-टू-टेक्स्ट और रियल-टाइम ट्रांसलेशन मॉडल से भारतीय भाषाओं में डिजिटल सामग्री निर्माण आसान होगा।','नए वॉइस-टू-टेक्स्ट और रियल-टाइम ट्रांसलेशन मॉडल से भारतीय भाषाओं में डिजिटल सामग्री निर्माण और आसान होगा।','टेक डेस्क','हैदराबाद','linear-gradient(135deg, #5C4A72, #12134c)','/uploads/articles/news-tech.jpg',0,0,1,18,'2026-12-14 13:51:20'),(9,2,'वैश्विक ऊर्जा शिखर सम्मेलन में स्वच्छ तकनीक साझेदारी पर प्रमुख देशों की सहमति','global-energy-summit-clean-tech','सम्मेलन में ग्रिड आधुनिकीकरण और बैटरी स्टोरेज रिसर्च में संयुक्त निवेश बढ़ाने पर जोर दिया गया।','सम्मेलन में ग्रिड आधुनिकीकरण और बैटरी स्टोरेज रिसर्च में संयुक्त निवेश बढ़ाने पर जोर दिया गया।','विश्व डेस्क','जिनेवा','linear-gradient(135deg, #12134c, #0075A2)','/uploads/articles/news-infra.jpg',0,0,1,14,'2026-12-14 13:51:20');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `badge_color` varchar(32) NOT NULL DEFAULT '#F00000',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'देश','desh','#F00000',1,1),(2,'दुनिया','duniya','#0075A2',2,1),(3,'खेल','khel','#6B4A42',3,1),(4,'बिज़नेस','business','#8A6D3E',4,1),(5,'मनोरंजन','entertainment','#6622BB',5,1),(6,'टेक्नोलॉजी','tech','#5C4A72',6,1),(7,'पर्सनल फाइनेंस','personal-finance','#D95324',7,1),(8,'पर्यावरण','environment','#01AD1B',8,1),(9,'करियर','career','#3E6472',9,1);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_sections`
--

DROP TABLE IF EXISTS `home_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `home_sections` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(160) NOT NULL,
  `section_type` enum('hero','video','featured','category_block','newsletter') NOT NULL DEFAULT 'category_block',
  `category_id` int(10) unsigned DEFAULT NULL,
  `layout_style` enum('grid-3','grid-2','highlight') NOT NULL DEFAULT 'grid-3',
  `max_items` int(11) NOT NULL DEFAULT 3,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_home_sections_category` (`category_id`),
  CONSTRAINT `fk_home_sections_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_sections`
--

LOCK TABLES `home_sections` WRITE;
/*!40000 ALTER TABLE `home_sections` DISABLE KEYS */;
INSERT INTO `home_sections` VALUES (1,'प्रमुख समाचार और ताजा ख़बरें','hero',NULL,'highlight',4,1,1,'2026-12-14 14:32:51'),(2,'वीडियो न्यूज़','video',NULL,'grid-3',4,2,1,'2026-12-14 14:32:51'),(3,'प्रमुख श्रेणियाँ और डेली गेम्स','featured',NULL,'grid-2',6,3,1,'2026-12-14 14:32:51'),(4,'देश और दुनिया','category_block',1,'grid-3',3,5,1,'2026-12-14 14:32:51'),(5,'बिज़नेस और मार्केट','category_block',4,'grid-3',3,4,1,'2026-12-14 14:32:51'),(6,'खेल जगत','category_block',3,'grid-3',3,6,1,'2026-12-14 14:32:51'),(7,'मनोरंजन और टेक्नोलॉजी','category_block',5,'grid-3',3,7,1,'2026-12-14 14:32:51'),(8,'ABP डेली ब्रीफिंग','newsletter',NULL,'highlight',1,8,1,'2026-12-14 14:32:51');
/*!40000 ALTER TABLE `home_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `live_updates`
--

DROP TABLE IF EXISTS `live_updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `live_updates` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `time_label` varchar(50) NOT NULL,
  `content` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `live_updates`
--

LOCK TABLES `live_updates` WRITE;
/*!40000 ALTER TABLE `live_updates` DISABLE KEYS */;
INSERT INTO `live_updates` VALUES (1,'16:25 IST','कैबिनेट ब्रीफिंग में डिजिटल इंफ्रास्ट्रक्चर कोष के विस्तार की पुष्टि।',1,1,'2026-12-14 13:51:20'),(2,'15:50 IST','सेंसेक्स 340 अंकों की बढ़त के साथ बंद होने की ओर।',2,1,'2026-12-14 13:51:20'),(3,'14:30 IST','मौसम विभाग ने उत्तर भारत के 8 राज्यों के लिए कोहरे का येलो अलर्ट जारी किया।',3,1,'2026-12-14 13:51:20');
/*!40000 ALTER TABLE `live_updates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menus` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(100) NOT NULL,
  `category_slug` varchar(100) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `location` enum('primary','more','footer') NOT NULL DEFAULT 'primary',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,'होम','all','#top-stories','primary',1,1),(2,'देश','desh','#category-news','primary',2,1),(3,'दुनिया','duniya','#category-news','primary',3,1),(4,'वीडियो','','#live-video','primary',4,1),(5,'खेल','khel','#category-news','primary',5,1),(6,'बिज़नेस','business','#category-news','primary',6,1),(7,'गेम्स','','#games-section','primary',7,1),(8,'मनोरंजन','entertainment','#category-news','more',1,1),(9,'टेक्नोलॉजी','tech','#category-news','more',2,1),(10,'पर्यावरण','environment','#category-news','more',3,1),(11,'करियर व शिक्षा','career','#category-news','more',4,1),(12,'पर्सनल फाइनेंस','personal-finance','#category-news','more',5,1),(13,'हमारे बारे में','','/page/about','footer',1,1),(14,'संपर्क करें','','/page/contact','footer',2,1),(15,'गोपनीयता नीति','','/page/privacy-policy','footer',3,1),(16,'नियम व शर्तें','','/page/terms','footer',4,1),(17,'लाइव टीवी','','/page/live-tv','footer',5,1);
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(180) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `subtitle` varchar(300) DEFAULT NULL,
  `body` mediumtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'हमारे बारे में','about','निष्पक्ष, तेज़ और विश्वसनीय हिंदी समाचार पोर्टल','<p>हमारा उद्देश्य देश और दुनिया की हर बड़ी ख़बर को सटीकता, निष्पक्षता और तेज़ी के साथ पाठकों तक पहुँचाना है।</p><p>हमारी संपादकीय टीम राजनीति, बिज़नेस, खेल, मनोरंजन, टेक्नोलॉजी और जनहित से जुड़े विषयों पर गहन रिपोर्टिंग और विश्लेषण प्रस्तुत करती है।</p><h3>हमारी प्रमुख विशेषताएँ</h3><ul><li>24×7 ब्रेकिंग न्यूज़ और लाइव अपडेट्स</li><li>फ़ैक्ट-चेक्ड रिपोर्टिंग और वीडियो विश्लेषण</li><li>स्थानीय से लेकर अंतरराष्ट्रीय स्तर की व्यापक कवरेज</li></ul>',1,'2026-12-14 15:00:51'),(2,'संपर्क करें','contact','संपादकीय टीम, विज्ञापन और सुझावों के लिए हमसे जुड़ें','<p>यदि आपके पास कोई समाचार सुझाव, प्रतिक्रिया या विज्ञापन संबंधी प्रश्न है, तो कृपया नीचे दिए गए माध्यमों से संपर्क करें।</p><p><strong>संपादकीय डेस्क:</strong> editorial@newzlabel.com</p><p><strong>विज्ञापन व साझेदारी:</strong> business@newzlabel.com</p><p><strong>कार्यालय पता:</strong> मीडिया सेंटर, नई दिल्ली - 110001</p>',1,'2026-12-14 15:00:51'),(3,'गोपनीयता नीति','privacy-policy','आपकी गोपनीयता और डेटा सुरक्षा के प्रति हमारी प्रतिबद्धता','<p>हम अपने पाठकों की व्यक्तिगत जानकारी की सुरक्षा को सर्वोच्च प्राथमिकता देते हैं। न्यूज़लेटर या संपर्क फ़ॉर्म के माध्यम से साझा किया गया ईमेल केवल सेवा प्रदान करने के लिए उपयोग किया जाता है।</p><p>हम किसी भी तृतीय पक्ष को आपकी व्यक्तिगत जानकारी बिना अनुमति के साझा नहीं करते हैं। कुकीज़ का उपयोग केवल वेबसाइट अनुभव को बेहतर बनाने के लिए किया जाता है।</p>',1,'2026-12-14 15:00:51'),(4,'नियम व शर्तें','terms','वेबसाइट उपयोग से संबंधित नियम और दिशानिर्देश','<p>इस वेबसाइट का उपयोग करके आप हमारी शर्तों और संपादकीय नीतियों से सहमत होते हैं।</p><ul><li>सभी समाचार लेख, वीडियो और ग्राफ़िक्स कॉपीराइट के अधीन हैं।</li><li>बिना पूर्व अनुमति के सामग्री का व्यावसायिक पुनप्रकाशन वर्जित है।</li><li>किसी भी विवाद की स्थिति में न्यायक्षेत्र नई दिल्ली रहेगा।</li></ul>',1,'2026-12-14 15:00:51'),(5,'लाइव टीवी','live-tv','24×7 लाइव न्यूज़ बुलेटिन और विशेष चर्चा देखें','<p>ताज़ा ब्रेकिंग न्यूज़, राजनीतिक विश्लेषण और ग्राउंड रिपोर्टिंग के लिए हमारा लाइव प्रसारण देखें।</p>',1,'2026-12-14 15:00:51');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `poll_options`
--

DROP TABLE IF EXISTS `poll_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `poll_options` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `poll_id` int(10) unsigned NOT NULL,
  `label` varchar(200) NOT NULL,
  `votes` int(10) unsigned NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_poll_options_poll` (`poll_id`),
  CONSTRAINT `fk_poll_options_poll` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `poll_options`
--

LOCK TABLES `poll_options` WRITE;
/*!40000 ALTER TABLE `poll_options` DISABLE KEYS */;
INSERT INTO `poll_options` VALUES (1,1,'हाँ, बड़ा लाभ होगा',890,1),(2,1,'आंशिक असर दिखेगा',370,2),(3,1,'कहना अभी जल्दी है',160,3);
/*!40000 ALTER TABLE `poll_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `polls`
--

DROP TABLE IF EXISTS `polls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `polls` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(300) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `polls`
--

LOCK TABLES `polls` WRITE;
/*!40000 ALTER TABLE `polls` DISABLE KEYS */;
INSERT INTO `polls` VALUES (1,'क्या डिजिटल भुगतान और हरित ऊर्जा निवेश से 2027 में तेज़ आर्थिक विकास होगा?',1,'2026-12-14 13:51:20');
/*!40000 ALTER TABLE `polls` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES ('breaking_label','ब्रेकिंग न्यूज़','2026-12-14 13:51:19'),('daily_game_date','DEC 14','2026-12-14 14:04:49'),('daily_game_desc','Six tries to crack today\'s five-letter word.','2026-12-14 14:04:49'),('daily_game_title','Word Guess','2026-12-14 14:04:49'),('daily_game_words','INDIA,NEWSY,MEDIA,PRESS,DAILY','2026-12-14 14:04:49'),('favicon_image','/uploads/favicon_1797241272.jpeg','2026-12-14 15:11:12'),('footer_bg_color','#0f0f0f','2026-12-14 14:50:55'),('footer_copyright','© 2026 Newz Label Hindi. All rights reserved.','2026-12-14 14:50:55'),('footer_text_color','#ffffff','2026-12-14 14:50:55'),('header_bg_color','#ffffff','2026-12-14 14:50:55'),('header_text_color','#2d2d2d','2026-12-14 14:50:55'),('live_tv_caption','Newz Label Hindi न्यूज़ लाइव स्ट्रीम सक्रिय है','2026-12-14 14:50:55'),('live_tv_label','लाइव टीवी','2026-12-14 13:51:19'),('logo_height','54','2026-12-14 15:11:12'),('logo_image','/uploads/logo_1797240054.jpeg','2026-12-14 14:50:55'),('logo_mark','Newz Label','2026-12-14 14:50:54'),('logo_sub','न्यूज़','2026-12-14 13:51:19'),('logo_type','image','2026-12-14 14:50:54'),('meta_description','Newz Label Hindi — ताजा ख़बरें, Breaking Hindi News, हिंदी समाचार','2026-12-14 14:50:54'),('newsletter_subtitle','सुबह की सबसे बड़ी ख़बरें और विश्लेषण सीधे अपने इनबॉक्स में पाएं।','2026-12-14 13:51:19'),('newsletter_title','Newz Label Hindi डेली ब्रीफिंग','2026-12-14 14:50:55'),('primary_color','#f00000','2026-12-14 14:50:54'),('secondary_color','#4b0505','2026-12-14 14:50:55'),('site_title','Newz Label Hindi — ताजा ख़बरें, Breaking Hindi News, हिंदी समाचार','2026-12-14 14:50:54'),('topbar_bg_color','#4b0505','2026-12-14 14:50:55'),('topbar_date','सोमवार, 14 दिसंबर 2026','2026-12-14 14:05:14'),('topbar_text_color','#ffffff','2026-12-14 14:50:55');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `videos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `duration` varchar(20) NOT NULL DEFAULT '03:00',
  `source_type` enum('manual','youtube') NOT NULL DEFAULT 'manual',
  `youtube_id` varchar(40) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `thumbnail_url` varchar(500) DEFAULT NULL,
  `poster_gradient` varchar(255) NOT NULL DEFAULT 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #4B0505',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `videos`
--

LOCK TABLES `videos` WRITE;
/*!40000 ALTER TABLE `videos` DISABLE KEYS */;
INSERT INTO `videos` VALUES (1,'बजट और आर्थिक सुधारों पर विशेष विश्लेषण','04:12','manual',NULL,NULL,NULL,'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #4B0505',1,1,'2026-12-14 13:51:20'),(2,'उत्तर भारत में सर्दी और कोहरे का ताजा हाल','02:45','manual',NULL,NULL,NULL,'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #3E6472',2,1,'2026-12-14 13:51:20'),(3,'क्रिकेट: आगामी सीरीज के लिए टीम इंडिया की रणनीति','03:30','manual',NULL,NULL,NULL,'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #10044a',3,1,'2026-12-14 13:51:20'),(4,'टेक्नोलॉजी: भारत में एआई स्टार्टअप्स की नई उड़ान','05:08','manual',NULL,NULL,NULL,'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #5C4A72',4,1,'2026-12-14 13:51:20'),(5,'शेयर बाज़ार: इस हफ्ते किन सेक्टरों पर रहेगी नज़र','03:54','manual',NULL,NULL,NULL,'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #8A6D3E',5,1,'2026-12-14 13:51:20'),(6,'ऑटोमोबाइल: नई इलेक्ट्रिक एसयूवी का फर्स्ट लुक','04:40','manual',NULL,NULL,NULL,'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #6B4A42',6,1,'2026-12-14 13:51:20'),(7,'UP Election 2027 | Sanjay Nishad: 2 बजते ही BJP को बड़ा झटका? | Breaking News | BJP | NDA | Rajbhar','YouTube','youtube','ZyasB2EPZkI','https://www.youtube.com/watch?v=ZyasB2EPZkI','https://i.ytimg.com/vi/ZyasB2EPZkI/hqdefault.jpg','linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #1E1E1E',1,1,'2026-12-14 14:30:46'),(8,'Indigo Flight Cancellations Refund: इंडिगो क्राइसिस पर क्या बोले राम मोहन नायडू? | Breaking News','YouTube','youtube','oIe_NyknCco','https://www.youtube.com/watch?v=oIe_NyknCco','https://i.ytimg.com/vi/oIe_NyknCco/hqdefault.jpg','linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #1E1E1E',2,1,'2026-12-14 14:30:46'),(9,'SP Congress Alliance Crisis: Akhilesh Yadav क्यों नहीं मान रहे Rahul Gandhi की डिमांड? | UP Election','YouTube','youtube','rnZN3dL9eBk','https://www.youtube.com/watch?v=rnZN3dL9eBk','https://i.ytimg.com/vi/rnZN3dL9eBk/hqdefault.jpg','linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #1E1E1E',3,1,'2026-12-14 14:30:46'),(10,'Massive Explosion in Asansol Coal Mine!: सुरंग से मदद की अवाजें? | NDRF Rescue Operation | Breaking','YouTube','youtube','19l4Ur2Kh0Y','https://www.youtube.com/watch?v=19l4Ur2Kh0Y','https://i.ytimg.com/vi/19l4Ur2Kh0Y/hqdefault.jpg','linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #1E1E1E',4,1,'2026-12-14 14:30:46');
/*!40000 ALTER TABLE `videos` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-14 16:15:30
