<?php 
include 'includes/header.php'; 

if (!hasRole('Admin')) {
    echo "<h1>Access Denied</h1>";
    include 'includes/footer.php';
    exit();
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->execute([$value, $key]);
    }
    $message = "<div class='alert alert-success'>Settings updated successfully!</div>";
    logAudit($pdo, "Update Settings", "System settings updated");
}

$stmt = $pdo->query("SELECT * FROM settings");
$settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<h1>System Configuration</h1>
<?php echo $message; ?>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <?php foreach ($settings as $key => $value): ?>
        <div class="form-group">
            <label><?php echo ucwords(str_replace('_', ' ', $key)); ?></label>
            <input type="text" name="settings[<?php echo $key; ?>]" value="<?php echo $value; ?>">
        </div>
        <?php endforeach; ?>
        <button type="submit" name="update_settings" class="btn btn-primary">Save Configuration</button>
    </form>
</div>

<div class="card" style="margin-top: 20px; background: #f8d7da; border: 1px solid #f5c6cb;">
    <h3 style="color: #721c24;">Database Maintenance</h3>
    <p>Perform system backup or restore operations.</p>
    <div style="margin-top: 15px;">
        <button class="btn" style="background: #721c24; color: #fff;" onclick="alert('Backup initiated. Check server storage.')">Backup Database</button>
        <button class="btn" style="background: #6c757d; color: #fff;" onclick="alert('Restore requires supervisor approval.')">Restore Database</button>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
