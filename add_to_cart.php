<?php
session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$name = $_POST['name'];
$price = (int)$_POST['price'];
$qty = (int)$_POST['qty'];

// ✅ Check if item already exists
$found = false;

foreach($_SESSION['cart'] as &$item){
    if($item['name'] == $name){
        $item['qty'] += $qty;
        $found = true;
        break;
    }
}

if(!$found){
    $_SESSION['cart'][] = [
        "name" => $name,
        "price" => $price,
        "qty" => $qty
    ];
}

header("Location: cart.php");
exit();
?>