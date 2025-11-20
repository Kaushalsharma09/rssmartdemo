<?php
$user_id = $_SESSION['user_id'];
$profile_picture = './uploads/images.png';

// Fetch current user's profile picture
$query = "SELECT profile_picture FROM users WHERE emp_id = '$user_id'";
$result = mysqli_query($conn, $query);
if ($result) {
    $user = mysqli_fetch_assoc($result);
    $profile_picture = $user['profile_picture'];
    if (empty($profile_picture)) {
        $profile_picture = './uploads/images.png'; // Default placeholder image
    }
}
?>

<div class="sidebar close">
    <div class="logo-details">
        <span class="logo_name">RS Smart Hut</span>
    </div>
    <ul class="nav-links">
        <li class="profile_img_container">
            <a href="#">
                <img class="link_name profile_img" src="<?php echo $profile_picture; ?>" width="80px" height="80px" />
            </a>
        </li>
        <li>
            <a href="./user_dashboard.php">
                <i class="bx bx-grid-alt"></i>
                <span class="link_name">Dashboard</span>
            </a>
            <ul class="sub-menu blank">
                <li><a class="link_name" href="#">Dashboard</a></li>
            </ul>
        </li>
        <li>
            <a href="./upload_profile.php">
                <i class="fas fa-upload"></i>
                <span class="link_name">Upload Photo</span>
            </a>
            <ul class="sub-menu blank">
                <li><a class="link_name" href="#">Upload Photo</a></li>
            </ul>
        </li>
        <li>
            <a href="./apply_leave.php">
                <i class="fas fa-calendar-check"></i>
                <span class="link_name">Apply For Leave</span>
            </a>
            <ul class="sub-menu blank">
                <li><a class="link_name" href="#">Apply For Leave</a></li>
            </ul>
        </li>
        <li>
            <div class="iocn-link">
                <a href="./chat_admin.php">
                   <i class="fas fa-comments"></i>
                    <span class="link_name">Chat With Admin</span>
                </a>
            </div>
                        <ul class="sub-menu blank">
                <li><a class="link_name" href="#">Chat Admin</a></li>
            </ul>
        </li>
    </ul>
</div>
