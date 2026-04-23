<?php
include '../connection/dbconnection.php';
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: ../pages/login.php');
    exit();
}

$username = $_SESSION['username'];
$oldPassword = $_POST['old_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Check if all inputs are present
if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
    header('Location: ../pages/guardian_settings.php?error=missing_fields');
    exit();
}

// Check if new passwords match
if ($newPassword !== $confirmPassword) {
    header('Location: ../pages/guardiansettings.php?error=password_mismatch');
    exit();
}

// Fetch user from DB
$sql = "SELECT password FROM user WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {
    // Verify the old password
    if (!password_verify($oldPassword, $user['password'])) {
        header('Location: ../pages/guardian_settings.php?error=incorrect_old_password');
        exit();
    }

    // Hash new password and update
    $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $updateSql = "UPDATE user SET password = ? WHERE username = ?";
    $updateStmt = mysqli_prepare($conn, $updateSql);
    mysqli_stmt_bind_param($updateStmt, 'ss', $newHashedPassword, $username);

    if (mysqli_stmt_execute($updateStmt)) {
        header('Location: ../pages/guardian_settings.php?success=1');
        exit();
    } else {
        header('Location: ../pages/guardian_settings.php?error=update_failed');
        exit();
    }
} else {
    header('Location: ../pages/guardian_settings.php?error=user_not_found');
    exit();
}
?>