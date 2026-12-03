<?php
include 'db.php';

$chat_id = $_GET['chat_id'];

// FULL CHAT
$result = mysqli_query($conn, "SELECT * FROM contact_messages 
WHERE chat_id='$chat_id' ORDER BY id ASC");

$user = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT name FROM contact_messages WHERE chat_id='$chat_id' LIMIT 1"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Reply</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h4>Reply to <?php echo $user['name']; ?></h4>

<!-- CHAT -->
<div style="height:300px; overflow:auto; background:#f1f1f1; padding:10px; border-radius:10px;">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<?php if(($row['sender'] ?? 'user') == 'user'){ ?>
<div class="text-start mb-2">
    <div class="bg-warning p-2 rounded"><?php echo $row['message']; ?></div>
</div>
<?php } else { ?>
<div class="text-end mb-2">
    <div class="bg-success text-white p-2 rounded"><?php echo $row['message']; ?></div>
</div>
<?php } ?>

<?php } ?>

</div>

<!-- SEND -->
<form action="send_reply.php" method="POST">

<input type="hidden" name="chat_id" value="<?php echo $chat_id; ?>">

<textarea name="message" class="form-control mb-3" required></textarea>

<button class="btn btn-success">Send Reply</button>

</form>

</div>

</body>
</html>