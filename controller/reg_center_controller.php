<?php
    include '../components/header.php';
    include '../connection/dbconnection.php';

session_start();
// Retrieve and sanitize user input
$name = $_POST['name'];
$street = $_POST['street'];
$email = $_POST['email'];
$city = $_POST['city'];
$state = $_POST['state'];
$postalCode = $_POST['postal_code'];
$username = $_POST['username'];
$password = $_POST['password'];
$description = $_POST['description'];
$profileId = "3"; 

// Initialize flags for sweet aler
$registrationSuccess = false;
$registrationError = false;


    // File upload handling
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        // File details
        $fileTmpPath = $_FILES['photo']['tmp_name'];
        $fileName = $_FILES['photo']['name'];
        $fileSize = $_FILES['photo']['size'];
        $fileType = $_FILES['photo']['type'];

        // File extension and allowed file types (image files)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);

        // Validate file type and size
        if (in_array($fileType, $allowedTypes) && $fileSize <= 5 * 1024 * 1024) { // 5MB size limit
            // Define the target directory
            $uploadDir = '../images/center-logo/';
            $targetFilePath = $uploadDir . uniqid('photo_', true) . '.' . $fileExt;

            // Move the uploaded file to the target directory
            if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
                
            } else {
                echo "Error u45ploading file.";
            }
        } else {
            echo "Invalid file type or file size exceeds the limit (5MB).";
        }
    }else{
        echo 'not set';
    }
    


            $stmt = $conn->prepare("INSERT INTO address (street, city, state, postal_code) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $street, $city, $state, $postalCode);
        // }
        // Execute center
        if($stmt->execute()){
            
            // Get the last inserted address ID
            $addressId = $stmt->insert_id;

            $stmt = $conn->prepare("INSERT INTO center (center_name,description,address_id,logo) VALUES (?, ? , ? , ?)");
            $stmt->bind_param("ssis",$name,$description,$addressId,$targetFilePath );


              // Execute the statement
        if ($stmt->execute()) {

            // Get the last inserted address ID
            $centerId = $stmt->insert_id;
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            // Prepare to insert user data
            $stmt = $conn->prepare("INSERT INTO user (email, username, password, center_Id, profile_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssii", $email, $username, $hashedPassword, $centerId, $profileId);

            // Execute the statementS
            if ($stmt->execute()) {
                    // Define the days of the week as an array
                    $daysOfWeek = [
                        'Monday',
                        'Tuesday',
                        'Wednesday',
                        'Thursday',
                        'Friday',
                        'Saturday',
                        'Sunday'
                    ];

                    $defaultStart = '08:00:00';
                    $defaultEnd = '17:00:00';

                    // Prepare the SQL statement to insert operating hours with day names
                    $operatingHoursSql = "INSERT INTO operating_hours (day_of_week, start_time, end_time, centerId) VALUES (?, ?, ?, ?)";
                    $operatingHoursStmt = $conn->prepare($operatingHoursSql);

                    if ($operatingHoursStmt) {
                        // Loop over the days of the week array
                        foreach ($daysOfWeek as $dayName) {
                            // Bind the parameters with the day name and operating hours
                            $operatingHoursStmt->bind_param("sssi", $dayName, $defaultStart, $defaultEnd, $centerId);

                            // Execute the insert statement
                            if (!$operatingHoursStmt->execute()) {
                                error_log("Failed to insert operating hours for $dayName: " . $operatingHoursStmt->error);
                            }
                        }
                        
                        // Close the statement
                        $operatingHoursStmt->close();
                    } else {
                        error_log("Failed to prepare operating hours insert: " . $conn->error);
                    }


                    // Send email
                    $mail = require __DIR__ . "/mailer.php";

                    try {
                        $mail->setFrom("noreply@aemjcareplatform.com");
                        $mail->addAddress($email);
                        $mail->Subject = 'Submission of Required Documents for Verification AEMJ Care';

                        $mail->Body = <<<HTML
                        <p>Greetings from AEMJ Care,</p>
                        <p>Thank you for registering your behavioral center with our platform. As part of our verification process and to ensure compliance with national and local regulations, we kindly request that you submit the following documents:</p>
                        <ul>
                        <li><strong>Business Registration:</strong> DTI, SEC, or CDA</li>
                        <li><strong>Permits:</strong> Barangay Clearance, Mayor’s Permit, BIR Certificate</li>
                        <li><strong>License to Operate (LTO)</strong> from DOH</li>
                        <li><strong>DOLE compliance certificate</strong></li>
                        <li><strong>LGU/CSW Coordination Document</strong> (if applicable)</li>
                        <li><strong>Valid Licenses:</strong> One psychiatrist and one psychologist</li>
                        <li><strong>NBI/Police Clearance</strong> of your representative</li>
                        </ul>
                        <p>Please email scanned copies to <a href="mailto:aemjcareplatform2025@gmail.com">aemjcareplatform2025@gmail.com</a> within 2–3 days.</p>
                        <p>Best regards,<br>AEMJ Care Admin</p>
                        HTML;

                        $mail->send();
                    } catch (Exception $e) {
                        error_log("Email not sent. PHPMailer Error: {$mail->ErrorInfo}");
                    }

            } else {
                $registrationError = true;
                error_log("Error inserting user: " . $userStmt->error);
            }
        
            // Close user statement
            $stmt->close();
            $registrationSuccess = true;
        } else {
            $registrationError = true;
            error_log("Error inserting address: " . $addressStmt->error);

        }

    
        }

    // Close the statement and connection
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
   