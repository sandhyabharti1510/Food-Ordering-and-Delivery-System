<?php
session_start();
include 'db.php';

// 🔔 NEW ORDERS COUNT
$notify = mysqli_query($conn, "
SELECT id FROM orders 
WHERE status='Pending'
");

$order_count = mysqli_num_rows($notify);
?>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Hungry Adda - Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&family=Pacifico&display=swap" rel="stylesheet">

<style>

/* BODY BACKGROUND */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1498654896293-37aacf113fd9') no-repeat center;
    background-size: cover;
    margin: 0;
}
/* 🔴 NAVBAR */
.navbar {
    background: linear-gradient(90deg, #ff512f, #f09819);
}

.logo-text {
    font-family: 'Pacifico', cursive;
    font-size: 22px;
}
.hungry { color: orange; }
.adda { color: #00ff9c; }
.tagline { color: yellow; font-size: 11px; }

/* 🟡 SIDEBAR */
.sidebar {
    height: 100vh;
    background: linear-gradient(90deg, #ff512f, #f09819);

    padding-top: 20px;
}

.sidebar h5 {
    color: white;
}

.sidebar a {
    display: block;
    padding: 12px;
    color: white;
    font-weight: 500;
    text-decoration: none;
    margin: 5px;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
    padding-left: 18px;
}

/* ⚪ CONTENT */
.content {
    padding: 30px;
}

/* 🔥 GLASS CARD */
.dashboard-card {
    border-radius: 20px;
    padding: 40px;
    color: white;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
}

/* BUTTON */
.btn-custom {
    background: linear-gradient(45deg, #ff512f, #f09819);
    border: none;
    color: white;
}

.btn-custom:hover {
    transform: scale(1.05);
}

</style>

</head>

<body>

<!-- 🔴 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger"><div class="container-fluid">

<a class="navbar-brand d-flex align-items-center" href="#">
<img src="logo.jpg" width="40" class="me-2">

<div>
<div class="logo-text">
<span class="hungry">Hungry</span><span class="adda">Adda</span>
</div>
<small class="tagline">Swad ka Adda</small>
</div>
</a>

<div class="ms-auto">
<a href="loginportal.html" class="btn btn-light">Logout</a>
</div>

</div>
</nav>

<!-- 🟡 MAIN -->
<div class="container-fluid">
<div class="row">

<!-- 🟡 SIDEBAR -->
<div class="col-md-2 sidebar text-center">

<h5 class="mb-4">Admin Panel</h5>

<a href="admin_dashboard.php">🏠 Dashboard</a>
<a href="admin_add_food.php">➕ Add Food</a>
<a href="view_food.php">🍽️ View Food</a>
<a href="admin_orders.php" class="btn btn-warning btn-sm position-relative">

📦 Orders

<?php if($order_count > 0){ ?>
<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
<?php echo $order_count; ?>
</span>
<?php } ?>

</a>

<a href="logout.php">🚪 Logout</a>
<?php
$count = mysqli_query($conn, "SELECT * FROM contact_messages WHERE status='Unread'");
$total = mysqli_num_rows($count);
?>

<a href="admin_messages.php" class="btn btn-warning">
🔔 Messages (<?php echo $total; ?>)
</a>

</div>

<!-- ⚪ CONTENT -->
<div class="col-md-10 content">

<div class="dashboard-card text-center">

<h2 class="mb-3">Welcome Admin 👋</h2>

<p>
Manage your Hungry Adda food system easily and efficiently.
</p>

<hr>

<div class="mt-4">

<a href="admin_add_food.php" class="btn btn-custom m-2">+ Add Food</a>

<a href="view_food.php" class="btn btn-light m-2">View Food</a>


</div>

</div>

</div>

</div>
</div>

</body>
</html>