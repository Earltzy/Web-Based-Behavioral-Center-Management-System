<?php

include '../connection/dbconnection.php';

date_default_timezone_set('Asia/Manila');

$email = $_POST['email'];



$token = bin2hex(random_bytes(16));


$token_hash = hash("sha256" , $token);




$expiry = date("Y-m-d H:i:s", time() + 60 * 60);  

$sql = "UPDATE user
        SET reset_token_hash = ?,
            reset_token_expires_at = ?
        WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss",$token_hash,$expiry,$email);

$stmt->execute();


if($conn->affected_rows){
    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("noreply@aemjcareplatform.com");
    $mail->addAddress($email);
    $mail->Subject = "Password Reset";

    $resetLink = "http://localhost/brightfuture/pages/reset_password.php?token=$token";
    $mail->Body = <<<HTML
        <p>We received a request to reset the password associated with your account.</p>

        <p>To proceed, please click the link below:</p>

        <p><a href="$resetLink">Reset Your Password</a></p>

        <p>This link will remain active for 1 hour  . For your security, if you did not request a password reset, please disregard this message or contact us immediately at <a href="mailto:aemjcareplatform2025@gmail.com">aemjcareplatform2025@gmail.com</a>.</p>

        <p>Thank you,<br>
        EAMJ Care Platform Security Team</p>
    HTML;

    try{
        $mail->send();
    }catch (Exception $e){
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}



?>

<html lang="en">
    <head>
        <title>Forgot password</title>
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
        
