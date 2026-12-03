<?php
session_start();
$conn = mysqli_connect("localhost","root","","foodsite");

$email = $_POST['email'];
$password = $_POST['password'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($result) > 0){
    $_SESSION['user'] = $email;
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Invalid Login'); window.location='login.php';</script>";
}
?>