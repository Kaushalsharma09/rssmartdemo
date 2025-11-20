<?php
// Start the session
session_start();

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

// Fetch student data for the given ID
$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

// Check if the form is submitted for updating
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
    $totalAmount = $_POST['totalAmount'];
    $paidAmountUniversity = $_POST['paidAmountUniversity'];
    $paidAmountConsultant = $_POST['paidAmountConsultant'];
    $paidAmount = $_POST['paidAmount'];
    $remainingAmount = $_POST['remainingAmount'];
    $remark = $_POST['remark'];
    $username = $_POST['username'];

    // Update SQL statement
    $sql = "UPDATE students SET name = ?, gender = ?, fathers_name = ?, course = ?, city = ?, phone = ?, email = ?, consultant_name = ?, fees_amount = ?, consultant_amount = ?, total_amount = ?, paid_amount_university = ?, paid_amount_consultant = ?, paid_amount = ?, remaining_amount = ?, remark = ?, username = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssssssssssi", $name, $gender, $fathersName, $course, $city, $phone, $email, $consultantName, $feesAmount, $consultantAmount, $totalAmount, $paidAmountUniversity, $paidAmountConsultant, $paidAmount, $remainingAmount, $remark, $username, $id);
    
    if ($stmt->execute()) {
        $_SESSION['update_message'] = "Record updated successfully"; // Store message in session
    } else {
        $_SESSION['update_message'] = "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();

    // Redirect to view_students.php (optional if you want to redirect)
    // header("Location: view_students.php");
    // exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Edit Student</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .form-header {
            margin-bottom: 30px;
        }
        .form-header h1 {
            font-size: 24px;
            font-weight: bold;
        }
        .btn-custom {
            background: #007bff;
            color: #fff;
            border-radius: 50px;
            padding: 10px 30px;
        }
        .btn-custom:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-container">
                <div class="form-header text-center">
                    <h1>Edit Student</h1>
                </div>
                <form id="studentForm" method="post" action="">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $student['name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="male" <?php if($student['gender'] == 'male') echo 'selected'; ?>>Male</option>
                            <option value="female" <?php if($student['gender'] == 'female') echo 'selected'; ?>>Female</option>
                            <option value="other" <?php if($student['gender'] == 'other') echo 'selected'; ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="fathersName">Father's Name</label>
                        <input type="text" class="form-control" id="fathersName" name="fathersName" value="<?php echo $student['fathers_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="course">Course</label>
                        <input type="text" class="form-control" id="course" name="course" value="<?php echo $student['course']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" class="form-control" id="city" name="city" value="<?php echo $student['city']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $student['phone']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $student['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="consultantName">Consultant Name</label>
                        <input type="text" class="form-control" id="consultantName" name="consultantName" value="<?php echo $student['consultant_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="feesAmount">Fees Amount</label>
                        <input type="number" class="form-control" id="feesAmount" name="feesAmount" value="<?php echo $student['fees_amount']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="consultantAmount">Consultant Amount</label>
                        <input type="number" class="form-control" id="consultantAmount" name="consultantAmount" value="<?php echo $student['consultant_amount']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="totalAmount">Total Amount</label>
                        <input type="number" class="form-control" id="totalAmount" name="totalAmount" value="<?php echo $student['total_amount']; ?>" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="paidAmountUniversity">Paid Amount to University</label>
                        <input type="number" class="form-control" id="paidAmountUniversity" name="paidAmountUniversity" value="<?php echo $student['paid_amount_university']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="paidAmountConsultant">Paid Amount to Consultant</label>
                        <input type="number" class="form-control" id="paidAmountConsultant" name="paidAmountConsultant" value="<?php echo $student['paid_amount_consultant']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="paidAmount">Total Paid Amount</label>
                        <input type="number" class="form-control" id="paidAmount" name="paidAmount" value="<?php echo $student['paid_amount']; ?>" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="remainingAmount">Remaining Amount</label>
                        <input type="number" class="form-control" id="remainingAmount" name="remainingAmount" value="<?php echo $student['remaining_amount']; ?>" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="remark">Remark</label>
                        <textarea class="form-control" id="remark" name="remark" rows="3"><?php echo $student['remark']; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="username" hidden>Username</label>
                        <input type="text" class="form-control" id="username" name="username" hidden value="<?php echo $student['username']; ?>" readonly>
                    </div>
                    <button type="submit" class="btn btn-custom btn-block">Update Student</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap and jQuery -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

<!-- Custom script for calculations and message handling -->
<script>
    $(document).ready(function() {
        // Function to calculate total amount
        function calculateTotalAmount() {
            var feesAmount = parseInt($('#feesAmount').val()) || 0;
            var consultantAmount = parseInt($('#consultantAmount').val()) || 0;
            var totalAmount = feesAmount + consultantAmount;
            $('#totalAmount').val(totalAmount);
        }

        // Function to calculate total paid amount and remaining amount
        function calculatePaidAndRemainingAmount() {
            var paidAmountUniversity = parseInt($('#paidAmountUniversity').val()) || 0;
            var paidAmountConsultant = parseInt($('#paidAmountConsultant').val()) || 0;
            var totalPaidAmount = paidAmountUniversity + paidAmountConsultant;
            $('#paidAmount').val(totalPaidAmount);

            var totalAmount = parseInt($('#totalAmount').val()) || 0;
            var remainingAmount = totalAmount - totalPaidAmount;
            $('#remainingAmount').val(remainingAmount);
        }

        // Initial calculations on page load
        calculateTotalAmount();
        calculatePaidAndRemainingAmount();

        // Bind change events to input fields
        $('#feesAmount, #consultantAmount').on('change', function() {
            calculateTotalAmount();
        });

        $('#paidAmountUniversity, #paidAmountConsultant').on('change', function() {
            calculatePaidAndRemainingAmount();
        });

        // Check if update message is set in session
        <?php if(isset($_SESSION['update_message'])): ?>
            alert("<?php echo $_SESSION['update_message']; ?>"); // Show alert with update message
            delete <?php unset($_SESSION['update_message']); ?>; // Clear session variable
            window.close(); // Close current window
            window.opener.location.reload(); // Reload parent window
        <?php endif; ?>
    });
</script>

</body>
</html>
