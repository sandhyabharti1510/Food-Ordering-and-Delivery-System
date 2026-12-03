<?php
include 'db.php';

$chat_id = $_POST['chat_id'];
$message = $_POST['message'];

// optional: fetch user info
$user = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT name,email FROM contact_messages WHERE chat_id='$chat_id' LIMIT 1"));

$name  = $user['name'] ?? 'Admin';
$email = $user['email'] ?? '';

mysqli_query($conn, "INSERT INTO contact_messages 
(name,email,message,status,chat_id,sender)
VALUES ('$name','$email','$message','Read','$chat_id','admin')");

header("Location: reply.php?chat_id=$chat_id");
exit;
?>