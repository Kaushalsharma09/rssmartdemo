<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_id = $_POST['employee_id']; // Updated from 'username'
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE emp_id = '$employee_id'"; // Updated from 'username'
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && $password == $user['password']) {
        $_SESSION['user_id'] = $user['emp_id']; // Updated from 'id'
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }
    } else {
        $error = "Invalid login credentials.";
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
    <link rel="stylesheet" type="text/css" href="./css/form.css" />
</head>

<body>
    <div id="container" class="container">
        <div class="row row-full-height">
            <div class="col align-items-center flex-col sign-up"></div>
            <div class="col align-items-center flex-col sign-in">
                <div class="form-wrapper align-items-center">
                    <form class="form sign-in" id="loginForm" method="POST" action="">
                        <div class="input-group">
                            <i class="bx bxs-user"></i>
                            <input type="text" name="employee_id" placeholder="Employee ID" required />
                        </div>
                        <div class="input-group">
                            <i class="bx bxs-lock-alt"></i>
                            <input type="password" name="password" placeholder="Password" required />
                        </div>
                        <button type="submit">Sign in</button>
                        <p><b>Forgot password?</b></p>
                        <?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>
                    </form>
                </div>
            </div>
        </div>
        <div class="row content-row row-full-height">
            <div class="col align-items-center flex-col">
                <div class="text sign-in">
                    <h2>Welcome</h2>
                </div>
                <div class="img sign-in"></div>
            </div>
            <div class="col align-items-center flex-col">
                <div class="img sign-up"></div>
                <div class="text sign-up">
                    <h2>Join with us</h2>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script>
        let container = document.getElementById('container');
        console.log("script is running");

        toggle = () => {
            container.classList.toggle('sign-in')
            container.classList.toggle('sign-up')
        }

        setTimeout(() => {
            console.log(container);
            container.classList.add('sign-in')
        }, 200)
    </script>
</body>

</html>
