<?php
session_start();

$conn = mysqli_connect("localhost","root","","foodsite");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Orders - Hungry Adda</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&family=Pacifico&display=swap" rel="stylesheet">

<style>

/* BODY */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1498654896293-37aacf113fd9') no-repeat center;
    background-size: cover;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg, #ff512f, #f09819);
}

/* LOGO */
.logo-text {
    font-family: 'Pacifico', cursive;
    font-size: 22px;
}
.hungry { color: orange; }
.adda { color: #00ff9c; }
.tagline { color: yellow; font-size: 11px; }

/* WHITE BOX */
.box {
    background: white;
    border-radius: 10px;
    padding: 35px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* TABLE */
.table th {
    background: linear-gradient(90deg, #ff512f, #f09819);
    color: white;
}

.table td, .table th {
    border: 1px solid #dee2e6;
    padding: 12px;
}

/* HOVER */
.table tbody tr:hover {
    background: #f5f5f5;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">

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

<a href="admin_dashboard.php" class="btn btn-light me-2">
← Back
</a>

<a href="loginportal.html" class="btn btn-light">
Logout
</a>

</div>
</div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">

<div class="box">

<h3 class="mb-4">📦 Admin Orders</h3>

<table class="table text-center align-middle">

<tr>
<th>ID</th>
<th>Email</th>
<th>Food</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['food_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>

<td><b>₹<?php echo $row['price'] * $row['quantity']; ?></b></td>

<td>
<?php 
$status = $row['status'];

if($status=="Pending"){
    echo "<span class='badge bg-secondary'>Pending</span>";
}
elseif($status=="Confirmed"){
    echo "<span class='badge bg-primary'>Confirmed</span>";
}
elseif($status=="Delivered"){
    echo "<span class='badge bg-success'>Delivered</span>";
}
else{
    echo "<span class='badge bg-danger'>Cancelled</span>";
}
?>
</td>

<td>
<?php
if($status=="Pending"){
    echo "<a href='update_orders.php?id={$row['id']}&status=Confirmed' 
    class='btn btn-primary btn-sm'>✔ Confirm</a>";
}
elseif($status=="Confirmed"){
    echo "<a href='update_orders.php?id={$row['id']}&status=Delivered' 
    class='btn btn-success btn-sm'>✅ Done</a>";
}
elseif($status=="Delivered"){
    echo "<span class='text-success fw-bold'>✔ Completed</span>";
}
?>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>