<?php
$conn=mysqli_connect("localhost","root","","job_portal");

$location=$_GET['location'] ?? '';
$company=$_GET['company'] ?? '';

$query="SELECT * FROM jobs WHERE 1";

if($location!=''){
$query.=" AND location LIKE '%$location%'";
}

if($company!=''){
$query.=" AND company LIKE '%$company%'";
}

$result=mysqli_query($conn,$query);
?>

<h2>Find Jobs</h2>

<form method="GET">

<input type="text" name="location" placeholder="Location">

<input type="text" name="company" placeholder="Company">

<button>Search</button>

</form>

<hr>

<?php

while($row=mysqli_fetch_assoc($result)){
?>

<div class="card">

<h3><?php echo $row['title']; ?></h3>

<p>Company: <?php echo $row['company']; ?></p>

<p>Location: <?php echo $row['location']; ?></p>

<p>Salary: <?php echo $row['salary']; ?></p>

<a href="apply.php?id=<?php echo $row['id']; ?>">
<button>Apply</button>
</a>

</div>

<?php
}
?>