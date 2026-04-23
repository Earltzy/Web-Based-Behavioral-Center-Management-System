<?php
include '../connection/dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $senderId = $_GET['senderId'] ?? '';
    $receiverId = $_GET['receiverId'] ?? '';

    if (empty($senderId) || empty($receiverId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing sender or receiver ID']);
        exit;
    }

    $stmt = $conn->prepare("
       SELECT m.message, m.datetime_sent, u.name AS sender_name
        FROM message m
        JOIN users u ON m.sender_id = u.id
        WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
        ORDER BY m.created_at ASC

    ");
    $stmt->bind_param("iiii", $senderId, $receiverId, $receiverId, $senderId);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }

    echo json_encode($messages);

    $stmt->close();
    $conn->close();
    exit;
}

?>
