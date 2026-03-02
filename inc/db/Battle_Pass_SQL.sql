/*
 Navicat MySQL Data Transfer

 Source Server         : Hotel
 Source Server Type    : MySQL
 Source Server Version : 80300 (8.3.0)
 Source Host           : localhost:3306
 Source Schema         : habbo

 Target Server Type    : MySQL
 Target Server Version : 80300 (8.3.0)
 File Encoding         : 65001

 Date: 16/03/2024 23:34:13
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for battle_pass_config
-- ----------------------------
DROP TABLE IF EXISTS `battle_pass_config`;
CREATE TABLE `battle_pass_config`  (
  `key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of battle_pass_config
-- ----------------------------
INSERT INTO `battle_pass_config` VALUES ('battle.pass.end', '1767233400');
INSERT INTO `battle_pass_config` VALUES ('battlePass.reset.day', '1');
INSERT INTO `battle_pass_config` VALUES ('battlePass.reset.week', '1');
INSERT INTO `battle_pass_config` VALUES ('battle.pass.rank.vip', '2');

-- ----------------------------
-- Table structure for battle_pass_missions
-- ----------------------------
DROP TABLE IF EXISTS `battle_pass_missions`;
CREATE TABLE `battle_pass_missions`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` int NOT NULL DEFAULT 1,
  `type` enum('bot_place','bot_chat_settings','bot_look_settings','bot_name_settings','camera_publish','camera_purchase','floor_save_edit','habbo_look','habbo_sing','habbo_motto','habbo_respect','habbo_accept_friend','habbo_trade','habbo_join_team','habbo_login','habbo_change_name','habbo_change_setting','habbo_save_wardrobe','habbo_sell_item_marketplace','habbo_buy_item_marketplace','habbo_buy_vip','habbo_buy_catalog','habbo_points_receive','habbo_menssenger','habbo_change_relation','habbo_buy_group','habbo_set_favorite_group','habbo_comment_forum_group','habbo_command_kiss','habbo_command_kill','habbo_command_slap','habbo_command_hug','habbo_command_empty','habbo_request_profile','habbo_talk','habbo_shout','habbo_whisper','habbo_update_badge','habbo_dice','room_visit','room_create','room_vote','room_delete','room_save_settings') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `reward_xp` int NOT NULL,
  `task` int NOT NULL,
  `extradata` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 45 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of battle_pass_missions
-- ----------------------------
INSERT INTO `battle_pass_missions` VALUES (1, 5, 'habbo_look', 'Cambiar Look', 'Cambia tu apariencia para ganar experiencia', 'https://beeimg.com/images/l74915456503.png', 90, 15, '');
INSERT INTO `battle_pass_missions` VALUES (2, 1, 'room_create', 'Crear sala', 'Crear una sala', 'https://beeimg.com/images/s50711792592.gif', 60, 1, '');
INSERT INTO `battle_pass_missions` VALUES (4, 3, 'room_visit', 'Visitar salas', 'Debes visitar salas para ganar XP', 'https://www.habborator.org/archive/icons/medium/xmas08_butroom.gif', 25, 15, '');
INSERT INTO `battle_pass_missions` VALUES (5, 4, 'habbo_sing', 'Dando Ejemplo', 'Muestre a todos en la sala cualquier señal', 'https://beeimg.com/images/d66716722552.png', 90, 15, '');
INSERT INTO `battle_pass_missions` VALUES (6, 3, 'habbo_motto', 'Misión', 'Actualiza tu misión', 'https://www.habboassets.com/assets/badges/ACH_Motto1.gif', 20, 1, '');
INSERT INTO `battle_pass_missions` VALUES (7, 3, 'habbo_respect', 'Respetado', 'Elogios de los usuarios de Habbin', 'https://habbin.eu/nitro/c_images/album1584/IT070.gif', 25, 10, '');
INSERT INTO `battle_pass_missions` VALUES (8, 5, 'habbo_accept_friend', 'Muchos Amigos', 'Aceptar solicitudes de amistad', 'https://habbin.eu/nitro/c_images/album1584/PLZ04.gif', 70, 8, '');
INSERT INTO `battle_pass_missions` VALUES (9, 5, 'habbo_trade', 'Intercambios', 'Intercambio de furnis', 'https://www.habboassets.com/assets/badges/PT147.gif', 40, 5, '');
INSERT INTO `battle_pass_missions` VALUES (10, 2, 'habbo_join_team', 'Jugar un juego en equipo', 'Únete a un equipo en los juegos', 'https://habbin.eu/nitro/c_images/album1584/FRZ05.gif', 80, 5, '');
INSERT INTO `battle_pass_missions` VALUES (11, 1, 'habbo_change_name', 'Nueva identidad', 'Cambia tu nombre de usuario', 'https://habbin.eu/nitro/c_images/album1584/HPB04.gif', 80, 1, '');
INSERT INTO `battle_pass_missions` VALUES (12, 1, 'habbo_change_setting', 'Configuración', 'Actualiza tu configuración', 'https://habbin.eu/nitro/c_images/album1584/DE336.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (13, 4, 'habbo_save_wardrobe', 'Looks favoritos', 'Guarda la ropa en tu armario', 'https://habbin.eu/nitro/c_images/album1584/UK368.gif', 80, 7, '');
INSERT INTO `battle_pass_missions` VALUES (14, 2, 'habbo_sell_item_marketplace', 'Vendedor', 'Vendedor de furnis en el mercado', 'https://habbin.eu/nitro/c_images/album1584/FR032.gif', 70, 2, '');
INSERT INTO `battle_pass_missions` VALUES (15, 2, 'habbo_buy_item_marketplace', 'Comprador', 'Comprador de furnis en el mercado', 'https://habbin.eu/nitro/c_images/album1584/AU010.gif', 70, 5, '');
INSERT INTO `battle_pass_missions` VALUES (16, 2, 'habbo_buy_vip', 'Únete al Club VIP', 'Comprar la suscripción VIP', 'https://habbin.eu/nitro/c_images/album1584/VIP_Badge.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (17, 4, 'camera_publish', 'Camerógrafo', 'Publica tus fotos en el sitio web', 'https://habbin.eu/nitro/c_images/album1584/COM11.gif', 70, 5, '');
INSERT INTO `battle_pass_missions` VALUES (18, 4, 'camera_purchase', 'Guardar recuerdos', 'Comprar fotografías como furnis', 'https://habbin.eu/nitro/c_images/album1584/HS006.gif', 70, 5, '');
INSERT INTO `battle_pass_missions` VALUES (19, 5, 'habbo_buy_catalog', 'Compradores de furnis', 'Comprar muebles para decorar.', 'https://habbin.eu/nitro/c_images/album1584/RM3.gif', 50, 50, '');
INSERT INTO `battle_pass_missions` VALUES (20, 3, 'habbo_points_receive', 'Cazador de premios', 'Ganar Premios.', 'https://habbin.eu/nitro/c_images/album1584/SDB01.gif', 20, 10, '');
INSERT INTO `battle_pass_missions` VALUES (21, 3, 'habbo_menssenger', 'Chat privado', 'Habla con tus amigos en la consola privada', 'https://habbin.eu/nitro/c_images/album1584/HU015.gif', 20, 10, '');
INSERT INTO `battle_pass_missions` VALUES (22, 4, 'habbo_change_relation', 'Relaciones', 'Actualiza tus relaciones', 'https://habbin.eu/nitro/c_images/album1584/NL403.gif', 70, 3, '');
INSERT INTO `battle_pass_missions` VALUES (23, 2, 'habbo_buy_group', 'Propietario de grupo', 'Compra un grupo.', 'https://habbin.eu/nitro/c_images/album1584/SAM19.gif', 90, 1, '');
INSERT INTO `battle_pass_missions` VALUES (24, 2, 'habbo_set_favorite_group', 'Grupo favorito', 'Establece un grupo como tu favorito.', 'https://habbin.eu/nitro/c_images/album1584/UK276.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (26, 4, 'bot_place', 'Desafío de bots', 'Coloca un bot en tu sala.', 'https://habbin.eu/nitro/c_images/album1584/CP015.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (27, 2, 'bot_chat_settings', 'Haz que tu bot hable', 'Edita el mensaje de tu bot.', 'https://habbin.eu/nitro/c_images/album1584/CP009.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (28, 2, 'bot_look_settings', 'Apariencia del bot', 'Cambia la apariencia de tu bot.', 'https://habbin.eu/nitro/c_images/album1584/CP010.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (29, 2, 'bot_name_settings', 'Nuevo nombre al bot', 'Cambia el nombre de tu bot.', 'https://habbin.eu/nitro/c_images/album1584/FR108.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (30, 5, 'floor_save_edit', 'Constructor', 'Trabaja en el suelo de tus habitaciones..', 'https://www.habboassets.com/assets/badges/PT114.gif', 60, 5, '');
INSERT INTO `battle_pass_missions` VALUES (35, 2, 'habbo_command_empty', 'Limpieza', 'Limpia tu inventario.', 'https://habbin.eu/nitro/c_images/album1584/DEI.gif', 70, 1, '');
INSERT INTO `battle_pass_missions` VALUES (36, 1, 'habbo_shout', 'Gritos', '¡Deja que toda la habitación te vea!', 'https://www.habboassets.com/assets/badges/TRF11.gif', 60, 5, '');
INSERT INTO `battle_pass_missions` VALUES (37, 1, 'habbo_whisper', 'Misterios', 'Susurrarle a otro Habbo.', 'https://3.bp.blogspot.com/-i6ivd2rmgcQ/Wot8dTjyDEI/AAAAAAABFYc/UOjkhAjoetY33h74VgM9ZfKxTQHtQqBTwCKgBGAs/s1600/EMBA1.png', 60, 5, '');
INSERT INTO `battle_pass_missions` VALUES (38, 4, 'room_delete', 'Sala limpia', 'Elimina la sala que menos utilizas', ' https://www.habboassets.com/assets/badges/PT148.gif', 80, 1, '');
INSERT INTO `battle_pass_missions` VALUES (39, 4, 'room_save_settings', 'Personaliza tu sala', 'Actualiza la configuración de tu sala.', 'https://www.habboassets.com/assets/badges/DE03J.gif', 70, 3, '');
INSERT INTO `battle_pass_missions` VALUES (40, 5, 'habbo_request_profile', 'Mostrar perfiles', 'Ver el perfil de cualquier usuario.', 'https://habbin.eu/nitro/c_images/album1584/GRPAC.gif', 40, 20, '');
INSERT INTO `battle_pass_missions` VALUES (41, 5, 'habbo_update_badge', 'Cambiar placas', 'Actualiza tus placas', 'https://habbin.eu/nitro/c_images/album1584/ITB19.gif', 30, 5, '');
INSERT INTO `battle_pass_missions` VALUES (42, 4, 'habbo_dice', 'Maestro de dados', 'Interactuando con un dado.', 'https://www.habboassets.com/assets/badges/NLA62.gif', 70, 30, '');
INSERT INTO `battle_pass_missions` VALUES (44, 3, 'habbo_login', 'Bono de inicio de sesión', 'Por iniciar sesión diariamente.', 'https://3.bp.blogspot.com/-m2-Gp1eIdGQ/WZyd6Pn5y8I/AAAAAAAA8Vs/ptPm9WwsQAU3an65OPw5H5ncpVwUuimaQCKgBGAs/s1600/NT219.gif', 20, 1, '');

-- ----------------------------
-- Table structure for battle_pass_rewards
-- ----------------------------
DROP TABLE IF EXISTS `battle_pass_rewards`;
CREATE TABLE `battle_pass_rewards`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('points','badge','item') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level_required` int NOT NULL DEFAULT 0,
  `badge` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'BR058',
  `point_type` int NOT NULL DEFAULT 0,
  `amount` int NOT NULL DEFAULT 0,
  `item_id` int NOT NULL DEFAULT 0,
  `name_vip` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image_vip` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type_vip` enum('points','badge','item') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `badge_vip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'BR058',
  `item_id_vip` int NOT NULL DEFAULT 0,
  `point_type_vip` int NOT NULL DEFAULT 0,
  `amount_vip` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 25 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of battle_pass_rewards
-- ----------------------------
INSERT INTO `battle_pass_rewards` VALUES (1, '5 Diamantes', 'https://habbin.eu/nitro/images/wallet/5.png', 'points', 10, 'BR058', 5, 5, 0, '10 Diamantes', 'https://habbin.eu/nitro/images/wallet/5.png', 'points', 'BR058', 0, 5, 10);

-- ----------------------------
-- Table structure for battle_pass_users
-- ----------------------------
DROP TABLE IF EXISTS `battle_pass_users`;
CREATE TABLE `battle_pass_users`  (
  `user_id` int NOT NULL,
  `level` int NOT NULL DEFAULT 0,
  `xp` int NOT NULL DEFAULT 0
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of battle_pass_users
-- ----------------------------

-- ----------------------------
-- Table structure for battle_pass_users_missions
-- ----------------------------
DROP TABLE IF EXISTS `battle_pass_users_missions`;
CREATE TABLE `battle_pass_users_missions`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `mission_id` int NOT NULL,
  `task` int NOT NULL,
  `timestamp` int NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 38982 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of battle_pass_users_missions
-- ----------------------------
INSERT INTO `battle_pass_users_missions` VALUES (38045, 3, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38047, 3, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38052, 3, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38053, 3, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38054, 3, 12, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38055, 3, 13, 7, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38056, 3, 14, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38057, 3, 15, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38058, 3, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38059, 3, 17, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38060, 3, 18, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38064, 3, 22, 3, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38065, 3, 23, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38066, 3, 24, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38067, 3, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38068, 3, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38069, 3, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38070, 3, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38072, 3, 35, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38073, 3, 36, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38074, 3, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38075, 3, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38076, 3, 39, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38079, 3, 42, 26, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38088, 2, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38090, 2, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38095, 2, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38096, 2, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38097, 2, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38098, 2, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38099, 2, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38100, 2, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38101, 2, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38102, 2, 17, 2, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38103, 2, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38107, 2, 22, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38108, 2, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38109, 2, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38110, 2, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38111, 2, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38112, 2, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38113, 2, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38115, 2, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38116, 2, 36, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38117, 2, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38118, 2, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38119, 2, 39, 3, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38122, 2, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38125, 5, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38127, 5, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38132, 5, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38133, 5, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38134, 5, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38135, 5, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38136, 5, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38137, 5, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38138, 5, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38139, 5, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38140, 5, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38144, 5, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38145, 5, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38146, 5, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38147, 5, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38148, 5, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38149, 5, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38150, 5, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38152, 5, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38153, 5, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38154, 5, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38155, 5, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38156, 5, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38159, 5, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38168, 4, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38170, 4, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38175, 4, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38176, 4, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38177, 4, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38178, 4, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38179, 4, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38180, 4, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38181, 4, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38182, 4, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38183, 4, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38187, 4, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38188, 4, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38189, 4, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38190, 4, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38191, 4, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38192, 4, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38193, 4, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38195, 4, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38196, 4, 36, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38197, 4, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38198, 4, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38199, 4, 39, 3, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38202, 4, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38217, 9, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38219, 9, 5, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38224, 9, 10, 3, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38225, 9, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38226, 9, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38227, 9, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38228, 9, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38229, 9, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38230, 9, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38231, 9, 17, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38232, 9, 18, 3, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38236, 9, 22, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38237, 9, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38238, 9, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38239, 9, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38240, 9, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38241, 9, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38242, 9, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38244, 9, 35, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38245, 9, 36, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38246, 9, 37, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38247, 9, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38248, 9, 39, 3, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38251, 9, 42, 30, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38260, 6, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38262, 6, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38267, 6, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38268, 6, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38269, 6, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38270, 6, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38271, 6, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38272, 6, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38273, 6, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38274, 6, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38275, 6, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38279, 6, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38280, 6, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38281, 6, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38282, 6, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38283, 6, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38284, 6, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38285, 6, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38287, 6, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38288, 6, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38289, 6, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38290, 6, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38291, 6, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38294, 6, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38315, 13, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38317, 13, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38322, 13, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38323, 13, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38324, 13, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38325, 13, 13, 4, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38326, 13, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38327, 13, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38328, 13, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38329, 13, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38330, 13, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38334, 13, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38335, 13, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38336, 13, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38337, 13, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38338, 13, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38339, 13, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38340, 13, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38342, 13, 35, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38343, 13, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38344, 13, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38345, 13, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38346, 13, 39, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38349, 13, 42, 4, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38659, 15, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38661, 15, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38666, 15, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38667, 15, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38668, 15, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38669, 15, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38670, 15, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38671, 15, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38672, 15, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38673, 15, 17, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38674, 15, 18, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38678, 15, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38679, 15, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38680, 15, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38681, 15, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38682, 15, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38683, 15, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38684, 15, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38686, 15, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38687, 15, 36, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38688, 15, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38689, 15, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38690, 15, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38693, 15, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38696, 18, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38698, 18, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38703, 18, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38704, 18, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38705, 18, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38706, 18, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38707, 18, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38708, 18, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38709, 18, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38710, 18, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38711, 18, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38715, 18, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38716, 18, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38717, 18, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38718, 18, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38719, 18, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38720, 18, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38721, 18, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38723, 18, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38724, 18, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38725, 18, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38726, 18, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38727, 18, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38730, 18, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38733, 17, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38735, 17, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38740, 17, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38741, 17, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38742, 17, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38743, 17, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38744, 17, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38745, 17, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38746, 17, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38747, 17, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38748, 17, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38752, 17, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38753, 17, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38754, 17, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38755, 17, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38756, 17, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38757, 17, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38758, 17, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38760, 17, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38761, 17, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38762, 17, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38763, 17, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38764, 17, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38767, 17, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38769, 3, 1, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38770, 3, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38771, 3, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38772, 3, 7, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38773, 3, 8, 2, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38774, 3, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38775, 3, 19, 2, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38776, 3, 20, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38777, 3, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38778, 3, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38779, 3, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38780, 3, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38781, 3, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38782, 13, 1, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38783, 13, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38784, 13, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38785, 13, 7, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38786, 13, 8, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38787, 13, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38788, 13, 19, 6, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38789, 13, 20, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38790, 13, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38791, 13, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38792, 13, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38793, 13, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38794, 13, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38795, 2, 1, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38796, 2, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38797, 2, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38798, 2, 7, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38799, 2, 8, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38800, 2, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38801, 2, 19, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38802, 2, 20, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38803, 2, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38804, 2, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38805, 2, 40, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38806, 2, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38807, 2, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38808, 15, 1, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38809, 15, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38810, 15, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38811, 15, 7, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38812, 15, 8, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38813, 15, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38814, 15, 19, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38815, 15, 20, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38816, 15, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38817, 15, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38818, 15, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38819, 15, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38820, 15, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38821, 4, 1, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38822, 4, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38823, 4, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38824, 4, 7, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38825, 4, 8, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38826, 4, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38827, 4, 19, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38828, 4, 20, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38829, 4, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38830, 4, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38831, 4, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38832, 4, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38833, 4, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38834, 16, 1, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38835, 16, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38836, 16, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38837, 16, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38838, 16, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38839, 16, 7, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38840, 16, 8, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38841, 16, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38842, 16, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38843, 16, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38844, 16, 12, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38845, 16, 13, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38846, 16, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38847, 16, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38848, 16, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38849, 16, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38850, 16, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38851, 16, 19, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38852, 16, 20, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38853, 16, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38854, 16, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38855, 16, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38856, 16, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38857, 16, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38858, 16, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38859, 16, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38860, 16, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38861, 16, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38862, 16, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38863, 16, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38864, 16, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38865, 16, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38866, 16, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38867, 16, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38868, 16, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38869, 16, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38870, 16, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38871, 20, 1, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38872, 20, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38873, 20, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38874, 20, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38875, 20, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38876, 20, 7, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38877, 20, 8, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38878, 20, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38879, 20, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38880, 20, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38881, 20, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38882, 20, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38883, 20, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38884, 20, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38885, 20, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38886, 20, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38887, 20, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38888, 20, 19, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38889, 20, 20, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38890, 20, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38891, 20, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38892, 20, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38893, 20, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38894, 20, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38895, 20, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38896, 20, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38897, 20, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38898, 20, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38899, 20, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38900, 20, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38901, 20, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38902, 20, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38903, 20, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38904, 20, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38905, 20, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38906, 20, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38907, 20, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38908, 14, 1, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38909, 14, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38910, 14, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38911, 14, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38912, 14, 6, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38913, 14, 7, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38914, 14, 8, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38915, 14, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38916, 14, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38917, 14, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38918, 14, 12, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38919, 14, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38920, 14, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38921, 14, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38922, 14, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38923, 14, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38924, 14, 18, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38925, 14, 19, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38926, 14, 20, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38927, 14, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38928, 14, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38929, 14, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38930, 14, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38931, 14, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38932, 14, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38933, 14, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38934, 14, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38935, 14, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38936, 14, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38937, 14, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38938, 14, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38939, 14, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38940, 14, 39, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38941, 14, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38942, 14, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38943, 14, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38944, 14, 44, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38945, 19, 1, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38946, 19, 2, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38947, 19, 4, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38948, 19, 5, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38949, 19, 6, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38950, 19, 7, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38951, 19, 8, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38952, 19, 9, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38953, 19, 10, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38954, 19, 11, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38955, 19, 12, 1, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38956, 19, 13, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38957, 19, 14, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38958, 19, 15, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38959, 19, 16, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38960, 19, 17, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38961, 19, 18, 5, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38962, 19, 19, 50, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38963, 19, 20, 10, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38964, 19, 21, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38965, 19, 22, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38966, 19, 23, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38967, 19, 24, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38968, 19, 26, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38969, 19, 27, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38970, 19, 28, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38971, 19, 29, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38972, 19, 30, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38973, 19, 35, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38974, 19, 36, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38975, 19, 37, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38976, 19, 38, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38977, 19, 39, 3, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38978, 19, 40, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38979, 19, 41, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38980, 19, 42, 0, 0);
INSERT INTO `battle_pass_users_missions` VALUES (38981, 19, 44, 1, 0);

SET FOREIGN_KEY_CHECKS = 1;
