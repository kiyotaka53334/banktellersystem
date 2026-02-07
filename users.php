<?php 
include 'includes/header.php'; 

if (!hasRole('Admin')) {
    echo "<h1>Access Denied</h1>";
    include 'includes/footer.php';
    exit();
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $password, $full_name, $role]);
        $message = "<div class='alert alert-success'>User created successfully!</div>";
        logAudit($pdo, "Create User", "Created user $username with role $role");
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<h1>User Management</h1>
<?php echo $message; ?>

<div class="card" style="margin-bottom: 20px;">
    <h3>Create New User</h3>
    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="Teller">Teller</option>
                    <option value="Supervisor">Supervisor</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
        </div>
        <button type="submit" name="add_user" class="btn btn-primary">Create User</button>
    </form>
</div>

<div class="table-container">
    <h3>System Users</h3>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Status</th>
                <th>Last Login</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM users ORDER BY role, username");
            while ($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['role']; ?></td>
                <td><span class="badge"><?php echo $row['status']; ?></span></td>
                <td><?php echo $row['last_login'] ?: 'Never'; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
