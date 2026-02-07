<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Teller System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3>Kupal Bank</h3>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                
                <?php if (hasRole(['Teller', 'Supervisor', 'Admin'])): ?>
                <li class="menu-label" id="menu">Customer Ops</li>
                <li><a href="customers.php">Customers</a></li>
                <li><a href="accounts.php">Accounts</a></li>
                
                <li class="menu-label" id="menu">Transactions</li>
                <li><a href="deposit.php">Deposit</a></li>
                <li><a href="withdrawal.php">Withdrawal</a></li>
                <li><a href="transfer.php">Fund Transfer</a></li>
                <?php endif; ?>

                <li class="menu-label" id="menu">Reports</li>
                <li><a href="history.php">Transaction History</a></li>
                <li><a href="reports.php">Daily Reports</a></li>

                <?php if (hasRole('Admin')): ?>
                <li class="menu-label" id="menu">System</li>
                <li><a href="users.php">Manage Users</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="audit.php">Audit Trail</a></li>
                <?php endif; ?>
                
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <header>
                <div class="header-left">
                    <span class="role-badge"><?php echo $_SESSION['role']; ?> Panel</span>
                </div>
                <div class="header-right">
                    <span>Welcome, <strong><?php echo $_SESSION['full_name']; ?></strong></span>
                </div>
            </header>
            <div class="content-body">
