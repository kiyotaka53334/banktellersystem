<?php 
include 'includes/header.php'; 

if (!hasRole('Admin')) {
    echo "<h1>Access Denied</h1>";
    include 'includes/footer.php';
    exit();
}
?>

<h1>System Audit Trail</h1>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>User</th>
                <th>Action</th>
                <th>Details</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT a.*, u.username FROM audit_logs a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT 100");
            while ($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?php echo $row['created_at']; ?></td>
                <td><?php echo $row['username'] ?: 'System'; ?></td>
                <td><strong><?php echo $row['action']; ?></strong></td>
                <td><?php echo $row['details']; ?></td>
                <td><?php echo $row['ip_address']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
