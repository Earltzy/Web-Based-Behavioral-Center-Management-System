<?php
session_start();
include '../connection/dbconnection.php';
//admin center controller
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ==================== UPDATE CENTER ====================
    $center_id = intval($_POST['center_id']);
    $center_name = mysqli_real_escape_string($conn, $_POST['center_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $full_address = mysqli_real_escape_string($conn, $_POST['full_address']);
    $mobile_number = mysqli_real_escape_string($conn, $_POST['mobile_number']);
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : ''; // <<< FIXED!

    // Split address into parts
    $address_parts = explode(',', $full_address);
    $street = trim($address_parts[0] ?? '');
    $city = trim($address_parts[1] ?? '');
    $state_postal = trim($address_parts[2] ?? '');

    $state = '';
    $postal_code = '';
    if (!empty($state_postal)) {
        $state_postal_parts = preg_split('/\s+/', $state_postal); // Split by any whitespace
        $state = trim($state_postal_parts[0] ?? '');
        $postal_code = trim($state_postal_parts[1] ?? '');
    }

    // Update queries
    $update_center_sql = "
        UPDATE center 
        SET center_name = '$center_name', description = '$description' 
        WHERE id = $center_id
    ";

    $update_user_sql = "
        UPDATE user 
        SET email = '$email', mobile_number = '$mobile_number' 
        WHERE center_id = $center_id
    ";
    
    $update_address_sql = "
        UPDATE address
        INNER JOIN center ON center.address_id = address.id
        SET street = '$street', city = '$city', state = '$state', postal_code = '$postal_code'
        WHERE center.id = $center_id
    ";
    
    $success = true;

    mysqli_begin_transaction($conn);

    try {
        mysqli_query($conn, $update_center_sql);
        mysqli_query($conn, $update_user_sql);
        mysqli_query($conn, $update_address_sql);
        mysqli_commit($conn);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $success = false;
    }

    if ($success) {
        echo "Center updated successfully!";
    } else {
        echo "Failed to update center.";
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // ==================== FETCH CENTERS ====================
    $centers = [];

    $sql = "SELECT 
        center.id AS center_id,
        center.center_name,
        center.description,
        CONCAT(address.street, ', ', address.city, ', ', address.state, ' ', address.postal_code) AS full_address,
        user.email,
        user.mobile_number
    FROM user
    JOIN center ON user.center_id = center.id
    JOIN address ON center.address_id = address.id
    WHERE user.profile_id = 3
    ";
    
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $centers[] = $row;
        }
        echo json_encode($centers);
    } else {
        error_log("SQL execution error: " . mysqli_error($conn));
        echo json_encode(["error" => "SQL execution error: " . mysqli_error($conn)]);
    }

} else {
    echo "Invalid request method.";
}

mysqli_close($conn);
?>
