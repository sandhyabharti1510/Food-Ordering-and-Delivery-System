<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart - Hungry Adda</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg, #ff512f, #f09819);
}

.logo-text {
    font-family: 'Pacifico', cursive;
    font-size: 22px;
}
.hungry { color: orange; }
.adda { color: #00ff9c; }
.tagline { color: yellow; font-size: 12px; }

/* ADMIN STYLE CARD */
.admin-card {
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border-top: 5px solid #ff512f;
}

/* TABLE */
.table th {
    background: linear-gradient(90deg, #ff512f, #f09819);
    color: white;
    text-transform: uppercase;
}

.table tbody tr:hover {
    background: #fff3ec;
    transition: 0.2s;
}

/* BUTTONS */
.btn {
    transition: 0.2s;
}
.btn:hover {
    transform: scale(1.05);
}

/* BILL BOX */
.bill-box {
    
    color: black;
    padding: 15px;
    border-radius: 10px;
    margin-top: 15px;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand d-flex align-items-center">
<img src="logo.jpg" width="40" class="me-2">

<div>
<div class="logo-text">
<span class="hungry">Hungry</span><span class="adda">Adda</span>
</div>
<small class="tagline">Swad ka Adda</small>
</div>
</a>

<div class="ms-auto">
<a href="customer_dashboard.php" class="btn btn-light me-2">🏠 Home</a>
<a href="logout.php" class="btn btn-dark">Logout</a>
</div>

</div>
</nav>

<!-- CART SECTION -->
<div class="container mt-5">

<div class="admin-card">

<h2 class="text-center mb-4">🛒 Your Cart</h2>

<table class="table table-bordered text-center align-middle">

<thead>
<tr>
<th>Food</th>
<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $key => $item) {

        $name = $item['name'];
        $price = (int)$item['price'];
        $qty = (int)$item['qty'];

        $subtotal = $price * $qty;
        $total += $subtotal;
?>

<tr>
<td><?php echo $name; ?></td>
<td>₹<?php echo $price; ?></td>

<td>
<div class="d-flex justify-content-center align-items-center gap-2">

<a href="update_cart.php?action=decrease&id=<?php echo $key; ?>" class="btn btn-outline-danger btn-sm">-</a>

<span class="fw-bold"><?php echo $qty; ?></span>

<a href="update_cart.php?action=increase&id=<?php echo $key; ?>" class="btn btn-outline-success btn-sm">+</a>

</div>
</td>

<td>₹<?php echo $subtotal; ?></td>

<td>
<a href="update_cart.php?action=remove&id=<?php echo $key; ?>" class="btn btn-dark btn-sm">Remove</a>
</td>

</tr>

<?php
    }

} else {
    echo "<tr><td colspan='5'>Cart is empty</td></tr>";
}
?>

</tbody>
</table>

<?php
// OFFER SYSTEM
$discount = 0;
$offer = "No Offer";

if ($total > 1000) {
    $discount = $total * 0.20;
    $offer = "20% OFF";
} elseif ($total > 500) {
    $discount = $total * 0.10;
    $offer = "10% OFF";
}

$discount = round($discount);
$final = round($total - $discount);
?>

<!-- BILL -->
<div class="bill-box text-end">

<h5>Total: ₹<?php echo $total; ?></h5>
<p><?php echo $offer; ?></p>
<p>Discount: ₹<?php echo $discount; ?></p>

<hr style="border-color: rgba(255,255,255,0.5);">

<h4><b>Final Pay: ₹<?php echo $final; ?></b></h4>

</div>

<!-- PLACE ORDER -->
<?php $_SESSION['final_total'] = $final; ?>

<a href="payment.php" class="btn btn-success w-100 mt-3">
Proceed to Payment 💳
</a>

</div>
</div>

</body>
</html>