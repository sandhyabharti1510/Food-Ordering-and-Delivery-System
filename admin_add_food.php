<?php include 'db.php'; ?>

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
    background: white;              /* solid background */
    border-radius: 10px;
    padding: 40px;
    color: black;                  /* text visible */
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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

<a href="loginportal.html" class="btn btn-light">
Logout
</a>

</div>
</div>
</nav>





</head>

<body>

<div class="container mt-5">

    <div class="glass">

<h2>Add Food Item 🍔</h2>


<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success text-center">
    ✅ Food Added Successfully!
</div>

<?php } ?>
<form action="insert_food.php" method="POST" enctype="multipart/form-data">

<input type="text" name="name" class="form-control mb-3" placeholder="Food Name" required>

<input type="number" name="price" class="form-control mb-3" placeholder="Price" required>

<input type="text" name="category" class="form-control mb-3" placeholder="Category" required>

<textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>

<input type="file" name="image" class="form-control mb-3" required>

<button class="btn btn-success">Add Food</button>

</form>
</div>

</body>
</html>