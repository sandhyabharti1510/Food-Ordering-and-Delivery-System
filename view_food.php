<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: adminlogin.html");
    exit();
}

include 'db.php';

// FILTER LOGIC
$category = "";
if(isset($_GET['category'])){
    $category = $_GET['category'];
    $query = "SELECT * FROM food_items WHERE category='$category'";
} else {
    $query = "SELECT * FROM food_items";
}

$result = $conn->query($query);
?>


<!DOCTYPE html>
<html>
<head>
<title>View Food - Hungry Adda</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&family=Pacifico&display=swap" rel="stylesheet">

<style>

/* BODY */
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

/* LOGO */
.logo-text {
    font-family: 'Pacifico', cursive;
    font-size: 22px;
}
.hungry { color: orange; }
.adda { color: #00ff9c; }
.tagline { color: yellow; font-size: 11px; }
/* ⚪ CONTENT */
.content {
    padding: 30px;
}

/* GLASS TABLE BOX */
.glass {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 25px;
    color: white;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
}

/* TABLE */
table {
    color: white;
}
th {
    background: rgba(255,255,255,0.2);
}

/* IMAGE */
img {
    border-radius: 8px;
}

/* FILTER BUTTON */
.filter-btn {
    margin: 5px;
}

</style>

</head>

<body>

<?php if(isset($_GET['success'])){ ?>
<div id="toast">
    <div class="tick">✔</div>
    <div>Food Added Successfully</div>
</div>
<?php } ?>
<!-- 🔴 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container-fluid">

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

<a href="admin_dashboard.php" class="btn btn-light me-2">
← Back
</a>

<a href="adminlogin.html" class="btn btn-light">
Logout
</a>

</div>
</div>
</nav>





</head>



<div class="container mt-5">

    <div class="glass">

        <h2>🍽️ Food Items</h2>

       
        <!-- FILTER BUTTONS -->
        <div class="mb-3">
            <a href="view_food.php" class="btn btn-warning filter-btn">All</a>
            <a href="view_food.php?category=Indian main course" class="btn btn-light filter-btn">Indian main course</a>
            <a href="view_food.php?category=Snacks" class="btn btn-light filter-btn">Snacks</a>
            <a href="view_food.php?category=Fast Food" class="btn btn-light filter-btn">Fast Food</a>
            <a href="view_food.php?category=Sweets" class="btn btn-light filter-btn">Sweets</a>
            <a href="view_food.php?category=Cakes" class="btn btn-light filter-btn">Cakes</a>
        </div>

        <!-- TABLE -->
        <table class="table table-bordered text-center">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Image</th>
                <th>Action</th>
            </tr>

            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['food_name']; ?></td>
                <td>₹<?php echo $row['price']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td>
                    <img src="images/<?php echo $row['image']; ?>" width="60">
                </td>
                <td>
                    <a href="edit_food.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_food.php?id=<?php echo $row['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this item?')">Delete</a>
                </td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>