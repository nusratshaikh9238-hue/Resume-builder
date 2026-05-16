<?php
session_start();

if(!isset($_SESSION['user']))
{
header("location:login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link rel="stylesheet" href="style4.css">

<style>

.templates{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
margin-top:30px;
}

.template{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
text-align:center;
transition:0.3s;
}

.template:hover{
transform:translateY(-5px);
}

.template img{
width:100%;
height:300px;
object-fit:cover;
border-radius:8px;
margin-bottom:15px;
}

.template h3{
margin-bottom:5px;
}

.template p{
color:gray;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<!-- Top Bar -->

<div class="topbar">

<div class="welcome">
Welcome <?php echo $_SESSION['user']; ?> 👋
</div>

<a href="logout.php" class="btn logout-btn">Logout</a>

</div>

<div class="container dashboard">

<div class="logo">SRB</div>

<h1>Smart Resume Builder</h1>
<p>Create professional resumes in minutes</p>

<!-- Templates -->

<h2 class="template-title">Choose Resume Template</h2>

<div class="templates">

<!-- Professional -->

<div class="template">
<img src="template_images/professional.png">
<h3>Professional</h3>
<p>Clean & Corporate Resume</p>
<a href="resume_form.php?template=professional" class="btn">Use Template</a>
</div>

<!-- Modern -->

<div class="template">
<img src="template_images/modern.png">
<h3>Modern</h3>
<p>Stylish & Modern Resume</p>
<a href="resume_form.php?template=modern" class="btn">Use Template</a>
</div>

<!-- Creative -->

<div class="template">
<img src="template_images/creative.png">
<h3>Creative</h3>
<p>Creative & Unique Resume</p>
<a href="resume_form.php?template=creative" class="btn">Use Template</a>
</div>

<!-- Minimal -->

<div class="template">
<img src="template_images/minimal.png">
<h3>Minimal</h3>
<p>Simple & Minimal Resume</p>
<a href="resume_form.php?template=minimal" class="btn">Use Template</a>
</div>

</div>

</div>

</body>
</html>