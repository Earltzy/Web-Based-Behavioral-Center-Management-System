<?php
session_start();
include '../connection/dbconnection.php';

// ✅ Allow reading JSON body if Content-Type = application/json
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST)) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (is_array($input)) {
        $_POST = $input;
    }
}

// ✅ Fetch centers (SINGLE or ALL)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['center_id'])) {
        $center_id = intval($_GET['center_id']);
        $stmt = $conn->prepare("
            SELECT 
                center.id AS center_id,
                center.center_name,
                center.description,
                center.logo,
                address.street,
                address.city,
                address.state,
                address.postal_code,
                user.email,
                user.mobile_number,
                center.document_status,
                center.business_registration,
                center.permits,
                center.lto_doh,
                center.dole_compliance,
                center.nbi_clearance,
                center.facebook_page
            FROM center
            INNER JOIN user ON user.center_id = center.id
            INNER JOIN address ON center.address_id = address.id
            WHERE center.id = ? AND user.profile_id = 3
        ");
        $stmt->bind_param("i", $center_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $center = $result->fetch_assoc();

        echo json_encode($center ? ["success" => true, "data" => $center] : ["success" => false, "error" => "Center not found"]);
        exit;
    } else {
        $sql = "
            SELECT 
                center.id AS center_id,
                center.center_name,
                center.description,
                center.logo,
                CONCAT(address.street, ', ', address.city, ', ', address.state, ', ', address.postal_code) AS full_address,
                user.email,
                user.mobile_number,
                center.document_status,
                center.business_registration,
                center.permits,
                center.lto_doh,
                center.dole_compliance,
                center.nbi_clearance,
                center.facebook_page
            FROM center
            INNER JOIN user ON user.center_id = center.id
            INNER JOIN address ON center.address_id = address.id
            WHERE user.profile_id = 3
        ";
        $result = mysqli_query($conn, $sql);
        $centers = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $centers[] = $row;
            }
            echo json_encode($centers);
        } else {
            echo json_encode(["error" => "Failed to fetch centers."]);
        }
        exit;
    }
}

// ✅ Handle status update (ACCEPT / REJECT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $center_id = intval($_POST['center_id'] ?? 0);
    $status = $_POST['status'] ?? null;
    $reason = $_POST['reason'] ?? null;

    if (!$center_id || !$status) {
        echo json_encode(["success" => false, "error" => "Missing parameters."]);
        exit;
    }

    // ✅ Only Validators can approve/reject
    if (!isset($_SESSION['profile_id']) || $_SESSION['profile_id'] != 5) {
        echo json_encode(["success" => false, "error" => "Unauthorized: Only Validators can accept/reject."]);
        exit;
    }

    // ✅ Fetch email + center name
    $stmt = $conn->prepare("
        SELECT u.email, c.center_name
        FROM center c
        INNER JOIN user u ON u.center_id = c.id
        WHERE c.id = ?
    ");
    $stmt->bind_param("i", $center_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$result) {
        echo json_encode(["success" => false, "error" => "Center not found."]);
        exit;
    }

    $email = $result['email'];
    $centerName = $result['center_name'];

    if (!in_array($status, ['accepted', 'rejected'])) {
        echo json_encode(["success" => false, "error" => "Invalid status value."]);
        exit;
    }

    if ($status === 'rejected' && empty($reason)) {
        echo json_encode(["success" => false, "error" => "Rejection reason is required."]);
        exit;
    }

    // ✅ Update center record
    if ($status === 'rejected') {
        $update = $conn->prepare("UPDATE center SET document_status = ?, rejection_reason = ? WHERE id = ?");
        $update->bind_param("ssi", $status, $reason, $center_id);
    } else {
        $update = $conn->prepare("UPDATE center SET document_status = ?, rejection_reason = NULL WHERE id = ?");
        $update->bind_param("si", $status, $center_id);
    }

    if ($update->execute()) {
              // ✅ Send Email with professional system template
        $mail = require '../controller/mailer.php';

        try {
            $mail->setFrom('aemjcareplatform2025@gmail.com', 'Bright Future Therapy Center');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Bright Future Therapy Center - Document Validation Result';

            // Common header & footer
            $emailHeader = '
                <div style="background-color:#f4f7fb;padding:30px 0;font-family:Arial,sans-serif;">
                    <div style="max-width:600px;margin:auto;background:white;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                        <div style="background:#007bff;color:white;padding:20px;text-align:center;">
                            <img src="https://i.ibb.co/VB5g6Xy/logo.png" alt="Bright Future Logo" style="height:60px;margin-bottom:10px;"><br>
                            <h2 style="margin:0;">Bright Future Therapy Center</h2>
                        </div>
                        <div style="padding:25px;color:#333;">
            ';

            $emailFooter = '
                        </div>
                        <div style="background:#f0f0f0;padding:15px;text-align:center;font-size:13px;color:#777;">
                            <p style="margin:0;">This is an automated message from the Bright Future Therapy Center Platform.</p>
                            <p style="margin:0;">© ' . date("Y") . ' Bright Future Therapy Center. All rights reserved.</p>
                        </div>
                    </div>
                </div>
            ';

            // Dynamic body
            if ($status === 'accepted') {
                $bodyContent = "
                    <h3 style='color:#007bff;'>Congratulations, {$centerName}!</h3>
                    <p>We are pleased to inform you that your submitted documents have been <b style='color:green;'>approved</b>.</p>
                    <p>You may now proceed with your next steps in the Bright Future Therapy Center platform.</p>
                    <p>Thank you for your cooperation and dedication to providing quality therapy services.</p>
                ";
            } else {
                $bodyContent = "
                    <h3 style='color:#dc3545;'>Hello, {$centerName}</h3>
                    <p>After careful review, your submitted documents have been <b style='color:red;'>rejected</b>.</p>
                    <p><b>Reason:</b> {$reason}</p>
                    <p>You may revise and resubmit your documents for reevaluation.</p>
                    <p>If you believe this was a mistake or have questions, please contact our support team.</p>
                ";
            }

            $mail->Body = $emailHeader . $bodyContent . $emailFooter;

            $mail->send();
            echo json_encode(["success" => true, "email_sent" => true]);
        } catch (Exception $e) {
            echo json_encode([
                "success" => true,
                "email_sent" => false,
                "error" => $mail->ErrorInfo
            ]);
        }

    } else {
        echo json_encode(["success" => false, "error" => "Failed to update center status."]);
    }

    $update->close();
    exit;
}

mysqli_close($conn);
?>
