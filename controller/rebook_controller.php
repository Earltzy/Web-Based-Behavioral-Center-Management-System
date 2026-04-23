<?php
session_start();
include '../connection/dbconnection.php';

header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method. Only POST allowed.');
    }

    // Get POST data
    $appointment_id = $_POST['appointment_id'] ?? '';
    $relationship = $_POST['relationship'] ?? '';
    $appointment_date = $_POST['appointment_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $concern = $_POST['concern'] ?? '';

    // Log received data for debugging
    error_log("Rebook Data Received: " . print_r($_POST, true));

    // Validate required fields
    if (empty($appointment_id) || empty($relationship) || empty($appointment_date) || empty($start_time) || empty($end_time) || empty($concern)) {
        throw new Exception('All fields are required. Missing: ' . 
            (empty($appointment_id) ? 'appointment_id ' : '') .
            (empty($relationship) ? 'relationship ' : '') .
            (empty($appointment_date) ? 'appointment_date ' : '') .
            (empty($start_time) ? 'start_time ' : '') .
            (empty($end_time) ? 'end_time ' : '') .
            (empty($concern) ? 'concern' : ''));
    }

    // Check database connection
    if ($conn->connect_error) {
        throw new Exception('Database connection failed: ' . $conn->connect_error);
    }

    // Get the original appointment details
    $sql = "SELECT * FROM appointments WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    $stmt->bind_param('i', $appointment_id);
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $original_appointment = $result->fetch_assoc();
    $stmt->close();

    if (!$original_appointment) {
        throw new Exception('Original appointment not found with ID: ' . $appointment_id);
    }

    // Check if the appointment belongs to the logged-in user
    if ($original_appointment['guardianId'] != $_SESSION['id']) {
        throw new Exception('Unauthorized access. Appointment does not belong to current user.');
    }

    // Insert new appointment with updated details
    $insert_sql = "
        INSERT INTO appointments (
            appointment_type, patient_name, age, relationship, appointment_date, 
            start_time, end_time, concern, centerId, guardianId, appointment_status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Booked')
    ";

    $stmt = $conn->prepare($insert_sql);
    
    if (!$stmt) {
        throw new Exception('Prepare failed for insert: ' . $conn->error);
    }

    $stmt->bind_param(
        'ssisssssii',
        $original_appointment['appointment_type'],
        $original_appointment['patient_name'],
        $original_appointment['age'],
        $relationship,
        $appointment_date,
        $start_time,
        $end_time,
        $concern,
        $original_appointment['centerId'],
        $original_appointment['guardianId']
    );

    if ($stmt->execute()) {
        $new_appointment_id = $stmt->insert_id;
        $stmt->close();

        // ✅ FIXED: Create initial progress record for the new appointment
        $create_progress_sql = "
            INSERT INTO patient_progress (appointment_id, therapist_id, Date, Details) 
            VALUES (?, NULL, NOW(), '[]')
        ";
        
        $stmt_progress = $conn->prepare($create_progress_sql);
        $progress_created = false;
        
        if ($stmt_progress) {
            $stmt_progress->bind_param('i', $new_appointment_id);
            $progress_created = $stmt_progress->execute();
            $stmt_progress->close();
            
            if ($progress_created) {
                error_log("✅ Initial progress record created for new appointment: " . $new_appointment_id);
            } else {
                error_log("❌ Failed to create initial progress record for appointment: " . $new_appointment_id);
            }
        }

        // ✅ FIXED: Also copy existing progress records from original appointment (if any)
        $copy_progress_sql = "
            INSERT INTO patient_progress (appointment_id, therapist_id, Date, Details)
            SELECT ?, therapist_id, Date, Details 
            FROM patient_progress 
            WHERE appointment_id = ?
        ";
        
        $stmt_copy = $conn->prepare($copy_progress_sql);
        $progress_copied = false;
        $copied_rows = 0;
        
        if ($stmt_copy) {
            $stmt_copy->bind_param('ii', $new_appointment_id, $appointment_id);
            $progress_copied = $stmt_copy->execute();
            $copied_rows = $stmt_copy->affected_rows;
            $stmt_copy->close();
            
            if ($progress_copied && $copied_rows > 0) {
                error_log("✅ Copied {$copied_rows} progress records from appointment {$appointment_id} to {$new_appointment_id}");
            }
        }

        // ✅ FIXED: Verify the new appointment exists and has guardianId
        $verify_sql = "SELECT id, patient_name, guardianId FROM appointments WHERE id = ?";
        $stmt_verify = $conn->prepare($verify_sql);
        $stmt_verify->bind_param('i', $new_appointment_id);
        $stmt_verify->execute();
        $verified_appointment = $stmt_verify->get_result()->fetch_assoc();
        $stmt_verify->close();

        error_log("✅ Verified new appointment - ID: {$verified_appointment['id']}, Patient: {$verified_appointment['patient_name']}, Guardian: {$verified_appointment['guardianId']}");

        // ✅ FIXED: Build success message with progress status
        $progress_message = '';
        if ($progress_copied && $copied_rows > 0) {
            $progress_message = " {$copied_rows} progress records copied.";
        } elseif ($progress_created) {
            $progress_message = " New progress tracking initialized.";
        } else {
            $progress_message = " Progress tracking will be available after the session.";
        }

        echo json_encode([
            'success' => true, 
            'msg' => 'Appointment rebooked successfully.' . $progress_message,
            'new_appointment_id' => $new_appointment_id,
            'progress_created' => $progress_created,
            'progress_copied' => $progress_copied,
            'copied_rows' => $copied_rows
        ]);
        
    } else {
        throw new Exception('Failed to insert new appointment: ' . $stmt->error);
    }

} catch (Exception $e) {
    error_log("Rebook Error: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'msg' => 'Error: ' . $e->getMessage()
    ]);
}

// Close connection
if (isset($conn)) {
    $conn->close();
}
?>