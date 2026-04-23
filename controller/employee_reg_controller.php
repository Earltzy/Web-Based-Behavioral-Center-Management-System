<?php
include '../components/header.php';
include '../connection/dbconnection.php';

session_start();

$firstName = htmlspecialchars(trim($_POST["first_name"]));
$lastName = htmlspecialchars(trim($_POST["last_name"]));
$middleName = htmlspecialchars(trim($_POST["middle_name"]));
$dateOfBirth = htmlspecialchars(trim($_POST["date_of_birth"]));
$userName = htmlspecialchars(trim($_POST["username"]));
$password = htmlspecialchars(trim($_POST["password"]));
$email = htmlspecialchars(trim($_POST["email"]));
$street = htmlspecialchars(trim($_POST["street"]));
$city = htmlspecialchars(trim($_POST["city"]));
$state = htmlspecialchars(trim($_POST["state"]));
$postalCode = htmlspecialchars(trim($_POST["postal_code"]));
$mobileNumber = htmlspecialchars(trim($_POST["mobile_number"]));
$gender = htmlspecialchars(trim($_POST["gender"]));
$profileId = "4"; // Default profile ID for therapist (or modify as per your system)
// File upload handling
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        // File details
        $fileTmpPath = $_FILES['photo']['tmp_name'];
        $fileName = $_FILES['photo']['name'];
        $fileSize = $_FILES['photo']['size'];
        $fileType = $_FILES['photo']['type'];

        // File extension and allowed file types (image files)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);

        // Validate file type and size
        if (in_array($fileType, $allowedTypes) && $fileSize <= 5 * 1024 * 1024) { // 5MB size limit
            // Define the target directory
            $uploadDir = '../images/analyst-photos/';
            $targetFilePathPhoto = $uploadDir . uniqid('photo', true) . '.' . $fileExt;

            // Move the uploaded file to the target directory
            if (move_uploaded_file($fileTmpPath, $targetFilePathPhoto)) {

            } else {
                echo "Error u45ploading file.";
            }
        } else {
            echo "Invalid file type or file size exceeds the limit (5MB).";
        }
    }else{
        echo 'not set';
    }


    // File upload handling
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
        // File details
        $fileTmpPath = $_FILES['certificate']['tmp_name'];
        $fileName = $_FILES['certificate']['name'];
        $fileSize = $_FILES['certificate']['size'];
        $fileType = $_FILES['certificate']['type'];

        // File extension and allowed file types (image files)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);

        // Validate file type and size
        if (in_array($fileType, $allowedTypes) && $fileSize <= 5 * 1024 * 1024) { // 5MB size limit
            // Define the target directory
            $uploadDir = '../images/analyst-photos/requirements';
            $targetFilePathCertificate= $uploadDir . uniqid('certificate', true) . '.' . $fileExt;

            // Move the uploaded file to the target directory
            if (move_uploaded_file($fileTmpPath, $targetFilePathCertificate)) {

            } else {
                echo "Error u45ploading file.";
            }
        } else {
            echo "Invalid file type or file size exceeds the limit (5MB).";
        }
    }else{
        echo 'not set';
    }



    // File upload handling
    if (isset($_FILES['diploma']) && $_FILES['diploma']['error'] === UPLOAD_ERR_OK) {
        // File details
        $fileTmpPath = $_FILES['diploma']['tmp_name'];
        $fileName = $_FILES['diploma']['name'];
        $fileSize = $_FILES['diploma']['size'];
        $fileType = $_FILES['diploma']['type'];

        // File extension and allowed file types (image files)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);

        // Validate file type and size
        if (in_array($fileType, $allowedTypes) && $fileSize <= 5 * 1024 * 1024) { // 5MB size limit
            // Define the target directory
            $uploadDir = '../images/analyst-photos/requirements';
            $targetFilePathDiploma = $uploadDir . uniqid('diploma', true) . '.' . $fileExt;

            // Move the uploaded file to the target directory
            if (move_uploaded_file($fileTmpPath, $targetFilePathDiploma)) {

            } else {
                echo "Error u45ploading file.";
            }
        } else {
            echo "Invalid file type or file size exceeds the limit (5MB).";
        }
    }else{
        echo 'not set';
    }

$centerId = htmlspecialchars(trim($_POST["center_id"]));

// Initialize success and error flags
$registrationSuccess = false;
$registrationError = false;

// Check if the username already exists
$usernameCheckSql = "SELECT id FROM user WHERE username = ?";
$usernameCheckStmt = $conn->prepare($usernameCheckSql);
$usernameCheckStmt->bind_param("s", $userName);
$usernameCheckStmt->execute();
$usernameCheckStmt->store_result();

if ($usernameCheckStmt->num_rows > 0) {
    $_SESSION['error'] = "Username is already in use. Please choose another one.";
    $usernameCheckStmt->close();
    $conn->close();
    header("Location: ../pages/registration.php"); 
    exit(); 
}

// Hash the password before saving it
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert the address into the address table
$addressSql = "INSERT INTO address (street, city, state, postal_code) VALUES (?, ?, ?, ?)";
$addressStmt = $conn->prepare($addressSql);
$addressStmt->bind_param("ssss", $street, $city, $state, $postalCode);

if ($addressStmt->execute()) {
    $addressId = $addressStmt->insert_id;

    // Insert user details into the user table
    $userSql = "INSERT INTO user (first_name, last_name, middle_name, profile_id, date_of_birth, username, password, email, address_id, mobile_number, gender,center_Id, photo ,certificates, diploma) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? ,? ,?,?)";
    $userStmt = $conn->prepare($userSql);
    $userStmt->bind_param("sssissssiisisss", $firstName, $lastName, $middleName, $profileId, $dateOfBirth, $userName, $hashedPassword, $email, $addressId, $mobileNumber, $gender ,$centerId, $targetFilePathPhoto , $targetFilePathCertificate ,$targetFilePathDiploma);

    if ($userStmt->execute()) {
        $registrationSuccess = true;
    } else {
        $registrationError = true;
        error_log("Error inserting user: " . $userStmt->error);
    }
    $userStmt->close();
} else {
    $registrationError = true;
    error_log("Error inserting address: " . $addressStmt->error);
}

$addressStmt->close();
$conn->close();
?>

<html>
<body>
<script src="../functions/alert.js"></script>  <!-- Include external JS file -->
    <script>
        <?php if ($registrationSuccess):  ?>
            showSwal('Registration Successful!', 'You can now log in.', 'success', '../pages/center_employees.php');
        <?php  elseif ($registrationError):  ?>
            showSwal('Registration Failed!', 'Something went wrong with user creation!', 'error', '../pages/center_employees.php');
        <?php endif; ?>
    </script>
</body>
</html>
