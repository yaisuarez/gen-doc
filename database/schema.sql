-- สร้างฐานข้อมูล
CREATE DATABASE IF NOT EXISTS `besttelecom` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `besttelecom`;

-- ตารางกลุ่มผู้ใช้ (tbl_group)
CREATE TABLE IF NOT EXISTS `tbl_group` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

-- ตารางสิทธิ์ (tbl_permission)
CREATE TABLE IF NOT EXISTS `tbl_permission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `display_name` varchar(200) NOT NULL,
  `operation` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

-- ตารางความสัมพันธ์สิทธิ์-บทบาท (tbl_permission_role)
CREATE TABLE IF NOT EXISTS `tbl_permission_role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `permission_id` int NOT NULL,
  `role_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

-- ตารางผู้ใช้ (tbl_user)
CREATE TABLE IF NOT EXISTS `tbl_user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(200) DEFAULT NULL,
  `group_id` int DEFAULT 3, -- default to User group
  `status` tinyint DEFAULT 1 COMMENT '1=active, 0=inactive',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ตารางบันทึกกิจกรรม (tbl_activity_log)
CREATE TABLE IF NOT EXISTS `tbl_activity_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(200) NOT NULL,
  `details` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ข้อมูลเริ่มต้น
INSERT INTO `tbl_group` (`name`, `description`) VALUES
('Administrator', 'ผู้ดูแลระบบเต็มสิทธิ์'),
('Manager', 'ผู้จัดการ'),
('User', 'ผู้ใช้ทั่วไป'),
('Editor', 'ผู้แก้ไขเนื้อหา');

-- เพิ่มข้อมูลผู้ใช้ทดสอบ
-- รหัสผ่าน: password123 (จะถูกเข้ารหัสด้วย bcrypt)
INSERT INTO `tbl_user` (`username`, `email`, `password`, `fullname`, `group_id`) VALUES
('admin', 'admin@besttelecom.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 1),
('user1', 'user1@besttelecom.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Test User', 3);