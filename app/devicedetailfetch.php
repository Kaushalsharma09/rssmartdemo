<?php

// MySQL database credentials
$servername = "localhost"; // Change this to your MySQL server hostname
$username = "mrspdeve_abhinav"; // Change this to your MySQL username
$password = "Rssmarthut@123"; // Change this to your MySQL password
$database = "mrspdeve_appdata"; // Change this to your MySQL database name

try {
    // Establish PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$database;charset=utf8mb4", $username, $password);
    // Set PDO to throw exceptions on error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle database connection error
    die("Database connection failed: " . $e->getMessage());
}

// Check if POST parameters are set
if (isset($_POST['username']) && isset($_POST['devicename']) && isset($_POST['devicenumber'])) {
    $username = $_POST['username'];
    $devicename = $_POST['devicename'];
    $devicenumber = $_POST['devicenumber'];

    try {
        // Prepare SQL query to fetch device details
        $stmt = $pdo->prepare("SELECT device_status, device_mode, starttime, endtime FROM devicedetails WHERE username = :username AND devicename = :devicename AND devicenumber = :devicenumber");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':devicename', $devicename);
        $stmt->bindParam(':devicenumber', $devicenumber);
        $stmt->execute();

        // Check if a record is found
        if ($stmt->rowCount() > 0) {
            // Fetch and return device details
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $response = [
                'status' => $row['device_status'],
                'mode' => $row['device_mode'],
                'starttime' => $row['starttime'],
                'endtime' => $row['endtime']
            ];
            echo json_encode($response);
        } else {
            // No matching record found
            echo json_encode(['error' => 'No device details found for the specified user, device name, and number']);
        }
    } catch (PDOException $e) {
        // Handle database query error
        echo json_encode(['error' => 'Database query error: ' . $e->getMessage()]);
    }
} else {
    // Handle case where POST parameters are not set
    echo json_encode(['error' => 'Missing parameters: username, devicename, or devicenumber']);
}

// Close the database connection
$pdo = null;

?>
