<?php

if(isset($_POST['upload'])){

$file=$_FILES['resume']['name'];

move_uploaded_file($_FILES['resume']['tmp_name'],"uploads/".$file);

echo "Resume Uploaded";

}

?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<div class="card">

<h2>Upload Resume</h2>

<form method="POST" enctype="multipart/form-data">

<input type="file" name="resume">

<button name="upload">Upload</button>

</form>

</div>

</div>