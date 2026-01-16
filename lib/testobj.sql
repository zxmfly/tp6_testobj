/*
 Navicat Premium Data Transfer

 Source Server         : 本地3306
 Source Server Type    : MySQL
 Source Server Version : 80029
 Source Host           : 127.0.0.1:3306
 Source Schema         : testobj

 Target Server Type    : MySQL
 Target Server Version : 80029
 File Encoding         : 65001

 Date: 15/01/2026 11:00:44
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for t_menus
-- ----------------------------
DROP TABLE IF EXISTS `t_menus`;
CREATE TABLE `t_menus`  (
  `id` int(0) UNSIGNED NOT NULL AUTO_INCREMENT,
  `pid` int(0) UNSIGNED NOT NULL DEFAULT 0 COMMENT '父级菜单id，0为一级分类菜单',
  `title` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '菜单名单',
  `route` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '' COMMENT '菜单路由（例如：user/，user/add）',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 13 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '菜单表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of t_menus
-- ----------------------------
INSERT INTO `t_menus` VALUES (1, 0, '系统管理', 'system/');
INSERT INTO `t_menus` VALUES (2, 0, '用户管理', 'user/');
INSERT INTO `t_menus` VALUES (3, 0, '测试编辑', 'test/');
INSERT INTO `t_menus` VALUES (4, 1, '角色管理', 'system/role/');
INSERT INTO `t_menus` VALUES (5, 1, '权限管理', 'system/permission/');
INSERT INTO `t_menus` VALUES (6, 2, '用户列表', 'user/list/');
INSERT INTO `t_menus` VALUES (7, 2, '添加用户', 'user/add/');
INSERT INTO `t_menus` VALUES (9, 2, '修改用户', 'user/edit/');
INSERT INTO `t_menus` VALUES (10, 2, '删除用户', 'user/delete/');
INSERT INTO `t_menus` VALUES (11, 0, '用户中心', 'account/');
INSERT INTO `t_menus` VALUES (12, 11, '修改密码', 'account/password');

-- ----------------------------
-- Table structure for t_permissions
-- ----------------------------
DROP TABLE IF EXISTS `t_permissions`;
CREATE TABLE `t_permissions`  (
  `id` int(0) UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '权限类型 menu菜单 button按钮 data数据列',
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '权限名称',
  `code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '权限代码',
  `menu_id` int(0) UNSIGNED NULL DEFAULT NULL COMMENT '关联的菜单ID',
  `data_columns` json NULL COMMENT '数据列权限配置，JSON格式',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL COMMENT '权限描述',
  `status` tinyint(0) UNSIGNED NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` int(0) UNSIGNED NULL DEFAULT NULL,
  `update_time` int(0) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_code`(`code`) USING BTREE,
  INDEX `idx_menu_id`(`menu_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 19 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '权限表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of t_permissions
-- ----------------------------
INSERT INTO `t_permissions` VALUES (1, 'menu', '角色管理', 'role/index', 1, NULL, '角色管理菜单权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (2, 'button', '角色添加', 'role/add', 1, NULL, '角色添加按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (3, 'button', '角色编辑', 'role/edit', 1, NULL, '角色编辑按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (4, 'button', '角色删除', 'role/delete', 1, NULL, '角色删除按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (5, 'button', '角色查看', 'role/permissions', 1, NULL, '角色查看按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (6, 'menu', '权限管理', 'permission/index', 2, NULL, '权限管理菜单权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (7, 'button', '权限添加', 'permission/add', 2, NULL, '权限添加按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (8, 'button', '权限编辑', 'permission/edit', 2, NULL, '权限编辑按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (9, 'button', '权限删除', 'permission/delete', 2, NULL, '权限删除按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (10, 'menu', '用户管理', 'user/index', 3, NULL, '用户管理菜单权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (11, 'button', '用户添加', 'user/add', 3, NULL, '用户添加按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (12, 'button', '用户编辑', 'user/edit', 3, NULL, '用户编辑按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (13, 'button', '用户删除', 'user/delete', 3, NULL, '用户删除按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (14, 'data', '用户数据列权限', 'user/data', 3, '[\"id\", \"username\", \"nickname\", \"status\"]', '用户数据列权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (15, 'menu', '菜单管理', 'menu/index', 4, NULL, '菜单管理菜单权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (16, 'button', '菜单添加', 'menu/add', 4, NULL, '菜单添加按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (17, 'button', '菜单编辑', 'menu/edit', 4, NULL, '菜单编辑按钮权限', 1, NULL, NULL);
INSERT INTO `t_permissions` VALUES (18, 'button', '菜单删除', 'menu/delete', 4, NULL, '菜单删除按钮权限', 1, NULL, NULL);

-- ----------------------------
-- Table structure for t_role_permissions
-- ----------------------------
DROP TABLE IF EXISTS `t_role_permissions`;
CREATE TABLE `t_role_permissions`  (
  `id` int(0) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` int(0) UNSIGNED NOT NULL COMMENT '角色ID',
  `permission_id` int(0) UNSIGNED NOT NULL COMMENT '权限ID',
  `create_time` int(0) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_role_permission`(`role_id`, `permission_id`) USING BTREE,
  INDEX `idx_role_id`(`role_id`) USING BTREE,
  INDEX `idx_permission_id`(`permission_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 34 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '角色权限关联表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of t_role_permissions
-- ----------------------------
INSERT INTO `t_role_permissions` VALUES (1, 1, 1, NULL);
INSERT INTO `t_role_permissions` VALUES (2, 1, 2, NULL);
INSERT INTO `t_role_permissions` VALUES (3, 1, 3, NULL);
INSERT INTO `t_role_permissions` VALUES (4, 1, 4, NULL);
INSERT INTO `t_role_permissions` VALUES (5, 1, 5, NULL);
INSERT INTO `t_role_permissions` VALUES (6, 1, 6, NULL);
INSERT INTO `t_role_permissions` VALUES (7, 1, 7, NULL);
INSERT INTO `t_role_permissions` VALUES (8, 1, 8, NULL);
INSERT INTO `t_role_permissions` VALUES (9, 1, 9, NULL);
INSERT INTO `t_role_permissions` VALUES (10, 1, 10, NULL);
INSERT INTO `t_role_permissions` VALUES (11, 1, 11, NULL);
INSERT INTO `t_role_permissions` VALUES (12, 1, 12, NULL);
INSERT INTO `t_role_permissions` VALUES (13, 1, 13, NULL);
INSERT INTO `t_role_permissions` VALUES (14, 1, 14, NULL);
INSERT INTO `t_role_permissions` VALUES (15, 1, 15, NULL);
INSERT INTO `t_role_permissions` VALUES (16, 1, 16, NULL);
INSERT INTO `t_role_permissions` VALUES (17, 1, 17, NULL);
INSERT INTO `t_role_permissions` VALUES (18, 1, 18, NULL);
INSERT INTO `t_role_permissions` VALUES (19, 2, 1, NULL);
INSERT INTO `t_role_permissions` VALUES (20, 2, 2, NULL);
INSERT INTO `t_role_permissions` VALUES (21, 2, 3, NULL);
INSERT INTO `t_role_permissions` VALUES (22, 2, 4, NULL);
INSERT INTO `t_role_permissions` VALUES (23, 2, 6, NULL);
INSERT INTO `t_role_permissions` VALUES (24, 2, 7, NULL);
INSERT INTO `t_role_permissions` VALUES (25, 2, 8, NULL);
INSERT INTO `t_role_permissions` VALUES (26, 2, 9, NULL);
INSERT INTO `t_role_permissions` VALUES (27, 2, 10, NULL);
INSERT INTO `t_role_permissions` VALUES (28, 2, 11, NULL);
INSERT INTO `t_role_permissions` VALUES (29, 2, 12, NULL);
INSERT INTO `t_role_permissions` VALUES (30, 2, 13, NULL);
INSERT INTO `t_role_permissions` VALUES (31, 2, 14, NULL);
INSERT INTO `t_role_permissions` VALUES (32, 2, 15, NULL);
INSERT INTO `t_role_permissions` VALUES (33, 2, 16, NULL);

-- ----------------------------
-- Table structure for t_roles
-- ----------------------------
DROP TABLE IF EXISTS `t_roles`;
CREATE TABLE `t_roles`  (
  `id` int(0) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '角色名称',
  `code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '角色代码',
  `pid` int(0) UNSIGNED NOT NULL DEFAULT 0 COMMENT '父角色ID，0为顶级角色',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL COMMENT '角色描述',
  `status` tinyint(0) UNSIGNED NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` int(0) UNSIGNED NULL DEFAULT NULL,
  `update_time` int(0) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_code`(`code`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '角色表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of t_roles
-- ----------------------------
INSERT INTO `t_roles` VALUES (1, '超级管理员', 'super_admin', 0, '拥有所有权限', 1, NULL, NULL);
INSERT INTO `t_roles` VALUES (2, '管理员', 'admin', 0, '系统管理员', 1, NULL, NULL);
INSERT INTO `t_roles` VALUES (3, '普通管理员', 'normal_admin', 2, '普通管理员，继承管理员权限', 1, NULL, NULL);
INSERT INTO `t_roles` VALUES (4, '用户', 'user', 0, '普通用户', 1, NULL, NULL);
INSERT INTO `t_roles` VALUES (5, '访客', 'guest', 4, '访客，继承用户权限', 1, NULL, NULL);

-- ----------------------------
-- Table structure for t_user_roles
-- ----------------------------
DROP TABLE IF EXISTS `t_user_roles`;
CREATE TABLE `t_user_roles`  (
  `id` int(0) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(0) UNSIGNED NOT NULL COMMENT '用户ID',
  `role_id` int(0) UNSIGNED NOT NULL COMMENT '角色ID',
  `create_time` int(0) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_user_role`(`user_id`, `role_id`) USING BTREE,
  INDEX `idx_user_id`(`user_id`) USING BTREE,
  INDEX `idx_role_id`(`role_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '用户角色关联表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of t_user_roles
-- ----------------------------
INSERT INTO `t_user_roles` VALUES (1, 1, 1, NULL);
INSERT INTO `t_user_roles` VALUES (2, 2, 2, NULL);
INSERT INTO `t_user_roles` VALUES (3, 3, 3, NULL);

-- ----------------------------
-- Table structure for t_users
-- ----------------------------
DROP TABLE IF EXISTS `t_users`;
CREATE TABLE `t_users`  (
  `id` int(0) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '用户名',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '密码',
  `nickname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL COMMENT '昵称',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL COMMENT '邮箱',
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL COMMENT '手机号',
  `status` tinyint(0) UNSIGNED NOT NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` int(0) UNSIGNED NULL DEFAULT NULL,
  `update_time` int(0) UNSIGNED NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `uk_username`(`username`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = '用户表' ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of t_users
-- ----------------------------
INSERT INTO `t_users` VALUES (1, 'admin', '$2y$10$qS2.N4uAR3r1qJIrRqcmxuzmyNk8F6WZeWgK3gMkjdRkAMdeje78K', '??????', 'test@example.com', '13800138000', 1, NULL, 1768445750);
INSERT INTO `t_users` VALUES (2, 'manager', '$2y$10$WkR5pPzfjghi/TMEZBExye/zQcsVMRNlkZutcP5DzmITu14TETrp2', '管理员', 'manager@example.com', '13800138001', 1, NULL, NULL);
INSERT INTO `t_users` VALUES (3, 'user', '$2y$10$lTD2Yd4fSk/1W4ioRKxWoO7N4T.cNp2kJTsfBXnLGzyOkh5VXSUNS', '普通用户', 'user@example.com', '13800138002', 1, NULL, NULL);

SET FOREIGN_KEY_CHECKS = 1;
