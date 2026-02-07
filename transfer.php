<?php 
include 'includes/header.php'; 

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['transfer'])) {
    $from_acc = $_POST['from_account'];
    $to_acc = $_POST['to_account'];
    $amount = $_POST['amount'];

    try {
        $pdo->beginTransaction();
        
      
        $stmt = $pdo->prepare("SELECT id, balance FROM accounts WHERE account_number = ? FOR UPDATE");
        $stmt->execute([$from_acc]);
        $source = $stmt->fetch();

        if (!$source || $source['balance'] < $amount) {
            throw new Exception("Invalid source account or insufficient funds.");
        }

        
        $stmt = $pdo->prepare("SELECT id, balance FROM accounts WHERE account_number = ? FOR UPDATE");
        $stmt->execute([$to_acc]);
        $dest = $stmt->fetch();

        if (!$dest) {
            throw new Exception("Destination account not found.");
        }

        if ($from_acc === $to_acc) {
            throw new Exception("Cannot transfer to the same account.");
        }

        $trans_id = "TRF" . strtoupper(uniqid());

      
        $stmt = $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE id = ?");
        $stmt->execute([$amount, $source['id']]);

        $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$amount, $dest['id']]);

       
        $stmt = $pdo->prepare("INSERT INTO transactions (transaction_id, account_id, type, amount, balance_after, teller_id, description, reference_id) VALUES (?, ?, 'Transfer Out', ?, ?, ?, ?, ?)");
        $stmt->execute([$trans_id, $source['id'], $amount, $source['balance'] - $amount, $_SESSION['user_id'], "Transfer to $to_acc", $to_acc]);

        $stmt = $pdo->prepare("INSERT INTO transactions (transaction_id, account_id, type, amount, balance_after, teller_id, description, reference_id) VALUES (?, ?, 'Transfer In', ?, ?, ?, ?, ?)");
        $stmt->execute([$trans_id . "R", $dest['id'], $amount, $dest['balance'] + $amount, $_SESSION['user_id'], "Transfer from $from_acc", $from_acc]);

        $pdo->commit();
        $message = "<div class='alert alert-success'>Transfer successful! ID: $trans_id</div>";
        logAudit($pdo, "Transfer", "Transferred " . formatCurrency($amount) . " from $from_acc to $to_acc");
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<h1>Internal Fund Transfer</h1>
<?php echo $message; ?>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>From Account Number</label>
            <input type="text" name="from_account" required>
        </div>
        <div class="form-group">
            <label>To Account Number</label>
            <input type="text" name="to_account" required>
        </div>
        <div class="form-group">
            <label>Transfer Amount</label>
            <input type="number" step="0.01" name="amount" required min="0.01">
        </div>
        <button type="submit" name="transfer" class="btn btn-primary">Confirm Transfer</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
