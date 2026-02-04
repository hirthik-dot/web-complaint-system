<?php
/*
 * FILE: get_complaints.php
 * PURPOSE: Fetch complaints from database for display
 * 
 * WHAT THIS FILE DOES:
 * 1. Checks if user is logged in (student or admin)
 * 2. Fetches complaints based on user role
 * 3. Returns data in JSON format for JavaScript to display
 */

// Start session
session_start();

// Include database connection
include 'config.php';

// Set header to return JSON data
header('Content-Type: application/json');

// Check if student is logged in
if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    // Student is logged in - fetch only their complaints
    $student_id = $_SESSION['student_id'];
    
    $sql = "SELECT c.*, s.full_name, s.email, s.department 
            FROM complaints c 
            JOIN students s ON c.student_id = s.student_id 
            WHERE c.student_id = ? 
            ORDER BY c.created_at DESC";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
} elseif (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // Admin is logged in - fetch all complaints
    
    // Check if category filter is applied
    if (isset($_GET['category']) && $_GET['category'] != 'All') {
        $category = $_GET['category'];
        $sql = "SELECT c.*, s.full_name, s.email, s.department 
                FROM complaints c 
                JOIN students s ON c.student_id = s.student_id 
                WHERE c.category = ? 
                ORDER BY c.created_at DESC";
        
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $category);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        // Fetch all complaints
        $sql = "SELECT c.*, s.full_name, s.email, s.department 
                FROM complaints c 
                JOIN students s ON c.student_id = s.student_id 
                ORDER BY c.created_at DESC";
        
        $result = mysqli_query($conn, $sql);
    }
    
} else {
    // No one is logged in
    echo json_encode(['error' => 'Please login first']);
    exit();
}

// Fetch all complaints and store in array
$complaints = array();
while ($row = mysqli_fetch_assoc($result)) {
    $complaints[] = $row;
}

// Return complaints as JSON
echo json_encode($complaints);

// Close connection
mysqli_close($conn);
?>
