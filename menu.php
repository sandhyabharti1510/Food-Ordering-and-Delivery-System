<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Menu - Hungry Adda</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
  <h2 class="text-center mb-4">Our Menu 🍽️</h2>

  <div class="row">

  <?php
  $result = $conn->query("SELECT * FROM food_items");

  while($row = $result->fetch_assoc()){
  ?>

    <div class="col-12 col-sm-6 col-md-3 mb-4">
      <div class="card text-center shadow">

        <img src="images/<?php echo $row['image']; ?>" class="card-img-top" height="180">

        <div class="card-body">
          <h5><?php echo $row['name']; ?></h5>
          <p class="text-muted"><?php echo $row['description']; ?></p>
          <h6>₹<?php echo $row['price']; ?></h6>

         <form action="add_to_cart.php" method="POST">

<input type="hidden" name="name" value="<?php echo $row['name']; ?>">
<input type="hidden" name="price" value="<?php echo $row['price']; ?>">


<button class="btn btn-primary w-100">
Add to Cart
</button>

</form>        </div>

      </div>
    </div>

  <?php } ?>

  </div>
</div>

<script>
// simple cart
function addToCart(id, name, price){
  alert(name + " added!");
}
</script>

</body>
</html>