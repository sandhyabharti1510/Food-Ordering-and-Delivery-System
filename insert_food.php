<?php
include 'db.php';

// Get form data
$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];
$description = $_POST['description'];

// Image upload
$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

// Move image to folder
move_uploaded_file($tmp, "images/" . $image);

// Insert into database
$stmt = $conn->prepare("INSERT INTO food_items (food_name, price, category, description, image) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sdsss", $name, $price, $category, $description, $image);

$stmt->execute();

header("Location: view_food.php?success=1");
exit();
?>