<?php
include '../connection/dbconnection.php';

session_start();

// Get the raw POST data sent by the client
$data = json_decode(file_get_contents('php://input'), true);

// Check if the data exists
if ($data) {
    // Extract the values from the received JSON
    $id = $data['id'];
    $day_of_week = $data['day_of_week'];
    $start_time = $data['start_time'];
    $end_time = $data['end_time'];
    
    $isActive= $data['isActive'];
    $closeReason = $data['close_reason'];

    // If close reason is "N/A" or empty, set it to NULL
if (strcasecmp($closeReason, 'N/A') === 0 || trim($closeReason) === '') {
    $closeReason = null;
}

    // Prepare the SQL query to update the operating hours
    $stmt = $conn->prepare("UPDATE operating_hours SET day_of_week = ?, start_time = ?, end_time = ? , isActive = ? ,close_reason = ? WHERE id = ?");
    $stmt->bind_param("sssisi", $day_of_week, $start_time, $end_time, $isActive,$closeReason, $id);  // "sssis" represents 3 strings and 1 integer

    // Execute the query and check if it was successful
    if ($stmt->execute()) {
        // Respond with a success message
        echo json_encode(['success' => true]);
    } else {
        // Respond with an error message
        echo json_encode(['success' => false, 'error' => 'Database update failed.']);
    }

    // Close the statement
    $stmt->close();
} else {
    // Respond with an error message if data was not sent correctly
    echo json_encode(['success' => false, 'error' => 'Invalid data received.']);
}

// Close the database connection
$conn->close();
?>
