<?php
// Include PHPExcel library
require 'PHPExcel.php';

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

// Create new PHPExcel object
$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();
$sheet->setTitle('Students');

// Set header
$header = array("Name", "Gender", "Father's Name", "Course", "City", "Phone", "Email", "Consultant Name", "Fees Amount", "Consultant Amount", "Total Amount", "Paid Amount to University", "Paid Amount to Consultant", "Total Paid Amount", "Remaining Amount", "Remark");
$col = 0;
foreach ($header as $field) {
    $sheet->setCellValueByColumnAndRow($col, 1, $field);
    $col++;
}

// Set data
$rowNum = 2;
while ($row = $result->fetch_assoc()) {
    $col = 0;
    foreach ($row as $field) {
        $sheet->setCellValueByColumnAndRow($col, $rowNum, $field);
        $col++;
    }
    $rowNum++;
}

// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="students.xlsx"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');

// Close connection
$conn->close();
exit();
?>
