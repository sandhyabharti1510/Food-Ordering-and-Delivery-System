<?php
session_start();
include 'db.php';
?>

<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Reviews - Hungry Adda</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

<style>

body{
    background:#f8f9fa;
    font-family: 'Poppins', sans-serif;
}

/* NAVBAR */
.navbar{
    background: linear-gradient(90deg, #ff512f, #f09819);
}

/* LOGO */
.logo-text{
    font-family: 'Pacifico', cursive;
    font-size:22px;
}

/* REVIEW CARD */
.review-card{
    border-radius:12px;
    padding:15px;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    height:100%;
}

/* FORM */
.form-box{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* STAR */
.star{
    font-size:25px;
    cursor:pointer;
}

</style>

</head>

<body>

<!-- 🔴 NAVBAR -->
<nav class="navbar navbar-dark">
<div class="container">

<div class="d-flex align-items-center">
<img src="logo.jpg" width="40" class="me-2">

<div class="logo-text">
<span style="color:orange;">Hungry</span>
<span style="color:#00ff9c;">Adda</span>
</div>
</div>

<a href="customer_dashboard.php" class="btn btn-light btn-sm">Back</a>

</div>
</nav>

<div class="container mt-4">

<!-- ⭐ REVIEWS SECTION -->
<h3 class="text-center mb-4">⭐ Customer Reviews</h3>

<div class="row">

<?php
$reviews = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC");

while($rev = mysqli_fetch_assoc($reviews)){
?>

<div class="col-md-4 mb-3">

<div class="review-card">

<h6><?php echo $rev['name']; ?></h6>

<!-- ⭐ SHOW STARS -->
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

<hr class="my-5">

<!-- ✍️ FEEDBACK FORM -->
<h4 class="text-center mb-3">✍️ Give Your Feedback</h4>

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success text-center">✔ Thanks for your feedback!</div>
<?php } ?>

<div class="row justify-content-center">
<div class="col-md-6">

<div class="form-box">

<form action="feedback_insert.php" method="POST">

<input type="text" name="name" 
value="<?php echo isset($_SESSION['customer_name']) ? $_SESSION['customer_name'] : ''; ?>" 
class="form-control mb-3" placeholder="Your Name" required>


<!-- ⭐ STAR INPUT -->
<div class="text-center mb-3">
<span class="star" onclick="setRating(1)">☆</span>
<span class="star" onclick="setRating(2)">☆</span>
<span class="star" onclick="setRating(3)">☆</span>
<span class="star" onclick="setRating(4)">☆</span>
<span class="star" onclick="setRating(5)">☆</span>
</div>

<input type="hidden" name="rating" id="rating" required>

<textarea name="message" class="form-control mb-3" placeholder="Write your feedback"></textarea>

<button class="btn btn-success w-100">Submit Feedback</button>

</form>

</div>

</div>
</div>

</div>

<script>
function setRating(val){
    document.getElementById("rating").value = val;

    let stars = document.querySelectorAll(".star");

    stars.forEach((star, index) => {
        star.innerHTML = index < val ? "⭐" : "☆";
    });
}



</script>

</body>
</html>