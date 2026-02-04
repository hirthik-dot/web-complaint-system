<?php
/*
 * FILE: admin_login.php
 * PURPOSE: Handle admin login authentication
 * 
 * WHAT THIS FILE DOES:
 * 1. Receives admin credentials (username and password)
 * 2. Verifies credentials against database
 * 3. Creates admin session
 */

// Start session
session_start();

// Include database connection
include 'config.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];
    
    // Validation: Check if fields are empty
    if (empty($username) || empty($password)) {
        echo "<script>alert('Please enter both username and password!'); window.location.href='../admin/login.html';</script>";
        exit();
    }
    
    // Query to find admin by username
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Check if admin exists
    if (mysqli_num_rows($result) == 1) {
        // Admin found
        $admin = mysqli_fetch_assoc($result);
        
        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Login successful!
            
            // Store admin information in session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // Redirect to admin dashboard
            header("Location: ../admin/dashboard.html");
            exit();
        } else {
            // Password is incorrect
            echo "<script>alert('Invalid password!'); window.location.href='../admin/login.html';</script>";
            exit();
        }
    } else {
        // Admin not found
        echo "<script>alert('Invalid username!'); window.location.href='../admin/login.html';</script>";
        exit();
    }
    
    // Close statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
