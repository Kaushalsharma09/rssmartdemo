<?php
// Include FPDF library
require 'fpdf.php';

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

// Get username from query parameter
$username_filter = isset($_GET['username']) ? $_GET['username'] : '';

// Fetch students data
$sql = "SELECT id, name, gender, fathers_name, course, city, phone, email, consultant_name, fees_amount, consultant_amount, total_amount, paid_amount_university, paid_amount_consultant, paid_amount, remaining_amount, remark, username FROM students WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username_filter);
$stmt->execute();
$result = $stmt->get_result();

// Create new FPDF object
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Set header
$header = array("Name", "Gender", "Father's Name", "Course", "City", "Phone", "Email", "Consultant Name", "Fees Amount", "Consultant Amount", "Total Amount", "Paid Amount to University", "Paid Amount to Consultant", "Total Paid Amount", "Remaining Amount", "Remark");
foreach ($header as $col) {
    $pdf->Cell(30, 7, $col, 1);
}
$pdf->Ln();

// Set data
$pdf->SetFont('Arial', '', 10);
while ($row = $result->fetch_assoc()) {
    foreach ($row as $col) {
        $pdf->Cell(30, 7, $col, 1);
    }
    $pdf->Ln();
}

// Output PDF
$pdf->Output('D', 'students.pdf');

// Close connection
$conn->close();
exit();
?>
