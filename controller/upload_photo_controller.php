<?php
session_start();
include '../connection/dbconnection.php'; // Ensure DB connection

if (!isset($_SESSION['username'])) {
    http_response_code(403);
    echo "Unauthorized";
    exit();   
}

$username = $_SESSION['username'];

// Get user info
$user_sql = "SELECT id, profile_id, center_Id FROM user WHERE username = '$username'";
$user_result = mysqli_query($conn, $user_sql);

if (!$user_result || mysqli_num_rows($user_result) === 0) {
    echo "User not found.";
    exit();
}

$user_row = mysqli_fetch_assoc($user_result);
$userId = $user_row['id'];
$centerId = $user_row['center_Id'];
$profileId = $user_row['profile_id']; // Profile ID to determine if user is a guardian or other user

// Handle file upload
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['photo']['tmp_name'];
    $fileName = $_FILES['photo']['name'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($fileExtension, $allowedfileExtensions)) {
        echo "Upload failed. Allowed types: jpg, jpeg, png, gif.";
        exit();
    }

    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;

    // Determine upload directory and update query based on profile type (guardian or center)
    if ($profileId == 2) { // Guardian
        $uploadFileDir = '../images/guardians-photos/';
        $relativePath = $uploadFileDir . $newFileName;
        $update_sql = "UPDATE user SET photo = '$relativePath' WHERE id = '$userId' AND profile_id = 2";
    } elseif ($profileId == 4) { // Behavioral Analyst
        $uploadFileDir = '../images/analyst-photos/';
        $relativePath = $uploadFileDir . $newFileName;
        $update_sql = "UPDATE user SET photo = '$relativePath' WHERE id = '$userId' AND profile_id = 4";
    } elseif ($centerId) { // Center
        $uploadFileDir = '../images/center-logo/';
        $relativePath = $uploadFileDir . $newFileName;
        $update_sql = "UPDATE center SET logo = '$relativePath' WHERE id = '$centerId'";
    } else {
        echo "No valid center or guardian to update.";
        exit();
    }

    // Ensure upload directory exists
    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0755, true);
    }

    // Move uploaded file
    if (move_uploaded_file($fileTmpPath, $relativePath)) {
        if (mysqli_query($conn, $update_sql)) {
            echo "success|$relativePath";
        } else {
            echo "Upload OK but DB update failed: " . mysqli_error($conn);
        }
    } else {
        echo "Upload failed during move.";
    }
} else {
    echo "No file uploaded or error.";
}
?>
