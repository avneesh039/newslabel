SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `pages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(140) NOT NULL UNIQUE,
  `subtitle` VARCHAR(300) NULL,
  `body` MEDIUMTEXT NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pages` (`title`, `slug`, `subtitle`, `body`, `is_active`) VALUES
('हमारे बारे में', 'about', 'निष्पक्ष, तेज़ और विश्वसनीय हिंदी समाचार पोर्टल', '<p>हमारा उद्देश्य देश और दुनिया की हर बड़ी ख़बर को सटीकता, निष्पक्षता और तेज़ी के साथ पाठकों तक पहुँचाना है।</p><p>हमारी संपादकीय टीम राजनीति, बिज़नेस, खेल, मनोरंजन, टेक्नोलॉजी और जनहित से जुड़े विषयों पर गहन रिपोर्टिंग और विश्लेषण प्रस्तुत करती है।</p><h3>हमारी प्रमुख विशेषताएँ</h3><ul><li>24×7 ब्रेकिंग न्यूज़ और लाइव अपडेट्स</li><li>फ़ैक्ट-चेक्ड रिपोर्टिंग और वीडियो विश्लेषण</li><li>स्थानीय से लेकर अंतरराष्ट्रीय स्तर की व्यापक कवरेज</li></ul>', 1),
('संपर्क करें', 'contact', 'संपादकीय टीम, विज्ञापन और सुझावों के लिए हमसे जुड़ें', '<p>यदि आपके पास कोई समाचार सुझाव, प्रतिक्रिया या विज्ञापन संबंधी प्रश्न है, तो कृपया नीचे दिए गए माध्यमों से संपर्क करें।</p><p><strong>संपादकीय डेस्क:</strong> editorial@newzlabel.com</p><p><strong>विज्ञापन व साझेदारी:</strong> business@newzlabel.com</p><p><strong>कार्यालय पता:</strong> मीडिया सेंटर, नई दिल्ली - 110001</p>', 1),
('गोपनीयता नीति', 'privacy-policy', 'आपकी गोपनीयता और डेटा सुरक्षा के प्रति हमारी प्रतिबद्धता', '<p>हम अपने पाठकों की व्यक्तिगत जानकारी की सुरक्षा को सर्वोच्च प्राथमिकता देते हैं। न्यूज़लेटर या संपर्क फ़ॉर्म के माध्यम से साझा किया गया ईमेल केवल सेवा प्रदान करने के लिए उपयोग किया जाता है।</p><p>हम किसी भी तृतीय पक्ष को आपकी व्यक्तिगत जानकारी बिना अनुमति के साझा नहीं करते हैं। कुकीज़ का उपयोग केवल वेबसाइट अनुभव को बेहतर बनाने के लिए किया जाता है।</p>', 1),
('नियम व शर्तें', 'terms', 'वेबसाइट उपयोग से संबंधित नियम और दिशानिर्देश', '<p>इस वेबसाइट का उपयोग करके आप हमारी शर्तों और संपादकीय नीतियों से सहमत होते हैं।</p><ul><li>सभी समाचार लेख, वीडियो और ग्राफ़िक्स कॉपीराइट के अधीन हैं।</li><li>बिना पूर्व अनुमति के सामग्री का व्यावसायिक पुनप्रकाशन वर्जित है।</li><li>किसी भी विवाद की स्थिति में न्यायक्षेत्र नई दिल्ली रहेगा।</li></ul>', 1),
('लाइव टीवी', 'live-tv', '24×7 लाइव न्यूज़ बुलेटिन और विशेष चर्चा देखें', '<p>ताज़ा ब्रेकिंग न्यूज़, राजनीतिक विश्लेषण और ग्राउंड रिपोर्टिंग के लिए हमारा लाइव प्रसारण देखें।</p>', 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `subtitle` = VALUES(`subtitle`), `body` = VALUES(`body`);

UPDATE `menus` SET `url` = '/page/about' WHERE `location` = 'footer' AND `label` = 'हमारे बारे में';
UPDATE `menus` SET `url` = '/page/contact' WHERE `location` = 'footer' AND `label` = 'संपर्क करें';
UPDATE `menus` SET `url` = '/page/privacy-policy' WHERE `location` = 'footer' AND `label` = 'गोपनीयता नीति';
UPDATE `menus` SET `url` = '/page/terms' WHERE `location` = 'footer' AND `label` = 'नियम व शर्तें';
UPDATE `menus` SET `url` = '/page/live-tv' WHERE `location` = 'footer' AND `label` = 'लाइव टीवी';
