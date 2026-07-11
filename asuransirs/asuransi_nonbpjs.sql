/*
 Navicat Premium Data Transfer

 Source Server         : LOCAL
 Source Server Type    : MySQL
 Source Server Version : 100432
 Source Host           : localhost:3306
 Source Schema         : asuransirs

 Target Server Type    : MySQL
 Target Server Version : 100432
 File Encoding         : 65001

 Date: 17/06/2026 11:39:55
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for asuransi_nonbpjs
-- ----------------------------
DROP TABLE IF EXISTS `asuransi_nonbpjs`;
CREATE TABLE `asuransi_nonbpjs`  (
  `id_asuransi` int(11) NOT NULL AUTO_INCREMENT,
  `nama_asuransi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_croatian_ci NOT NULL,
  `syarat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_croatian_ci NULL,
  PRIMARY KEY (`id_asuransi`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 25 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_croatian_ci ROW_FORMAT = Dynamic;

SET FOREIGN_KEY_CHECKS = 1;
