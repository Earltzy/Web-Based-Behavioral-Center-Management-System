<?php
session_start();
header("Content-Type: application/json");
include "../connection/dbconnection.php";

// -----------------------------
// 1️⃣ Ensure user is logged in
// -----------------------------
if (!isset($_SESSION['id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized access"]);
    exit;
}

// -----------------------------
// 2️⃣ Get POST parameters
// -----------------------------
$centerId = $_POST['centerId'] ?? '';
$appointmentType = $_POST['appointmentType'] ?? '';

if (empty($appointmentType) || empty($centerId)) {
    echo json_encode(["success" => false, "message" => "Invalid parameters"]);
    exit;
}

// -----------------------------
// 3️⃣ Map appointmentType to column
// -----------------------------
$columnMap = [
    "Consultation" => "consultation_price",
    "Session" => "session_price",
    "Follow-up" => "followup_price"
];

if (!array_key_exists($appointmentType, $columnMap)) {
    echo json_encode(["success" => false, "message" => "Unknown appointment type"]);
    exit;
}

$priceColumn = $columnMap[$appointmentType];

// -----------------------------
// 4️⃣ Fetch the price and professional fee from DB
// -----------------------------
$query = "SELECT `$priceColumn`, professional_price FROM appointment_prices WHERE center_Id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $centerId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "success" => true,
        "price" => number_format((float)$row[$priceColumn], 2),
        "professional_fee" => number_format((float)$row['professional_price'], 2)
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No price found for this appointment type",
        "debug" => [
            "centerId" => $centerId,
            "appointmentType" => $appointmentType
        ]
    ]);
}

$stmt->close();
$conn->close();
?>
