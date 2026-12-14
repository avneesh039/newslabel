SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `home_sections` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(160) NOT NULL,
  `section_type` ENUM('hero', 'video', 'featured', 'category_block', 'newsletter') NOT NULL DEFAULT 'category_block',
  `category_id` INT UNSIGNED NULL,
  `layout_style` ENUM('grid-3', 'grid-2', 'highlight') NOT NULL DEFAULT 'grid-3',
  `max_items` INT NOT NULL DEFAULT 3,
  `sort_order` INT NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_home_sections_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

TRUNCATE TABLE `home_sections`;
INSERT INTO `home_sections` (`title`, `section_type`, `category_id`, `layout_style`, `max_items`, `sort_order`, `is_active`) VALUES
('प्रमुख समाचार और ताजा ख़बरें', 'hero', NULL, 'highlight', 4, 1, 1),
('वीडियो न्यूज़', 'video', NULL, 'grid-3', 4, 2, 1),
('प्रमुख श्रेणियाँ और डेली गेम्स', 'featured', NULL, 'grid-2', 6, 3, 1),
('देश और दुनिया', 'category_block', 1, 'grid-3', 3, 4, 1),
('बिज़नेस और मार्केट', 'category_block', 4, 'grid-3', 3, 5, 1),
('खेल जगत', 'category_block', 3, 'grid-3', 3, 6, 1),
('मनोरंजन और टेक्नोलॉजी', 'category_block', 5, 'grid-3', 3, 7, 1),
('ABP डेली ब्रीफिंग', 'newsletter', NULL, 'highlight', 1, 8, 1);
