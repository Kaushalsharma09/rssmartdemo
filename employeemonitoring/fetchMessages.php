<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

if (isset($_POST['receiver_id'])) {
    $user_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT messages.*, users.employee_name as sender_name FROM messages 
                            JOIN users ON messages.sender_id = users.emp_id 
                            WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) 
                            ORDER BY timestamp ASC");
    $stmt->bind_param("ssss", $user_id, $receiver_id, $receiver_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }

    echo json_encode(["status" => "success", "messages" => $messages]);
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
}
?>
