<?php
session_start();
include '../connection/dbconnection.php';

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../pages/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $username = $_SESSION['username'];
    $centerId = intval($_GET['centerId'] ?? 0);
    $childId = intval($_GET['childId'] ?? 0);
    $appointmentType = trim($_GET['appointmentType'] ?? '');
    $paymentMethod = $_GET['paymentMethod'] ?? 'cash';

    if (!$centerId || !$appointmentType) {
        die("Invalid parameters.");
    }

    // -----------------------------
    // 1️⃣ Fetch dynamic appointment prices
    // -----------------------------
    $columnMap = [
        "Consultation" => "consultation_price",
        "Session" => "session_price",
        "Follow-up" => "followup_price"
    ];

    if (!isset($columnMap[$appointmentType])) {
        die("Unknown appointment type.");
    }

    $priceColumn = $columnMap[$appointmentType];
    $stmtPrice = $conn->prepare("SELECT `$priceColumn`, professional_price FROM appointment_prices WHERE center_Id = ?");
    $stmtPrice->bind_param("i", $centerId);
    $stmtPrice->execute();
    $resultPrice = $stmtPrice->get_result();

    if ($row = $resultPrice->fetch_assoc()) {
        $appointmentFee = floatval($row[$priceColumn]);
        $professionalFee = floatval($row['professional_price']);
    } else {
        $appointmentFee = 0.00;
        $professionalFee = 0.00;
    }
    $stmtPrice->close();

    // -----------------------------
    // 2️⃣ Get center name
    // -----------------------------
    $stmtCenter = $conn->prepare("SELECT center_name FROM center WHERE id = ?");
    $stmtCenter->bind_param("i", $centerId);
    $stmtCenter->execute();
    $resultCenter = $stmtCenter->get_result();
    if ($resultCenter->num_rows === 0) die("Center not found.");
    $centerName = $resultCenter->fetch_assoc()['center_name'];
    $stmtCenter->close();

    // -----------------------------
    // 3️⃣ Get guardian info
    // -----------------------------
    $stmtGuardian = $conn->prepare("SELECT id, CONCAT(first_name, ' ', last_name) AS full_name FROM user WHERE username = ?");
    $stmtGuardian->bind_param("s", $username);
    $stmtGuardian->execute();
    $resultGuardian = $stmtGuardian->get_result();
    if ($resultGuardian->num_rows === 0) die("Guardian not found.");
    $guardian = $resultGuardian->fetch_assoc();
    $guardianId = $guardian['id'];
    $guardianName = $guardian['full_name'];
    $stmtGuardian->close();

    // -----------------------------
    // 4️⃣ Insert payment record
    // -----------------------------
    $insertSql = "INSERT INTO payment (service_price, centerId, guardianId, service_type, appointment_date, appointment_time, professional_fee,child_id)
                  VALUES (?, ?, ?, ?, NOW(), NOW(), ?,?)";
    $stmtInsert = $conn->prepare($insertSql);
    $stmtInsert->bind_param("diisdi", $appointmentFee, $centerId, $guardianId, $appointmentType, $professionalFee,$childId);
    $stmtInsert->execute();
    $paymentId = $stmtInsert->insert_id;
    $stmtInsert->close();

    // -----------------------------
    // 5️⃣ E-payment via PayMongo
    // -----------------------------
    if ($paymentMethod === 'e_payment') {
        $secret_key = "sk_test_PDDvyomftMtFR5XHP8CKzfXw";

        $line_items = [
            [
                "amount" => $appointmentFee * 100,
                "currency" => "PHP",
                "description" => "{$appointmentType} Fee",
                "name" => "{$appointmentType} Fee",
                "quantity" => 1
            ],
            [
                "amount" => $professionalFee * 100,
                "currency" => "PHP",
                "description" => "Professional Fee",
                "name" => "Professional Fee",
                "quantity" => 1
            ]
        ];

        $payload = [
            "data" => [
                "attributes" => [
                    "description" => "Payment for {$centerName}",
                    "line_items" => $line_items,
                    "payment_method_types" => ["gcash", "card", "paymaya"],
                    "success_url" => "http://localhost/BRIGHTFUTURE/pages/payment_success.php?paymentId={$paymentId}",
                    "cancel_url" => "http://localhost/BRIGHTFUTURE/pages/payment_failed.php"
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.paymongo.com/v1/checkout_sessions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_USERPWD, $secret_key . ":");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);

        $response = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) die("cURL Error: " . curl_error($ch));

        $result = json_decode($response, true);

        if ($http_status === 200 || $http_status === 201) {
            $checkout_url = $result['data']['attributes']['checkout_url'];
            $transaction_id = $result['data']['id'];

            $update = $conn->prepare("UPDATE payment SET transaction_id = ? WHERE id = ?");
            $update->bind_param("si", $transaction_id, $paymentId);
            $update->execute();
            $update->close();

            header("Location: $checkout_url");
            exit();
        } else {
            echo "PayMongo API Error:<pre>" . print_r($result, true) . "</pre>";
        }

        curl_close($ch);
    } else {
        // Cash payments
        header("Location: ../pages/center.php");
        exit();
    }

    $conn->close();
}
?>