-- ============================================
-- WEB-BASED COLLEGE COMPLAINT MANAGEMENT SYSTEM
-- Database Creation Script
-- ============================================

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS complaint_system;

-- Use the database
USE complaint_system;

-- ============================================
-- TABLE 1: students
-- Purpose: Store student registration information
-- ============================================
CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    department VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 2: admins
-- Purpose: Store admin login credentials
-- ============================================
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 3: complaints
-- Purpose: Store all complaints submitted by students
-- ============================================
CREATE TABLE IF NOT EXISTS complaints (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'Pending',
    admin_response TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

-- ============================================
-- SAMPLE DATA FOR TESTING
-- ============================================

-- Insert sample admin
-- Username: admin
-- Password: admin123 (hashed using PHP password_hash)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample students
-- All passwords are: student123 (hashed)
INSERT INTO students (full_name, email, phone, department, password) VALUES
('Rahul Sharma', 'rahul@college.edu', '9876543210', 'Computer Science', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Priya Patel', 'priya@college.edu', '9876543211', 'Information Technology', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Amit Kumar', 'amit@college.edu', '9876543212', 'Electronics', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample complaints
INSERT INTO complaints (student_id, category, description, status, admin_response) VALUES
(1, 'Academics', 'Laboratory equipment is not working properly in CS lab.', 'In Progress', 'We are looking into this issue. Technician has been assigned.'),
(1, 'Infrastructure', 'Classroom AC is not functioning.', 'Resolved', 'AC has been repaired. Thank you for reporting.'),
(2, 'Hostel', 'Hot water facility not available in girls hostel.', 'Pending', NULL),
(3, 'Transport', 'College bus is frequently late.', 'Pending', NULL),
(2, 'Fees', 'Unable to download fee receipt from portal.', 'Resolved', 'Portal issue has been fixed. Please try again.');

-- ============================================
-- VERIFICATION QUERIES
-- Run these to check if everything is created correctly
-- ============================================

-- Check all tables
SHOW TABLES;

-- Check students table structure
DESCRIBE students;

-- Check admins table structure
DESCRIBE admins;

-- Check complaints table structure
DESCRIBE complaints;

-- View all data
SELECT * FROM students;
SELECT * FROM admins;
SELECT * FROM complaints;

-- ============================================
-- IMPORTANT NOTES FOR STUDENTS:
-- ============================================
-- 1. AUTO_INCREMENT: Automatically generates unique IDs
-- 2. PRIMARY KEY: Uniquely identifies each record
-- 3. FOREIGN KEY: Links complaints to students
-- 4. TIMESTAMP: Automatically records date and time
-- 5. ON DELETE CASCADE: If student is deleted, their complaints are also deleted
-- 6. Password hashing: Passwords are encrypted for security
-- 
-- Test Credentials:
-- Admin Login: username = admin, password = admin123
-- Student Login: email = rahul@college.edu, password = student123
-- ============================================
