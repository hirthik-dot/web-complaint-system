<?php
/*
 * DEBUG VERSION - admin_login_debug.php
 * This will show us what's happening
 */

session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];
    
    echo "<h2>Debug Information</h2>";
    echo "<p><strong>Username entered:</strong> " . $username . "</p>";
    echo "<p><strong>Password entered:</strong> " . $password . "</p>";
    
    // Query to find admin
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    echo "<p><strong>Number of admins found:</strong> " . mysqli_num_rows($result) . "</p>";
    
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        echo "<p><strong>Admin ID:</strong> " . $admin['admin_id'] . "</p>";
        echo "<p><strong>Username in DB:</strong> " . $admin['username'] . "</p>";
        echo "<p><strong>Password hash in DB:</strong> " . substr($admin['password'], 0, 30) . "...</p>";
        echo "<p><strong>Hash starts with $2y$?:</strong> " . (strpos($admin['password'], '$2y$') === 0 ? 'YES' : 'NO') . "</p>";
        
        // Test password verification
        $verify_result = password_verify($password, $admin['password']);
        echo "<p><strong>Password verification result:</strong> " . ($verify_result ? 'SUCCESS ✅' : 'FAILED ❌') . "</p>";
        
        if ($verify_result) {
            echo "<p style='color: green;'><strong>Login should work! Redirecting...</strong></p>";
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            echo "<script>setTimeout(function(){ window.location.href='../admin/dashboard.html'; }, 2000);</script>";
        } else {
            echo "<p style='color: red;'><strong>Password verification failed!</strong></p>";
            echo "<p>This means the password hash in database doesn't match 'admin123'</p>";
        }
    } else {
        echo "<p style='color: red;'><strong>Admin username not found in database!</strong></p>";
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    echo "<p>No form submitted. Please use the login form.</p>";
}
?>
