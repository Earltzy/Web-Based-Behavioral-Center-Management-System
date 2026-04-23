<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");
include '../connection/dbconnection.php';

if (!isset($_GET['id'])) {
    echo json_encode(["status" => "error", "message" => "No employee ID provided"]);
    exit;
}

$employeeId = intval($_GET['id']);

$query = "
    SELECT 
        u.id,
        u.first_name,
        u.middle_name,
        u.last_name,
        u.email,
        u.gender,
        u.date_of_birth,
        u.mobile_number,
        u.photo,  
        u.diploma,
        u.certificates,
        a.street,
        a.city,
        a.state,
        a.postal_code
    FROM user u
    LEFT JOIN address a ON u.address_id = a.id
    WHERE u.id = ? AND u.profile_id = 4  -- ✅ Behavioral Analyst only
";

$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Query prepare failed"]);
    exit;
}

$stmt->bind_param("i", $employeeId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Employee not found"]);
    exit;
}

$row = $result->fetch_assoc();

// Return JSON
echo json_encode([
    "status" => "success",
    "data" => [
        "first_name" => $row["first_name"],
        "middle_name" => $row["middle_name"],
        "last_name" => $row["last_name"],
        "email" => $row["email"],
        "gender" => $row["gender"],
        "date_of_birth" => $row["date_of_birth"],
        "mobile_number" => $row["mobile_number"],
        "street" => $row["street"],
        "city" => $row["city"],
        "state" => $row["state"],
        "postal_code" => $row["postal_code"],
        "photo" => $row["photo"],  // ✅ returns photo from DB
        
        "diploma" => $row["diploma"], 
        
        "certificate" => $row["certificates"]  
    ]
]);

$stmt->close();
$conn->close();
?>
