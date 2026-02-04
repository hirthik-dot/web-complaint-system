<?php
/*
 * FILE: logout.php
 * PURPOSE: Handle user logout
 * 
 * WHAT THIS FILE DOES:
 * 1. Destroys all session variables
 * 2. Ends the session
 * 3. Redirects to home page
 */

// Start session
session_start();

// Unset all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to home page
header("Location: ../index.html");
exit();
?>
