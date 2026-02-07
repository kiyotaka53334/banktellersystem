<?php


function sendNotification($pdo, $accountId, $type, $amount) {
  
    
    $stmt = $pdo->prepare("SELECT c.email, c.phone, a.account_number, a.balance 
                          FROM accounts a 
                          JOIN customers c ON a.customer_id = c.id 
                          WHERE a.id = ?");
    $stmt->execute([$accountId]);
    $data = $stmt->fetch();
    
    if ($data) {
        $msg = "Alert: A $type of " . formatCurrency($amount) . " was processed on your account " . $data['account_number'] . ". New balance: " . formatCurrency($data['balance']);
        
        
        logAudit($pdo, "Notification Sent", "To: " . $data['phone'] . " | Msg: " . $msg);
        
        
        if ($data['balance'] < 100) {
            logAudit($pdo, "Low Balance Alert", "Account " . $data['account_number'] . " is below $100");
        }
        
        return true;
    }
    return false;
}
?>
