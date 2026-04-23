<?php
session_start();
include '../connection/dbconnection.php';

// Ensure user is logged in
if (!isset($_SESSION['id'])) {
    die("User not logged in.");
}

$userId = $_SESSION['id'];

// Get subscriptionId from URL
$subscriptionId = isset($_GET['subscriptionId']) ? intval($_GET['subscriptionId']) : 0;

if (!$subscriptionId) {
    die("Invalid subscription reference.");
}

// ✅ Mark subscription as Paid
$updatePaid = $conn->prepare("
    UPDATE subscriptions SET isPaid = 1
    WHERE id = ? AND user_id = ?
");
$updatePaid->bind_param("ii", $subscriptionId, $userId);
$updatePaid->execute();

// ✅ Fetch subscription details based on ID
$stmt = $conn->prepare("
    SELECT plan, amount, start_date, end_date, isPaid
    FROM subscriptions
    WHERE id = ? AND user_id = ?
");
$stmt->bind_param("ii", $subscriptionId, $userId);
$stmt->execute();
$result = $stmt->get_result();
$subscription = $result->fetch_assoc();

if (!$subscription) {
    die("Invalid subscription details received.");
}

$plan = $subscription['plan'];
$amount = $subscription['amount'];
$startDate = $subscription['start_date'];
$endDate = $subscription['end_date'];

// ✅ Fetch user info
$stmtUser = $conn->prepare("SELECT first_name, last_name, email FROM user WHERE id = ?");
$stmtUser->bind_param("i", $userId);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$userInfo = $resultUser->fetch_assoc();

$userName = $userInfo['first_name'] . " " . $userInfo['last_name'];
$userEmail = $userInfo['email'];

$items = [
    ["name" => ucfirst($plan) . " Subscription Fee", "price" => $amount]
];
$total = $amount;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subscription Payment Success</title>
    <style>
        table { margin: auto; border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        .total-row td { font-weight: bold; }
        .btn-home { display:inline-block; padding:10px 20px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px; }
        .confirmation-container { text-align:center; margin-top:50px; }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <h2>✅ Subscription Payment Successful!</h2>
        <p>Your subscription has been confirmed.</p>

        <p><strong>User:</strong> <?= htmlspecialchars($userName) ?> (<?= htmlspecialchars($userEmail) ?>)</p>
        <p><strong>Plan:</strong> <?= htmlspecialchars($plan) ?></p>
        <p><strong>Start Date:</strong> <?= htmlspecialchars($startDate) ?></p>
        <p><strong>End Date:</strong> <?= htmlspecialchars($endDate) ?></p>

        <h3>Payment Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>₱ <?= number_format($item['price'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td>Total</td>
                    <td>₱ <?= number_format($total, 2) ?></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top:20px;">
            <a href="../pages/index.php" class="btn-home">🏠 Go to Home</a>
        </div>
    </div>
</body>
</html>
