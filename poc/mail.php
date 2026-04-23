
<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings             
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'jay.part.time27@gmail.com';                     //SMTP username
    $mail->Password   = 'gdosdwzlxqubxyic';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('jay.part.time27@gmail.com', 'Verification');
    $mail->addAddress('garayalexcaranto@gmail.com', 'Alex');     //Add a recipient
    //$mail->addAddress('ellen@example.com');               //Name is optional
    $mail->addReplyTo('jay.part.time27@gmail.com', 'Admininstrator');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    $mail->addAttachment('../images/static-resources/admin-photo-icon.png');         
    //Add attachments
    //$mail->addAttachment('../images/static-resources/admin-photo-ico,png', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Verify Your Email Address for RiseCavite';

    // Assume $recipientEmail and $userName are taken from the user's registration
    $recipientEmail = 'dalmatengteng@gmail.com';
    $userName = 'Alex';  // Name of the user
    // Create a unique verification link (you would generate a real token for this)
    $verificationLink = 'https://www.youtube.com/' . urlencode('unique_verification_token_here');

    // HTML message body
    $mail->isHTML(true);
    $mail->Body    = "
        <html>
            <head>
                <title>Login</title>
                <script src='https://cdn.tailwindcss.com'></script>
            </head>
            <body>
                <div class='flex justify-center items-center pt-24'>
                    <div class='w-full max-w-md p-6 bg-white shadow-lg rounded-lg'>
                        <img src='../images/logo.png' alt='Logo' class='mx-auto max-w-[130px] h-auto'>
                            <label class='block text-center mt-2 text-2xl font-bold text-black'>LOGIN</label>
                            <h2>Hi $userName,</h2>
                            <p>Thank you for registering with RiseCavite. To complete your registration, please verify your email address by clicking the link below:</p>
                            <p><a href='$verificationLink' style='background-color: #44525d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Verify Email</a></p>
                            <p>If you did not register for RiseCavite, please ignore this email.</p>
                            <p>Best regards,<br>The RiseCavite Team</p>
                        
                            <a href='$verificationLink' style='background-color: #44525d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Verify Email</a>
                            
                            <div class='mt-4 text-center text-sm'>
                           
                        </div>
                    </div>
                </div>
            

            <h2>Hi $userName,</h2>
            <p>Thank you for registering with RiseCavite. To complete your registration, please verify your email address by clicking the link below:</p>
            <p><a href='$verificationLink' style='background-color: #44525d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Verify Email</a></p>
            <p>If you did not register for RiseCavite, please ignore this email.</p>
            <p>Best regards,<br>The RiseCavite Team</p>

            </body>
        </html>
    ";

    // Plain text alternative
    $mail->AltBody = "Hi $userName,\n\nThank you for registering with RiseCavite. To complete your registration, please verify your email address by clicking the link below:\n\n$verificationLink\n\nIf you did not register for RiseCavite, please ignore this email.\n\nBest regards,\nThe RiseCavite Team";
    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}