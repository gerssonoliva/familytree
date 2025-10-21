/*
 Navicat Premium Data Transfer

 Source Server         : laragon
 Source Server Type    : MySQL
 Source Server Version : 80030 (8.0.30)
 Source Host           : localhost:3306
 Source Schema         : familytree_db

 Target Server Type    : MySQL
 Target Server Version : 80030 (8.0.30)
 File Encoding         : 65001

 Date: 18/10/2025 03:30:43
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for persons
-- ----------------------------
DROP TABLE IF EXISTS `persons`;
CREATE TABLE `persons`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `parent_id` int NULL DEFAULT NULL,
  `path` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `depth` int NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `idx_parent`(`parent_id` ASC) USING BTREE,
  INDEX `idx_path`(`path`(255) ASC) USING BTREE,
  INDEX `idx_depth`(`depth` ASC) USING BTREE,
  CONSTRAINT `fk_parent` FOREIGN KEY (`parent_id`) REFERENCES `persons` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of persons
-- ----------------------------
INSERT INTO `persons` VALUES (1, 'PADRE SIN PARENT', NULL, '', 0, '2025-10-18 01:54:48', '2025-10-18 01:54:48', NULL);
INSERT INTO `persons` VALUES (2, 'Juan Perez', 1, '/1', 1, '2025-10-18 01:55:09', '2025-10-18 01:55:09', NULL);
INSERT INTO `persons` VALUES (3, 'José Ruiz', 4, '/4', 1, '2025-10-18 01:55:20', '2025-10-18 03:14:59', NULL);
INSERT INTO `persons` VALUES (4, 'MADRE SIN PARENT', NULL, ' ', 0, '2025-10-18 02:32:20', '2025-10-18 03:15:00', NULL);
INSERT INTO `persons` VALUES (5, 'Julia Gomez', 4, '/4', 1, '2025-10-18 02:06:06', '2025-10-18 03:15:01', NULL);
INSERT INTO `persons` VALUES (6, 'Gloria Lopez', 4, '/4', 1, '2025-10-18 02:06:36', '2025-10-18 03:15:03', NULL);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `email`(`email` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'Gerson Oliva', 'gerssonoliva@gmail.com', '$2y$10$VZ9fuV9uV0RGYW1LTvlyx.CtjigiKmXs4NhNNTLek2gIRc34qse32', '2025-10-17 18:27:17', '2025-10-17 18:27:17', NULL);

SET FOREIGN_KEY_CHECKS = 1;
