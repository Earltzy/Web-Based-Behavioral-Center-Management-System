<?php
session_start();

// ✅ Use the keys from your login controller
if (!isset($_SESSION['id']) || !isset($_SESSION['username'])) {
    header("Location: ../pages/patient_progress.php?status=error&message=Unauthorized+-+please+log+in");
    exit();
}

$userid = (int) $_SESSION['id']; // therapist id from session

include '../connection/dbconnection.php';

// now you can insert progress using $userid as therapist_id


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and fetch POST data
    $appointmentId = trim($_POST['appointmentId'] ?? '');
    
    $centerId = trim($_POST['centerId'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $details = trim($_POST['details'] ?? '');

    $therapistId = $_SESSION['id'];          
  

   $stmt_user = $conn->prepare("SELECT guardianId FROM appointments WHERE id = ?");
    $stmt_user->bind_param("i", $appointmentId);
    $stmt_user->execute();
    $stmt_user->bind_result($userId);
    $stmt_user->fetch();
    $stmt_user->close();
   
//   echo "Appointment ID: " . htmlspecialchars($appointmentId) . "<br>";
//     echo "Center ID: " . htmlspecialchars($centerId) . "<br>";
//     echo "Date: " . htmlspecialchars($date) . "<br>";
//     echo "Details: " . htmlspecialchars($details) . "<br>";
//     echo "User ID (Guardian ID): " . htmlspecialchars($userId) . "<br>";

    // Validate required fields
    if (empty($appointmentId) || empty($date) || empty($details) || empty($centerId) || empty($userId)) {
        header("Location: ../pages/patient_progress.php?status=error&message=" . urlencode("All fields are required."));
        exit();
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO patient_progress (appointment_id , date, details, therapist_id, center,userId) VALUES (?, ?, ?, ?, ?,?)");
    if (!$stmt) {
        header("Location: ../pages/patient_progress.php?status=error&message=" . urlencode("Prepare failed: " . $conn->error));
        exit();
    }

    $stmt->bind_param("issiii", $appointmentId, $date, $details, $therapistId, $centerId,$userId);

    if ($stmt->execute()) {
        header("Location: ../pages/patient_progress.php?status=success");
    } else {
        header("Location: ../pages/patient_progress.php?status=error&message=" . urlencode("Database error: " . $stmt->error));
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../pages/patient_progress.php?status=error&message=" . urlencode("Invalid request method."));
    exit();
}