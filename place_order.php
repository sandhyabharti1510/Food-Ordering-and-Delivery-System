<?php
session_start();

$conn = mysqli_connect("localhost","root","","foodsite");

if(!$conn){
    die("Connection Failed");
}

// ✅ CHECK LOGIN
if(!isset($_SESSION['customer_email'])){
    die("Login required");
}

$email = $_SESSION['customer_email'];

// ✅ CHECK CART
if(!empty($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $item){

        $food_name = $item['name'];
        $price = (int)$item['price'];
        $qty = (int)$item['qty'];

        mysqli_query($conn, "
        INSERT INTO orders (email, food_name, price, quantity, status)
        VALUES ('$email','$food_name','$price','$qty','Pending')
        ");
    }

    // ✅ CLEAR CART
    unset($_SESSION['cart']);

    // ✅ REDIRECT (CORRECT WAY)
    header("Location: customer_dashboard.php?order=success&payment=done");
    exit();

} else {
    echo "Cart is empty";
}
?>