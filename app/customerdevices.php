<?php

// Set CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Allow-Headers: Content-Type");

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

// Decode the JSON data received from the client
$data = json_decode(file_get_contents("php://input"), true);

// Extract data from JSON
$username = $data['username'];
$project = $data['project'];
$device = $data['device'];
$devicename = $data['devicename'];
$devicenumber = $data['number']; // New field for device number

// Prepare SQL statement to insert data into customerdevices table
$sql = "INSERT INTO customerdevices (username, project, device, devicename, devicenumber) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

// Bind parameters and execute the statement
$stmt->bind_param("sssss", $username, $project, $device, $devicename, $devicenumber);
if ($stmt->execute()) {
    echo json_encode(["success" => "Device added successfully"]);
} else {
    echo json_encode(["error" => "Failed to add device: " . $conn->error]);
}

// Close statement and database connection
$stmt->close();
$conn->close();

?>
