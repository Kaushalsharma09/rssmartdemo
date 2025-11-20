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

// Fetch daily task data with employee names
$query = "SELECT dt.*, u.employee_name FROM daily_tasks dt INNER JOIN users u ON dt.user_id = u.emp_id";
$result = $conn->query($query);
$tasks = $result->fetch_all(MYSQLI_ASSOC);

$profile_picture = isset($_SESSION['profile_picture']) ? $_SESSION['profile_picture'] : 'default.jpg';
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
        <div class="container mt-5" style="min-height:80vh;">
            <h4 class="mb-3">Daily Task Reports</h4>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
    <?php if (!empty($tasks)): ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Task Date</th>
                    <th>Task Description</th>
                    <th>Report</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['employee_name']) ?></td>
                        <td><?= htmlspecialchars($task['task_date']) ?></td>
                        <td><?= htmlspecialchars($task['task_description']) ?></td>
                        <td><?= $task['report'] ? htmlspecialchars($task['report']) : 'Not submitted yet' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
                        <div class="container">
                            <div class="row d-flex flex-column align-items-center">
                                <div>
                                    <img src="./uploads/empty.avif" width="300px" />
                                    <div>
                                        <span class="text"> NO data to show. Add tasks so that data can appear here. </span>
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
