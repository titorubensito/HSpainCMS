CREATE TABLE `cms_news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL COMMENT 'ID del autor de la noticia',
  `title` varchar(150) NOT NULL,
  `slug` varchar(200) NOT NULL COMMENT 'URL amigable (ej: evento-de-pascua)',
  `short_story` varchar(255) NOT NULL COMMENT 'Resumen breve para la home',
  `full_story` text NOT NULL COMMENT 'Cuerpo de la noticia (soporta HTML)',
  `image` varchar(255) DEFAULT 'https://i.imgur.com/mPxv0cS.png' COMMENT 'URL de la imagen de cabecera',
  `category_id` int(11) DEFAULT 1,
  `timestamp` int(11) NOT NULL COMMENT 'Fecha de creación en formato Unix',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('draft','published','hidden') DEFAULT 'published',
  `allow_comments` enum('0','1') DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `author_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;