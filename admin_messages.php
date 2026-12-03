<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Admin Messages</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3 class="text-center mb-4">📩 Customer Messages</h3>

<table class="table table-bordered text-center align-middle">

<tr style="background: linear-gradient(90deg, #ff512f, #f09819); color:white;">
<th>Name</th>
<th>Email</th>
<th>Message</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>

<td>
<?php
if($row['status']=="Unread"){
    echo "<span class='badge bg-danger'>New</span>";
}else{
    echo "<span class='badge bg-success'>Read</span>";
}
?>
</td>

<td>
<a href="mark_read.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">
✔ Read
</a>
</td>


<td>

<!-- REPLY BUTTON -->
<a href=reply.php?chat_id=<?php echo $row['chat_id']; ?>
   class="btn btn-primary btn-sm">Reply</a>

<!-- DELETE BUTTON -->
<a href="delete_message.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this message?')">
   Delete
</a>

</td>
</tr>

<?php } ?>

</table>

</div>


</body>
</html>