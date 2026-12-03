<?php
session_start();

// ✅ CHECK LOGIN
if (!isset($_SESSION['customer_email'])) {
    header("Location: customerlogin.html");
    exit();
}

// ✅ DB CONNECTION
include 'db.php';

$email = $_SESSION['customer_email'];

// ✅ NOTIFICATION COUNT
$count = 0;
$notify = mysqli_query($conn, "
    SELECT id 
    FROM contact_messages 
    WHERE email='$email' 
    AND reply!='' 
    AND is_read=0
");

if ($notify) {
    $count = mysqli_num_rows($notify);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Dashboard - Hungry Adda</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

<style>
body { background: #f8f9fa; }

.navbar {
    background: linear-gradient(90deg, #ff512f, #f09819);
}

.logo-text {
    font-family: 'Pacifico', cursive;
    font-size: 22px;
}

.hungry { color: orange; }
.adda { color: #00ff9c; }

.menu-title {
    font-weight: 800;
    font-size: 26px;
}

.food-card img {
    height: 180px;
    object-fit: cover;
}

#searchBox {
    max-width: 400px;
    margin: auto;
}

.cart-anim {
    animation: pop 0.3s ease;
}

@keyframes pop {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.orders-title {
    font-weight: 800;
    color: #ff512f;
}

.theme-table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

.theme-table th {
    background: linear-gradient(90deg, #ff512f, #f09819);
    color: white;
    border: none !important;
}

.theme-table td {
    background: #fff8f5;
    border-color: #ffd6c7 !important;
}

.theme-table tr:hover td {
    background: #ffe1d6;
}#successCard{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.card-box{
    background: white;
    padding: 30px;
    border-radius: 15px;
    width: 320px;
    animation: popUp 0.4s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.tick{
    font-size: 40px;
    color: #28a745;
}

@keyframes popUp{
    from{
        transform: scale(0.7);
        opacity: 0;
    }
    to{
        transform: scale(1);
        opacity: 1;
    }
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark navbar-expand-lg">
<div class="container">

<!-- LOGO -->
<a class="navbar-brand d-flex align-items-center">
<img src="logo.jpg" width="45" class="me-2">

<div>
<div class="logo-text">
<span class="hungry">Hungry</span>
<span class="adda">Adda</span>
</div>
<small style="color:yellow;">Swad ka Adda</small>
</div>
</a>
<?php if(isset($_GET['order']) && isset($_GET['payment'])){ ?>

<div id="successCard">
    <div class="card-box text-center">

        <div class="tick">✔</div>

        <h4 class="mt-2 text-success">Payment Successful</h4>

        <p class="mb-1 fw-bold">Order Placed</p>
        <small class="text-muted">Waiting for Admin Approval</small>

    </div>
</div>

<?php } ?>
<!-- MENU -->
<div class="ms-auto">

<a href="#menu" class="btn btn-light btn-sm me-2">Menu</a>

<a href="#orders" class="btn btn-light btn-sm me-2">My Orders</a>

<a href="cart.php" class="btn btn-warning btn-sm me-2">Cart</a>

<!-- 🔔 SUPPORT WITH NOTIFICATION -->
<a href="contact.php" class="btn btn-light btn-sm position-relative me-2">
💬 Support

<?php if($count > 0){ ?>
<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
<?php echo $count; ?>
</span>
<?php } ?>

</a>

<a href="feedback.php" class="btn btn-light btn-sm me-2">⭐ Review</a>

<a href="loginportal.html" class="btn btn-dark btn-sm">Logout</a>

</div>

</div>
</nav>

<!-- 🎁 OFFER SLIDER -->
<div id="offerCarousel" class="carousel slide mt-2" data-bs-ride="carousel">

<div class="carousel-inner">

<!-- Slide 1 -->
<div class="carousel-item active">
<img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092"
class="d-block w-100" style="height:280px; object-fit:cover;">
<div class="carousel-caption">
<h3>🔥 20% OFF on First Order</h3>
<p>Use code: HUNGRY20</p>
</div>
</div>

<!-- Slide 2 -->
<div class="carousel-item">
<img src="https://images.unsplash.com/photo-1550547660-d9450f859349"
class="d-block w-100" style="height:280px; object-fit:cover;">
<div class="carousel-caption">
<h3>🍔 Combo Meal Offer</h3>
<p>Burger + Fries + Drink</p>
</div>
</div>

<!-- Slide 3 -->
<div class="carousel-item">
<img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c"
class="d-block w-100" style="height:280px; object-fit:cover;">
<div class="carousel-caption">
<h3>🚚 Free Delivery</h3>
<p>On orders above ₹199</p>
</div>
</div>

</div>

<!-- Controls -->
<button class="carousel-control-prev" type="button" data-bs-target="#offerCarousel" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#offerCarousel" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>



<!-- MENU -->
<div id="menu" class="container mt-4">

<h3 class="text-center menu-title">🍽️ Menu</h3>

<!-- SEARCH -->
<div class="text-center my-3">
<input type="text" id="searchBox" class="form-control" placeholder="🔍 Search food...">
</div>

<!-- FILTER -->
<div class="text-center mb-3">

<a href="customer_dashboard.php" class="btn btn-warning btn-sm">All</a>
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

<div class="col-lg-3 col-md-4 col-sm-6 food-item">

    <div class="card food-card shadow-sm">

        <img src="images/<?php echo $food['image']; ?>">

        <div class="card-body text-center d-flex flex-column">

            <h5 class="fw-bold"><?php echo $food['food_name']; ?></h5>

            <p class="text-danger fw-bold">₹<?php echo $food['price']; ?></p>

            
            <form action="add_to_cart.php" method="POST" class="mt-auto">

                <input type="hidden" name="name" value="<?php echo $food['food_name']; ?>">
                <input type="hidden" name="price" value="<?php echo $food['price']; ?>">

                <input type="number" name="qty" value="1" class="form-control mb-2 text-center">

                <button class="btn btn-warning w-100 add-btn">Add to cart</button>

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

<!-- ⭐ SHOW RATING -->
<div>
<?php
for($i=1; $i<=5; $i++){
    if($i <= $rev['rating']){
        echo "⭐";
    } else {
        echo "☆";
    }
}
?>
</div>

<p class="mt-2"><?php echo $rev['message']; ?></p>

</div>

</div>

<?php } ?>

</div>

</div>


<!-- ORDERS -->
<div id="orders" class="container mt-5">

<h3 class="text-center orders-title">📦 My Orders</h3>

<table class="table table-bordered text-center mt-3 theme-table">

<tr class="table-dark">
<th>ID</th>
<th>Food</th>
<th>Qty</th>
<th>Status</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM orders WHERE email='$email' ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['food_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>
</div>

<!-- JS -->
<script>
// SEARCH
document.getElementById("searchBox").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let items = document.querySelectorAll(".food-item");

    items.forEach(item => {
        let text = item.innerText.toLowerCase();
        item.style.display = text.includes(value) ? "block" : "none";
    });
});

// ANIMATION
document.querySelectorAll(".add-btn").forEach(btn => {
    btn.addEventListener("click", function () {
        this.classList.add("cart-anim");
        setTimeout(() => this.classList.remove("cart-anim"), 300);
    });
});
</script>

<script>
setTimeout(() => {
    let card = document.getElementById("successCard");
    if(card){
        card.style.display = "none";
    }
}, 5000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>