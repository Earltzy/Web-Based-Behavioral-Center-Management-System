<?php
include '../connection/dbconnection.php';
// Get the raw POST data
$data = json_decode(file_get_contents('php://input'), true);
// Check if the data is received properly
if (isset($data['therapistId']) && isset($data['appointmentId'])) {

    $therapistId = $data['therapistId'];
    $appointmentId = $data['appointmentId'];



    // Process the assignment (e.g., update the database)
    // Assuming you have a function to handle this logic
    $result = assignTherapistToAppointment($appointmentId, $therapistId);

    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to assign therapist']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
}

function assignTherapistToAppointment($appointmentId, $therapistId) {
 global $conn;
    $stmt = $conn->prepare("UPDATE appointments SET assignedTo = ? WHERE id = ?");
    if ($stmt === false) {
        return false; // Return false if the statement failed to prepare
    }

    // Bind the parameters (integer for therapistId and appointmentId)
    $stmt->bind_param("ii", $therapistId, $appointmentId);

    // Execute the statement and check if it was successful
    if ($stmt->execute()) {
        $stmt->close(); // Close the prepared statement
        return true;    // Return true on success
    } else {
        $stmt->close(); // Close the statement even on failure
        return false;   // Return false if the execution fails
    }
  
}
?>


<?php


