<?php
session_start();
header('Content-Type: application/json');
include '../connection/dbconnection.php';

// 1️⃣ Ensure user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$userId = $_SESSION['id'];

// 2️⃣ Get center_Id from user table
$stmtCenter = $conn->prepare("SELECT center_Id FROM user WHERE id = ?");
$stmtCenter->bind_param("i", $userId);
$stmtCenter->execute();
$resultCenter = $stmtCenter->get_result();
if ($resultCenter->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit();
}
$centerId = $resultCenter->fetch_assoc()['center_Id'];
$stmtCenter->close();

// 3️⃣ Check that center exists
$stmtCheck = $conn->prepare("SELECT Id FROM center WHERE Id = ?");
$stmtCheck->bind_param("i", $centerId);
$stmtCheck->execute();
$resultCheck = $stmtCheck->get_result();
if ($resultCheck->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Center does not exist in database.']);
    exit();
}
$stmtCheck->close();

// 4️⃣ Capture POST data
$prices = $_POST['prices'] ?? [];
if (empty($prices)) {
    echo json_encode(['success' => false, 'message' => 'No prices received.']);
    exit();
}

// 5️⃣ Map appointment types
$columnMap = [
    "Consultation" => "consultation_price",
    "Session" => "session_price",
    "Follow-up" => "followup_price",
    "Professional" => "professional_price"
];

// 6️⃣ Sanitize prices
foreach ($prices as $type => $price) {
    $prices[$type] = is_numeric($price) ? floatval($price) : 0.00;
}

// 7️⃣ Check if a record exists
$stmt = $conn->prepare("SELECT id FROM appointment_prices WHERE center_Id = ?");
$stmt->bind_param("i", $centerId);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result->fetch_assoc();
$stmt->close();

try {
    if ($existing) {
        // Update existing row
        $setParts = [];
        $values = [];
        $types = "";

        foreach ($prices as $type => $price) {
            if (!isset($columnMap[$type])) continue;
            $setParts[] = "`{$columnMap[$type]}` = ?";
            $values[] = $price;
            $types .= "d";
        }

        $values[] = $centerId;
        $types .= "i";

        $sql = "UPDATE appointment_prices SET " . implode(", ", $setParts) . " WHERE center_Id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) throw new Exception($conn->error);
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $stmt->close();

    } else {
        // Insert new row
        $columns = ["center_Id"];
        $placeholders = ["?"];
        $values = [$centerId];
        $types = "i";

        foreach ($prices as $type => $price) {
            if (!isset($columnMap[$type])) continue;
            $columns[] = $columnMap[$type];
            $placeholders[] = "?";
            $values[] = $price;
            $types .= "d";
        }

        $sql = "INSERT INTO appointment_prices (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";
        $stmt = $conn->prepare($sql);
        if (!$stmt) throw new Exception($conn->error);
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $stmt->close();
    }

    echo json_encode(['success' => true, 'message' => 'Appointment prices updated successfully.']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
