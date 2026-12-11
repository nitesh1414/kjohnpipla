-- =====================================================================
-- KJPS CMS upgrade (run once on the production database)
-- Applies to database `u784555160_kjohnpipla` / MariaDB 10.x
-- =====================================================================

-- 1. Slider: ordering field, publish switch and a curated first impression.
ALTER TABLE `home_slider` ADD COLUMN `sort_order` INT NOT NULL DEFAULT 0;
ALTER TABLE `home_slider` ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT 1;
UPDATE `home_slider` SET `sort_order` = `id`;

-- Every uploaded slide is shown on the home page. The curated photographs keep
-- the first positions; older collage/presentation uploads follow them so the
-- first impression stays strong. Editors can hide any slide from the CMS.
UPDATE `home_slider` SET `is_active` = 1;
UPDATE `home_slider` SET `is_active` = 1, `sort_order` = 100 + `id`
 WHERE `img_path` LIKE 'MixCollage%'
    OR `img_path` LIKE 'Presentation%'
    OR `img_path` LIKE 'PRE%'
    OR `img_path` LIKE 'Slide%';

INSERT INTO `home_slider` (`img_path`, `description`, `sort_order`, `is_active`) VALUES
  ('IMG20170814110026.jpg', '', 1, 1),
  ('DSC_3901.jpg', '', 2, 1),
  ('DSC_3240.jpg', '', 3, 1),
  ('Besa BAnner 31-3-211.jpg', '', 4, 1),
  ('pipla.jpg', '', 5, 1);

-- 2. Enquiry / contact messages submitted from the website.
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `subject` VARCHAR(190) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `source` VARCHAR(40) NOT NULL DEFAULT 'contact',
  `status` VARCHAR(20) NOT NULL DEFAULT 'new',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` VARCHAR(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Audit trail for the CMS.
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `action` VARCHAR(40) NOT NULL,
  `entity` VARCHAR(60) DEFAULT NULL,
  `entity_id` VARCHAR(40) DEFAULT NULL,
  `detail` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Modern password storage + account metadata.
ALTER TABLE `login` ADD COLUMN `password_hash` VARCHAR(255) DEFAULT NULL;
ALTER TABLE `login` ADD COLUMN `display_name` VARCHAR(120) DEFAULT NULL;
ALTER TABLE `login` ADD COLUMN `email` VARCHAR(190) DEFAULT NULL;
ALTER TABLE `login` ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'editor';
ALTER TABLE `login` ADD COLUMN `last_login` DATETIME DEFAULT NULL;

-- 5. News / events get a publish switch so drafts stay private.
ALTER TABLE `recent_news` ADD COLUMN `is_published` TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE `recent_events` ADD COLUMN `is_published` TINYINT(1) NOT NULL DEFAULT 1;

-- 6. Quick lookups used by the dashboard and listings.
CREATE INDEX `idx_onlinereg_status` ON `tbl_onlinereg` (`status`);
CREATE INDEX `idx_news_date` ON `recent_news` (`date`);
CREATE INDEX `idx_events_date` ON `recent_events` (`date`);

-- Give the original admin account a friendly name and full access.
UPDATE `login` SET `display_name` = 'School Administrator'
  WHERE (`display_name` IS NULL OR `display_name` = '') AND `username` = 'adminkjps';
UPDATE `login` SET `role` = 'admin'
  WHERE `username` = 'adminkjps' AND (`role` IS NULL OR `role` = '' OR `role` = 'editor');

CREATE TABLE IF NOT EXISTS `site_theme` (
  `id` INT NOT NULL PRIMARY KEY,
  `preset` VARCHAR(40) NOT NULL DEFAULT 'custom',
  `primary_color` VARCHAR(16) NOT NULL,
  `accent_color` VARCHAR(16) NOT NULL,
  `updated_at` VARCHAR(32) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Academic year admissions are open for. Printed across the admission pages and
-- stored as `regyear` on every online application. Change it in
-- Admin → Settings → Admissions.
CREATE TABLE IF NOT EXISTS `admission_settings` (
  `id` INT NOT NULL PRIMARY KEY,
  `academic_year` VARCHAR(20) NOT NULL,
  `updated_at` VARCHAR(32) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admission_settings` (`id`, `academic_year`, `updated_at`) VALUES (1, '2026–27', '')
  ON DUPLICATE KEY UPDATE `id` = `id`;
