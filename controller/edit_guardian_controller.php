<?php
include '../connection/dbconnection.php';
session_start();

// Sanitize input
$userId = $_POST['user_id'];
$firstName = $_POST['first_name'];
$middleName = $_POST['middle_name'];
$lastName = $_POST['last_name'];
$email = $_POST['email'];
$mobileNumber = $_POST['mobile_number'];
$dateOfBirth = $_POST['date_of_birth'];
$gender = $_POST['gender'];  // Now included in form data
$street = $_POST['street'];
$city = $_POST['city'];
$state = $_POST['state'];
$postalCode = $_POST['postal_code'];

// Fetch the address ID for the user
$getUser = $conn->prepare("SELECT address_id FROM user WHERE id = ?");
$getUser->bind_param("i", $userId);
$getUser->execute();
$getUser->bind_result($addressId);  
$getUser->fetch();
$getUser->close();

// Update address
$updateAddress = $conn->prepare("UPDATE address SET street = ?, city = ?, state = ?, postal_code = ? WHERE Id = ?");
$updateAddress->bind_param("ssssi", $street, $city, $state, $postalCode, $addressId);
$addressUpdated = $updateAddress->execute();
$updateAddress->close();

// Update user profile details (including gender now)
$updateUser = $conn->prepare("UPDATE user SET first_name = ?, middle_name = ?, last_name = ?, email = ?, mobile_number = ?, date_of_birth = ?, gender = ? WHERE id = ?");
$updateUser->bind_param("sssssssi", $firstName, $middleName, $lastName, $email, $mobileNumber, $dateOfBirth, $gender, $userId);
$userUpdated = $updateUser->execute();
$updateUser->close();

// Determine success flag
$success = ($addressUpdated && $userUpdated) ? 1 : 0;

// Redirect back to profile page with success flag
header("Location: ../pages/guardian_settings.php?success=$success");
exit();
?>
