<?php
include '../connection/dbconnection.php';
session_start();

// Sanitize and trim input
$centerId    = intval(trim($_POST['center_id']));
$centerName  = trim($_POST['center_name']);
$email       = trim($_POST['email']);
$street      = trim($_POST['street']);
$city        = trim($_POST['city']);
$state       = trim($_POST['state']);
$postalCode  = trim($_POST['postal_code']);
$description = trim($_POST['description']);
$center_contact_number = trim($_POST['center_contact_number']);

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email format.";
    header("Location: ../pages/center_settings.php");
    exit();
}

// Fetch the address ID for the center
$getCenter = $conn->prepare("SELECT address_id FROM center WHERE Id = ?");
$getCenter->bind_param("i", $centerId);
$getCenter->execute();
$getCenter->bind_result($addressId);
$getCenter->fetch();
$getCenter->close();

// Check if address ID was found
if (empty($addressId)) {
    $_SESSION['error'] = "Center address not found.";
    header("Location: ../pages/center_settings.php");
    exit();
}
if (empty($_POST['center_name']) || empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    die("Invalid input. Please fill in all required fields with valid data.");
}


// Update address
$updateAddress = $conn->prepare("
    UPDATE address 
    SET street = ?, city = ?, state = ?, postal_code = ? 
    WHERE Id = ?
");
$updateAddress->bind_param("ssssi", $street, $city, $state, $postalCode, $addressId);
if (!$updateAddress->execute()) {
    $_SESSION['error'] = "Failed to update address.";
    header("Location: ../pages/center_settings.php");
    exit();
}
$updateAddress->close();

// Update center information
$updateCenter = $conn->prepare("
    UPDATE center 
    SET center_name = ?, description = ? , contact_number = ? 
    WHERE Id = ?
");
$updateCenter->bind_param("sssi", $centerName, $description,$center_contact_number, $centerId);
if (!$updateCenter->execute()) {
    $_SESSION['error'] = "Failed to update center information.";
    header("Location: ../pages/center_settings.php");
    exit();
}
$updateCenter->close();

// Update user email associated with the center
$updateUser = $conn->prepare("
    UPDATE user 
    SET email = ? 
    WHERE center_Id = ?
");
$updateUser->bind_param("si", $email, $centerId);
if (!$updateUser->execute()) {
    $_SESSION['error'] = "Failed to update user email.";
    header("Location: ../pages/center_settings.php");
    exit();
}
$updateUser->close();

// Close the database connection
$conn->close();



// Redirect back to profile page with success flag
header('Location: ../pages/center_settings.php?success=1');
exit();
?>
