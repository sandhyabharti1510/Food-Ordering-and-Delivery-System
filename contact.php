<?php
session_start();
include 'db.php';

$email = $_SESSION['customer_email'] ?? '';

// current chat id
$chat_id = $_SESSION['chat_id'] ?? 0;

// fetch messages of current chat
$result = mysqli_query($conn, "SELECT * FROM contact_messages 
WHERE chat_id='$chat_id'
ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us - Hungry Adda</title>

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
.hungry{color:orange;}
.adda{color:#00ff9c;}
.tagline{color:yellow; font-size:12px;}

.section{
    padding: 50px 20px;
}

/* CARD */
.contact-card{
    border-radius: 12px;
    padding: 20px;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* CHAT */
.chat-box{
    height: 280px;
    overflow-y: auto;
    padding: 10px;
    background: #f1f1f1;
    border-radius: 10px;
    margin-bottom: 15px;
}

.chat-user{
    display:inline-block;
    background:#ffcc80;
    padding:8px 12px;
    border-radius:10px;
    max-width:70%;
}

.chat-admin{
    display:inline-block;
    background:#c8e6c9;
    padding:8px 12px;
    border-radius:10px;
    max-width:70%;
}

/* BUTTON */
.btn-submit{
    background:#28a745;
    color:white;
}

/* INFO BOX */
.info-box{
    background: linear-gradient(90deg, #f09819, #ff512f);
    color:white;
    border-radius:12px;
    padding:25px;
    height:100%;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark navbar-expand-lg">
<div class="container">

<a class="navbar-brand d-flex align-items-center">
<img src="logo.jpg" width="45" class="me-2">
<div>
<div class="logo-text">
<span class="hungry">Hungry</span><span class="adda">Adda</span>
</div>
<small class="tagline">Swad ka Adda</small>
</div>
</a>

<div class="ms-auto">
<a href="customer_dashboard.php" class="btn btn-light btn-sm me-2">Home</a>
<a href="services.php" class="btn btn-light btn-sm me-2">Services</a>
<a href="about.html" class="btn btn-dark btn-sm">About</a>
</div>

</div>
</nav>

<!-- CONTACT -->
<div class="container section">
<div class="row g-4">

<!-- LEFT: CHAT -->
<div class="col-md-6">
<div class="contact-card">

<h5 class="mb-3">💬 Support Chat</h5>

<!-- CHAT BOX -->
<div class="chat-box">

<?php if($chat_id != 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<?php if(($row['sender'] ?? 'user') == 'user'){ ?>

<!-- USER -->
<div class="text-end mb-2">
    <div class="chat-user">
        <?php echo htmlspecialchars($row['message']); ?>
    </div>
</div>

<?php } else { ?>

<!-- ADMIN -->
<div class="text-start mb-2">
    <div class="chat-admin">
        <?php echo htmlspecialchars($row['message']); ?>
    </div>
</div>

<?php } ?>

<?php } ?>

<?php } else { ?>
<p class="text-muted text-center">Start a new conversation 👇</p>
<?php } ?>

</div>

<!-- FORM -->
<?php if(!isset($_SESSION['chat_id'])){ ?>

<!-- FIRST TIME -->
<form action="contact_insert.php" method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required>

<textarea name="message" class="form-control mb-2" placeholder="Start your message..." required></textarea>

<button class="btn btn-submit w-100">Start Chat</button>

</form>

<?php } else { ?>

<!-- CONTINUE CHAT -->
<form action="contact_insert.php" method="POST">

<input type="hidden" name="name" value="<?php echo $_SESSION['customer_name'] ?? 'User'; ?>">

<textarea name="message" class="form-control mb-2" placeholder="Type your message..." required></textarea>

<button class="btn btn-submit w-100">Send</button>

</form>

<!-- END CHAT -->
<a href="end_chat.php" class="btn btn-danger w-100 mt-2">End Chat</a>

<?php } ?>

</div>
</div>

<!-- RIGHT: INFO -->
<div class="col-md-6">
<div class="info-box">

<h4>Contact Info</h4>
<hr>

<p>📍 Dhanbad, Jharkhand</p>
<p>📞 +91 9876543210</p>
<p>✉️ support@hungryadda.com</p>

<hr>

<h5>Working Hours</h5>
<p>Mon - Sun: 10 AM - 11 PM</p>

</div>
</div>

</div>
</div>

<!-- FOOTER -->
<div class="text-center p-3 bg-dark text-white">
© 2026 Hungry Adda | Swad ka Adda
</div>

<!-- AUTO SCROLL -->
<script>
var chat = document.querySelector('.chat-box');
if(chat){
    chat.scrollTop = chat.scrollHeight;
}
</script>

</body>
</html>