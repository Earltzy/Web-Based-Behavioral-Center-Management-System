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
$profileId = "2";
$defaultphoto = "../images/static-resources/no-profile-icon.jpg";


// Initialize sweet alert flags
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

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$addressSql = "INSERT INTO address (street, city, state, postal_code) VALUES (?, ?, ?, ?)";
$addressStmt = $conn->prepare($addressSql);
$addressStmt->bind_param("ssss", $street, $city, $state, $postalCode);

if ($addressStmt->execute()) {
    $addressId = $addressStmt->insert_id;

    $userSql = "INSERT INTO user (first_name, last_name, middle_name, profile_id, date_of_birth, username, password, email, address_id, mobile_number, gender,photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)";
    $userStmt = $conn->prepare($userSql);
    $userStmt->bind_param("sssissssiiss", $firstName, $lastName, $middleName, $profileId, $dateOfBirth, $userName, $hashedPassword, $email, $addressId, $mobileNumber, $gender , $defaultphoto);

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
            showSwal('Registration Successful!', 'You can now log in.', 'success', '../pages/login.php');
        <?php  elseif ($registrationError):  ?>
            showSwal('Registration Failed!', 'Something went wrong with user creation!', 'error', '../pages/registration.php');
        <?php endif; ?>
    </script>
</body>
</html>