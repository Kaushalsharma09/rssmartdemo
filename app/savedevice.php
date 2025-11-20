<?php
header("Content-Type: application/json");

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
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $devicename = $_POST['device_name'] ?? '';
    $devicenumber = $_POST['device_number'] ?? '';
    $devicestatus = $_POST['device_status'] ?? '';
    $devicemode = $_POST['device_mode'] ?? '';
    $starttime = $_POST['starttime'] ?? '';
    $endtime = $_POST['endtime'] ?? '';

    // Log received data
    error_log("Received data: username=$username, devicename=$devicename, devicenumber=$devicenumber, devicestatus=$devicestatus, devicemode=$devicemode, starttime=$starttime, endtime=$endtime");

    // Validate input
    if (empty($username) || empty($devicename) || empty($devicenumber)) {
        echo json_encode(['error' => 'Invalid input: Missing username, devicename, or devicenumber']);
        exit;
    }

    // Convert time strings to TIME format (HH:MM:SS)
    if (!empty($starttime)) {
        $startDateTime = DateTime::createFromFormat('H:i:s', $starttime);
        if (!$startDateTime) {
            error_log("Invalid start time format: $starttime");
            echo json_encode(['error' => 'Invalid start time format']);
            exit;
        }
        $starttime = $startDateTime->format('H:i:s');
    }

    if (!empty($endtime)) {
        $endDateTime = DateTime::createFromFormat('H:i:s', $endtime);
        if (!$endDateTime) {
            error_log("Invalid end time format: $endtime");
            echo json_encode(['error' => 'Invalid end time format']);
            exit;
        }
        $endtime = $endDateTime->format('H:i:s');
    }

    // Check if device already exists for the user
    $checkDeviceQuery = "SELECT * FROM customerdevices WHERE username = ? AND devicename = ? AND devicenumber = ?";
    $stmt = $conn->prepare($checkDeviceQuery);
    $stmt->bind_param("sss", $username, $devicename, $devicenumber);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update existing device
        $updateDeviceQuery = "UPDATE customerdevices SET devicestatus = ?, devicemode = ?, devicestarttime = ?, deviceendtime = ? 
                              WHERE username = ? AND devicename = ? AND devicenumber = ?";
        $stmt = $conn->prepare($updateDeviceQuery);
        $stmt->bind_param("sssssss", $devicestatus, $devicemode, $starttime, $endtime, $username, $devicename, $devicenumber);
    } else {
        // Insert new device
        $insertDeviceQuery = "INSERT INTO customerdevices (username, devicename, devicenumber, devicestatus, devicemode, devicestarttime, deviceendtime) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertDeviceQuery);
        $stmt->bind_param("sssssss", $username, $devicename, $devicenumber, $devicestatus, $devicemode, $starttime, $endtime);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => 'Device information saved successfully']);
    } else {
        echo json_encode(['error' => 'Execute failed: ' . $stmt->error]);
    }

    $stmt->close();
}

$conn->close();
?>
