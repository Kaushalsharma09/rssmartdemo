<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

    // Prepare and bind SQL statement with placeholders
    $stmt = $conn->prepare("INSERT INTO students (name, gender, fathers_name, course, city, phone, email, fees_amount, consultant_name, consultant_amount, total_amount, paid_amount_university, paid_amount_consultant, paid_amount, remaining_amount, remark, username) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Collect form data
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $fathersName = $_POST['fathersName'];
    $course = $_POST['course'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $feesAmount = $_POST['feesAmount'];
    $consultantName = $_POST['consultantName'];
    $consultantAmount = $_POST['consultantAmount'];
    $totalAmount = $_POST['total-amount'];
    $paidAmountUniversity = $_POST['paid-amount-university'];
    $paidAmountConsultant = $_POST['paid-amount-consultant'];
    $paidAmount = $_POST['paid-amount'];
    $remainingAmount = $_POST['remaining-amount'];
    $remark = $_POST['remark'];
    $username = $_POST['username']; // Assuming 'username' is part of the form
    
    // Bind parameters
    $stmt->bind_param("sssssssssssssssss", $name, $gender, $fathersName, $course, $city, $phone, $email, $feesAmount, $consultantName, $consultantAmount, $totalAmount, $paidAmountUniversity, $paidAmountConsultant, $paidAmount, $remainingAmount, $remark, $username);
    
    // Execute SQL statement
    if ($stmt->execute()) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    // Close statement and connection
    $stmt->close();
    $conn->close();
} else {
    echo "Form not submitted";
}
?>
