<!DOCTYPE html>
<html>
<head>

<title>Create Profile</title>

<link rel="stylesheet" href="css/style.css">

<style>

body{
font-family: Arial;
background:#f4f6f9;
}

.profile-container{
width:700px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.profile-container h2{
text-align:center;
margin-bottom:20px;
}

.form-group{
margin-bottom:15px;
}

.form-group label{
font-weight:bold;
display:block;
margin-bottom:5px;
}

.form-group input,
.form-group select,
.form-group textarea{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:5px;
}

.btn{
width:100%;
padding:12px;
background:#0073e6;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

.btn:hover{
background:#005bb5;
}

</style>

</head>

<body>

<div class="profile-container">

<h2>Create Your Professional Profile</h2>
<a href="create_profile.php">
<button>Create Profile</button>
</a>

<form action="save_profile.php" method="POST">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" name="phone">
</div>

<div class="form-group">
<label>Location</label>
<input type="text" name="location">
</div>

<div class="form-group">
<label>Skills</label>
<input type="text" name="skills" placeholder="HTML, CSS, PHP, Python">
</div>

<div class="form-group">
<label>Education</label>
<input type="text" name="education">
</div>

<div class="form-group">
<label>Experience</label>
<select name="experience">
<option>Fresher</option>
<option>1-2 Years</option>
<option>3-5 Years</option>
<option>5+ Years</option>
</select>
</div>

<div class="form-group">
<label>About You</label>
<textarea name="about"></textarea>
</div>


<button class="btn">Save Profile</button>

</form>

</div>

</body>
</html>