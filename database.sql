-- NeuroLink AI local XAMPP / MySQL setup.
-- Safe to import again: tables and accounts are not deleted.
CREATE DATABASE IF NOT EXISTS `neurolink_ai` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `neurolink_ai`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `pass` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `model_results` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `filename` VARCHAR(120) NOT NULL,
  `label` VARCHAR(40) NOT NULL,
  `confidence` DOUBLE NOT NULL,
  `probs` JSON NOT NULL,
  `model_version` VARCHAR(60) NOT NULL DEFAULT 'NeuroLink-CNN V3',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (`user_id`, `created_at`),
  CONSTRAINT `fk_neurolink_result_user` FOREIGN KEY (`user_id`)
    REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `samples` (
  `id` INT UNSIGNED PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `image` VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `samples` (`id`, `name`, `image`) VALUES (1, 'Sample brain MRI', 'sample.png')
  ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `image` = VALUES(`image`);
