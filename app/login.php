<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// MySQL database credentials
$servername = "localhost"; // Change this to your MySQL server hostname
$username = "mrspdeve_abhinav"; // Change this to your MySQL username
$password = "Rssmarthut@123"; // Change this to your MySQL password
$database = "mrspdeve_appdata"; // Change this to your MySQL database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve data from POST request
$usernameOrEmail = $_POST['usernameOrEmail'];
$password = $_POST['password'];

// Check if user exists
$sql = "SELECT * FROM admin WHERE (username = '$usernameOrEmail' OR email = '$usernameOrEmail') AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Login successful
    echo json_encode(['status' => 'success', 'message' => 'Login successful']);
} else {
    // Login failed
    echo json_encode(['status' => 'fail', 'message' => 'Invalid username/email or password']);
}

$conn->close();
?>
