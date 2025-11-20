<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

include 'config.php';

// Handle logout
if (isset($_POST['logout'])) {
    // Unset all of the session variables
    $_SESSION = array();

    // Destroy the session.
    session_destroy();

    // Redirect to the login page or any other page after logout
    header("Location: index.php");
    exit();
}

// Handle removing employee
if (isset($_POST['remove_employee'])) {
    $emp_id = $_POST['emp_id'];
    $remove_employee_query = "DELETE FROM users WHERE emp_id = ?";
    $stmt = mysqli_prepare($conn, $remove_employee_query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $emp_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }
}

// Handle adding new employee
if (isset($_POST['add_employee'])) {
    $emp_id = $_POST['emp_id'];
    $employee_name = $_POST['employee_name'];
    $password = $_POST['password']; // Do not hash the password
    $role = $_POST['role'];
    $profile_picture = null;

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $profile_picture = $target_file;
        } else {
            echo "Error uploading file.";
        }
    }

    $add_employee_query = "INSERT INTO users (emp_id, employee_name, password, role, profile_picture) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $add_employee_query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $emp_id, $employee_name, $password, $role, $profile_picture);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }
}

// Fetch employee list
$employees = [];
$employee_query = "SELECT emp_id, employee_name, role, profile_picture FROM users";
$result = mysqli_query($conn, $employee_query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $employees[] = $row;
    }
} else {
    echo "Error fetching employees: " . mysqli_error($conn);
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
            <div class="d-flex mb-3" style="justify-content:space-between" > 
                <h3 class="mb-3">Employee List</h3>
                <button class="btn btn-secondary mb-3" style="font-size:15px" data-toggle="modal" data-target="#addEmployeeModal">Add Employee</button>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Profile Picture</th>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Role</th>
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
                    <td><?= htmlspecialchars($employee['role']) ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="emp_id" value="<?= htmlspecialchars($employee['emp_id']) ?>">
                            <button type="submit" name="remove_employee" class="btn badge badge-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
</div>

        </div>
        <?php include './footer.php'; ?>
    </section>

    <!-- Modal for Adding Employee -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEmployeeModalLabel">Add New Employee</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="emp_id">Employee ID</label>
                            <input type="text" class="form-control" id="emp_id" name="emp_id" required>
                        </div>
                        <div class="form-group">
                            <label for="employee_name">Employee Name</label>
                            <input type="text" class="form-control" id="employee_name" name="employee_name" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="employee">Employee</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="profile_picture">Profile Picture (optional)</label>
                            <input type="file" class="form-control-file" id="profile_picture" name="profile_picture">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="add_employee" class="btn btn-primary">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./dashboard.js"></script>
</body>
</html>
