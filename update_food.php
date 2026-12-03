<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];

$image = $_FILES['image']['name'];

if($image){
    move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image);

    $sql = "UPDATE food_items SET name=?, price=?, category=?, image=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdssi", $name, $price, $category, $image, $id);
} else {
    $sql = "UPDATE food_items SET name=?, price=?, category=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdsi", $name, $price, $category, $id);
}

$stmt->execute();

header("Location: admin_dashboard.php");
?>