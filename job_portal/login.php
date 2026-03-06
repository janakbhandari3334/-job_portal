<?php

$conn=mysqli_connect("localhost","root","","job_portal");

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM users WHERE email='$email' AND password='$password'";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

header("Location: dashboard.php");

}else{

echo "Invalid login";

}

}

?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<div class="card">

<h2>Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>

</div>

</div>