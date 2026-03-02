CREATE TABLE `users_password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `used` enum('0','1') DEFAULT '0',
  PRIMARY KEY (`id`),
  INDEX `token_lookup` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;