<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['available' => false, 'message' => 'Unauthorized access.']);
    exit();
}

include '../connection/dbconnection.php';

$centerId = $_POST['centerId'] ?? '';
$bookDate = $_POST['bookDate'] ?? '';
$startTime = $_POST['startTime'] ?? '';
$endTime = $_POST['endTime'] ?? '';

$response = ['available' => true, 'message' => 'Slot is available'];

if ($centerId && $bookDate && $startTime && $endTime) {
    // Get guardian ID
    $username = $_SESSION['username'];
    $sql = "SELECT id FROM user WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($guardianId);
    $stmt->fetch();
    $stmt->close();

    if (!$guardianId) {
        echo json_encode(["available" => false, "message" => "Guardian ID not found."]);
        exit();
    }

    // Check for overlapping bookings at the center
    $checkCenterSql = "
        SELECT COUNT(*) as count
        FROM appointments
        WHERE centerId = ?
        AND appointment_date = ?
        AND start_time < ?
        AND end_time > ?
        AND appointment_status IN ('pending', 'confirmed', 'paid', 'Booked')
    ";
    $checkCenterStmt = $conn->prepare($checkCenterSql);
    $checkCenterStmt->bind_param('isss', $centerId, $bookDate, $endTime, $startTime);
    $checkCenterStmt->execute();
    $centerResult = $checkCenterStmt->get_result();
    $centerRow = $centerResult->fetch_assoc();
    $checkCenterStmt->close();

    if ($centerRow['count'] > 0) {
        $response = ['available' => false, 'message' => 'This time slot is no longer available at the center. Please select another time.'];
        echo json_encode($response);
        $conn->close();
        exit;
    }

    // Check for overlapping bookings for the guardian (across all centers)
    $checkGuardianSql = "
        SELECT COUNT(*) as count
        FROM appointments
        WHERE guardianId = ?
        AND appointment_date = ?
        AND start_time < ?
        AND end_time > ?
        AND appointment_status IN ('pending', 'confirmed', 'paid', 'Booked')
    ";
    $checkGuardianStmt = $conn->prepare($checkGuardianSql);
    $checkGuardianStmt->bind_param('isss', $guardianId, $bookDate, $endTime, $startTime);
    $checkGuardianStmt->execute();
    $guardianResult = $checkGuardianStmt->get_result();
    $guardianRow = $guardianResult->fetch_assoc();
    $checkGuardianStmt->close();

    if ($guardianRow['count'] > 0) {
        $response = ['available' => false, 'message' => 'You already have a booking that overlaps with this time slot. Please select another time.'];
        echo json_encode($response);
        $conn->close();
        exit;
    }
} else {
    $response = ['available' => false, 'message' => 'Invalid input parameters.'];
}

$conn->close();
echo json_encode($response);
?>