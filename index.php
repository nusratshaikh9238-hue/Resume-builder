<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Resume Builder</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI', sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#0f172a;
color:white;
overflow:hidden;
}

/* Background */
.bg1,.bg2{
position:absolute;
width:300px;
height:300px;
border-radius:50%;
filter:blur(120px);
z-index:-1;
}

.bg1{ background:#3b82f6; top:10%; left:10%; }
.bg2{ background:#8b5cf6; bottom:10%; right:10%; }

/* Container */
.container{
background:rgba(255,255,255,0.05);
padding:40px;
border-radius:12px;
text-align:center;
width:400px;
backdrop-filter:blur(10px);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

/* Logo */
.logo{
width:70px;
height:70px;
background:linear-gradient(45deg,#3b82f6,#8b5cf6);
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
margin:auto;
margin-bottom:20px;
font-weight:bold;
}

/* Text */
h1{ margin-bottom:10px; }
.typing{ margin-bottom:20px; color:#cbd5f5; }

/* Buttons */
.buttons{
display:flex;
justify-content:center;
gap:15px;
margin-bottom:15px;
flex-wrap:wrap;
align-items:center;
}

.btn{
padding:12px 25px;
border-radius:6px;
text-decoration:none;
color:white;
transition:0.3s;
cursor:pointer;
border:none;
}

/* Button Colors */
.primary{
background:linear-gradient(45deg,#3b82f6,#8b5cf6);
}

.secondary{
background:linear-gradient(45deg,#10b981,#059669);
}

.about-btn{
background:linear-gradient(45deg,#f59e0b,#d97706);
}

.btn:hover{
transform:translateY(-3px);
box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

/* MARQUEE STYLE */
.marquee-box{
width:100%;
height:40px;
overflow:hidden;
margin-top:10px;
color:#facc15;
font-weight:500;
}

/* FULL SCREEN ABOUT */
.about-screen{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:#0f172a;
padding:50px;
overflow-y:auto;
z-index:999;
}

/* About Header */
.about-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:40px;
}

.close-btn{
font-size:22px;
cursor:pointer;
}

/* About Content */
.about-content{
max-width:800px;
margin:auto;
text-align:center;
}

.about-content h2{
margin-bottom:15px;
}

.about-content p{
color:#cbd5f5;
margin-bottom:30px;
}

/* Feature Cards */
.features{
display:flex;
justify-content:center;
gap:20px;
flex-wrap:wrap;
}

.card{
background:rgba(255,255,255,0.05);
padding:25px;
border-radius:10px;
width:220px;
transition:0.3s;
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

</style>

</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<div class="container">

<div class="logo">SRB</div>

<h1>Smart Resume Builder</h1>

<p class="typing"></p>

<div class="buttons">
<a href="register.php" class="btn primary">Register</a>
<a href="login.php" class="btn secondary">Login</a>
<button class="btn about-btn" onclick="openAbout()">About Us</button>
</div>

<!-- MARQUEE (BOTTOM TO TOP) -->
<div class="marquee-box">
<marquee direction="up" scrollamount="2">
Welcome to Smart Resume Builder
</marquee>
</div>

</div>

<!-- FULL SCREEN ABOUT -->
<div class="about-screen" id="aboutScreen">

<div class="about-header">
<h2>About Smart Resume Builder</h2>
<span class="close-btn" onclick="closeAbout()">✖</span>
</div>

<div class="about-content">

<p>
Smart Resume Builder helps users create modern, professional resumes with ease.
You can customize templates, edit anytime, and download instantly.
</p>

<div class="features">

<div class="card">
<h3>Easy to Use</h3>
<p>Create resumes in minutes</p>
</div>

<div class="card">
<h3>Modern Templates</h3>
<p>Professional clean design</p>
</div>

<div class="card">
<h3>Instant Download</h3>
<p>Download PDF instantly</p>
</div>

</div>

</div>

</div>

<script>

/* Typing */
const text = "Create professional resumes in minutes";
let i = 0;

function typing(){
if(i < text.length){
document.querySelector(".typing").innerHTML += text.charAt(i);
i++;
setTimeout(typing, 40);
}
}
typing();

/* About Screen */
function openAbout(){
document.getElementById("aboutScreen").style.display="block";
}

function closeAbout(){
document.getElementById("aboutScreen").style.display="none";
}

</script>

</body>
</html>