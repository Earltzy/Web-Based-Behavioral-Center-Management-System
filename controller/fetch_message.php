<?php
// Start session to get the logged-in user's ID
session_start();
header('Content-Type: application/json');

// Ensure that the user is logged in
if (!isset($_SESSION['id'])) {
    die('User not logged in.');
}

$user_id = $_SESSION['id'];  // The logged-in user ID from session

// Include your database connection
include '../connection/dbconnection.php';

// SQL query to fetch all messages for the receiver, user details, and center details
$sql = "SELECT 
    u.id, 
    u.last_name, 
    u.first_name, 
    u.middle_name, 
    u.profile_id, 
    u.is_active, 
    u.date_of_birth, 
    u.address_id, 
    u.username, 
    u.password, 
    u.mobile_number, 
    u.email, 
    u.center_Id, 
    u.gender, 
    u.reset_token_hash, 
    u.reset_token_expires_at, 
    u.photo, 
    m.id AS message_id, 
    m.sender_id, 
    m.receiver_id, 
    m.message, 
    m.datetime_sent, 
    c.Id AS center_id, 
    c.center_name, 
    c.logo, 
    c.address_id AS center_address_id, 
    c.description AS center_description,
    c.contact_number AS center_contact_number
FROM `message` m
JOIN `user` u ON m.sender_id = u.id
LEFT JOIN `center` c ON u.center_Id = c.Id
WHERE m.receiver_id = ?  -- Filter by the logged-in user
AND m.datetime_sent = (
    SELECT MAX(datetime_sent) 
    FROM `message` 
    WHERE sender_id = m.sender_id AND receiver_id = m.receiver_id
)
ORDER BY m.datetime_sent ASC";
// Prepare the SQL statement
$stmt = $conn->prepare($sql);

// Bind the receiver's ID to the query
$stmt->bind_param("i", $user_id);  // "i" denotes that $user_id is an integer

// Execute the query
$stmt->execute();
$result = $stmt->get_result();

// Initialize an array to store all the messages
$messages = [];

// Fetch all rows from the result set
while ($message = $result->fetch_assoc()) {
    $messages[] = $message;  // Add each message to the array
}

// Close the statement and connection
$stmt->close();
$conn->close();

// ✅ Wrap in an array to ensure JS compatibility
echo json_encode($messages);  // Return all messages in JSON format
?>
