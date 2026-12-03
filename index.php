<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>HungryAdda</title>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg, #ff512f, #f09819);
}

/* LOGO */
.logo-text {
    font-family: 'Pacifico', cursive;
    font-size: 26px;
}
.hungry { color: red; }
.adda { color: #00e676; }
.tagline { color: yellow; font-size: 12px; }

/* CAROUSEL */
.carousel-item img {
    height: 300px;
    width: 100%;
    object-fit: cover;
}
.carousel-caption {
    top: 50%;
    transform: translateY(-50%);
}
.carousel-caption h1 {
    font-size: 80px;
    font-weight: 800;
}
.carousel-caption p {
    font-size: 28px;
}

/* FOOD CARD */
.food-card {
    border: none;
    border-radius: 12px;
}
.food-card img {
    height: 180px;
    object-fit: cover;
}

/* MENU */
.menu-title {
    font-weight: 800;
    font-size: 28px;
}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand d-flex align-items-center" href="#">
<img src="logo.jpg" width="45" class="me-2">
<div>
<div class="logo-text">
<span class="hungry">Hungry</span><span class="adda">Adda</span>
</div>
<small class="tagline">Swad ka Adda</small>
</div>
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto align-items-center">
<li class="nav-item"><a class="nav-link" href="hungryadda.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="register.html">Register</a></li>
<li class="nav-item"><a class="nav-link" href="loginportal.html">Login</a></li>
<li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
<li class="nav-item"><a class="nav-link" href="services.html">Service</a></li>
</ul>

<!-- NAVBAR SEARCH -->
<form class="d-flex ms-3">
<input type="text" id="navbarSearch" class="form-control" placeholder="🔍 Search food...">
</form>

</div>
</div>
</nav>

<!-- ================= CAROUSEL ================= -->
<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">

 <div class="carousel-inner"> 
<div class="carousel-item active">
 <img src="pizza.jpg">
 <div class="carousel-caption text-center text-white">
 <h1 class="logo-text">
 <span class="hungry">Hungry</span><span class="adda">Adda</span> </h1>
 <b><p>🍽️ Taste the Magic • Feel the Flavor</p></b> 
<button class="btn btn-danger">Order Now</button> 
</div> 
</div> 

 <div class="carousel-item">
 <img src="https://images.unsplash.com/photo-1550547660-d9450f859349"> 
<div class="carousel-caption text-white text-center">
 <h1>Burgers 🍔</h1><p>Fresh & Juicy</p> 
<button class="btn btn-danger">Explore</button> 
</div>
 </div>

 <div class="carousel-item">
 <img src="https://images.unsplash.com/photo-1589302168068-964664d93dc0"> 
<div class="carousel-caption text-white text-center"> 
<h1>Indian Meals 🍛</h1> <p>Ghar Jaisa Swad</p> 
<button class="btn btn-danger">Order Now</button>
 </div>
 </div>

<div class="carousel-item">
  <img src="donuts.jpg" class="d-block w-100">

  <div class="carousel-caption text-center text-white">
    <h1 class="fw-bold">Cakes & Pastries 🎂</h1>
    <p class="fs-5">Fresh • Creamy • Delicious</p>
    <a href="?category=Sweets" class="btn btn-warning">Order Now</a>
  </div>
</div>


<div class="carousel-item">
  <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187" class="d-block w-100">
  
  <div class="carousel-caption text-center text-white">
    <h1 class="fw-bold">Sweet Desserts 🍰</h1>
    <p class="fs-5">Delight in Every Bite</p>
    <a href="#menu" class="btn btn-warning">Order Sweets</a>
  </div>
</div>
</div>



 <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev"> 
<span class="carousel-control-prev-icon"></span> </button>
 <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next"> <span class="carousel-control-next-icon"></span> </button> </div>
<!-- ================= MENU ================= -->
<div class="container mt-5">

<h3 class="text-center menu-title">🍽️ Menu</h3>

<!-- PAGE SEARCH -->
<div class="text-center my-3">
<input type="text" id="pageSearch" class="form-control w-50 mx-auto" placeholder="🔍 Search food...">
</div>

<!-- FILTER -->
<div class="text-center mb-3">
<a href="?" class="btn btn-warning btn-sm">All</a>
<a href="?category=Snacks" class="btn btn-light btn-sm">Snacks</a>
<a href="?category=Fast Food" class="btn btn-light btn-sm">Fast Food</a>
<a href="?category=Sweets" class="btn btn-light btn-sm">Sweets</a>
</div>

<div class="row g-4">

<?php
$sql = "SELECT * FROM food_items";

if (isset($_GET['category']) && $_GET['category'] != "") {
    $cat = mysqli_real_escape_string($conn, $_GET['category']);
    $sql = "SELECT * FROM food_items WHERE category='$cat'";
}

$result = mysqli_query($conn, $sql);

while ($food = mysqli_fetch_assoc($result)) {
?>

<!-- MENU ITEM -->
<div class="col-lg-3 col-md-4 col-sm-6 menu-item">

    <div class="card food-card shadow-sm">

        <img src="images/<?php echo $food['image']; ?>">

        <div class="card-body text-center d-flex flex-column">

            <h5 class="fw-bold"><?php echo $food['food_name']; ?></h5>
            <p class="text-danger fw-bold">₹<?php echo $food['price']; ?></p>

            <form action="add_to_cart.php" method="POST" class="mt-auto">

                <input type="hidden" name="name" value="<?php echo $food['food_name']; ?>">
                <input type="hidden" name="price" value="<?php echo $food['price']; ?>">

                <input type="number" name="qty" value="1" class="form-control mb-2 text-center">

                <button class="btn btn-warning w-100">Add to cart</button>

            </form>

        </div>
    </div>

</div>

<?php } ?>

</div>
</div>


<div class="container mt-5">

<h3 class="text-center mb-4">⭐ Customer Reviews</h3>

<div class="row">

<?php
$reviews = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC LIMIT 6");

while($rev = mysqli_fetch_assoc($reviews)){
?>

<div class="col-md-4 mb-3">
<div class="card shadow-sm p-3">

<h6><?php echo $rev['name']; ?></h6>

<div>
<?php
for($i=1; $i<=5; $i++){
    echo ($i <= $rev['rating']) ? "⭐" : "☆";
}
?>
</div>

<p class="mt-2"><?php echo $rev['message']; ?></p>

</div>
</div>

<?php } ?>

</div>
</div>
<!-- ================= SCRIPT ================= -->
<script>
window.onload = function () {

    const navbarSearch = document.getElementById("navbarSearch");
    const pageSearch = document.getElementById("pageSearch");
    const items = document.querySelectorAll(".menu-item");

    if (!navbarSearch || !pageSearch) {
        console.log("Search inputs not found!");
        return;
    }

    function filterMenu(value) {
        value = value.toLowerCase();

        items.forEach(item => {
            let text = item.innerText.toLowerCase();
            item.style.display = text.includes(value) ? "" : "none";
        });
    }

    navbarSearch.addEventListener("input", function () {
        pageSearch.value = this.value;
        filterMenu(this.value);
    });

    pageSearch.addEventListener("input", function () {
        navbarSearch.value = this.value;
        filterMenu(this.value);
    });

};
</script>


<!-- ================= FOOTER ================= -->
<footer class="bg-warning text-white mt-5 pt-5 pb-3">

<div class="container">

<div class="row">

<!-- Brand -->
<div class="col-md-4 mb-3">
<h4 class="logo-text">
<span class="hungry">Hungry</span><span class="adda">Adda</span>
</h4>
<p>Swad ka Adda – Taste that brings happiness 🍽️</p>
</div>

<!-- Links -->
<div class="col-md-4 mb-3">
<h5>Quick Links</h5>
<ul class="list-unstyled">
<li><a href="#" class="text-white text-decoration-none">Home</a></li>
<li><a href="#" class="text-white text-decoration-none">Menu</a></li>
<li><a href="#" class="text-white text-decoration-none">About</a></li>
<li><a href="#" class="text-white text-decoration-none">Contact</a></li>
</ul>
</div>

<!-- Contact -->
<div class="col-md-4 mb-3">
<h5>Contact</h5>
<p>📞 +91 9876543210</p>
<p>📧 hungryadda@gmail.com</p>
<p>📍 India</p>
</div>

</div>

<hr class="border-light">

<div class="text-center">
<p class="mb-0">© 2026 HungryAdda | All Rights Reserved</p>
</div>

</div>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>