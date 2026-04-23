<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized access."]);
    exit();
}

include '../connection/dbconnection.php';

$appointmentType = $_POST['appointmentType'] ?? '';

$fullName = $_POST['PatientFullName'] ?? '';
$child_id = $_POST['child_id'] ?? '';
$age = $_POST['age'] ?? '';
$relationship = $_POST['relationship'] ?? '';
$birthDate = $_POST['birthDate'] ?? '';
$startTime = $_POST['startTime'] ?? '';
$endTime = $_POST['endTime'] ?? '';
$centerId = $_POST['centerId'] ?? '';
$username = $_SESSION['username'];
$status = 'Booked';
$paymentMethod = $_POST['paymentMethod'] ?? '';
$bookDate = $_POST['bookDate'] ?? '';
$concern = $_POST['concern'] ?? '';

// Validate required fields
if (!$appointmentType || !$fullName || !$age || !$relationship || !$birthDate || !$startTime || !$endTime || !$centerId || !$concern || !$child_id)  {
    echo json_encode(["success" => false, "message" => "Missing required fields."]);
    exit();
}

// Get guardian ID
$stmt = $conn->prepare("SELECT id FROM user WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->bind_result($guardianId);
$stmt->fetch();
$stmt->close();

if (!$guardianId) {
    echo json_encode(["success" => false, "message" => "Guardian ID not found."]);
    exit();
}

// Check overlapping bookings at center
$checkCenterSql = "
    SELECT COUNT(*) as booking_count 
    FROM appointments 
    WHERE centerId = ? 
    AND appointment_date = ? 
    AND start_time < ? 
    AND end_time > ?
    AND appointment_status IN ('pending','confirmed','paid','Booked')
";
$checkCenterStmt = mysqli_prepare($conn, $checkCenterSql);
mysqli_stmt_bind_param($checkCenterStmt, "isss", $centerId, $bookDate, $endTime, $startTime);
mysqli_stmt_execute($checkCenterStmt);
$checkCenterResult = mysqli_stmt_get_result($checkCenterStmt);
$checkCenterRow = mysqli_fetch_assoc($checkCenterResult);
mysqli_stmt_close($checkCenterStmt);

if ($checkCenterRow['booking_count'] > 0) {
    echo json_encode(['success'=>false, 'message'=>'This time slot is no longer available at the center.']);
    exit;
}

// Check overlapping bookings for guardian
$checkGuardianSql = "
    SELECT COUNT(*) as booking_count 
    FROM appointments 
    WHERE guardianId = ? 
    AND appointment_date = ? 
    AND start_time < ? 
    AND end_time > ?
    AND appointment_status IN ('pending','confirmed','paid','Booked')
";
$checkGuardianStmt = mysqli_prepare($conn, $checkGuardianSql);
mysqli_stmt_bind_param($checkGuardianStmt, "isss", $guardianId, $bookDate, $startTime , $endTime );
mysqli_stmt_execute($checkGuardianStmt);
$checkGuardianResult = mysqli_stmt_get_result($checkGuardianStmt);
$checkGuardianRow = mysqli_fetch_assoc($checkGuardianResult);
mysqli_stmt_close($checkGuardianStmt);

if ($checkGuardianRow['booking_count'] > 0) {
    echo json_encode(['success'=>false,'message'=>'You already have a booking that overlaps with this time slot.']);
    exit;
}

// Fetch actual prices from appointment_prices table
$stmt = $conn->prepare("
    SELECT consultation_price, session_price, followup_price, professional_price 
    FROM appointment_prices 
    WHERE center_Id = ?
");
$stmt->bind_param("i", $centerId);
$stmt->execute();
$result = $stmt->get_result();
$priceRow = $result->fetch_assoc();
$stmt->close();

$consultationFee = $priceRow['consultation_price'] ?? 800;
$sessionFee      = $priceRow['session_price'] ?? 1000;
$followUpFee     = $priceRow['followup_price'] ?? 500;
$professionalFee = $priceRow['professional_price'] ?? 500;

// Determine appointment fee
$apptNormalized = strtolower(str_replace(['-', '_'], ' ', trim($appointmentType)));
switch ($apptNormalized) {
    case "session":
        $appointmentFee = $sessionFee;
        $appointmentTypeCorrected = "Session";
        break;
    case "consultation":
        $appointmentFee = $consultationFee;
        $appointmentTypeCorrected = "Consultation";
        break;
    case "follow up":
    case "followup":
        $appointmentFee = $followUpFee;
        $appointmentTypeCorrected = "Follow-up";
        break;
    default:
        $appointmentFee = $sessionFee;
        $appointmentTypeCorrected = "Session";
}

// ---------------------------
// Booking limit logic (FREE=5 / MONTHLY=10 / ANNUAL=UNLIMITED)
// ---------------------------

// Default booking limit for free accounts
$bookingLimit = 5;

// Attempt to get active subscription for guardian (user_id assumed to be guardianId)
$subStmt = $conn->prepare("
    SELECT plan, isPaid
    FROM subscriptions
    WHERE user_id = ?
    AND end_date >= CURDATE()
    LIMIT 1
");
if ($subStmt) {
    $subStmt->bind_param("i", $guardianId);
    $subStmt->execute();
    $subResult = $subStmt->get_result();

    if ($subResult && $subResult->num_rows > 0) {
        $sub = $subResult->fetch_assoc();

        // Only apply limits if the subscription is paid
        if ((int)$sub['isPaid'] === 1) {
            $plan = strtolower(trim($sub['plan'] ?? ''));

            if ($plan === 'monthly' || $plan === 'month') {
                $bookingLimit = 10;
            } elseif ($plan === 'annually' || $plan === 'annual' || $plan === 'yearly' || $plan === 'year') {
                $bookingLimit = PHP_INT_MAX; // unlimited
            } else {
                // If plan unknown but isPaid, fallback to monthly behavior or keep default — choose default fallback:
                // keep default (5) to be safe, or set to 10 if you prefer. We'll keep default to be conservative.
            }
        }
    }

    $subStmt->close();
}

// Count bookings of guardian for the same appointment_date (apply limit per day)
$countStmt = $conn->prepare("
    SELECT COUNT(*) AS total_bookings
    FROM appointments
    WHERE guardianId = ?
    AND appointment_date = ?
    AND appointment_status IN ('pending','confirmed','paid','Booked')
");
if ($countStmt) {
    $countStmt->bind_param("is", $guardianId, $bookDate);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $row = $countResult->fetch_assoc();
    $todayBookings = (int)($row['total_bookings'] ?? 0);
    $countStmt->close();
} else {
    // If prepare failed for some reason, default to 0 bookings so we don't block writes unexpectedly
    $todayBookings = 0;
}

// If limit reached, stop booking
if ($bookingLimit !== PHP_INT_MAX && $todayBookings >= $bookingLimit) {
    echo json_encode([
        "success" => false,
        "message" => "This Center reached the  booking limit please comeback tommorrow."
    ]);
    exit();
}

// File upload
$uploadDir = '../images/appointment-consultations/';
$files = ['consultation_photo','additional_file_1','additional_file_2'];
$uploadedFiles = [];
foreach ($files as $fileKey) {
    $uploadedFiles[$fileKey] = '';
    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES[$fileKey]['tmp_name'];
        $fileName = $_FILES[$fileKey]['name'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowedTypes = ['image/jpeg','image/png','image/gif','application/pdf'];

        if (in_array($_FILES[$fileKey]['type'],$allowedTypes) && $_FILES[$fileKey]['size'] <= 5*1024*1024) {
            $uploadedFiles[$fileKey] = $uploadDir . uniqid($fileKey.'_').'.'.$fileExt;
            move_uploaded_file($fileTmpPath, $uploadedFiles[$fileKey]);
        } else {
            echo json_encode(['success'=>false,'message'=>"Invalid file type or size for {$fileKey}"]);
            exit;
        }
    }
}

// Insert into appointments table
$insertSQL = "INSERT INTO appointments (
    appointment_type, patient_name, child_id, patient_birth_date, age, relationship, appointment_date, start_time, end_time, centerId, guardianId, appointment_status, consultation_photo, concern, additional_file_1, additional_file_2
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";


$stmt = $conn->prepare($insertSQL);
$stmt->bind_param(
    'ssissssssissssss',
    $appointmentTypeCorrected,
    $fullName,
    $child_id,
    $birthDate,
    $age,
    $relationship,
    $bookDate,
    $startTime,
    $endTime,
    $centerId,
    $guardianId,
    $status,
    $uploadedFiles['consultation_photo'],
    $concern,
    $uploadedFiles['additional_file_1'],
    $uploadedFiles['additional_file_2']
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "centerId" => $centerId,
        "guardianId" => $guardianId,
        "childId" => $child_id,
        "appointmentType" => $appointmentTypeCorrected,
        "appointmentFee" => $appointmentFee,
        "professionalFee" => $professionalFee,
        "paymentMethod" => $paymentMethod
    ]);
} else {
    echo json_encode(["success"=>false,"message"=>"Failed to book appointment: ".$stmt->error]);
}

$stmt->close();
$conn->close();
?>
