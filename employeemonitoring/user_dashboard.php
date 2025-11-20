<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
    header("Location: index.php");
    exit;
}

include 'config.php';
date_default_timezone_set('Asia/Kolkata');
if (isset($_POST['logout'])) {
    // Unset all of the session variables
    $_SESSION = array();

    // Destroy the session.
    session_destroy();

    // Redirect to the login page or any other page after logout
    header("Location: index.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$today_date = date('Y-m-d');

// Check if the user has clocked in today
$clocked_in = false;
$time_in_query = "SELECT * FROM time_logs WHERE user_id = ? AND date = ? AND time_out IS NULL";
$stmt = mysqli_prepare($conn, $time_in_query);
mysqli_stmt_bind_param($stmt, "ss", $user_id, $today_date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if ($result && mysqli_num_rows($result) > 0) {
    $clocked_in = true;
}
mysqli_stmt_close($stmt);

// Fetch today's tasks for the user
$tasks = [];
if ($clocked_in) {
    $tasks_query = "SELECT * FROM daily_tasks WHERE user_id = ? AND task_date = ?";
    $stmt = mysqli_prepare($conn, $tasks_query);
    mysqli_stmt_bind_param($stmt, "ss", $user_id, $today_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $tasks[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// Handle clock-in
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clock_in'])) {
    // Check if there is already a clock-in record without a corresponding clock-out for today
    $existing_clock_in_query = "SELECT id FROM time_logs WHERE user_id = ? AND date = ? AND time_out IS NULL";
    $stmt = mysqli_prepare($conn, $existing_clock_in_query);
    mysqli_stmt_bind_param($stmt, "ss", $user_id, $today_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
        $clock_in_error = "You have already clocked in for today.";
    } else {
        // Check if there is already a clock-in record for today
        $existing_clock_in_query = "SELECT id FROM time_logs WHERE user_id = ? AND date = ?";
        $stmt = mysqli_prepare($conn, $existing_clock_in_query);
        mysqli_stmt_bind_param($stmt, "ss", $user_id, $today_date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $clock_in_error = "You have already clocked in and out for today.";
        } else {
            // Insert clock-in record
            $time_in = date('H:i:s');
            $clock_in_query = "INSERT INTO time_logs (user_id, date, time_in) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $clock_in_query);
            mysqli_stmt_bind_param($stmt, "sss", $user_id, $today_date, $time_in);
            $success = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($success) {
                $clocked_in = true;
                // Refresh the page to update the state
                header("Location: ".$_SERVER['PHP_SELF']);
                exit;
            } else {
                $clock_in_error = "Failed to clock in: " . htmlspecialchars(mysqli_error($conn));
            }
        }
    }
}


// Handle clock-out
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clock_out'])) {
    // Check if there is already a clock-out record for today
    $existing_clock_out_query = "SELECT id FROM time_logs WHERE user_id = ? AND date = ? AND time_out IS NOT NULL";
    $stmt = mysqli_prepare($conn, $existing_clock_out_query);
    mysqli_stmt_bind_param($stmt, "ss", $user_id, $today_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
        $clock_out_error = "You have already clocked out for today.";
    } else {
        // Update clock-out record
        $time_out = date('H:i:s');
        $clock_out_query = "UPDATE time_logs SET time_out = ? WHERE user_id = ? AND date = ? AND time_out IS NULL";
        $stmt = mysqli_prepare($conn, $clock_out_query);
        mysqli_stmt_bind_param($stmt, "sss", $time_out, $user_id, $today_date);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($success) {
            $clocked_in = false;
            // Refresh the page to update the state
            header("Location: ".$_SERVER['PHP_SELF']);
            exit;
        } else {
            $clock_out_error = "Failed to clock out: " . htmlspecialchars(mysqli_error($conn));
        }
    }
}

// Fetch notifications
$notifications = [];
$query = "SELECT message, created_at FROM notifications ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $notifications[] = $row;
}

// Handle report submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $task_id = $_POST['task_id'];
    $report = $_POST['report'];

    $report_query = "UPDATE daily_tasks SET report = ? WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $report_query);
    if ($stmt === false) {
        die('Error preparing the statement: ' . htmlspecialchars(mysqli_error($conn)));
    }
    mysqli_stmt_bind_param($stmt, "sss", $report, $task_id, $user_id);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($success) {
        $message = "Report submitted successfully.";
    } else {
        $report_error = "Failed to submit report: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Employee Monitoring</title>
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./css/dashboard.css" />
    <link rel="stylesheet" href="./css/footer.css" />
    <style>
        .notification-dropdown {
            max-height: 300px;
            overflow-y: auto;
            width: 300px;
        }

        .notification-dropdown .dropdown-item {
            white-space: normal;
            word-wrap: break-word;
            font-size: 14px;
        }
        .dashboard_img_container{
  width: 500px;
  margin-bottom:1rem;
}
.dashboard_img{
  width: 100%;
  object-fit: cover;
}
    .wrapper{
    width: 800px;
    border-radius:10px;
     box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
     padding:2rem;
     margin-bottom:4rem;
     display:flex;
     flex-direction:column;
     justify-content:center;
     align-items:center;

    }
      
    </style>
</head>

<body>
    <?php include './sidebar.php'; ?>

    <section class="home-section">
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
                        <div class="dropdown">
                            <button class="btn dropdown-toggle" type="button" id="notificationDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-bell notification-icon"></i>
                            </button>
                            <ul class="dropdown-menu notification-dropdown" aria-labelledby="notificationDropdown">
                                <?php if (empty($notifications)) : ?>
                                <li class="dropdown-item">No new notifications</li>
                                <?php else : ?>
                                <?php foreach ($notifications as $notification) : ?>
                                <li class="dropdown-item">
                                    <?php echo htmlspecialchars($notification['message']); ?>
                                </li>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <form method="POST" class="d-inline">
                            <button type="submit" name="logout" class="btn ms-3" id="logoutBtnEmployee">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
        <div class="container mt-4">
            <?php if (!$clocked_in) : ?>
                <div class="d-flex flex-column justify-content-center align-items-center" style="min-height:90vh; padding-inline:4rem;">
                    <!-- Clock-in section -->
                    <div class="wrapper">
                                            <?php if (isset($clock_in_error)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $clock_in_error; ?>
                        </div>
                    <?php endif; ?>
                    <div class="dashboard_img_container">
                        <img src="./uploads/welcome-ezgif.com-gif-maker.gif" class="dashboard_img" />
                    </div>
                    <p>Welcome home! Your presence and efforts make this place special. As you settle in today, remember that every moment contributes to our shared comfort and happiness. Let's make today another step towards a wonderful life together</p>
                    <form method="POST">
                        <button type="submit" name="clock_in" id="clockInBtn">Clock In</button>
                    </form>
                    <div>
                </div>
            <?php else : ?>
                <div class="d-flex flex-column justify-content-center align-items-center " style="min-height:90vh;">
                    <!-- Clock-out and tasks section -->
                    <div class="wrapper">
                                            <?php if (isset($clock_out_error)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $clock_out_error; ?>
                        </div>
                    <?php endif; ?>
                    <h3>Today's Tasks</h3>
                    <?php if (empty($tasks)) : ?>
                        <p>No tasks for today.</p>
                    <?php else : ?>
                        <ul class="list-group">
                            <?php foreach ($tasks as $task) : ?>
                                <li class="list-group-item">
                                    <p><?php echo htmlspecialchars($task['task_description']); ?></p>
                                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#reportModal" data-task-id="<?php echo $task['id']; ?>">Submit Report</button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <form method="POST">
                        <button type="submit" name="clock_out" class="btn btn-danger mt-3">Clock Out</button>
                    </form>
            </div>
                </div>
            <?php endif; ?>
        </div>
        <?php include './footer.php'; ?>
    </section>

    <!-- Submit Report Modal -->
    <div class="modal fade" id="reportModal" tabindex="-1" role="dialog" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportModalLabel">Submit Report</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="task_id" id="task_id">
                        <div class="form-group">
                            <label for="report">Report</label>
                            <textarea class="form-control" id="report" name="report" rows="3" required></textarea>
                        </div>
                        <button type="submit" name="submit_report" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script src="./dashboard.js"> </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var reportModal = document.getElementById('reportModal');
            reportModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var taskId = button.getAttribute('data-task-id');
                var modalTaskIdInput = reportModal.querySelector('#task_id');
                modalTaskIdInput.value = taskId;
            });
        });
    </script>
</body>

</html>
