<?php
/*
 * SIMPLE PASSWORD HASH TEST
 * This will test if password_verify is working correctly
 */

// The password we want to use
$plain_password = "admin123";

// Generate a NEW hash right now
$new_hash = password_hash($plain_password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Test</h2>";
echo "<hr>";

echo "<h3>Test 1: Generate New Hash</h3>";
echo "<p><strong>Plain Password:</strong> admin123</p>";
echo "<p><strong>Newly Generated Hash:</strong></p>";
echo "<textarea rows='2' cols='80' readonly>" . $new_hash . "</textarea>";
echo "<p><strong>Hash Length:</strong> " . strlen($new_hash) . " characters</p>";

echo "<hr>";

echo "<h3>Test 2: Verify New Hash</h3>";
$test1 = password_verify("admin123", $new_hash);
echo "<p><strong>Verify 'admin123' against new hash:</strong> " . ($test1 ? "✅ SUCCESS" : "❌ FAILED") . "</p>";

echo "<hr>";

echo "<h3>Test 3: Check Database</h3>";

include 'config.php';

$sql = "SELECT * FROM admins WHERE username = 'admin'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
    
    echo "<p><strong>Admin found in database:</strong> YES ✅</p>";
    echo "<p><strong>Username:</strong> " . $admin['username'] . "</p>";
    echo "<p><strong>Password hash from DB:</strong></p>";
    echo "<textarea rows='2' cols='80' readonly>" . $admin['password'] . "</textarea>";
    echo "<p><strong>Hash Length:</strong> " . strlen($admin['password']) . " characters</p>";
    
    echo "<hr>";
    
    echo "<h3>Test 4: Verify Database Hash</h3>";
    $test2 = password_verify("admin123", $admin['password']);
    echo "<p><strong>Verify 'admin123' against DB hash:</strong> " . ($test2 ? "✅ SUCCESS" : "❌ FAILED") . "</p>";
    
    if (!$test2) {
        echo "<div style='background: #ffcccc; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
        echo "<h3>❌ PROBLEM FOUND!</h3>";
        echo "<p>The password hash in your database is CORRUPTED or INCORRECT.</p>";
        echo "<p><strong>SOLUTION:</strong> Copy the 'Newly Generated Hash' from Test 1 above and use it in phpMyAdmin.</p>";
        echo "</div>";
        
        echo "<div style='background: #cce5ff; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
        echo "<h3>📋 Quick Fix SQL:</h3>";
        echo "<p>Copy this and run in phpMyAdmin SQL tab:</p>";
        echo "<textarea rows='4' cols='80' readonly>";
        echo "UPDATE admins SET password = '" . $new_hash . "' WHERE username = 'admin';";
        echo "</textarea>";
        echo "</div>";
    } else {
        echo "<div style='background: #ccffcc; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
        echo "<h3>✅ DATABASE IS CORRECT!</h3>";
        echo "<p>The password hash in database is working fine. The problem might be elsewhere.</p>";
        echo "</div>";
    }
    
} else {
    echo "<p style='color: red;'><strong>Admin NOT found in database!</strong></p>";
    echo "<p>Please run the fix_admin_password.sql script first.</p>";
}

mysqli_close($conn);
?>
