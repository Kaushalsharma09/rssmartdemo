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

// Retrieve the username from the request
$username = $_POST['username'];

if (!$username) {
    echo json_encode(['error' => 'Username is required']);
    exit();
}

// Query the database to fetch devices associated with the username
$sql = "SELECT devicename, devicenumber, devicestatus, devicemode, devicestarttime, deviceendtime FROM devicedetails WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Devices found, encode them as JSON and return
    $devices = array();
    while ($row = $result->fetch_assoc()) {
        $devices[] = $row;
    }
    echo json_encode($devices);
} else {
    // No devices found for the username
    echo json_encode([]);
}

// Close the prepared statement and database connection
$stmt->close();
$conn->close();
?>
