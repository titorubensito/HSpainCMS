-- ----------------------------
-- Table structure for users_referrals
-- ----------------------------
DROP TABLE IF EXISTS `users_referrals`;
CREATE TABLE `users_referrals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL COMMENT 'ID del usuario que se acaba de registrar',
  `referrer_id` int(11) NOT NULL COMMENT 'ID del usuario que hizo la invitación',
  `timestamp` int(11) NOT NULL,
  `ip` varchar(45) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `machine_id` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `reward_given` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Indica si ya se entregó la recompensa',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `referral_lookup` (`user_id`, `referrer_id`) USING BTREE,
  CONSTRAINT `fk_referred_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;