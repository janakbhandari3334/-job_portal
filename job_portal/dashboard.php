<?php

$conn=mysqli_connect("localhost","root","","job_portal");

$jobs=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM jobs"))[0];
$users=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM users"))[0];
$app=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM applications"))[0];

?>

<style>

.dashboard{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
padding:40px;
}

.stat{
background:white;
padding:30px;
text-align:center;
border-radius:10px;
box-shadow:0 4px 20px rgba(0,0,0,0.1);
transition:0.3s;
}

.stat:hover{
transform:scale(1.05);
}

.stat h1{
font-size:40px;
color:#2563eb;
}

</style>

<h2>Dashboard</h2>

<div class="dashboard">

<div class="stat">

<h1><?php echo $jobs ?></h1>

<p>Total Jobs</p>

</div>

<div class="stat">

<h1><?php echo $users ?></h1>

<p>Total Users</p>

</div>

<div class="stat">

<h1><?php echo $app ?></h1>

<p>Total Applications</p>

</div>

</div>