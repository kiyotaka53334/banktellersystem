<?php 
include 'includes/header.php'; 

$date = $_GET['date'] ?? date('Y-m-d');


$stmt = $pdo->prepare("SELECT type, SUM(amount) as total, COUNT(*) as count FROM transactions WHERE DATE(created_at) = ? GROUP BY type");
$stmt->execute([$date]);
$summaries = $stmt->fetchAll();

$total_deposits = 0;
$total_withdrawals = 0;
foreach ($summaries as $s) {
    if ($s['type'] == 'Deposit' || $s['type'] == 'Transfer In') $total_deposits += $s['total'];
    if ($s['type'] == 'Withdrawal' || $s['type'] == 'Transfer Out') $total_withdrawals += $s['total'];
}
?>

<h1>Daily Reports</h1>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="">
        <div class="form-group" style="max-width: 300px;">
            <label>Select Date</label>
            <input type="date" name="date" value="<?php echo $date; ?>" onchange="this.form.submit()">
        </div>
    </form>
</div>

<div class="dashboard-cards">
    <div class="card">
        <h3>Total Inflow</h3>
        <div class="value" style="color: green;"><?php echo formatCurrency($total_deposits); ?></div>
    </div>
    <div class="card">
        <h3>Total Outflow</h3>
        <div class="value" style="color: red;"><?php echo formatCurrency($total_withdrawals); ?></div>
    </div>
    <div class="card">
        <h3>Net Change</h3>
        <div class="value"><?php echo formatCurrency($total_deposits - $total_withdrawals); ?></div>
    </div>
</div>

<div class="table-container">
    <h3>Transaction Summary by Type (<?php echo $date; ?>)</h3>
    <table>
        <thead>
            <tr>
                <th>Transaction Type</th>
                <th>Count</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($summaries as $s): ?>
            <tr>
                <td><?php echo $s['type']; ?></td>
                <td><?php echo $s['count']; ?></td>
                <td><?php echo formatCurrency($s['total']); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($summaries)): ?>
            <tr><td colspan="3" style="text-align: center;">No transactions found for this date.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
