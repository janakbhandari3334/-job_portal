<?php

$conn=mysqli_connect("localhost","root","","job_portal");

$query="SELECT users.name, jobs.title
FROM applications
JOIN users ON users.id=applications.user_id
JOIN jobs ON jobs.id=applications.job_id";

$result=mysqli_query($conn,$query);

echo "<h2>Applicants</h2>";

while($row=mysqli_fetch_assoc($result)){

echo "<p>".$row['name']." applied for ".$row['title']."</p>";

}

?>