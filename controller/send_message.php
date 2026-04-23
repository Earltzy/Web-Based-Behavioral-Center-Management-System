<?php
include '../connection/dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senderId = intval($_POST['senderId'] ?? 0);
    $receiverId = intval($_POST['receiverId'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($senderId > 0 && $receiverId > 0 && $message !== '') {
        $stmt = $conn->prepare("INSERT INTO message (sender_id, receiver_id, message, datetime_sent) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $senderId, $receiverId, $message);
        $stmt->execute();
    }
}
?>