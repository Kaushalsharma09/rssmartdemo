<?php
session_start();
include 'config.php';

$user_id = $_SESSION['user_id'];

// Fetch admin ID from the database
$admin_query = "SELECT emp_id FROM users WHERE role = 'admin' LIMIT 1";
$admin_result = $conn->query($admin_query);
$admin_id = $admin_result->fetch_assoc()['emp_id'];

// Fetch messages where the user is either sender or receiver
$query = "SELECT m.*, u.employee_name FROM messages m JOIN users u ON m.sender_id = u.emp_id WHERE m.sender_id = ? OR m.receiver_id = ? ORDER BY m.timestamp";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $is_sent = $row['sender_id'] == $user_id;
    $message_class = $is_sent ? 'sent' : 'received';
    $name = htmlspecialchars($row['employee_name']);
    $message = htmlspecialchars($row['message']);
    $timestamp = date('Y-m-d H:i:s', strtotime($row['timestamp']));

    // Apply different background color for received messages
    $background_color = $is_sent ? '#d3f7df' : '#fff6d3';

    echo "<div class='message $message_class' style='background-color: $background_color;'>";
    echo "<span class='name'>$name</span>";
    echo $message;
    echo "<span class='timestamp'>$timestamp</span>";
    echo "</div>";
}

$stmt->close();
$conn->close();
?>
