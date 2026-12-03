<?php
$conn = mysqli_connect("localhost","root","","foodsite");

if(isset($_GET['id']) && isset($_GET['status'])){

    $id = (int)$_GET['id'];
    $status = $_GET['status'];

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
}

header("Location: admin_orders.php");
exit();
?>