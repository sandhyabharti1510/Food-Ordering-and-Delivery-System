<?php
session_start();
include 'db.php';

$email = $_SESSION['customer_email'] ?? '';
$name  = $_POST['name'] ?? 'User';
$message = $_POST['message'] ?? '';

// create chat if first time
if(!isset($_SESSION['chat_id'])){
    $_SESSION['chat_id'] = time();
}

$chat_id = $_SESSION['chat_id'];

// INSERT MESSAGE (ADD sender)
mysqli_query($conn, "INSERT INTO contact_messages 
(name,email,message,status,chat_id,sender)
VALUES ('$name','$email','$message','Unread','$chat_id','user')");

header("Location: contact.php");
exit;
?>