<?php
session_start();

$total = $_SESSION['final_total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment - Hungry Adda</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ background:#f8f9fa; }

.pay-box{
    max-width:400px;
    margin:auto;
    margin-top:80px;
    padding:30px;
    background:white;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="pay-box text-center">

<h4>💳 Payment</h4>

<p>Total Amount: <b>₹<?php echo $total; ?></b></p>

<form action="place_order.php" method="POST">
<button class="btn btn-success w-100">Pay Now</button>
</form>

</div>

</body>
</html>