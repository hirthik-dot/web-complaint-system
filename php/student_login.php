<?php
/*
 * FILE: student_login.php
 * PURPOSE: Handle student login authentication
 * 
 * WHAT THIS FILE DOES:
 * 1. Receives login credentials (email and password)
 * 2. Checks if student exists in database
 * 3. Verifies password
 * 4. Creates session for logged-in student
 */

// Start session to store login information
session_start();

// Include database connection
include 'config.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    
    // Validation: Check if fields are empty
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please enter both email and password!'); window.location.href='../student/login.html';</script>";
        exit();
    }
    
    // Query to find student by email
    $sql = "SELECT * FROM students WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Check if student exists
    if (mysqli_num_rows($result) == 1) {
        // Student found, get their data
        $student = mysqli_fetch_assoc($result);
        
        // Verify password using password_verify()
        // This compares the entered password with the hashed password in database
        if (password_verify($password, $student['password'])) {
            // Password is correct - Login successful!
            
            // Store student information in session variables
            // Session variables are available across all pages until logout
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['student_name'] = $student['full_name'];
            $_SESSION['student_email'] = $student['email'];
            $_SESSION['student_department'] = $student['department'];
            
            // Redirect to student dashboard
            header("Location: ../student/dashboard.html");
            exit();
        } else {
            // Password is incorrect
            echo "<script>alert('Invalid password!'); window.location.href='../student/login.html';</script>";
            exit();
        }
    } else {
        // Student not found
        echo "<script>alert('Email not registered! Please register first.'); window.location.href='../student/register.html';</script>";
        exit();
    }
    
    // Close statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
