-- Database export for Web Edukasi Ortopedi
-- Database name follows db.php: healthy_orthopedi

CREATE DATABASE IF NOT EXISTS `healthy_orthopedi`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `healthy_orthopedi`;

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap` VARCHAR(150) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dummy users
-- Password admin@ortopedi.test: admin12345
-- Password akun user dummy: password123

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin Ortopedi', 'admin@ortopedi.test', '$2y$10$7KHnR/V2aAC5rf6vGWsHd.TPd3aVZ92Znf5aoxUivhT8VBRJu6FtS', 'admin', '2026-05-29 09:00:00', '2026-05-29 09:00:00'),
(2, 'Alya Putri', 'alya@example.com', '$2y$10$usQPgokUxSXFTMxQUSKR6OK.tlBnet76ZE0jy.Dwm1t6W0P3UVSQa', 'user', '2026-05-29 09:05:00', '2026-05-29 09:05:00'),
(3, 'Nayla Rahma', 'nayla@example.com', '$2y$10$usQPgokUxSXFTMxQUSKR6OK.tlBnet76ZE0jy.Dwm1t6W0P3UVSQa', 'user', '2026-05-29 09:10:00', '2026-05-29 09:10:00'),
(4, 'Reva Pratama', 'reva@example.com', '$2y$10$usQPgokUxSXFTMxQUSKR6OK.tlBnet76ZE0jy.Dwm1t6W0P3UVSQa', 'user', '2026-05-29 09:15:00', '2026-05-29 09:15:00'),
(5, 'Ipung Saputra', 'ipung@example.com', '$2y$10$usQPgokUxSXFTMxQUSKR6OK.tlBnet76ZE0jy.Dwm1t6W0P3UVSQa', 'user', '2026-05-29 09:20:00', '2026-05-29 09:20:00');
