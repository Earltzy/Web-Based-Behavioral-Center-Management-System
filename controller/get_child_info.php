<?php
session_start();
header('Content-Type: application/json');
include '../connection/dbconnection.php';

$childId = $_POST['child_id'] ?? '';

if (!$childId) {
    echo json_encode(['success'=>false,'message'=>'Child ID missing']);
    exit;
}

$stmt = $conn->prepare("SELECT child_fullname, date_of_birth, relationship FROM children WHERE id = ?");
$stmt->bind_param("i", $childId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $birthDateObj = new DateTime($row['date_of_birth']);
    $today = new DateTime();
    $age = $today->diff($birthDateObj)->y;

    echo json_encode([
        'success' => true,
        'child_fullname' => $row['child_fullname'],
        'child_dob' => $row['date_of_birth'],
        'age' => $age,
        'relationship' => $row['relationship']
    ]);
} else {
    echo json_encode(['success'=>false,'message'=>'Child not found']);
}

$stmt->close();
$conn->close();