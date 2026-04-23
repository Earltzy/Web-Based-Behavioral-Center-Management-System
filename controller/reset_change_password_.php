<?php
include '../connection/dbconnection.php';


$token = $_POST['token'];
$newPassword = $_POST['new_password'];



$token_hash = hash("sha256", $token);


$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);


$sql = "UPDATE user 
        SET password = ?, 
            reset_token_hash = NULL, 
            reset_token_expires_at = NULL 
        WHERE reset_token_hash = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashedPassword, $token_hash);

$stmt->execute();

if ($conn->affected_rows > 0) {

?>
<html>
<body>
<header>
<?php include '../components/header.php';  ?>
</header>
<script src="../functions/alert.js"></script>  <!-- Include external JS file -->
    <script>
            showSwal('Password Reset Successful!', 'You can now log in.', 'success', '../pages/login.php');
    </script>
</body>
</html>

<?php
} else {
    echo "Invalid or expired token.";
}
?>