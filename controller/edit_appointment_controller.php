<?php
include '../connection/dbconnection.php';
session_start();

// header('Content-Type: application/json');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'msg' => 'Invalid request method']);
    exit();
}

$appointmentId = $_POST['appointment_id'] ?? null;
$startTime     = $_POST['start_time'] ?? null;
$endTime       = $_POST['end_time'] ?? null;
$guardianId    = $_SESSION['id'] ?? 0;

if (!$appointmentId || !$startTime || !$endTime || !$guardianId) {
    echo json_encode(['success' => false, 'msg' => 'Missing required data']);
    exit();
}

// Verify ownership
$check = $conn->prepare("SELECT id FROM appointments WHERE id = ? AND guardianId = ?");
$check->bind_param('ii', $appointmentId, $guardianId);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    $check->close();
    echo json_encode(['success' => false, 'msg' => 'Unauthorized access']);
    exit();
}
$check->close();

// Update DB
$stmt = $conn->prepare("UPDATE appointments SET start_time = ?, end_time = ? WHERE id = ?");
$stmt->bind_param('ssi', $startTime, $endTime, $appointmentId);
$success = $stmt->execute();
$stmt->close();

if ($success) {
    echo json_encode([
        'success' => true,
        'start'   => date('h:i A', strtotime($startTime)),
        'end'     => date('h:i A', strtotime($endTime))
    ]);
} else {
    echo json_encode(['success' => false, 'msg' => 'Database update failed']);
}
exit();
?>