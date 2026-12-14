SET NAMES utf8mb4;
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('topbar_date', 'सोमवार, 14 दिसंबर 2026'),
('meta_description', 'ABP News Hindi — ताजा ख़बरें, Breaking Hindi News, हिंदी समाचार'),
('daily_game_date', 'DEC 14'),
('daily_game_title', 'Word Guess'),
('daily_game_desc', 'Six tries to crack today''s five-letter word.'),
('daily_game_words', 'INDIA,NEWSY,MEDIA,PRESS,DAILY')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
