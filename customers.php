<?php 
include 'includes/header.php'; 

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_customer'])) {
    $cust_num = "CUST" . date('Ymd') . rand(100, 999);
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $id_type = $_POST['id_type'];
    $id_number = $_POST['id_number'];

    $stmt = $pdo->prepare("INSERT INTO customers (customer_number, first_name, last_name, email, phone, address, id_type, id_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$cust_num, $first_name, $last_name, $email, $phone, $address, $id_type, $id_number])) {
        $message = "<div class='alert alert-success'>Customer created successfully! ID: $cust_num</div>";
        logAudit($pdo, "Create Customer", "Created customer $cust_num");
    }
}
?>

<h1>Customer Management</h1>
<?php echo $message; ?>

<div class="card" style="margin-bottom: 20px;">
    <h3>Register New Customer</h3>
    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>ID Type</label>
                <select name="id_type">
                    <option value="Passport">Passport</option>
                    <option value="National ID">National ID</option>
                    <option value="Driver License">Driver License</option>
                </select>
            </div>
            <div class="form-group">
                <label>ID Number</label>
                <input type="text" name="id_number" required>
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="2"></textarea>
        </div>
        <button type="submit" href="acount.php"  name="add_customer" class="btn btn-primary">Register Customer</button>
    </form>
</div>

<div class="table-container">
    <h3>Customer List</h3>
    <table>
        <thead>
            <tr>
                <th>Cust #</th>
                <th>Name</th>
                <th>Phone</th>
                <th>ID Number</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC");
            while ($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?php echo $row['customer_number']; ?></td>
                <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['id_number']; ?></td>
                <td>
                    <a href="view_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">View</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
