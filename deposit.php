<?php 
include 'includes/header.php'; 

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deposit'])) {
    $acc_num = $_POST['account_number'];
    $amount = $_POST['amount'];
    $desc = $_POST['description'];

    try {
        $pdo->beginTransaction();
        
      
        $stmt = $pdo->prepare("SELECT id, balance FROM accounts WHERE account_number = ? FOR UPDATE");
        $stmt->execute([$acc_num]);
        $account = $stmt->fetch();

        if ($account) {
            $new_balance = $account['balance'] + $amount;
            $trans_id = "DEP" . strtoupper(uniqid());

           
            $stmt = $pdo->prepare("UPDATE accounts SET balance = ? WHERE id = ?");
            $stmt->execute([$new_balance, $account['id']]);

            
            $stmt = $pdo->prepare("INSERT INTO transactions (transaction_id, account_id, type, amount, balance_after, teller_id, description) VALUES (?, ?, 'Deposit', ?, ?, ?, ?)");
            $stmt->execute([$trans_id, $account['id'], $amount, $new_balance, $_SESSION['user_id'], $desc]);

           
            $stmt = $pdo->prepare("INSERT INTO teller_cash (teller_id, cash_on_hand) VALUES (?, ?) ON DUPLICATE KEY UPDATE cash_on_hand = cash_on_hand + ?");
            $stmt->execute([$_SESSION['user_id'], $amount, $amount]);

            $pdo->commit();
            $message = "<div class='alert alert-success'>Deposit successful! ID: $trans_id. New Balance: " . formatCurrency($new_balance) . "</div>";
            logAudit($pdo, "Deposit", "Deposited " . formatCurrency($amount) . " to $acc_num");
        } else {
            throw new Exception("Account not found.");
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<h1>Cash Deposit</h1>
<?php echo $message; ?>

<div class="card" id = "cards">
    <form method="POST" action="">
        <div class="form-group">
            <label>Account Number</label>
            <input type="text" name="account_number" required placeholder="e.g. ACC123456">
        </div>
        <div class="form-group">
            <label>Deposit Amount</label>
            <input type="number" step="0.01" name="amount" required min="0.01">
        </div>
        <div class="form-group">
            <label>Description / Reference</label>
            <input type="text" name="description" placeholder="Cash deposit">
        </div>
        <button type="submit" name="deposit" class="btn btn-primary">Process Deposit</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
