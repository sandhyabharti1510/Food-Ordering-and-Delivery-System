<?php
$conn = mysqli_connect("localhost","root","","foodsite");

if(!$conn){
    die("Connection failed");
}

if(isset($_POST['name'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // plain password
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // CHECK EMAIL
    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "Email already exists!";
        exit();
    }

    // INSERT (PLAIN PASSWORD)
    $sql = "INSERT INTO users(name,email,password,phone,address)
            VALUES('$name','$email','$password','$phone','$address')";

    if(mysqli_query($conn,$sql)){
        echo "<script>
                alert('Registered Successfully!');
                window.location='login.html';
              </script>";
    } else {
        echo "Error";
    }
}
?>