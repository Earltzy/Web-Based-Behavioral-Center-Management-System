<?php
session_start();
include '../components/header.php';
include '../connection/dbconnection.php';

// Initialize a flag to indicate the login result
$loginSuccess = false;
$loginError = false;

// Get the username and password from the POST request
$username = $_POST['username'];
$password = $_POST['password'];

// SQL query to get the user details based on the entered username
$sql = "SELECT * FROM user WHERE username = '$username'";
$result = mysqli_query($conn, $sql);

// Check if the user exists
if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);  // Fetch the user data

    // Verify the hashed password
    if (password_verify($password, $user['password'])) {
        // Password is correct, start a session
        $_SESSION['username'] = $username;
        $_SESSION['profile_id'] = $user['profile_id'];
        $_SESSION['id'] = $user['id'];

        // Set success flag
        $loginSuccess = true;

        // Redirect based on profileId (admin or user)
        // if ($user['profile_id'] == 1) {
        //     header('Location: ../pages/admin_dashboard.php');  // Admin Dashboard
        //     exit;
        // } else {
        //     echo "test";
        //     //header('Location: ../pages/user_home.php');  // Regular user dashboard
        //     exit;
        // }
    } else {
        // Incorrect password, set error flag
        $loginError = true;
    }
} else {
    // Username not found, set error flag
    $loginError = true;
}

mysqli_close($conn);
?>

<html>
<body>
<script src="../functions/alert.js"></script>
<script>
    
  <?php 
        if ($loginSuccess && $user['profile_id'] == 1) { 
        ?>
            showSwal('Login successful!', '', 'success', '../pages/admin_dashboard.php');
        <?php 
        } elseif ($loginSuccess && $user['profile_id'] == 5) { 
        ?>
            showSwal('Login successful!', '', 'success', '../pages/admin_dashboard.php'); // ✅ Validator same page
        <?php 
        } elseif ($loginSuccess && ($user['profile_id'] == 2)) { 
        ?>
            showSwal('Login successful!', '', 'success', '../pages/index.php');
        <?php 
        } elseif ($loginSuccess && ($user['profile_id'] == 3)) { 
        ?>
            showSwal('Login successful!', '', 'success', '../pages/center_dashboard.php');
        <?php 
        } elseif ($loginSuccess && $user['profile_id'] == 4) { 
        ?>
            showSwal('Login successful!', '', 'success', '../pages/mycenter.php');
        <?php 
        } elseif ($loginError) { 
        ?>
            showSwal('Login failed!', 'Incorrect username or password.', 'error', '../pages/login.php'); 
        <?php 
        } 
    ?>

    
</script>   
</body>
</html>
