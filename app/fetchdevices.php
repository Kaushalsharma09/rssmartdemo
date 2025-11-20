<?php
// Set CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// MySQL database credentials
$servername = "localhost";
$username = "mrspdeve_abhinav";
$password = "Rssmarthut@123";
$database = "mrspdeve_appdata";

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

// Query the database to fetch devices associated with the username, ordered by insertion
$sql = "SELECT devicename, devicenumber, devicestatus, devicemode, devicestarttime, deviceendtime FROM customerdevices WHERE username = ? ORDER BY id ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Devices found, encode them as JSON and return
    $devices = array();
    while ($row = $result->fetch_assoc()) {
        // Extract the device index from the status and mode
        preg_match('/(\D+)(\d+)/', $row['devicestatus'], $statusMatches);
        preg_match('/(\D+)(\d+)/', $row['devicemode'], $modeMatches);

        $row['deviceIndex'] = isset($statusMatches[2]) ? intval($statusMatches[2]) : 1; // Default to 1 if not found
        $row['devicestatus'] = $statusMatches[1]; // Extract the status part (ON/OFF)
        $row['devicemode'] = $modeMatches[1]; // Extract the mode part (AUTO/MANUAL)
        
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
