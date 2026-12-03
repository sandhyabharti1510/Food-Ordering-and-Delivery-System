<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM food_items WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form action="update_food.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control mb-2">

<input type="number" name="price" value="<?php echo $row['price']; ?>" class="form-control mb-2">

<input type="text" name="category" value="<?php echo $row['category']; ?>" class="form-control mb-2">

<input type="file" name="image" class="form-control mb-2">

<button class="btn btn-primary">Update</button>

</form>