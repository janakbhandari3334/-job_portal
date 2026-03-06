<?php

if(isset($_POST['check'])){

$file = $_FILES['resume']['tmp_name'];

$text = file_get_contents($file);

$keywords = [
"php","python","java","sql","html","css",
"javascript","react","node","mysql",
"teamwork","communication","problem solving"
];

$score = 0;

foreach($keywords as $word){

if(stripos($text,$word) !== false){
$score += 7;
}

}

if($score > 100){
$score = 100;
}

echo "<h2>ATS Score: $score / 100</h2>";

if($score < 50){
echo "Improve your resume by adding technical skills.";
}

}

?>

<form method="POST" enctype="multipart/form-data">

<h2>AI Resume ATS Checker</h2>

<input type="file" name="resume">

<br><br>

<button name="check">Check ATS Score</button>

</form>