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

// Get username from query parameter
$username_filter = isset($_GET['username']) ? $_GET['username'] : '';

// Fetch students data
$sql = "SELECT id, name, gender, fathers_name, course, city, phone, email, consultant_name, fees_amount, consultant_amount, total_amount, paid_amount_university, paid_amount_consultant, paid_amount, remaining_amount, remark, username FROM students WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username_filter);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>View Students</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .table-container {
            padding: 30px;
            border-radius: 10px;
            margin-top: 50px;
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
        <div class="col-md-12">
            <div class="table-container">
                <div class="table-header text-center">
                    <h1>View Students</h1>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Father's Name</th>
                            <th>Course</th>
                            <th>City</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Consultant Name</th>
                            <th>Fees Amount</th>
                            <th>Consultant Amount</th>
                            <th>Total Amount</th>
                            <th>Paid Amount to University</th>
                            <th>Paid Amount to Consultant</th>
                            <th>Total Paid Amount</th>
                            <th>Remaining Amount</th>
                            <th>Remark</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["name"] . "</td>";
                                echo "<td>" . $row["gender"] . "</td>";
                                echo "<td>" . $row["fathers_name"] . "</td>";
                                echo "<td>" . $row["course"] . "</td>";
                                echo "<td>" . $row["city"] . "</td>";
                                echo "<td>" . $row["phone"] . "</td>";
                                echo "<td>" . $row["email"] . "</td>";
                                echo "<td>" . $row["consultant_name"] . "</td>";
                                echo "<td>" . $row["fees_amount"] . "</td>";
                                echo "<td>" . $row["consultant_amount"] . "</td>";
                                echo "<td>" . $row["total_amount"] . "</td>";
                                echo "<td>" . $row["paid_amount_university"] . "</td>";
                                echo "<td>" . $row["paid_amount_consultant"] . "</td>";
                                echo "<td>" . $row["paid_amount"] . "</td>";
                                echo "<td>" . $row["remaining_amount"] . "</td>";
                                echo "<td>" . $row["remark"] . "</td>";
                                echo '<td><a href="edit_student.php?id=' . $row["id"] . '" class="btn btn-warning btn-sm">Edit</a></td>';
                                echo '<td><a href="delete_student.php?id=' . $row["id"] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this student?\')">Delete</a></td>';
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='17' class='text-center'>No students found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap and jQuery -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
