<?php

$conn=mysqli_connect("localhost","root","","job_portal");

$job_id=$_GET['id'];

$user_id=1;

$query="INSERT INTO applications(user_id,job_id)
VALUES('$user_id','$job_id')";

mysqli_query($conn,$query);

echo "Application Submitted";

?>