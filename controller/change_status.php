<?php
// Include the database connection
include '../connection/dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve data from POST request
    $appointmentId = $_POST['appointmentId'];
    $status = $_POST['status'];

    // Validate inputs (ensure appointmentId and status are not empty)
    if (!empty($appointmentId) && !empty($status)) {
        // Update the database with the new status
        $sql = "UPDATE appointments SET appointment_status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            echo "Error preparing statement: " . $conn->error;
            exit;
        }

        $stmt->bind_param('si', $status, $appointmentId);

        // Execute the statement and check for success
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "invalid input";  // If input is invalid
    }
} else {
    echo "invalid request method";  // If the request method is not POST
}
?>
