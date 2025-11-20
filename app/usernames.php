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

// Execute SQL query to fetch usernames
$sql = "SELECT username FROM user";
$result = $conn->query($sql);

if ($result) {
    $usernames = array();
    while ($row = $result->fetch_assoc()) {
        // Extract username from the row and add it to the array
        $usernames[] = $row['username'];
    }
    // Encode usernames as JSON and echo the result
    echo json_encode($usernames);
} else {
    // Return error message if SQL query fails
    echo json_encode(["error" => "Failed to execute SQL query: " . $conn->error]);
}

// Close database connection
$conn->close();

?>
