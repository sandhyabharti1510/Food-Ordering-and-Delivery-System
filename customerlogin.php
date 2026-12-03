<?php
session_start();

$conn = mysqli_connect("localhost","root","","foodsite");

if(!$conn){
    die("Connection Failed");
}

if(isset($_POST['email']) && isset($_POST['password'])){

    $email = $_POST['email'];       // ✅ FIXED
    $password = $_POST['password']; // ✅ FIXED

    $sql = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($sql) > 0){

        $row = mysqli_fetch_assoc($sql);

        $_SESSION["customer_email"] = $row['email'];
        $_SESSION["customer_name"]  = $row['name'];

        header("Location: customer_dashboard.php");
        exit();

    } else {
        echo "<script>alert('Invalid Login'); window.location='customerlogin.html';</script>";
    }

} else {
    echo "Invalid Request";
}
?>