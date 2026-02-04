<?php
/*
 * FILE: update_status.php
 * PURPOSE: Update complaint status and admin response
 * 
 * WHAT THIS FILE DOES:
 * 1. Checks if admin is logged in
 * 2. Receives complaint ID, new status, and admin response
 * 3. Updates the complaint in database
 */

// Start session
session_start();

// Include database connection
include 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<script>alert('Unauthorized access!'); window.location.href='../admin/login.html';</script>";
    exit();
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $complaint_id = intval($_POST['complaint_id']);
    $status = htmlspecialchars(trim($_POST['status']));
    $admin_response = htmlspecialchars(trim($_POST['admin_response']));
    
    // Validation: Check if fields are empty
    if (empty($complaint_id) || empty($status)) {
        echo "<script>alert('Invalid data!'); window.history.back();</script>";
        exit();
    }
    
    // Update complaint in database
    $sql = "UPDATE complaints SET status = ?, admin_response = ? WHERE complaint_id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $admin_response, $complaint_id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Complaint updated successfully!'); window.location.href='../admin/manage_complaints.html';</script>";
    } else {
        echo "<script>alert('Failed to update complaint!'); window.history.back();</script>";
    }
    
    // Close statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
