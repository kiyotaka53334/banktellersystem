<?php 
include 'includes/header.php'; 

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['open_account'])) {
    $customer_id = $_POST['customer_id'];
    $acc_type = $_POST['account_type'];
    $initial_deposit = $_POST['initial_deposit'];
    $acc_num = "ACC" . date('His') . rand(10, 99);

    try {
        $pdo->beginTransaction();
        
      
        $stmt = $pdo->prepare("INSERT INTO accounts (customer_id, account_number, account_type, balance) VALUES (?, ?, ?, ?)");
        $stmt->execute([$customer_id, $acc_num, $acc_type, $initial_deposit]);
        $account_id = $pdo->lastInsertId();

       
        if ($initial_deposit > 0) {
            $trans_id = "TRX" . strtoupper(uniqid());
            $stmt = $pdo->prepare("INSERT INTO transactions (transaction_id, account_id, type, amount, balance_after, teller_id, description) VALUES (?, ?, 'Deposit', ?, ?, ?, 'Initial Deposit')");
            $stmt->execute([$trans_id, $account_id, $initial_deposit, $initial_deposit, $_SESSION['user_id']]);
            
           
            $stmt = $pdo->prepare("INSERT INTO teller_cash (teller_id, cash_on_hand) VALUES (?, ?) ON DUPLICATE KEY UPDATE cash_on_hand = cash_on_hand + ?");
            $stmt->execute([$_SESSION['user_id'], $initial_deposit, $initial_deposit]);
        }

        $pdo->commit();
        $message = "<div class='alert alert-success'>Account opened successfully! Number: $acc_num</div>";
        logAudit($pdo, "Open Account", "Opened account $acc_num for customer ID $customer_id");
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<h1>Account Management</h1>
<?php echo $message; ?>

<div class="card" style="margin-bottom: 20px;">
    <h3>Open New Account</h3>
    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label>Select Customer</label>
                <select name="customer_id" required>
                    <option value="">-- Select --</option>
                    <?php
                    $stmt = $pdo->query("SELECT id, customer_number, first_name, last_name FROM customers");
                    while ($c = $stmt->fetch()) {
                        echo "<option value='{$c['id']}'>{$c['customer_number']} - {$c['first_name']} {$c['last_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Account Type</label>
                <select name="account_type" required>
                    <option value="Savings">Savings</option>
                    <option value="Current">Current</option>
                    <option value="Time Deposit">Time Deposit</option>
                </select>
            </div>
            <div class="form-group">
                <label>Initial Deposit</label>
                <input type="number" step="0.01" name="initial_deposit" value="0.00" required>
            </div>
        </div>
        <button type="submit" name="open_account" class="btn btn-primary">Open Account</button>
    </form>
</div>

<div class="table-container">
    <h3>All Accounts</h3>
    <table>
        <thead>
            <tr>
                <th>Account #</th>
                <th>Customer</th>
                <th>Type</th>
                <th>Balance</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT a.*, c.first_name, c.last_name FROM accounts a JOIN customers c ON a.customer_id = c.id ORDER BY a.created_at DESC");
            while ($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?php echo $row['account_number']; ?></td>
                <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                <td><?php echo $row['account_type']; ?></td>
                <td><strong><?php echo formatCurrency($row['balance']); ?></strong></td>
                <td><span class="badge"><?php echo $row['status']; ?></span></td>
                <td>
                    <a href="view_account.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Details</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
