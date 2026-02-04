<?php
/*
 * PASSWORD HASH GENERATOR
 * Use this to create hashed passwords for admin accounts
 */

// Change this to your desired password
$your_password = "admin123";

// Generate hash
$hashed_password = password_hash($your_password, PASSWORD_DEFAULT);

// Display result
echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Your Password:</strong> " . $your_password . "</p>";
echo "<p><strong>Hashed Version:</strong></p>";
echo "<textarea rows='3' cols='80' readonly>" . $hashed_password . "</textarea>";
echo "<p><strong>Instructions:</strong></p>";
echo "<ol>";
echo "<li>Copy the hashed version above</li>";
echo "<li>Go to phpMyAdmin</li>";
echo "<li>Open 'admins' table</li>";
echo "<li>Edit the admin row</li>";
echo "<li>Paste this hash in the 'password' field</li>";
echo "<li>Click 'Go' to save</li>";
echo "</ol>";
?>
