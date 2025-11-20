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

// Prepare SQL statement to prevent SQL injection
$sql = "SELECT * FROM user WHERE (username = ? OR email = ?) AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $usernameOrEmail, $usernameOrEmail, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Login successful
    $user = $result->fetch_assoc();
    echo json_encode(['status' => 'success', 'message' => 'Login successful', 'user' => $user]);
} else {
    // Login failed
    echo json_encode(['status' => 'fail', 'message' => 'Invalid username/email or password']);
}

$stmt->close();
$conn->close();
?>
