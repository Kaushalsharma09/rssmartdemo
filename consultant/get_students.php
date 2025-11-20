<?php
session_start(); // Start the session

// Check if username is set in session
if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => 'fail', 'message' => 'No username provided']);
    exit;
}

// Database connection details
require 'connection.php';

// Retrieve username from session
$username = $_SESSION['username'];

// Prepare SQL statement
$sql = "SELECT * FROM students WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// Check if there are results
if ($result->num_rows > 0) {
    // Fetch results into an array
    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    echo json_encode(['status' => 'success', 'students' => $students]);
} else {
    echo json_encode(['status' => 'fail', 'message' => 'No students found for this user']);
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
