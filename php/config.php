<?php
/*
 * FILE: config.php
 * PURPOSE: Database connection configuration
 * 
 * EXPLANATION FOR BEGINNERS:
 * This file creates a connection between PHP and MySQL database.
 * Think of it like a bridge that allows PHP to talk to the database.
 */

// Database credentials
// IMPORTANT: These values must match your XAMPP MySQL settings
$servername = "localhost";  // Server name (always localhost for XAMPP)
$username = "root";          // MySQL username (default is 'root' in XAMPP)
$password = "";              // MySQL password (default is empty in XAMPP)
$database = "complaint_system"; // Our database name

// Create connection
// mysqli_connect() function creates a connection to MySQL server
$conn = mysqli_connect($servername, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    // If connection fails, stop the script and show error
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: Set character encoding to UTF-8 (supports all languages)
mysqli_set_charset($conn, "utf8mb4");

/*
 * IMPORTANT NOTES:
 * 1. This file will be included in all other PHP files using: include 'config.php';
 * 2. The $conn variable will be available in all files that include this
 * 3. Always close connection at the end of scripts using: mysqli_close($conn);
 * 4. Never share this file publicly as it contains database credentials
 */
?>
