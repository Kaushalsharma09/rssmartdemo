<?php
session_start();
include './config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ./index.php");
    exit();
}
// Handle logout
if (isset($_POST['logout'])) {
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
    exit();
}
// Insert leave application if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leave_date = $_POST['leave_date'];
    $reason = $_POST['reason'];
    $leave_type = $_POST['leave_type'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO leave_applications (user_id, leave_date, reason, leave_type, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $user_id, $leave_date, $reason, $leave_type);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($success) {
        $message = "Leave application submitted.";
    } else {
        $error = "Failed to submit leave application.";
    }
}

// Fetch employee's name and ID from the database
$user_id = $_SESSION['user_id'];
$query = "SELECT employee_name AS name, emp_id AS employee_id FROM users WHERE emp_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $user_data = mysqli_fetch_assoc($result);
} else {
    $user_data = null; // Ensure $user_data is null if no data found
}
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Employee Monitoring</title>
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./css/dashboard.css" />
    <link rel="stylesheet" href="./css/footer.css" />
</head>
<body>
    <?php include './sidebar.php'; ?>

    <section class="home-section" >
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
              <i class="bx bx-menu" style="font-size:30px;margin-right:2rem;"></i>
            <span class="navbar-brand text" href="#">DASHBOARD</span>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <form method="POST" class="d-inline">
                            <button type="submit" name="logout" class="btn ms-3" id="logoutBtnEmployee">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
        <div class="wrapper" style="min-height: 90vh; padding:2rem;" >

            <div class="mt-4">
                <div class="d-flex justify-content-between mb-3">
                  <h3>Leave Applications</h3>
                  <button type="button" class="btn btn-secondary"  style="font-size:15px"data-toggle="modal" data-target="#applyLeaveModal">
                    Apply for Leave
                </button>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                             <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Reason</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $leave_applications = mysqli_query($conn, "SELECT * FROM leave_applications WHERE user_id = '$user_id'");
                                    while ($application = mysqli_fetch_assoc($leave_applications)): ?>
                                        <tr>
                                            <td><?php echo $application['leave_date']; ?></td>
                                            <td><?php echo $application['reason']; ?></td>
                                            <td><?php echo $application['leave_type']; ?></td>
                                            <td>
                                                <?php
                                                $status = $application['status'];
                                                if ($status == 'pending') {
                                                    echo '<label class="badge badge-danger">Pending</label>';
                                                } elseif ($status == 'rejected') {
                                                    echo '<label class="badge badge-warning">In progress</label>';
                                                } elseif ($status == 'accepted') {
                                                    echo '<label class="badge badge-info">Fixed</label>';
                                                } else {
                                                    echo $status;
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        </div>
        <div class="modal fade" id="applyLeaveModal" tabindex="-1" role="dialog" aria-labelledby="applyLeaveModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="applyLeaveModalLabel">Apply for Leave</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="employeeName">Employee Name</label>
                            <input type="text" class="form-control" id="employeeName" value="<?php echo $user_data ? $user_data['name'] : 'N/A'; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="employeeId">Employee ID</label>
                            <input type="text" class="form-control" id="employeeId" value="<?php echo $user_data ? $user_data['employee_id'] : 'N/A'; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="leave_date">Leave Date</label>
                            <input type="date" class="form-control" id="leave_date" name="leave_date" required>
                        </div>
                        <div class="form-group">
                            <label for="leave_type">Leave Type</label>
                            <select class="form-control" id="leave_type" name="leave_type" required>
                                <option value="sick">Sick Leave</option>
                                <option value="casual">Casual Leave</option>
                                <option value="unpaid">Unpaid Leave</option>
                                <option value="other">Other(Provide Reason)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reason">Reason for Leave</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        </div>
      <?php include './footer.php'; ?>
    </section>


  

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./dashboard.js"></script>
</body>
</html>
