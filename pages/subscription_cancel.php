<?php
include '../connection/dbconnection.php';

// Get subscription ID if available
$subscriptionId = isset($_GET['subscriptionId']) ? intval($_GET['subscriptionId']) : 0;

$plan = "";
$amount = 0.00;

if ($subscriptionId) {
    $stmt = $conn->prepare("SELECT plan, amount FROM subscriptions WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $subscriptionId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $plan = $row['plan'];
        $amount = floatval($row['amount']);
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subscription Payment Canceled</title>
    <style>
        .confirmation-container { text-align:center; margin-top:50px; }
        .btn-home, .btn-retry { display:inline-block; padding:10px 20px; margin:5px; background:#f44336; color:white; text-decoration:none; border-radius:5px; }
        .btn-home { background:#4CAF50; }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <h2>❌ Subscription Payment Canceled</h2>
        <p>Your subscription payment was not completed.</p>

        <?php if ($plan): ?>
        <p><strong>Plan:</strong> <?= htmlspecialchars($plan) ?></p>
        <p><strong>Amount:</strong> ₱ <?= number_format($amount, 2) ?></p>
        <?php endif; ?>

        <div>
            <a href="../pages/index.php" class="btn-home">🏠 Go to Home</a>
            <?php if ($subscriptionId): ?>
            <a href="../pages/subscribe.php?subscriptionId=<?= $subscriptionId ?>" class="btn-retry">💳 Try Again</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
