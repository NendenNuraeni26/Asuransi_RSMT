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

 Date: 17/06/2026 11:40:01
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for bpjs_asuransi
-- ----------------------------
DROP TABLE IF EXISTS `bpjs_asuransi`;
CREATE TABLE `bpjs_asuransi`  (
  `id_bpjs` int(11) NOT NULL AUTO_INCREMENT,
  `diagnosis` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_croatian_ci NOT NULL,
  `tarif_k1` decimal(15, 2) NOT NULL,
  `tarif_k2` decimal(15, 2) NOT NULL,
  `tarif_k3` decimal(15, 2) NOT NULL,
  `keterangan` varchar(110) CHARACTER SET utf8mb4 COLLATE utf8mb4_croatian_ci NULL DEFAULT NULL,
  `detail_diagnosis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_croatian_ci NULL,
  PRIMARY KEY (`id_bpjs`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 57 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_croatian_ci ROW_FORMAT = Dynamic;

SET FOREIGN_KEY_CHECKS = 1;
