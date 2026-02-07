<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


function isLoggedIn() {
    return isset($_SESSION['user_id']);
}


function redirect($path) {
    header("Location: " . $path);
    exit();
}


function hasRole($roles) {
    if (!isLoggedIn()) return false;
    if (is_array($roles)) {
        return in_array($_SESSION['role'], $roles);
    }
    return $_SESSION['role'] === $roles;
}


function logAudit($pdo, $action, $details = "") {
    $userId = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $action, $details, $ip]);
}


function generateUniqueID($prefix = "") {
    return $prefix . strtoupper(uniqid());
}


function formatCurrency($amount) {
    return "₱" . number_format($amount, 2);
}
?>
