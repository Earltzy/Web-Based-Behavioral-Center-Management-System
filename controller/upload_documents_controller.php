<?php
include '../connection/dbconnection.php';
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $centerId = $_POST['center_id'] ?? '';
    $facebook_page = $_POST['facebook_page'] ?? '';
    $document_status = 'pending';

    $uploads_dir = '../images/upload-files-verification';
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0755, true);
    }

    $files = [
        'business_registration' => $_FILES['business_registration'],
        'permits' => $_FILES['permits'],
        'lto_doh' => $_FILES['lto_doh'],
        'dole_compliance' => $_FILES['dole_compliance'],
        'nbi_clearance' => $_FILES['nbi_clearance']
    ];

    function uploadFile($file, $uploads_dir) {
        $filename = time() . '_' . basename($file["name"]);
        $target_file = $uploads_dir . DIRECTORY_SEPARATOR . $filename;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($file_type, $allowed_types)) {
            return 'Invalid file type for ' . $file["name"];
        }

        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $target_file;
        } else {
            return 'Error uploading file: ' . $file["name"];
        }
    }

    $errors = [];
    $uploaded_files = [];
    foreach ($files as $key => $file) {
        if ($file['error'] == UPLOAD_ERR_OK) {
            $result = uploadFile($file, $uploads_dir);
            if (str_starts_with($result, 'Error') || str_starts_with($result, 'Invalid')) {
                $errors[] = $result;
            } else {
                $uploaded_files[$key] = $result;
            }
        } else {
            $errors[] = "Upload error for {$key}";
        }
    }

    if (empty($uploaded_files)) {
        echo json_encode(['success' => false, 'message' => 'No files uploaded.']);
        exit;
    }

    if (empty($errors)) {
        $mysqli = new mysqli($db_server, $db_user, $db_pass, $db_name);

        if ($mysqli->connect_error) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $mysqli->connect_error]);
            exit;
        }

        $stmt = $mysqli->prepare("UPDATE `center` 
            SET  
                `facebook_page` = ?, 
                `business_registration` = ?, 
                `permits` = ?, 
                `lto_doh` = ?, 
                `dole_compliance` = ?, 
                `nbi_clearance` = ?, 
                `document_status_updated_at` = NOW(), 
                `document_status` = ? 
            WHERE `id` = ?");

        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Statement preparation failed: ' . $mysqli->error]);
            exit;
        }

        $stmt->bind_param('sssssssi', 
            $facebook_page,
            $uploaded_files['business_registration'],
            $uploaded_files['permits'],
            $uploaded_files['lto_doh'],
            $uploaded_files['dole_compliance'],
            $uploaded_files['nbi_clearance'],
            $document_status,
            $centerId
        );

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Documents submitted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating center: ' . $stmt->error]);
        }

        $stmt->close();
        $mysqli->close();
    } else {
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
