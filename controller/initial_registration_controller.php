<?php

include '../connection/dbconnection.php';

date_default_timezone_set('Asia/Manila');

$email = $_POST['email'];

$type = $_POST['type'];

$token = bin2hex(random_bytes(16));

$token_hash = hash("sha256" , $token);

$expiry = date("Y-m-d H:i:s", time() + 60 * 60);  


// UPSERT: insert new or update existing based on email
$sql = "INSERT INTO initial_registration (email, registration_reset_token_hash, registration_reset_token_expires_at)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            registration_reset_token_hash = VALUES(registration_reset_token_hash),
            registration_reset_token_expires_at = VALUES(registration_reset_token_expires_at)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $email, $token_hash, $expiry);
$stmt->execute();

if ($stmt->affected_rows) {
    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("noreply@aemjcareplatform.com");
    $mail->addAddress($email);
    $mail->Subject = "Complete Registration";

    $resetLink = ($type == "guardian") 
        ? "http://localhost/brightfuture/pages/registration.php?token=$token" 
        : "http://localhost/brightfuture/pages/registration_center.php?token=$token";

    $mail->Body = <<<HTML
        <p>Hi,</p>
        <p>Thank you for your interest. To get started, please complete your registration by clicking the button below:</p>
        <p>
        <a href="$resetLink" 
            style="background:#44525D;
                    color:#ffffff;
                    padding:12px 24px;
                    text-decoration:none;
                    border-radius:6px;
                    font-weight:bold;
                    display:inline-block;">
            Complete Registration
        </a>
        </p>

        <p>If the button above doesn’t work, copy and paste this link into your browser:</p>
        <p><a href="$resetLink">$resetLink</a></p>

        <p>If you did not initiate this registration, you can safely ignore this email.</p>

        <p>Thank you,<br><strong>Maje Care Platform Security Team</strong></p>
    HTML;

    try {
        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>


<html lang="en">
    <head>
        <title>Complete Registration</title>
        <?php include '../components/header.php';  ?>
    </head>
    <body>
        <?php include '../components/navbar.php'; ?>
        <div class="flex justify-center items-center pt-24">
            <div class="w-full max-w-md p-6 bg-white shadow-lg rounded-lg">
                <img src="../images/static-resources/email-logo.png" alt="Logo" class="mx-auto max-w-[150px] h-auto">
                <label class="block text-center mt-2 text-2xl font-bold text-black">Check your mailbox!</label>
                <div class="border-t border-gray-300 my-4"></div>
                <p class="text-center text-gray-700">
                    We sent you a link to verify your email. Check your spam folder if you do not hear from us after a while.
                </p>
            </div>
        </body>
    </html> 