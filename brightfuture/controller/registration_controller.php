<html>
    
    <h1> mica </h1>
</hmtl>


<?php
include '../connection/dbconnection.php';

echo $_POST ["first_name"];
echo $_POST ["last_name"];
echo $_POST ["middle_name"];

$firstName = $_POST ["first_name"];
$lastName = $_POST ["last_name"];
$middleName = $_POST ["middle_name"];

//create dml for address
//once the address created used the id below

// INSERT INTO `user` (`id`, `last_name`, `first_name`, `middle_name`, `profile_id`, `is_active`, `date_of_birth`, `address_id`) VALUES ('', NULL, 'earl', NULL, NULL, NULL, NULL, NULL)

$sql = "INSERT INTO user (first_name, last_name, middle_name)
VALUES ('$firstName','$lastName' , $middleName)";


if (mysqli_query($conn, $sql)) {
  echo "New record created successfully";
  header("Location: ../pages/index.php");
  die();
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>

