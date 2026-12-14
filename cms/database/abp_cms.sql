SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(40) NOT NULL DEFAULT 'superadmin',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key` VARCHAR(100) PRIMARY KEY,
  `setting_value` TEXT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `menus` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `label` VARCHAR(100) NOT NULL,
  `category_slug` VARCHAR(100) NULL,
  `url` VARCHAR(255) NULL,
  `location` ENUM('primary', 'more', 'footer') NOT NULL DEFAULT 'primary',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `badge_color` VARCHAR(32) NOT NULL DEFAULT '#F00000',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(300) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `summary` TEXT NULL,
  `body` MEDIUMTEXT NOT NULL,
  `author` VARCHAR(120) NOT NULL DEFAULT 'ABP न्यूज़ ब्यूरो',
  `location_name` VARCHAR(100) NOT NULL DEFAULT 'नई दिल्ली',
  `gradient_css` VARCHAR(255) NOT NULL DEFAULT 'linear-gradient(135deg, #3E6472, #12134c)',
  `image_path` VARCHAR(255) NULL,
  `is_lead` TINYINT(1) NOT NULL DEFAULT 0,
  `is_breaking` TINYINT(1) NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `likes` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `videos` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `duration` VARCHAR(20) NOT NULL DEFAULT '03:00',
  `video_url` VARCHAR(255) NULL,
  `poster_gradient` VARCHAR(255) NOT NULL DEFAULT 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #4B0505',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `polls` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(300) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `poll_options` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `poll_id` INT UNSIGNED NOT NULL,
  `label` VARCHAR(200) NOT NULL,
  `votes` INT UNSIGNED NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  CONSTRAINT `fk_poll_options_poll` FOREIGN KEY (`poll_id`) REFERENCES `polls`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `live_updates` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `time_label` VARCHAR(50) NOT NULL,
  `content` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(180) NOT NULL UNIQUE,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Master Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'ABP News Hindi — ताजा ख़बरें, Breaking Hindi News, हिंदी समाचार'),
('logo_type', 'text'),
('logo_mark', 'abp'),
('logo_sub', 'न्यूज़'),
('logo_image', ''),
('primary_color', '#F00000'),
('secondary_color', '#4B0505'),
('header_bg_color', '#FFFFFF'),
('header_text_color', '#2D2D2D'),
('topbar_bg_color', '#4B0505'),
('topbar_text_color', '#FFFFFF'),
('footer_bg_color', '#0F0F0F'),
('footer_text_color', '#FFFFFF'),
('footer_copyright', '© 2026 ABP Network. All rights reserved.'),
('live_tv_label', 'लाइव टीवी'),
('live_tv_caption', 'ABP न्यूज़ लाइव स्ट्रीम सक्रिय है'),
('breaking_label', 'ब्रेकिंग न्यूज़'),
('newsletter_title', 'ABP डेली ब्रीफिंग'),
('newsletter_subtitle', 'सुबह की सबसे बड़ी ख़बरें और विश्लेषण सीधे अपने इनबॉक्स में पाएं।')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- Seed Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `badge_color`, `sort_order`, `is_active`) VALUES
(1, 'देश', 'desh', '#F00000', 1, 1),
(2, 'दुनिया', 'duniya', '#0075A2', 2, 1),
(3, 'खेल', 'khel', '#6B4A42', 3, 1),
(4, 'बिज़नेस', 'business', '#8A6D3E', 4, 1),
(5, 'मनोरंजन', 'entertainment', '#6622BB', 5, 1),
(6, 'टेक्नोलॉजी', 'tech', '#5C4A72', 6, 1),
(7, 'पर्सनल फाइनेंस', 'personal-finance', '#D95324', 7, 1),
(8, 'पर्यावरण', 'environment', '#01AD1B', 8, 1),
(9, 'करियर', 'career', '#3E6472', 9, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Seed Header & Footer Menus
TRUNCATE TABLE `menus`;
INSERT INTO `menus` (`label`, `category_slug`, `url`, `location`, `sort_order`, `is_active`) VALUES
('होम', 'all', '#top-stories', 'primary', 1, 1),
('देश', 'desh', '#category-news', 'primary', 2, 1),
('दुनिया', 'duniya', '#category-news', 'primary', 3, 1),
('वीडियो', '', '#live-video', 'primary', 4, 1),
('खेल', 'khel', '#category-news', 'primary', 5, 1),
('बिज़नेस', 'business', '#category-news', 'primary', 6, 1),
('गेम्स', '', '#games-section', 'primary', 7, 1),
('मनोरंजन', 'entertainment', '#category-news', 'more', 1, 1),
('टेक्नोलॉजी', 'tech', '#category-news', 'more', 2, 1),
('पर्यावरण', 'environment', '#category-news', 'more', 3, 1),
('करियर व शिक्षा', 'career', '#category-news', 'more', 4, 1),
('पर्सनल फाइनेंस', 'personal-finance', '#category-news', 'more', 5, 1),
('हमारे बारे में', '', '#top-stories', 'footer', 1, 1),
('संपर्क करें', '', '#newsletter-section', 'footer', 2, 1),
('गोपनीयता नीति', '', '#footer', 'footer', 3, 1),
('नियम व शर्तें', '', '#footer', 'footer', 4, 1),
('लाइव टीवी', '', '#live-video', 'footer', 5, 1);

-- Seed Articles
TRUNCATE TABLE `articles`;
INSERT INTO `articles` (`category_id`, `title`, `slug`, `summary`, `body`, `author`, `location_name`, `gradient_css`, `is_lead`, `is_breaking`, `is_published`, `likes`) VALUES
(1, 'डिजिटल बुनियादी ढांचे और हरित ऊर्जा निवेश के लिए नई राष्ट्रीय नीति का ऐलान', 'digital-infra-green-energy-policy', 'राजधानी में आयोजित उच्च-स्तरीय बैठक के बाद औद्योगिक गलियारों, सेमीकंडक्टर विनिर्माण और स्वच्छ ऊर्जा परियोजनाओं के लिए समयबद्ध रोडमैप जारी किया गया।', 'राजधानी में आयोजित उच्च-स्तरीय बैठक के बाद औद्योगिक गलियारों, सेमीकंडक्टर विनिर्माण और स्वच्छ ऊर्जा परियोजनाओं के लिए समयबद्ध रोडमैप जारी किया गया।\n\nनई नीति के तहत राज्यों के बीच डिजिटल कनेक्टिविटी को मजबूत करने, सौर ऊर्जा पार्कों के विस्तार और स्थानीय विनिर्माण को प्रोत्साहन देने के लिए विशेष फंड का प्रावधान किया गया है।', 'ABP न्यूज़ ब्यूरो', 'नई दिल्ली', 'linear-gradient(135deg, #3E6472, #12134c)', 1, 1, 1, 42),
(7, 'What If ₹20,000/Month Invested for 10 Years Could Have Grown Into ₹3.95 Cr* Over 20 Years? Customized Investment Plan', 'customized-investment-plan-sip', 'नियमित मासिक निवेश (SIP) और कंपाउंडिंग की शक्ति के माध्यम से लंबी अवधि में बड़ा कॉर्पस तैयार किया जा सकता है।', 'नियमित मासिक निवेश (SIP) और कंपाउंडिंग की शक्ति के माध्यम से लंबी अवधि में बड़ा कॉर्पस तैयार किया जा सकता है।\n\nवित्तीय सलाहकारों के अनुसार, लक्ष्य आधारित पोर्टफोलियो में इक्विटी और डेट का संतुलन जोखिम को कम करते हुए बेहतर रिटर्न दे सकता है।', 'बिज़नेस डेस्क', 'मुंबई', 'linear-gradient(135deg, #8A6D3E, #4B0505)', 0, 0, 1, 19),
(8, 'प्रमुख महानगरों में वायु गुणवत्ता सूचकांक (AQI) की ताज़ा स्थिति और सुधार के उपाय', 'aqi-update-metro-cities', 'सर्दियों के मौसम में हवा की रफ्तार कम होने से महानगरों में वायु गुणवत्ता पर असर पड़ा है।', 'सर्दियों के मौसम में हवा की रफ्तार कम होने से महानगरों में वायु गुणवत्ता पर असर पड़ा है।\n\nप्रशासन ने निर्माण स्थलों पर धूल नियंत्रण और सार्वजनिक परिवहन के उपयोग को बढ़ावा देने के लिए विशेष अभियान शुरू किया है।', 'पर्यावरण डेस्क', 'नई दिल्ली', 'linear-gradient(135deg, #0075A2, #12134c)', 0, 1, 1, 15),
(9, 'बोर्ड परीक्षा 2027 और प्रतियोगी परीक्षाओं के नए शेड्यूल से जुड़े महत्वपूर्ण दिशा-निर्देश', 'board-exam-2027-guidelines', 'परीक्षा बोर्ड ने विद्यार्थियों की सुविधा के लिए प्रैक्टिकल और मुख्य परीक्षाओं की तिथियों का प्रारूप जारी किया है।', 'परीक्षा बोर्ड ने विद्यार्थियों की सुविधा के लिए प्रैक्टिकल और मुख्य परीक्षाओं की तिथियों का प्रारूप जारी किया है।\n\nछात्र आधिकारिक पोर्टल पर जाकर मॉडल प्रश्नपत्र और सैंपल गाइडलाइंस डाउनलोड कर सकते हैं।', 'शिक्षा डेस्क', 'लखनऊ', 'linear-gradient(135deg, #3E6472, #01AD1B)', 0, 0, 1, 28),
(5, 'वीकेंड बॉक्स ऑफिस पर नई फिल्मों की शानदार शुरुआत, दर्शकों की सकारात्मक प्रतिक्रिया', 'weekend-box-office-collection', 'इस शुक्रवार रिलीज हुई पारिवारिक और थ्रिलर फिल्मों ने पहले दो दिनों में मजबूत कलेक्शन दर्ज किया है।', 'इस शुक्रवार रिलीज हुई पारिवारिक और थ्रिलर फिल्मों ने पहले दो दिनों में मजबूत कलेक्शन दर्ज किया है।\n\nमल्टीप्लेक्स के साथ-साथ सिंगल स्क्रीन थिएटरों में भी दर्शकों की अच्छी भीड़ देखी जा रही है।', 'मनोरंजन डेस्क', 'मुंबई', 'linear-gradient(135deg, #6622BB, #E13282)', 0, 0, 1, 31),
(4, 'बैंकिंग और आईटी शेयरों में खरीदारी से घरेलू बाज़ार में सकारात्मक बढ़त', 'banking-it-stocks-rally', 'विदेशी निवेशकों की लिवाली और तिमाही नतीजों की उम्मीदों से प्रमुख सूचकांकों में मजबूती दर्ज की गई।', 'विदेशी निवेशकों की लिवाली और तिमाही नतीजों की उम्मीदों से प्रमुख सूचकांकों में मजबूती दर्ज की गई।', 'मार्केट डेस्क', 'मुंबई', 'linear-gradient(135deg, #8A6D3E, #D95324)', 0, 1, 1, 22),
(3, 'टेस्ट सीरीज से पहले भारतीय टीम का अभ्यास सत्र, युवा गेंदबाजों पर खास नज़र', 'team-india-practice-session', 'टीम प्रबंधन ने नेट्स में स्विंग और बाउंस पर काम करने के लिए विशेष सत्र आयोजित किया।', 'टीम प्रबंधन ने नेट्स में स्विंग और बाउंस पर काम करने के लिए विशेष सत्र आयोजित किया।', 'स्पोर्ट्स डेस्क', 'बेंगलुरु', 'linear-gradient(135deg, #6B4A42, #10044a)', 0, 0, 1, 37),
(6, 'एआई आधारित क्षेत्रीय भाषा अनुवाद उपकरणों के नए संस्करण लॉन्च', 'ai-regional-language-tools-launch', 'नए वॉइस-टू-टेक्स्ट और रियल-टाइम ट्रांसलेशन मॉडल से भारतीय भाषाओं में डिजिटल सामग्री निर्माण आसान होगा।', 'नए वॉइस-टू-टेक्स्ट और रियल-टाइम ट्रांसलेशन मॉडल से भारतीय भाषाओं में डिजिटल सामग्री निर्माण और आसान होगा।', 'टेक डेस्क', 'हैदराबाद', 'linear-gradient(135deg, #5C4A72, #12134c)', 0, 0, 1, 18),
(2, 'वैश्विक ऊर्जा शिखर सम्मेलन में स्वच्छ तकनीक साझेदारी पर प्रमुख देशों की सहमति', 'global-energy-summit-clean-tech', 'सम्मेलन में ग्रिड आधुनिकीकरण और बैटरी स्टोरेज रिसर्च में संयुक्त निवेश बढ़ाने पर जोर दिया गया।', 'सम्मेलन में ग्रिड आधुनिकीकरण और बैटरी स्टोरेज रिसर्च में संयुक्त निवेश बढ़ाने पर जोर दिया गया।', 'विश्व डेस्क', 'जिनेवा', 'linear-gradient(135deg, #12134c, #0075A2)', 0, 0, 1, 14);

-- Seed Videos
TRUNCATE TABLE `videos`;
INSERT INTO `videos` (`title`, `duration`, `poster_gradient`, `sort_order`, `is_active`) VALUES
('बजट और आर्थिक सुधारों पर विशेष विश्लेषण', '04:12', 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #4B0505', 1, 1),
('उत्तर भारत में सर्दी और कोहरे का ताजा हाल', '02:45', 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #3E6472', 2, 1),
('क्रिकेट: आगामी सीरीज के लिए टीम इंडिया की रणनीति', '03:30', 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #10044a', 3, 1),
('टेक्नोलॉजी: भारत में एआई स्टार्टअप्स की नई उड़ान', '05:08', 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #5C4A72', 4, 1),
('शेयर बाज़ार: इस हफ्ते किन सेक्टरों पर रहेगी नज़र', '03:54', 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #8A6D3E', 5, 1),
('ऑटोमोबाइल: नई इलेक्ट्रिक एसयूवी का फर्स्ट लुक', '04:40', 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #6B4A42', 6, 1);

-- Seed Poll & Options
TRUNCATE TABLE `poll_options`;
DELETE FROM `polls`;
INSERT INTO `polls` (`id`, `question`, `is_active`) VALUES
(1, 'क्या डिजिटल भुगतान और हरित ऊर्जा निवेश से 2027 में तेज़ आर्थिक विकास होगा?', 1);

INSERT INTO `poll_options` (`poll_id`, `label`, `votes`, `sort_order`) VALUES
(1, 'हाँ, बड़ा लाभ होगा', 890, 1),
(1, 'आंशिक असर दिखेगा', 370, 2),
(1, 'कहना अभी जल्दी है', 160, 3);

-- Seed Live Updates
TRUNCATE TABLE `live_updates`;
INSERT INTO `live_updates` (`time_label`, `content`, `sort_order`, `is_active`) VALUES
('16:25 IST', 'कैबिनेट ब्रीफिंग में डिजिटल इंफ्रास्ट्रक्चर कोष के विस्तार की पुष्टि।', 1, 1),
('15:50 IST', 'सेंसेक्स 340 अंकों की बढ़त के साथ बंद होने की ओर।', 2, 1),
('14:30 IST', 'मौसम विभाग ने उत्तर भारत के 8 राज्यों के लिए कोहरे का येलो अलर्ट जारी किया।', 3, 1);

SET FOREIGN_KEY_CHECKS = 1;
