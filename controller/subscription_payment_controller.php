<?php
include '../connection/dbconnection.php';

// Get the subscription details passed in the URL
$amount = isset($_GET['amount']) ? floatval($_GET['amount']) : 0;         
$startDate = $_GET['start_date'] ?? '';  
$endDate = $_GET['end_date'] ?? '';     
$plan = $_GET['plan'] ?? '';   
$subscriptionId = isset($_GET['subscriptionId']) ? intval($_GET['subscriptionId']) : 0;  

if (!$subscriptionId || !$amount || !$plan) {
    die("Invalid subscription details.");
}

// PayMongo Integration
$secret_key = "sk_test_PDDvyomftMtFR5XHP8CKzfXw"; // Replace with your actual PayMongo secret key

// Prepare line items (subscription-related)
$line_items = [
    [
        "amount" => $amount * 100,  // Convert amount to cents
        "currency" => "PHP",
        "description" => "Subscription Plan: " . ucfirst($plan),
        "name" => "Subscription Fee",
        "quantity" => 1
    ]
];

// Prepare the PayMongo payload
$payload = [
    "data" => [
        "attributes" => [
            "description" => ucfirst($plan) . " Subscription",
            "line_items" => $line_items,
            "payment_method_types" => ["gcash", "card", "paymaya"], // Available payment methods
            // Redirect user to your custom success page
            "success_url" => "http://localhost/BRIGHTFUTURE/pages/subscription_payment_success.php?subscriptionId={$subscriptionId}",
            "cancel_url" => "http://localhost/BRIGHTFUTURE/pages/subscription_cancel.php",
            "reference_number" => "REF" . uniqid()
        ]
    ]
];

// Send request to PayMongo API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.paymongo.com/v1/checkout_sessions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_USERPWD, $secret_key . ":");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    $result = json_decode($response, true);
    if ($http_status === 200 || $http_status === 201) {
        $checkout_url = $result['data']['attributes']['checkout_url'];

        // Redirect to PayMongo checkout
        header("Location: $checkout_url");
        exit();
    } else {
        echo "PayMongo API Error:<br><pre>" . print_r($result, true) . "</pre>";
    }
}

curl_close($ch);
?>
