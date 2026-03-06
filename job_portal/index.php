<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Job Portal</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI;
}

body{
background:#f1f5f9;
transition:0.4s;
}

/* DARK MODE */

body.dark{
background:#0f172a;
color:white;
}

body.dark .feature-card{
background:#1e293b;
color:white;
}

/* HEADER */

header{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:#0f172a;
color:white;
}

header nav a{
margin:0 10px;
color:white;
text-decoration:none;
}

.lang{
cursor:pointer;
margin-right:8px;
}

/* HERO */

.hero{
height:80vh;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
text-align:center;
background:linear-gradient(135deg,#2563eb,#9333ea);
color:white;
padding:20px;
}

.hero h1{
font-size:50px;
margin-bottom:10px;
}

.hero p{
font-size:20px;
margin-bottom:25px;
}

.hero button{
background:white;
color:#2563eb;
font-weight:bold;
padding:12px 25px;
border-radius:30px;
border:none;
cursor:pointer;
transition:0.3s;
}

.hero button:hover{
transform:scale(1.1);
}

/* SEARCH BAR */

.search-box{
margin-top:20px;
}

.search-box input{
padding:12px;
width:300px;
border-radius:30px;
border:none;
}

/* FEATURES */

.features{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
padding:50px;
}

.feature-card{
background:white;
padding:25px;
border-radius:12px;
text-align:center;
box-shadow:0 4px 20px rgba(0,0,0,0.1);
transition:0.3s;
}

.feature-card:hover{
transform:translateY(-10px);
}

.feature-card i{
font-size:40px;
color:#2563eb;
margin-bottom:10px;
}

/* FOOTER */

footer{
background:#0f172a;
color:white;
text-align:center;
padding:20px;
margin-top:40px;
}

/* BUTTON */

#modeBtn{
background:white;
border:none;
padding:6px 10px;
border-radius:6px;
cursor:pointer;
}

/* MOBILE */

@media(max-width:768px){

.hero h1{
font-size:35px;
}

header{
flex-direction:column;
gap:10px;
}

}

</style>

</head>

<body>

<header>

<h2 id="title">Smart Job Portal</h2>

<div>

<span class="lang">EN</span>
<span class="lang">HI</span>
<span class="lang">NP</span>

<button onclick="toggleMode()" id="modeBtn">🌙</button>

<nav>

<a href="login.php">Login</a>
<a href="register.php">Register</a>

</nav>

</div>

</header>

<!-- GOOGLE TRANSLATE -->

<div style="text-align:center;margin-top:10px;">
<div id="google_translate_element"></div>
</div>

<!-- HERO -->

<section class="hero">

<h1>Find Your Dream Job</h1>

<p>Thousands of companies are hiring today</p>

<div class="search-box">

<input type="text" placeholder="Search jobs like LinkedIn...">

</div>

<br>

<a href="jobs.php">
<button>Browse Jobs</button>
</a>

</section>

<!-- FEATURES -->

<section class="features">

<div class="feature-card">

<i class="fa-solid fa-briefcase"></i>

<h3>Top Companies</h3>

<p>Apply to the best companies worldwide.</p>

</div>

<div class="feature-card">

<i class="fa-solid fa-user"></i>

<h3>Create Profile</h3>

<p>Build your professional job profile.</p>
<a href="create_profile.php">
<button>Create Profile</button>
</a>

</div>

<div class="feature-card">

<i class="fa-solid fa-cloud-upload-alt"></i>

<h3>Upload Resume</h3>

<p>Upload your resume and get hired faster.</p>

</div>

<div class="feature-card">

<i class="fa-solid fa-globe"></i>

<h3>Multi Language</h3>

<p>Use the portal in 100+ languages.</p>

</div>

</section>

<footer>

<p>© 2026 Smart Job Portal | Built by Janak Bhandari</p>

</footer>

<!-- DARK MODE SCRIPT -->

<script>

function toggleMode(){

document.body.classList.toggle("dark");

if(document.body.classList.contains("dark")){
document.getElementById("modeBtn").innerText="☀️";
}else{
document.getElementById("modeBtn").innerText="🌙";
}

}

</script>

<!-- GOOGLE TRANSLATE SCRIPT -->

<script>

function googleTranslateElementInit() {

new google.translate.TranslateElement(
{pageLanguage: 'en'},
'google_translate_element'
);

}

</script>

<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>
```
