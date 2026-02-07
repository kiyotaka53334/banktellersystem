<?php 
include 'includes/header.php'; 

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['withdraw'])) {
    $acc_num = $_POST['account_number'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];

    try {
        $pdo->beginTransaction();
       
        $stmt = $pdo->prepare("SELECT id, balance, status FROM accounts WHERE account_number = ? FOR UPDATE");
        $stmt->execute([$acc_num]);
        $account = $stmt->fetch();

        if ($account) {
            if ($account['status'] !== 'Active') {
                throw new Exception("Account is " . $account['status'] . ".");
            }
            if ($account['balance'] < $amount) {
                throw new Exception("Insufficient balance. Current: " . formatCurrency($account['balance']));
            }

           
            $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'daily_withdrawal_limit'");
            $stmt->execute();
            $limit = $stmt->fetchColumn();
            
            if ($amount > $limit) {
                throw new Exception("Amount exceeds daily withdrawal limit of " . formatCurrency($limit));
            }

            $new_balance = $account['balance'] - $amount;
            $trans_id = "WTH" . strtoupper(uniqid());

           
            $stmt = $pdo->prepare("UPDATE accounts SET balance = ? WHERE id = ?");
            $stmt->execute([$new_balance, $account['id']]);

           
            $stmt = $pdo->prepare("INSERT INTO transactions (transaction_id, account_id, type, amount, balance_after, teller_id, description) VALUES (?, ?, 'Withdrawal', ?, ?, ?, ?)");
            $stmt->execute([$trans_id, $account['id'], $amount, $new_balance, $_SESSION['user_id'], $desc]);

           
            $stmt = $pdo->prepare("UPDATE teller_cash SET cash_on_hand = cash_on_hand - ? WHERE teller_id = ?");
            $stmt->execute([$amount, $_SESSION['user_id']]);

            $pdo->commit();
            $message = "<div class='alert alert-success'>Withdrawal successful! ID: $trans_id. New Balance: " . formatCurrency($new_balance) . "</div>";
            logAudit($pdo, "Withdrawal", "Withdrew " . formatCurrency($amount) . " from $acc_num");
        } else {
            throw new Exception("Account not found.");
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<h1>Cash Withdrawal</h1>
<?php echo $message; ?>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>Account Number</label>
            <input type="text" name="account_number" required>
        </div>
        <div class="form-group">
            <label>Withdrawal Amount</label>
            <input type="number" step="0.01" name="amount" required min="0.01">
        </div>
        <div class="form-group">
            <label>Description</label>
            <input type="text" name="description" placeholder="Cash withdrawal">
        </div>
        <button type="submit" name="withdraw" class="btn btn-primary">Process Withdrawal</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
