<?php
session_start();

$id = $_GET['id'];
$action = $_GET['action'];

if(isset($_SESSION['cart'][$id])){

if($action == "increase"){
    $_SESSION['cart'][$id]['qty']++;
}

if($action == "decrease"){
    $_SESSION['cart'][$id]['qty']--;

    if($_SESSION['cart'][$id]['qty'] <= 0){
        unset($_SESSION['cart'][$id]);
    }
}

}

header("Location: customer_dashboard.php");
exit();
?>