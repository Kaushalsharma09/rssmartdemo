<?php
$servername = "localhost";
$username = "mrspdeve_abhinav";
$password = "Rssmarthut@123";
$database = "mrspdeve_rss";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>