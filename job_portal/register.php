<?php

$conn=mysqli_connect("localhost","root","","job_portal");

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

$query="INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$password','user')";

mysqli_query($conn,$query);

echo "Registration Successful";

}

?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<div class="card">

<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button name="register">Register</button>

</form>

</div>

</div>