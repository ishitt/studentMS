CREATE DATABASE IF NOT EXISTS pw2_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pw2_db;

-- Main table User untuk akaun admin dan pelajar.
CREATE TABLE IF NOT EXISTS users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	matric_no VARCHAR(30) NOT NULL UNIQUE,
	faculty VARCHAR(100) NOT NULL,
	course VARCHAR(100) NOT NULL,
	gender ENUM('male', 'female', 'other') NOT NULL,
	address TEXT NOT NULL,
	phone VARCHAR(20) NOT NULL,
	email VARCHAR(100) NOT NULL UNIQUE,
	profile_image VARCHAR(255) NULL,
	password VARCHAR(255) NOT NULL,
	role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
	is_active TINYINT(1) NOT NULL DEFAULT 1,
	deleted_at TIMESTAMP NULL DEFAULT NULL,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	INDEX idx_role_deleted (role, deleted_at)
);

-- Add collum deleted_at (soft delete) jika belum wujud.
ALTER TABLE users
ADD COLUMN IF NOT EXISTS deleted_at TIMESTAMP NULL DEFAULT NULL;

-- Add collum profile_image jika belum wujud.
ALTER TABLE users
ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) NULL AFTER email;

-- Add collum is_active jika belum wujud.
-- is_active: 1 = akaun aktif, 0 = akaun tidak aktif.
ALTER TABLE users
ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role;

-- AKAUN ADMIN DEFAULT
-- Email: admin@gmail.com
-- Password: admin123
INSERT INTO users (name, matric_no, faculty, course, gender, address, phone, email, password, role)
SELECT
	'System Admin',
	'ADM001',
	'Administration',
	'System Management',
	'other',
	'Main Office',
	'0000000000',
	'admin@gmail.com',
	'$2y$10$r3KEAugL2nvx88qLSzvv9OpDP/L5LuhUvs9cqT//SHi7Zk01OmgDO',
	'admin'
WHERE NOT EXISTS (
	SELECT 1 FROM users WHERE email = 'admin@gmail.com'
);