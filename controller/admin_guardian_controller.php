<?php
session_start();
include '../connection/dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // === UPDATE GUARDIAN ===
    $user_id       = intval($_POST['guardian_id']);
    $first_name    = trim($_POST['first_name']);
    $middle_name   = trim($_POST['middle_name']);
    $last_name     = trim($_POST['last_name']);
    $email         = trim($_POST['email']);
    $mobile_number = trim($_POST['mobile_number']);
    $date_of_birth = trim($_POST['date_of_birth']);
    $gender        = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $street        = trim($_POST['street']);
    $city          = trim($_POST['city']);
    $state         = trim($_POST['state']);
    $postal_code   = trim($_POST['postal_code']);

    // Sanitize inputs
    $first_name    = mysqli_real_escape_string($conn, $first_name);
    $middle_name   = mysqli_real_escape_string($conn, $middle_name);
    $last_name     = mysqli_real_escape_string($conn, $last_name);
    $email         = mysqli_real_escape_string($conn, $email);
    $mobile_number = mysqli_real_escape_string($conn, $mobile_number);
    $date_of_birth = mysqli_real_escape_string($conn, $date_of_birth);
    $gender        = mysqli_real_escape_string($conn, $gender);
    $street        = mysqli_real_escape_string($conn, $street);
    $city          = mysqli_real_escape_string($conn, $city);
    $state         = mysqli_real_escape_string($conn, $state);
    $postal_code   = mysqli_real_escape_string($conn, $postal_code);

    // Get address_id for guardian
    $address_sql = "SELECT address_id FROM user WHERE id = $user_id AND profile_id = 2";
    $result = mysqli_query($conn, $address_sql);
    if (!$result || mysqli_num_rows($result) === 0) {
        echo json_encode(["status" => "error", "messages" => ["Guardian or address not found."]]);
        exit;
    }
    $address_id = mysqli_fetch_assoc($result)['address_id'];

    // Prepare queries
    $update_user_sql = "
        UPDATE user
        SET first_name = '$first_name',
            middle_name = '$middle_name',
            last_name = '$last_name',
            email = '$email',
            mobile_number = '$mobile_number',
            date_of_birth = '$date_of_birth',
            gender = '$gender'
        WHERE id = $user_id AND profile_id = 2
    ";

    $update_address_sql = "
        UPDATE address
        SET street = '$street',
            city = '$city',
            state = '$state',
            postal_code = '$postal_code'
        WHERE id = $address_id
    ";

    // Transaction
    $success = true;
    mysqli_begin_transaction($conn);

    try {
        mysqli_query($conn, $update_user_sql);
        mysqli_query($conn, $update_address_sql);
        mysqli_commit($conn);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $success = false;
    }

    echo $success ? "Guardian updated successfully!" : "Failed to update guardian.";

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // === FETCH GUARDIANS ===
    $guardians = [];

    $sql = "
        SELECT 
            u.id AS guardian_id,
            u.first_name,
            u.middle_name,
            u.last_name,
            u.email,
            u.mobile_number,
            u.date_of_birth,
            u.gender,
            a.street,
            a.city,
            a.state,
            a.postal_code,
            ap.patient_name,
            ap.relationship
        FROM user u
        LEFT JOIN address a ON u.address_id = a.id
        LEFT JOIN appointments ap ON ap.guardianId = u.id
        WHERE u.profile_id = 2
        GROUP BY u.id, ap.patient_name, ap.relationship
    ";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $guardians[] = $row;
        }
        echo json_encode($guardians);
    } else {
        echo json_encode(["error" => "Failed to fetch guardians: " . mysqli_error($conn)]);
    }

} else {
    echo json_encode(["error" => "Invalid request method."]);
}

mysqli_close($conn);
?>
