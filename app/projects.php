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
$sql = "SELECT project FROM user";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        // Fetch and encode usernames as JSON
        $usernames = array();
        while ($row = $result->fetch_assoc()) {
            $projects[] = $row['project'];
        }
        echo json_encode($projects);
    } else {
        // Return empty array if no users found
        echo json_encode([]);
    }
} else {
    // Return error message if SQL query fails
    echo json_encode(["error" => "Failed to execute SQL query: " . $conn->error]);
}

// Close database connection
$conn->close();

?>
