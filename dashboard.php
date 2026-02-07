<?php include 'includes/header.php'; ?>

<h1>Dashboard</h1>
<p>Overview of today's activities.</p>

<div class="dashboard-cards">
    <div class="card">
        <h3>Total Customers</h3>
        <div class="value">
            <?php
            $stmt = $pdo->query("SELECT COUNT(*) FROM customers");
            echo $stmt->fetchColumn();
            ?>
        </div>
    </div>
    <div class="card">
        <h3>Active Accounts</h3>
        <div class="value">
            <?php
            $stmt = $pdo->query("SELECT COUNT(*) FROM accounts WHERE status = 'Active'");
            echo $stmt->fetchColumn();
            ?>
        </div>
    </div>
    <div class="card">
        <h3>Today's Transactions</h3>
        <div class="value">
            <?php
            $stmt = $pdo->query("SELECT COUNT(*) FROM transactions WHERE DATE(created_at) = CURDATE()");
            echo $stmt->fetchColumn();
            ?>
        </div>
    </div>
    <div class="card">
        <h3>Cash in Hand</h3>
        <div class="value">
            <?php
            $stmt = $pdo->prepare("SELECT cash_on_hand FROM teller_cash WHERE teller_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $cash = $stmt->fetchColumn();
            echo formatCurrency($cash ?: 0);
            ?>
        </div>
    </div>
</div>

<div class="table-container">
    <h3>Recent Transactions</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Account</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT t.*, a.account_number FROM transactions t JOIN accounts a ON t.account_id = a.id ORDER BY t.created_at DESC LIMIT 5");
            while ($row = $stmt->fetch()):
            ?>
            <tr>
                <td><?php echo $row['transaction_id']; ?></td>
                <td><?php echo $row['account_number']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td><?php echo formatCurrency($row['amount']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
