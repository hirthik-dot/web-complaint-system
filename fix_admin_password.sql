-- COMPLETE FIX FOR ADMIN PASSWORD
-- Copy this ENTIRE script and run in phpMyAdmin SQL tab

USE complaint_system;

-- Step 1: Remove ALL existing admins
DELETE FROM admins;

-- Step 2: Insert fresh admin with correct hash
-- Username: admin
-- Password: admin123
INSERT INTO admins (admin_id, username, password, created_at) VALUES 
(1, 'admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFtXPGgJi5c/JqGGsLdVQYqLqzPqKzFS', NOW());

-- Step 3: Verify it was created correctly
SELECT 
    admin_id,
    username,
    SUBSTRING(password, 1, 10) as password_start,
    LENGTH(password) as password_length,
    created_at
FROM admins;

-- Expected results:
-- password_start should be: $2y$10$e0M
-- password_length should be: 60
