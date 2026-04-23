<?php
session_start();
include '../connection/dbconnection.php';

// Always return JSON
header('Content-Type: application/json');

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in."]);
    exit();
}

// Get logged-in user's ID
$username = $_SESSION['username'];
$userQuery = "SELECT id FROM user WHERE username = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User not found."]);
    exit();
}

$user = $result->fetch_assoc();
$guardian_id = $user['id'];

// Get inputs
$child_fullname    = trim($_POST['child_fullname'] ?? '');
$date_of_birth     = trim($_POST['date_of_birth'] ?? '');
$gender            = trim($_POST['gender'] ?? '');
$relationship      = trim($_POST['relationship'] ?? '');
$relationship_note = trim($_POST['relationship_note'] ?? '');
$health_notes      = trim($_POST['health_notes'] ?? '');

// Required fields check
if (empty($child_fullname) || empty($date_of_birth) || empty($gender) || empty($relationship)) {
    echo json_encode(["status" => "error", "message" => "Please fill in all required fields."]);
    exit();
}

// Concatenate "Others" + note
if ($relationship === "Others" && !empty($relationship_note)) {
    $relationship .= " (" . $relationship_note . ")";
}

// Validate date & age
try {
    $birthDate = new DateTime($date_of_birth);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Invalid date format."]);
    exit();
}

$today = new DateTime();
$age = $today->diff($birthDate)->y;
if ($age < 4 || $age > 15) {
    echo json_encode(["status" => "error", "message" => "Child must be between 4 and 15 years old."]);
    exit();
}

// Check for duplicates (same guardian, same name & DOB)
$dupQuery = "SELECT id FROM children WHERE guardian_id = ? AND child_fullname = ? AND date_of_birth = ?";
$stmt = $conn->prepare($dupQuery);
$stmt->bind_param("iss", $guardian_id, $child_fullname, $date_of_birth);
$stmt->execute();
$dupResult = $stmt->get_result();
if ($dupResult->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "This child is already added."]);
    exit();
}

// Birth certificate upload
$birthCertFileName = null;
$uploadDir = "../uploads/birth_certificates/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

if (!empty($_FILES['birth_certificate']['name'])) {
    $fileTmp = $_FILES['birth_certificate']['tmp_name'];
    $fileName = basename($_FILES['birth_certificate']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['pdf','jpg','jpeg','png'];

    if (!in_array($fileExt, $allowed)) {
        echo json_encode(["status" => "error", "message" => "Invalid file type. Allowed: PDF, JPG, JPEG, PNG."]);
        exit();
    }

    if ($_FILES['birth_certificate']['size'] > 5 * 1024 * 1024) {
        echo json_encode(["status" => "error", "message" => "File size exceeds 5MB limit."]);
        exit();
    }

    $birthCertFileName = uniqid("birth_", true) . "." . $fileExt;
    $targetFile = $uploadDir . $birthCertFileName;

    if (!move_uploaded_file($fileTmp, $targetFile)) {
        echo json_encode(["status" => "error", "message" => "File upload failed."]);
        exit();
    }
}

// Insert into DB
$insertQuery = "INSERT INTO children (guardian_id, child_fullname, date_of_birth, gender, relationship, health_notes, birth_certificate)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($insertQuery);
$stmt->bind_param("issssss", $guardian_id, $child_fullname, $date_of_birth, $gender, $relationship, $health_notes, $birthCertFileName);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Child has been successfully added.",
        "child" => [
            "fullname" => htmlspecialchars($child_fullname),
            "date_of_birth" => $date_of_birth,
            "gender" => ucfirst($gender),
            "relationship" => $relationship
        ]
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add child."]);
}

$stmt->close();
$conn->close();
exit();
?>
