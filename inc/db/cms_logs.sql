CREATE TABLE `cms_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL COMMENT 'ID del usuario (NULL si es visitante)',
  `action` varchar(50) NOT NULL COMMENT 'Ej: login, register, change_password, ref_reward',
  `ip` varchar(45) NOT NULL,
  `machine_id` varchar(255) DEFAULT NULL,
  `data` text DEFAULT NULL COMMENT 'Detalles extras en formato JSON o string',
  `timestamp` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id_index` (`user_id`),
  KEY `action_index` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;