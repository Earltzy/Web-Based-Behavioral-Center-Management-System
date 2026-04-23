<?php
session_start();
include '../connection/dbconnection.php';
// therapist_controller
header('Content-Type: application/json'); // Ensure proper JSON response for GET

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // === UPDATE BEHAVIORAL THERAPIST ===
    $user_id = intval($_POST['therapist_id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile_number = mysqli_real_escape_string($conn, $_POST['mobile_number']);
    $date_of_birth = mysqli_real_escape_string($conn, $_POST['date_of_birth']);
    $gender = isset($_POST['gender']) ? mysqli_real_escape_string($conn, $_POST['gender']) : '';
    $street = mysqli_real_escape_string($conn, $_POST['street']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);

    // Fetch address_id for this therapist
    $address_id_sql = "SELECT address_id FROM user WHERE id = $user_id AND profile_id = 4";
    $address_result = mysqli_query($conn, $address_id_sql);
    if (!$address_result || mysqli_num_rows($address_result) === 0) {
        echo json_encode(["error" => "Behavioral Therapist or address not found."]);
        exit;
    }

    $address_row = mysqli_fetch_assoc($address_result);
    $address_id = $address_row['address_id'];

    mysqli_begin_transaction($conn);

    try {
        // Update user table
        $update_user_sql = "
            UPDATE user
            SET first_name = '$first_name',
                middle_name = '$middle_name',
                last_name = '$last_name',
                email = '$email',
                mobile_number = '$mobile_number',
                date_of_birth = '$date_of_birth',
                gender = '$gender'
            WHERE id = $user_id AND profile_id = 4
        ";
        mysqli_query($conn, $update_user_sql);

        // Update address table
        $update_address_sql = "
            UPDATE address
            SET street = '$street',
                city = '$city',
                state = '$state',
                postal_code = '$postal_code'
            WHERE id = $address_id
        ";
        mysqli_query($conn, $update_address_sql);

        mysqli_commit($conn);
        echo json_encode(["message" => "Behavioral Therapist updated successfully."]);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(["error" => "Failed to update Behavioral Therapist."]);
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // === FETCH BEHAVIORAL THERAPISTS ===
    $therapists = [];

    $sql = "SELECT 
                user.id AS therapist_id,
                user.first_name,
                user.middle_name,
                user.last_name,
                user.email,
                user.mobile_number,
                user.date_of_birth,
                user.gender,
                address.street,
                address.city,
                address.state,
                address.postal_code
            FROM user
            LEFT JOIN address ON user.address_id = address.id
            WHERE user.profile_id = 4";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $therapists[] = $row;
        }
        echo json_encode($therapists);
    } else {
        echo json_encode(["error" => "Failed to fetch Behavioral Therapists: " . mysqli_error($conn)]);
    }

} else {
    echo json_encode(["error" => "Invalid request method."]);
}

mysqli_close($conn);
