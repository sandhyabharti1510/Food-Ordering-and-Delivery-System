<?php
$conn = new mysqli("localhost", "root", "", "foodsite");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>