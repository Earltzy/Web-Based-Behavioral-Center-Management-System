<?php
include '../connection/dbconnection.php';

// Get paymentId from URL
$paymentId = isset($_GET['paymentId']) ? intval($_GET['paymentId']) : 0;

if (!$paymentId) {
    die("Invalid payment reference.");
}

// Fetch payment record
$stmt = $conn->prepare("
    SELECT p.service_type, p.service_price, p.professional_fee, p.centerId, p.transaction_id
    FROM payment p
    WHERE p.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $paymentId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Payment not found.");
}

$payment = $result->fetch_assoc();
$centerId = $payment['centerId'];
$plan = $payment['service_type'];
$appointmentFee = floatval($payment['service_price']);
$professionalFee = floatval($payment['professional_fee']);
$transaction_id = $payment['transaction_id'] ?? 'N/A';
$stmt->close();

// Fetch center dynamic pricing (fallback for display if needed)
$stmtFees = $conn->prepare("
    SELECT consultation_price, session_price, followup_price, professional_price
    FROM appointment_prices
    WHERE center_Id = ? LIMIT 1
");
$stmtFees->bind_param("i", $centerId);
$stmtFees->execute();
$resultFees = $stmtFees->get_result();

$consultationFee = $sessionFee = $followUpFee = 0.00;

if ($row = $resultFees->fetch_assoc()) {
    $consultationFee = floatval($row['consultation_price']);
    $sessionFee      = floatval($row['session_price']);
    $followUpFee     = floatval($row['followup_price']);
    $professionalFee = floatval($row['professional_price']); // overwrite if DB has valid data
}
$stmtFees->close();

// Prepare itemized breakdown
$items = [];
$total = 0;

switch ($plan) {
    case "Session":
        $items[] = ["name" => "Session Fee", "qty" => 1, "price" => $appointmentFee];
        break;
    case "Consultation":
        $items[] = ["name" => "Consultation Fee", "qty" => 1, "price" => $appointmentFee];
        break;
    case "Follow-up":
        $items[] = ["name" => "Follow-up Fee", "qty" => 1, "price" => $appointmentFee];
        break;
    default:
        $items[] = ["name" => "Service Fee", "qty" => 1, "price" => $appointmentFee];
        break;
}

$items[] = ["name" => "Professional Fee", "qty" => 1, "price" => $professionalFee];

// Calculate total
foreach ($items as $item) {
    $total += $item['price'] * $item['qty'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success</title>
    <style>
        table { margin: 20px auto; border-collapse: collapse; width: 60%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #f2f2f2; }
        .total-row td { font-weight: bold; }
    </style>
</head>
<body>
    <div class="confirmation-container" style="text-align:center; margin-top:50px;">
        <h2>✅ Payment Successful!</h2>
        <p>Your payment has been confirmed.</p>

        <p><strong>Transaction ID:</strong> <?= htmlspecialchars($transaction_id) ?></p>
        <p><strong>Plan:</strong> <?= htmlspecialchars($plan) ?></p>

        <h3>Payment Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>₱ <?= number_format($item['price'], 2) ?> / unit</td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="2">Total</td>
                    <td>₱ <?= number_format($total, 2) ?></td>
                </tr>
            </tbody>
        </table>

        <div style="text-align:center; margin-top:20px;">
            <a href="http://localhost/BRIGHTFUTURE/pages/index.php" 
               style="display:inline-block; padding:10px 20px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;">
               🏠 Go to Home
            </a>
        </div>
    </div>
</body>
</html>
