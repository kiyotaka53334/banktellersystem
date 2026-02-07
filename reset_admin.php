<?php

require_once 'config/db.php';

$username = 'admin';
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

try {
   
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
       
        $stmt = $pdo->prepare("UPDATE users SET password = ?, status = 'Active', failed_attempts = 0 WHERE id = ?");
        $stmt->execute([$hashed_password, $user['id']]);
        echo "Admin password has been reset to: <strong>$new_password</strong><br>";
        echo "Account status set to Active and failed attempts reset.";
    } else {
       
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role, status) VALUES (?, ?, 'System Administrator', 'Admin', 'Active')");
        $stmt->execute([$username, $hashed_password]);
        echo "Admin user created with password: <strong>$new_password</strong>";
    }
    
    echo "<br><br><a href='login.php'>Go to Login Page</a>";
    echo "<br><br><strong>SECURITY WARNING:</strong> Please delete this file (reset_admin.php) immediately after use.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
