<?php
$servername = "localhost";
$username = "mrspdeve_abhinav";
$password = "Rssmarthut@123";
$dbname = "mrspdeve_esp";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sensor_value = $_POST['sensor_value'];

    $sql = "INSERT INTO sensor_data (sensor_value) VALUES ('$sensor_value')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "No data received";
}

$conn->close();
?>
