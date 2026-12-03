<?php
session_start();

$conn = mysqli_connect("localhost","root","","foodsite");

if(!$conn){
    die("Connection Failed");
}

if(isset($_POST['email']) && isset($_POST['password'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = mysqli_query($conn,"SELECT * FROM admin WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($sql) > 0){

        $_SESSION["admin"] = $email;

        header("Location: admin_dashboard.php");
        exit();

    } else {
        echo "<script>alert('Invalid Admin Login'); window.location='adminlogin.html';</script>";
    }
}
?>