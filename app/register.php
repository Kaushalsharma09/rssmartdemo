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
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Insert data into MySQL database
$sql = "INSERT INTO admin (username, email, password) VALUES ('$username', '$email', '$password')";

// Error logging
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    $error_message = "Error: " . $sql . "<br>" . $conn->error;
    echo $error_message;
    error_log($error_message, 0); // Log error to file
}

$conn->close();
?>
