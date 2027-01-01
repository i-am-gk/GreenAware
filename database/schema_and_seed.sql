-- ============================================================================
-- GreenAware: Community Environmental Engagement Platform
-- Normalized Relational Schema & Demo Seed Data (MySQL 8.0 / MariaDB 10.4+)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `greenaware_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `greenaware_db`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `reports`;
DROP TABLE IF EXISTS `user_events`;
DROP TABLE IF EXISTS `user_challenges`;
DROP TABLE IF EXISTS `user_activities`;
DROP TABLE IF EXISTS `rewards`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `challenges`;
DROP TABLE IF EXISTS `activities`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. Users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `full_name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Eco-Activities
-- ----------------------------------------------------------------------------
CREATE TABLE `activities` (
    `activity_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `activity_name` VARCHAR(120) NOT NULL,
    `description` TEXT NOT NULL,
    `points` INT UNSIGNED NOT NULL DEFAULT 10,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`activity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. User <-> Activities (Many-to-Many)
-- ----------------------------------------------------------------------------
CREATE TABLE `user_activities` (
    `user_id` INT UNSIGNED NOT NULL,
    `activity_id` INT UNSIGNED NOT NULL,
    `joined_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`, `activity_id`),
    KEY `idx_ua_activity` (`activity_id`),
    CONSTRAINT `fk_ua_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ua_activity`
        FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Environmental Challenges
-- ----------------------------------------------------------------------------
CREATE TABLE `challenges` (
    `challenge_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `challenge_name` VARCHAR(120) NOT NULL,
    `description` TEXT NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `points_required` INT UNSIGNED NOT NULL DEFAULT 50,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`challenge_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. User <-> Challenges (Many-to-Many)
-- ----------------------------------------------------------------------------
CREATE TABLE `user_challenges` (
    `user_id` INT UNSIGNED NOT NULL,
    `challenge_id` INT UNSIGNED NOT NULL,
    `joined_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`, `challenge_id`),
    KEY `idx_uc_challenge` (`challenge_id`),
    CONSTRAINT `fk_uc_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_uc_challenge`
        FOREIGN KEY (`challenge_id`) REFERENCES `challenges` (`challenge_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Community Events
-- ----------------------------------------------------------------------------
CREATE TABLE `events` (
    `event_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `event_name` VARCHAR(120) NOT NULL,
    `event_date` DATE NOT NULL,
    `event_description` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. User <-> Events (Many-to-Many)
-- ----------------------------------------------------------------------------
CREATE TABLE `user_events` (
    `user_id` INT UNSIGNED NOT NULL,
    `event_id` INT UNSIGNED NOT NULL,
    `registered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`, `event_id`),
    KEY `idx_ue_event` (`event_id`),
    CONSTRAINT `fk_ue_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ue_event`
        FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Rewards Catalog
-- ----------------------------------------------------------------------------
CREATE TABLE `rewards` (
    `reward_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reward_name` VARCHAR(120) NOT NULL,
    `points_needed` INT UNSIGNED NOT NULL,
    `description` TEXT NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`reward_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Environmental Issue Reports
-- ----------------------------------------------------------------------------
CREATE TABLE `reports` (
    `report_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `report_type` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `report_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('Pending', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Pending',
    PRIMARY KEY (`report_id`),
    KEY `idx_reports_user` (`user_id`),
    CONSTRAINT `fk_reports_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. User Notifications / Announcements
-- ----------------------------------------------------------------------------
CREATE TABLE `notifications` (
    `notification_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`notification_id`),
    KEY `idx_notifications_user` (`user_id`),
    CONSTRAINT `fk_notifications_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data
-- ============================================================================
-- Demo Credentials:
--   Admin : admin@greenaware.local / Admin@123
--   User  : user@greenaware.local  / User@123
--   Others: *@greenaware.local     / Green@123
-- ============================================================================

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`) VALUES
(1, 'Admin User',   'admin@greenaware.local',  '$2y$10$N/waC/Z3Ii.HWzP.c2U2AOeHDjewbO3dofJ5ckNoJBjRkqH3bu2/i', 'admin'),
(2, 'Maya Lin',     'user@greenaware.local',   '$2y$10$to7LRiPUpBANiIBVTU4N7uIRKkxrtqGI62Yeeizc2cQxAH9/Xe5li', 'user'),
(3, 'Liam Carter',  'liam.carter@greenaware.local', '$2y$10$Su57dHCqw/PNMM0s.TPaXudefmmB.V1KUL40mkg0nSoEeA9rdQJ6S', 'user'),
(4, 'Aisha Patel',  'aisha.patel@greenaware.local', '$2y$10$Su57dHCqw/PNMM0s.TPaXudefmmB.V1KUL40mkg0nSoEeA9rdQJ6S', 'user'),
(5, 'Noah Rivera',  'noah.rivera@greenaware.local', '$2y$10$Su57dHCqw/PNMM0s.TPaXudefmmB.V1KUL40mkg0nSoEeA9rdQJ6S', 'user'),
(6, 'Sofia Chen',   'sofia.chen@greenaware.local',  '$2y$10$Su57dHCqw/PNMM0s.TPaXudefmmB.V1KUL40mkg0nSoEeA9rdQJ6S', 'user'),
(7, 'Omar Hassan',  'omar.hassan@greenaware.local', '$2y$10$Su57dHCqw/PNMM0s.TPaXudefmmB.V1KUL40mkg0nSoEeA9rdQJ6S', 'user');

INSERT INTO `activities` (`activity_id`, `activity_name`, `description`, `points`) VALUES
(1, 'Plant a Native Tree',         'Plant and register a native sapling in your neighborhood or community park to expand urban tree canopy.', 80),
(2, 'Community Recycling Drive',   'Collect, sort, and deliver plastics, paper, glass, and e-waste to certified recycling centers.', 50),
(3, 'Park & Trail Clean-Up',       'Join a local clean-up crew to remove litter and restore green public spaces.', 60),
(4, 'Water Conservation Audit',    'Conduct a household or campus water-saving audit and install low-flow fixtures.', 40),
(5, 'Wildlife Habitat Protection', 'Volunteer in native pollinator garden planting or local wildlife conservation efforts.', 90),
(6, 'Composting Workshop',         'Set up an organic kitchen waste compost bin and divert food scraps from landfills.', 45);

INSERT INTO `challenges` (`challenge_id`, `challenge_name`, `description`, `start_date`, `end_date`, `points_required`) VALUES
(1, '30-Day Zero Single-Use Plastic', 'Eliminate single-use plastic bags, bottles, and cutlery for 30 consecutive days.', '2026-03-01', '2026-03-31', 120),
(2, 'Urban Tree Canopy Sprint',       'Collaborate with neighbors to plant and document at least 5 native saplings.', '2026-04-01', '2026-04-30', 150),
(3, 'Green Commute Month',            'Walk, cycle, or use public transit for daily commutes throughout the month.', '2026-05-01', '2026-05-31', 100),
(4, 'Zero Food Waste Week',           'Plan meals responsibly and compost all organic scraps for a full week.', '2026-06-01', '2026-06-15', 75),
(5, 'Home Energy Saver Challenge',    'Cut monthly electricity usage by 15% through smart habits and LED upgrades.', '2026-07-01', '2026-07-31', 110);

INSERT INTO `events` (`event_id`, `event_name`, `event_date`, `event_description`) VALUES
(1, 'Citywide Tree Plantation Drive',  '2026-04-22', 'Celebrate Earth Day by planting 500 native saplings across city parks and greenbelts.'),
(2, 'Upcycling & Eco-Craft Workshop',  '2026-05-10', 'Hands-on session transforming recyclable household materials into everyday utility items.'),
(3, 'Riverbank Clean-Up Campaign',     '2026-05-24', 'Community volunteer effort to remove plastic debris along the local riverbank.'),
(4, 'Sustainable Living Seminar',      '2026-06-05', 'World Environment Day talks by climate scientists and urban sustainability leaders.'),
(5, 'Organic Gardening Meet-Up',       '2026-06-18', 'Learn companion planting, rainwater harvesting, and chemical-free soil care.'),
(6, 'Renewable Energy & Green Expo',   '2026-07-12', 'Interactive exhibition showcasing solar micro-grids, EV mobility, and circular tech.');

INSERT INTO `rewards` (`reward_id`, `reward_name`, `points_needed`, `description`) VALUES
(1, 'Reusable Bamboo Tumbler',      100, 'Insulated eco-friendly tumbler for zero-waste coffee and tea on the go.'),
(2, 'Organic Seed Starter Kit',     180, 'Curated packet of native pollinator and herb seeds with biodegradable pots.'),
(3, 'Eco-Store $25 Voucher',        300, 'Redeemable at partner zero-waste and sustainable living shops.'),
(4, 'Community Tree Dedication',    450, 'A native tree planted and GPS-tagged in your name at the GreenAware Grove.'),
(5, 'Solar Power Bank',             650, 'Portable high-efficiency solar charger built for outdoor adventures.'),
(6, 'Green Champion Annual Pass',   900, 'VIP access to all annual GreenAware summits, workshops, and eco-tours.');

-- Participation records (populates live dashboard analytics, leaderboards, and rewards)
INSERT INTO `user_activities` (`user_id`, `activity_id`) VALUES
(2, 1), (2, 2), (2, 3), (2, 6),
(3, 1), (3, 3), (3, 5),
(4, 1), (4, 2), (4, 4), (4, 5),
(5, 2), (5, 4),
(6, 1), (6, 5), (6, 6),
(7, 3), (7, 4);

INSERT INTO `user_challenges` (`user_id`, `challenge_id`) VALUES
(2, 1), (2, 4),
(3, 2), (3, 3),
(4, 1), (4, 2), (4, 5),
(5, 3),
(6, 1), (6, 4),
(7, 4);

INSERT INTO `user_events` (`user_id`, `event_id`) VALUES
(2, 1), (2, 3),
(3, 1), (3, 4),
(4, 2), (4, 6),
(5, 3),
(6, 1), (6, 5),
(7, 4);

INSERT INTO `reports` (`report_id`, `user_id`, `report_type`, `description`, `status`) VALUES
(1, 2, 'Illegal Waste Dumping',      'Construction debris and plastic waste dumped near the east entrance of Greenview Park.', 'In Progress'),
(2, 3, 'Recycling Bin Overflow',     'Public recycling stations on Elm Avenue have been overflowing for over a week.', 'Pending'),
(3, 4, 'Water Pipeline Leak',        'Continuous clean water leak spotted near the community sports complex fountain.', 'Resolved'),
(4, 6, 'Green Initiative Proposal',  'Proposal to convert the vacant municipal corner lot into a community pollinator garden.', 'Pending');

INSERT INTO `notifications` (`notification_id`, `user_id`, `message`, `is_read`) VALUES
(1, 2, 'Welcome to GreenAware! Join the Earth Day Tree Plantation Drive to earn bonus impact points.', 0),
(2, 2, 'Your report on Illegal Waste Dumping is now marked In Progress by the environmental team.', 0),
(3, 3, 'Congratulations! You unlocked the Organic Seed Starter Kit reward tier.', 0),
(4, 4, 'Great work! Your Water Pipeline Leak report has been marked Resolved.', 1),
(5, 5, 'New challenge open: Home Energy Saver Challenge begins next month.', 0),
(6, 6, 'Thank you for submitting your Community Pollinator Garden proposal!', 0);
