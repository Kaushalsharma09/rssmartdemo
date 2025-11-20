<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    $sender_id = $_SESSION['user_id'];

    // Fetch admin ID from the database
    $admin_query = "SELECT emp_id FROM users WHERE role = 'admin' LIMIT 1";
    $admin_result = $conn->query($admin_query);

    if ($admin_result->num_rows > 0) {
        $admin_row = $admin_result->fetch_assoc();
        $receiver_id = $admin_row['emp_id'];

        if ($message !== '') {
            $query = "INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sss", $sender_id, $receiver_id, $message);
            $stmt->execute();
            $stmt->close();
        }
    }
}

$conn->close();
?>
