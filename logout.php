<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    logAudit($pdo, "Logout", "User logged out");
}

session_destroy();
redirect('login.php');
?>
