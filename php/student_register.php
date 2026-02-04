<?php
/*
 * FILE: student_register.php
 * PURPOSE: Handle student registration
 * 
 * WHAT THIS FILE DOES:
 * 1. Receives registration form data
 * 2. Validates the data
 * 3. Hashes the password for security
 * 4. Inserts student data into database
 */

// Start session to store user information
session_start();

// Include database connection
include 'config.php';

// Check if form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data and store in variables
    // htmlspecialchars() prevents XSS attacks by converting special characters
    $full_name = htmlspecialchars(trim($_POST['full_name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $department = htmlspecialchars(trim($_POST['department']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // VALIDATION: Check if all fields are filled
    if (empty($full_name) || empty($email) || empty($phone) || empty($department) || empty($password)) {
        echo "<script>alert('All fields are required!'); window.location.href='../student/register.html';</script>";
        exit();
    }
    
    // VALIDATION: Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location.href='../student/register.html';</script>";
        exit();
    }
    
    // VALIDATION: Check password length (minimum 6 characters)
    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long!'); window.location.href='../student/register.html';</script>";
        exit();
    }
    
    // VALIDATION: Check if email is valid format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.location.href='../student/register.html';</script>";
        exit();
    }
    
    // Check if email already exists in database
    $check_email = "SELECT * FROM students WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check_email);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email already registered! Please login.'); window.location.href='../student/login.html';</script>";
        exit();
    }
    
    // SECURITY: Hash password using PHP's password_hash function
    // This encrypts the password so it cannot be read even if database is hacked
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Prepare SQL query to insert student data
    // Using prepared statements to prevent SQL injection attacks
    $sql = "INSERT INTO students (full_name, email, phone, department, password) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);
    
    // Bind parameters (s = string)
    mysqli_stmt_bind_param($stmt, "sssss", $full_name, $email, $phone, $department, $hashed_password);
    
    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        // Registration successful
        echo "<script>alert('Registration successful! Please login.'); window.location.href='../student/login.html';</script>";
    } else {
        // Registration failed
        echo "<script>alert('Registration failed! Please try again.'); window.location.href='../student/register.html';</script>";
    }
    
    // Close statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
