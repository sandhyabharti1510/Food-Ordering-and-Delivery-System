<?php
include 'db.php';

$name = $_POST['name'];
$rating = $_POST['rating'];
$message = $_POST['message'];

$stmt = $conn->prepare("INSERT INTO feedback (name,rating,message) VALUES (?,?,?)");
$stmt->bind_param("sis",$name,$rating,$message);

$stmt->execute();

header("Location: feedback.php?success=1");
exit();
?>