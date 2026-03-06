<?php

$conn=mysqli_connect("localhost","root","","job_portal");

if(isset($_POST['post'])){

$title=$_POST['title'];
$company=$_POST['company'];
$location=$_POST['location'];
$salary=$_POST['salary'];

$query="INSERT INTO jobs(title,company,location,salary)
VALUES('$title','$company','$location','$salary')";

mysqli_query($conn,$query);

echo "Job Posted Successfully";

}

?>

<h2>Post Job</h2>

<form method="POST">

<input type="text" name="title" placeholder="Job Title">

<input type="text" name="company" placeholder="Company">

<input type="text" name="location" placeholder="Location">

<input type="text" name="salary" placeholder="Salary">

<button name="post">Post Job</button>

</form>