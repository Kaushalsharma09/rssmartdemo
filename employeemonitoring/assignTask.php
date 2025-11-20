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

if (isset($_POST['assign_task'])) {
    $user_id = $_POST['user_id'];
    $task_date = $_POST['task_date'];
    $task_description = $_POST['task_description'];

    // Insert task into the database
    $stmt = $conn->prepare("INSERT INTO daily_tasks (user_id, task_date, task_description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user_id, $task_date, $task_description);
    $stmt->execute();
    $stmt->close();

    header("Location: assignTask.php");
    exit();
}

// Fetch all employees
$result = $conn->query("SELECT * FROM users");
$employees = $result->fetch_all(MYSQLI_ASSOC);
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
        <div class="container mt-5" style="min-height:80vh;" >
            <h3 class="mt-3 mb-3">Employee List</h3>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Profile Picture</th>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td>
                        <?php if ($employee['profile_picture']): ?>
                            <img src="<?= htmlspecialchars($employee['profile_picture']) ?>" alt="Profile Picture" width="50">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($employee['emp_id']) ?></td>
                    <td><?= htmlspecialchars($employee['employee_name']) ?></td>
                    <td>
                        <button class="badge badge-dark" data-toggle="modal" data-target="#assignTaskModal" 
                                data-empid="<?= htmlspecialchars($employee['emp_id']) ?>"
                                data-empname="<?= htmlspecialchars($employee['employee_name']) ?>">
                            Assign Task
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Assign Task Modal -->
<div class="modal fade" id="assignTaskModal" tabindex="-1" role="dialog" aria-labelledby="assignTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignTaskModalLabel">Assign Task to <span id="modal-empname"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="assignTaskForm" method="POST">
                    <div class="form-group">
                        <label for="modalEmpId">Employee ID</label>
                        <input type="text" class="form-control" id="modalEmpId" name="user_id" readonly>
                    </div>
                    <div class="form-group">
                        <label for="modalEmpName">Employee Name</label>
                        <input type="text" class="form-control" id="modalEmpName" readonly>
                    </div>
                    <div class="form-group">
                        <label for="task_date">Task Date</label>
                        <input type="date" class="form-control" id="task_date" name="task_date" required>
                    </div>
                    <div class="form-group">
                        <label for="task_description">Task Description</label>
                        <textarea class="form-control" id="task_description" name="task_description" rows="4" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="assign_task" class="btn btn-primary">Assign Task</button>
                    </div>
                </form>
            </div>
        </div>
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
    <script>
        $('#assignTaskModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var empId = button.data('empid');
            var empName = button.data('empname');

            var modal = $(this);
            modal.find('#modalEmpId').val(empId);
            modal.find('#modalEmpName').val(empName);
            modal.find('#modal-empname').text(empName);
        });
    </script>
</body>
</html>
