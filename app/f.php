<?php

// Database connection information
$servername = "localhost";
$username = "mrspdeve_abhinav";
$password = "Rssmarthut@123";
$dbname = "mrspdeve_appdata";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetching devices details
$username = $_POST['username']; // Assuming you're passing username via POST

$sql = "SELECT * FROM devicedetails WHERE username = 'mhsksushwah';

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // Output data of each row
  $devices = array();
  while($row = $result->fetch_assoc()) {
    $devices[] = $row;
  }
  echo json_encode($devices);
} else {
  echo "0 results";
}

$conn->close();

?>
