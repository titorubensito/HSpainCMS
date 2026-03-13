ALTER TABLE `users` 
ADD COLUMN `task` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'Sin tarea asignada' AFTER `rank`;