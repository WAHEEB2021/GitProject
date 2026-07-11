-- ==========================================
-- Database: sdlc_project_db
-- Description: قاعدة بيانات نظام تسجيل الدخول وإدارة المستخدمين
-- ==========================================

CREATE DATABASE IF NOT EXISTS sdlc_project_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sdlc_project_db;

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,   -- تخزين hash فقط، أبداً كلمة مرور نص صريح
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول سجل محاولات تسجيل الدخول (مهم للأمان - Security Logging)
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    ip_address VARCHAR(45),
    success BOOLEAN DEFAULT FALSE,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- مستخدم تجريبي (كلمة المرور: Test@123 - مشفرة بـ bcrypt)
-- تقدر تولدها بنفسك عبر password_hash() في PHP
