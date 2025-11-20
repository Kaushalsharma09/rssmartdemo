<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employee') {
    header("Location: index.php");
    exit;
}
include './config.php';

$user_id = $_SESSION['user_id'];
$profile_picture = '';

// Handle logout
if (isset($_POST['logout'])) {
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
    exit();
}
// Fetch current user's profile picture
$query = "SELECT profile_picture FROM users WHERE emp_id = '$user_id'"; // Updated from 'id'
$result = mysqli_query($conn, $query);
if ($result) {
    $user = mysqli_fetch_assoc($result);
    $profile_picture = $user['profile_picture'];
    if (empty($profile_picture)) {
        $profile_picture = '../uploads/images.png'; // Default placeholder image
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['profile_picture'])) {
    $profile_picture = $_FILES['profile_picture']['name'];
    $target_dir = "./uploads/";
    $target_file = $target_dir . basename($profile_picture);

    if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
        $query = "UPDATE users SET profile_picture = '$target_file' WHERE emp_id = '$user_id'"; // Updated from 'id'
        if (mysqli_query($conn, $query)) {
            $message = "Profile picture updated.";
            // Update session picture path after successful update
            $profile_picture = $target_file;
        } else {
            $error = "Failed to update profile picture in database.";
        }
    } else {
        $error = "Failed to upload picture.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Upload Profile Picture</title>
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
    .wrapper{
    width: 500px;
    height: 300px;
    border-radius:10px;
     box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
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
<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="wrapper">
        <?php if (isset($message)) { echo "<div class='alert alert-success'>$message</div>"; } ?>
        <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
        <div class="avatar-upload d-flex flex-column align-items-center">
            <div class="avatar-preview" id="avatarPreview">
                <img src="<?php echo $profile_picture ? $profile_picture : 'https://via.placeholder.com/200'; ?>"
                    alt="Avatar" id="avatarImage" width="200px" height="200px" />
            </div>
            <form method="POST" enctype="multipart/form-data" class="d-flex align-items-center">
                <div class="form-group mb-0 mr-3">
                    <label for="avatarInput" class="btn">
                        <i class="fas fa-upload mr-2"></i> Upload
                    </label>
                    <input type="file" name="profile_picture" id="avatarInput" accept="image/*" class="d-none" />
                </div>
                <button type="submit" class="btn" id="logoutBtnEmployee">Save</button>
            </form>
            <div class="upload-text">Upload your photo here</div>
        </div>
    </div>
</div>
 <?php include './footer.php'; ?>
    </section>
   

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script src="./dashboard.js"> </script>
</body>

</html>