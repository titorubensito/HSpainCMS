/*
 Navicat Premium Dump SQL

 Source Server         : hlat.me
 Source Server Type    : MariaDB
 Source Server Version : 100623 (10.6.23-MariaDB-0ubuntu0.22.04.1)
 Source Host           : 51.38.221.167:3306
 Source Schema         : hspain

 Target Server Type    : MariaDB
 Target Server Version : 100623 (10.6.23-MariaDB-0ubuntu0.22.04.1)
 File Encoding         : 65001

 Date: 07/03/2026 20:47:28
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for cms_events
-- ----------------------------
DROP TABLE IF EXISTS `cms_events`;
CREATE TABLE `cms_events`  (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `user_id` int(11) NULL DEFAULT NULL,
  `room_id` int(11) NULL DEFAULT NULL,
  `date_reg` datetime NULL DEFAULT NULL,
  `date_start` datetime NULL DEFAULT NULL,
  `date_end` datetime NULL DEFAULT NULL,
  `reward` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL DEFAULT NULL CHECK (json_valid(`reward`)),
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cms_events
-- ----------------------------
INSERT INTO `cms_events` VALUES (1, '¡Atrapa el pez volador!', 1, 57, '2026-03-07 20:00:00', '2026-03-07 20:30:00', '2026-03-07 20:45:00', '[\r\n  { \"type\": \"badge\", \"value\": \"ADM\", \"desc\": \"Placa de Administrador\" },\r\n  { \"type\": \"credits\", \"value\": 500, \"desc\": \"500 Créditos\" },\r\n  { \"type\": \"diamonds\", \"value\": 2, \"desc\": \"2 Diamantes\" },\r\n  { \"type\": \"vip_days\", \"value\": 30, \"desc\": \"1 Mes VIP\" }\r\n]');
INSERT INTO `cms_events` VALUES (2, '¡El barco más rapido!', 1, 57, '2026-03-07 20:00:00', '2026-03-07 20:30:00', '2026-03-07 20:45:00', '[\r\n  { \"type\": \"credits\", \"value\": 500, \"desc\": \"500 Créditos\" },\r\n  { \"type\": \"diamonds\", \"value\": 2, \"desc\": \"2 Diamantes\" },\r\n  { \"type\": \"vip_days\", \"value\": 30, \"desc\": \"1 Mes VIP\" }\r\n]');
INSERT INTO `cms_events` VALUES (3, 'Legendario ¡Pulpo azul!', 1, 57, '2026-03-07 20:00:00', '2026-03-07 20:30:00', '2026-03-07 20:45:00', '[\r\n  { \"type\": \"diamonds\", \"value\": 2, \"desc\": \"2 Diamantes\" },\r\n  { \"type\": \"furniture\", \"value\": 41, \"desc\": \"Aquamarine Double Bed\" }\r\n]');

SET FOREIGN_KEY_CHECKS = 1;
