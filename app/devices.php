<?php

// Set CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET"); 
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

// Execute SQL query to fetch devices
$sql = "SELECT device FROM devices";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        // Fetch and encode devices as JSON
        $devices = array();
        while ($row = $result->fetch_assoc()) {
            $devices[] = $row['device'];
        }
        echo json_encode($devices);
    } else {
        // Return empty array if no devices found
        echo json_encode([]);
    }
} else {
    // Return error message if SQL query fails
    echo json_encode(["error" => "Failed to execute SQL query: " . $conn->error]);
}

// Close database connection
$conn->close();

?>
