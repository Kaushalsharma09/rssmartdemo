<?php

require 'connection.php';

// Retrieve data from POST request
$username = $_POST['username'];
$password = $_POST['password'];

// Prepare SQL statement to prevent SQL injection
$sql = "SELECT * FROM users WHERE username = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Login successful
    $user = $result->fetch_assoc();
    echo json_encode(['status' => 'success', 'message' => 'Login successful', 'user' => $user]);
} else {
    // Login failed
    echo json_encode(['status' => 'fail', 'message' => 'Invalid username or password']);
}

$stmt->close();
$conn->close();

?>
