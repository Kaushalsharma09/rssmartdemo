<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

include 'config.php';
date_default_timezone_set('Asia/Kolkata');

if (isset($_POST['logout'])) {
    // Unset all session variables
    $_SESSION = array();

    // Destroy the session
    session_destroy();

    // Redirect to the login page
    header("Location: index.php");
    exit();
}

if (isset($_POST['downloadReport'])) {
    $current_date = date('Y-m-d');
    $query = "SELECT time_logs.*, users.employee_name FROM time_logs JOIN users ON time_logs.user_id = users.emp_id WHERE date = '$current_date'";
    $result = mysqli_query($conn, $query);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="time_logs_'.$current_date.'.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('ID', 'Emp ID', 'Employee Name', 'Date', 'Time In', 'Time Out'));

    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array($row['id'], $row['user_id'], $row['employee_name'], $row['date'], $row['time_in'], $row['time_out']));
    }

    fclose($output);
    exit();
}

$query = "SELECT time_logs.*, users.employee_name FROM time_logs JOIN users ON time_logs.user_id = users.emp_id ORDER BY date DESC";
$result = mysqli_query($conn, $query);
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
</head>

<body>
    <?php include './adminSidebar.php'; ?>
    <section class="home-section">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <i class="bx bx-menu" style="font-size:30px;margin-right:2rem;"></i>
                <span class="navbar-brand text" href="#">ADMIN DASHBOARD</span>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <form method="POST" class="d-inline">
                                <button type="submit" name="logout" class="btn ms-3"
                                    id="logoutBtnEmployee">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container mt-5" style="min-height:80vh;">
            <div class="d-flex justify-content-between mb-3">
                <h3>Time Logs</h3>
                <form method="POST" class="d-inline">
                    <button type="submit" name="downloadReport" class="btn btn-secondary mb-3">Download Today's
                        Report</button>
                </form>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <?php if (mysqli_num_rows($result) > 0): ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Emp ID</th>
                                    <th>Employee Name</th>
                                    <th>Date</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($row['user_id']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['employee_name']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['date']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['time_in']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['time_out'] ?? 'N/A') ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="container">
                            <div class="row d-flex flex-column align-items-center">
                                <div>
                                    <img src="./uploads/empty.avif" width="300px" />
                                    <div>
                                        <span > NO data to show. Add tasks so that data can appear here.
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>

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