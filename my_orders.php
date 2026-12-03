<?php
session_start();

if(!isset($_SESSION['customer_email'])){
    header("Location: customerlogin.html");
    exit();
}

$conn = mysqli_connect("localhost","root","","foodsite");

$email = $_SESSION['customer_email'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
}

/* Navbar */
.navbar {
    background: linear-gradient(90deg, #ff512f, #f09819);
}

/* Glass Table */
.glass-table {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    overflow: hidden;
}

.glass-table th {
    background: rgba(0,0,0,0.7);
    color: white;
}

.glass-table td {
    background: rgba(255,255,255,0.6);
}
</style>

</head>

<body>

<!-- 🔴 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">

<a class="navbar-brand" href="customer_dashboard.php">🏠 Home</a>

<div class="ms-auto">
<a href="cart.php" class="btn btn-warning me-2">🛒 Cart</a>
<a href="logout.php" class="btn btn-dark">Logout</a>
</div>

</div>
</nav>

<!-- 📦 ORDERS -->
<div class="container mt-5">

<h2 class="text-center text-dark mb-4">📦 My Orders</h2>

<table class="table glass-table text-center align-middle">

<tr>
<th>ID</th>
<th>Food</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>
<th>Time</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM orders WHERE email='$email' ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){

$status = $row['status'];
$total = $row['price'] * $row['quantity'];
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['food_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₹<?php echo $total; ?></td>

<td>
<?php
if($status == "Pending"){
    echo "<span class='badge bg-secondary'>Received</span>";
}
elseif($status == "Confirmed"){
    echo "<span class='badge bg-primary'>Confirmed</span>";
}
elseif($status == "Preparing"){
    echo "<span class='badge bg-warning text-dark'>Preparing 🍳</span>";
}
elseif($status == "Out for Delivery"){
    echo "<span class='badge bg-info text-dark'>On Way 🚴</span>";
}
elseif($status == "Delivered"){
    echo "<span class='badge bg-success'>Delivered ✅</span>";
}
?>
</td>

<td>
<?php
if($status == "Pending"){
    echo "30-40 min";
}
elseif($status == "Confirmed"){
    echo "25-30 min";
}
elseif($status == "Preparing"){
    echo "15-20 min";
}
elseif($status == "Out for Delivery"){
    echo "5-10 min";
}
elseif($status == "Delivered"){
    echo "Done";
}
?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>