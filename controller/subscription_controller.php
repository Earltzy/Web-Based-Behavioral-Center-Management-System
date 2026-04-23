<?php
session_start();
header('Content-Type: application/json');
include '../connection/dbconnection.php';

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode(['error' => 'User not logged in.']);
    exit;
}

$userId = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is subscribed and subscription not expired
    $stmt = $conn->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND end_date >= CURDATE()");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch subscription details
        $subscription = $result->fetch_assoc();
        echo json_encode([
            'subscribed' => true,
            'plan' => $subscription['plan'],
            'amount' => $subscription['amount'],
            'start_date' => $subscription['start_date'],
            'end_date' => $subscription['end_date'],
            'id' => $subscription['id'] // Include the subscription ID
        ]);
    } else {
        echo json_encode(['subscribed' => false]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan = $_POST['plan'] ?? '';

    // Validate plan
    if (!in_array($plan, ['monthly', 'annually'])) {
        echo json_encode(['error' => 'Invalid subscription plan.']);
        exit;
    }

    // Set amount and duration according to plan
    $amount = ($plan === 'monthly') ? 59 : 588;
    $duration = ($plan === 'monthly') ? 30 : 365;
    $startDate = date('Y-m-d');
    $endDate = date('Y-m-d', strtotime("+$duration days"));

    // Check if user already subscribed
    $check = $conn->prepare("SELECT * FROM subscriptions WHERE user_id = ?");
    $check->bind_param("i", $userId);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Update existing subscription
        $subscription = $result->fetch_assoc(); // Get the existing subscription to fetch its ID
        $update = $conn->prepare("UPDATE subscriptions SET plan = ?, amount = ?, start_date = ?, end_date = ? WHERE user_id = ?");
        $update->bind_param("sissi", $plan, $amount, $startDate, $endDate, $userId);
        $success = $update->execute();
    } else {
        // Insert new subscription
        $insert = $conn->prepare("INSERT INTO subscriptions (user_id, plan, amount, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("isiss", $userId, $plan, $amount, $startDate, $endDate);
        $success = $insert->execute();
        $subscriptionId = $conn->insert_id; // Get the ID of the newly created subscription
    }

    if ($success) {
        // If subscription is updated, use the existing ID, otherwise use the newly created ID
        $subscriptionId = isset($subscriptionId) ? $subscriptionId : $subscription['id'];

        echo json_encode([
            'success' => true,
            'plan' => $plan,
            'amount' => $amount,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'id' => $subscriptionId // Include the subscription ID
        ]);
    } else {
        echo json_encode(['error' => 'Database error.']);
    }
    exit;
}

// If method not GET or POST
echo json_encode(['error' => 'Invalid request method.']);
exit;
?>
