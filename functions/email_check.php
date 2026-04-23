<?php
// email_check.php
include '../connection/dbconnection.php';

if (isset($_POST['email'])) {
    $email = $_POST['email'];

    // Prepare and execute query to check if email exists
    $stmt = $conn->prepare("SELECT id FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Email is taken
        echo "taken";
    } else {
        // Email is available
        echo "available";
    }

    $stmt->close();
} else {
    // echo "error"; // In case email is not sent
}
?>
