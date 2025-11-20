<?php
// Database connection details
$servername = "localhost";
$username = "mrspdeve_abhinav"; // Replace with your database username
$password = "Rssmarthut@123"; // Replace with your database password
$dbname = "mrspdeve_consultant"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the student ID to delete
$id = $_GET['id'];

// Prepare and bind SQL statement
$sql = "DELETE FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

// Execute SQL statement
if ($stmt->execute()) {
    echo "Record deleted successfully";
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();

// Redirect to view_students.php
header("Location: view_students.php");
exit();
?>
