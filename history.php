<?php 
include 'includes/header.php'; 

$where = "WHERE 1=1";
$params = [];

if (!empty($_GET['account_number'])) {
    $where .= " AND a.account_number = ?";
    $params[] = $_GET['account_number'];
}
if (!empty($_GET['type'])) {
    $where .= " AND t.type = ?";
    $params[] = $_GET['type'];
}
if (!empty($_GET['date_from'])) {
    $where .= " AND DATE(t.created_at) >= ?";
    $params[] = $_GET['date_from'];
}
if (!empty($_GET['date_to'])) {
    $where .= " AND DATE(t.created_at) <= ?";
    $params[] = $_GET['date_to'];
}
?>

<h1>Transaction History</h1>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
            <div class="form-group">
                <label>Account #</label>
                <input type="text" name="account_number" value="<?php echo $_GET['account_number'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <option value="">All</option>
                    <option value="Deposit" <?php echo ($_GET['type'] ?? '') == 'Deposit' ? 'selected' : ''; ?>>Deposit</option>
                    <option value="Withdrawal" <?php echo ($_GET['type'] ?? '') == 'Withdrawal' ? 'selected' : ''; ?>>Withdrawal</option>
                    <option value="Transfer In" <?php echo ($_GET['type'] ?? '') == 'Transfer In' ? 'selected' : ''; ?>>Transfer In</option>
                    <option value="Transfer Out" <?php echo ($_GET['type'] ?? '') == 'Transfer Out' ? 'selected' : ''; ?>>Transfer Out</option>
                </select>
            </div>
            <div class="form-group">
                <label>From Date</label>
                <input type="date" name="date_from" value="<?php echo $_GET['date_from'] ?? ''; ?>">
            </div>
            <div class="form-group">
                <label>To Date</label>
                <input type="date" name="date_to" value="<?php echo $_GET['date_to'] ?? ''; ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Filter Results</button>
        <a href="history.php" class="btn" style="background: #95a5a6; color: #fff;">Reset</a>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Date & Time</th>
                <th>Transaction ID</th>
                <th>Account #</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Balance After</th>
                <th>Teller</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT t.*, a.account_number, u.username FROM transactions t 
                    JOIN accounts a ON t.account_id = a.id 
                    JOIN users u ON t.teller_id = u.id 
                    $where ORDER BY t.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            while ($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?php echo $row['created_at']; ?></td>
                <td><?php echo $row['transaction_id']; ?></td>
                <td><?php echo $row['account_number']; ?></td>
                <td><span class="badge"><?php echo $row['type']; ?></span></td>
                <td style="color: <?php echo in_array($row['type'], ['Withdrawal', 'Transfer Out']) ? 'red' : 'green'; ?>">
                    <?php echo formatCurrency($row['amount']); ?>
                </td>
                <td><?php echo formatCurrency($row['balance_after']); ?></td>
                <td><?php echo $row['username']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
