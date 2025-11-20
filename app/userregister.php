<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// MySQL database credentials
$servername = "localhost";
$username = "mrspdeve_abhinav";
$password = "Rssmarthut@123";
$database = "mrspdeve_appdata";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get the raw POST data
$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);

// Check if JSON decoding was successful
if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
    die(json_encode(["error" => "Invalid JSON"]));
}

// Retrieve data from POST request
$username = isset($data['username']) ? $data['username'] : '';
$email = isset($data['email']) ? $data['email'] : '';
$password = isset($data['password']) ? $data['password'] : '';
$project = isset($data['project']) ? $data['project'] : '';


// Check if data is received correctly
if (empty($username) || empty($email) || empty($password) || empty($project)) {
    die(json_encode(["error" => "Please fill all fields"]));
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO user (username, email, password, project) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    die(json_encode(["error" => "Prepare failed: " . $conn->error]));
}
$stmt->bind_param("ssss", $username, $email, $password, $project);

// Error logging
if ($stmt->execute()) {
    echo json_encode(["message" => "New record created successfully"]);
} else {
    $error_message = "Error: " . $stmt->error;
    echo json_encode(["error" => $error_message]);
    error_log($error_message, 0); // Log error to file
}

$stmt->close();
$conn->close();
?>
