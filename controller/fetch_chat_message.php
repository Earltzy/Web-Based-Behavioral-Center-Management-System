<?php
include '../connection/dbconnection.php';

$senderId = intval($_GET['sender_id'] ?? 0);
$receiverId = intval($_GET['receiver_id'] ?? 0);

if ($senderId > 0 && $receiverId > 0) {
    $stmt = $conn->prepare("SELECT * FROM message 
        WHERE (sender_id = ? AND receiver_id = ?) 
           OR (sender_id = ? AND receiver_id = ?)
        ORDER BY datetime_sent ASC");
    $stmt->bind_param("iiii", $senderId, $receiverId, $receiverId, $senderId);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = $result->fetch_all(MYSQLI_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($messages);
} else {
    echo json_encode([]);
}
?>