
<?php session_start(); ?>

<?php

$name = $_SESSION['name'] ?? '';
$email = $_SESSION['email'] ?? '';
$phone = $_SESSION['phone'] ?? '';
$address = $_SESSION['address'] ?? '';
$linkedin = $_SESSION['linkedin'] ?? '';
$objective = $_SESSION['objective'] ?? '';

$tenth = $_SESSION['tenth'] ?? '';
$twelfth = $_SESSION['twelfth'] ?? '';
$graduation = $_SESSION['graduation'] ?? '';
$postgrad = $_SESSION['postgrad'] ?? '';

$skills = $_SESSION['skills'] ?? [];

$project_name = $_SESSION['project_name'] ?? [];
$project_desc = $_SESSION['project_desc'] ?? [];

$company = $_SESSION['company'] ?? '';
$role = $_SESSION['role'] ?? '';
$duration = $_SESSION['duration'] ?? '';

$achievement = $_SESSION['achievement'] ?? '';
$activities = $_SESSION['activities'] ?? '';

$photo = $_SESSION['photo'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Professional Resume</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>

:root{
--leftColor:#6f9796;
--stripColor:#e3c2ae;
}

body{
margin:0;
padding:0;
font-family: Arial, sans-serif;
background:#f2f2f2;
}

.resume{
width:900px;
margin:20px auto;
background:white;
display:flex;
position:relative;
min-height:1000px;
overflow:hidden;
}

.left{
width:35%;
background:var(--leftColor);
color:white;
padding:40px 30px;
text-align:center;
}

.profile-img{
width:160px;
height:160px;
border-radius:50%;
border:6px solid white;
overflow:hidden;
margin:0 auto 25px auto;
}

.profile-img img{
width:100%;
height:100%;
object-fit:cover;
}

.right{
width:65%;
padding:260px 40px 40px 40px;
}

.top-strip{
position:absolute;
top:120px;
left:36%;
width:64%;
height:120px;
background:var(--stripColor);
z-index:0;
}

.name{
position:absolute;
top:150px;
left:38%;
width:60%;
}

.section{
margin-bottom:18px;
}

.controls{
text-align:center;
margin:20px;
}

.theme-btn{
display:inline-flex;
align-items:center;
gap:8px;
padding:8px 12px;
margin:4px;
border:1px solid #ddd;
cursor:pointer;
border-radius:5px;
background:white;
font-size:13px;
}

.color-box{
width:15px;
height:15px;
border-radius:3px;
}

.action-btn{
padding:10px 15px;
margin:5px;
border:none;
cursor:pointer;
border-radius:6px;
background:#6f9796;
color:white;
}

.theme-btn:hover{
transform:scale(1.05);
}

@media print{
.controls{
display:none;
}
}

</style>

</head>

<body>

<div class="controls">

<button class="theme-btn" onclick="changeTheme('#6f9796','#e3c2ae')">
<span class="color-box" style="background:#6f9796"></span>
<span class="color-box" style="background:#e3c2ae"></span>
Green Cream
</button>

<button class="theme-btn" onclick="changeTheme('#2c3e50','#ecf0f1')">
<span class="color-box" style="background:#2c3e50"></span>
<span class="color-box" style="background:#ecf0f1"></span>
Navy Blue
</button>

<button class="theme-btn" onclick="changeTheme('#34495e','#d5dbdb')">
<span class="color-box" style="background:#34495e"></span>
<span class="color-box" style="background:#d5dbdb"></span>
Dark Professional
</button>

<button class="theme-btn" onclick="changeTheme('#1abc9c','#fdebd0')">
<span class="color-box" style="background:#1abc9c"></span>
<span class="color-box" style="background:#fdebd0"></span>
Teal Modern
</button>

<button class="theme-btn" onclick="changeTheme('#800000','#f5e6e6')">
<span class="color-box" style="background:#800000"></span>
<span class="color-box" style="background:#f5e6e6"></span>
Maroon
</button>

<button class="theme-btn" onclick="changeTheme('#5d6d7e','#e5e7e9')">
<span class="color-box" style="background:#5d6d7e"></span>
<span class="color-box" style="background:#e5e7e9"></span>
Slate Gray
</button>

<button class="theme-btn" onclick="changeTheme('#4b0082','#e8daef')">
<span class="color-box" style="background:#4b0082"></span>
<span class="color-box" style="background:#e8daef"></span>
Indigo
</button>

<button class="theme-btn" onclick="changeTheme('#1f618d','#d6eaf8')">
<span class="color-box" style="background:#1f618d"></span>
<span class="color-box" style="background:#d6eaf8"></span>
Corporate Blue
</button>

<button class="theme-btn" onclick="changeTheme('#6e2c00','#f6ddcc')">
<span class="color-box" style="background:#6e2c00"></span>
<span class="color-box" style="background:#f6ddcc"></span>
Elegant Brown
</button>

<button class="theme-btn" onclick="changeTheme('#212f3d','#d5d8dc')">
<span class="color-box" style="background:#212f3d"></span>
<span class="color-box" style="background:#d5d8dc"></span>
Modern Dark
</button>

<br>

<button class="action-btn" onclick="window.history.back()">Edit Resume</button>
<button class="action-btn" onclick="downloadPDF()">Download PDF</button>

</div>

<div class="resume" id="resume">

<div class="top-strip"></div>

<div class="left">

<div class="profile-img">
<?php if($photo!=""){ ?>
<img src="<?php echo $photo; ?>">
<?php } ?>
</div>

<div class="section">
<h3>PROFILE</h3>
<p><?php echo $objective; ?></p>
</div>

<div class="section">
<h3>CONTACT</h3>
<p><?php echo $phone; ?></p>
<p><?php echo $email; ?></p>
<p><?php echo $address; ?></p>
<p><?php echo $linkedin; ?></p>
</div>

</div>

<div class="name">
<h1><?php echo $name; ?></h1>
<p><?php echo $role; ?></p>
</div>

<div class="right">

<div class="section">
<h3>EDUCATION</h3>
<p><?php echo $tenth; ?></p>
<p><?php echo $twelfth; ?></p>
<p><?php echo $graduation; ?></p>
<p><?php echo $postgrad; ?></p>
</div>

<div class="section">
<h3>SKILLS</h3>
<ul>
<?php
foreach($skills as $skill){
echo "<li>$skill</li>";
}
?>
</ul>
</div>

<div class="section">
<h3>PROJECTS</h3>
<?php
for($i=0;$i<count($project_name);$i++){
echo "<b>".$project_name[$i]."</b>";
echo "<p>".$project_desc[$i]."</p>";
}
?>
</div>

<div class="section">
<h3>EXPERIENCE</h3>
<p><?php echo $company; ?></p>
<p><?php echo $role; ?></p>
<p><?php echo $duration; ?></p>
</div>

<div class="section">
<h3>ACHIEVEMENTS</h3>
<p><?php echo $achievement; ?></p>
</div>

<div class="section">
<h3>ACTIVITIES</h3>
<p><?php echo $activities; ?></p>
</div>

</div>

</div>

<script>

function changeTheme(left,strip){
document.documentElement.style.setProperty('--leftColor',left);
document.documentElement.style.setProperty('--stripColor',strip);
}

function downloadPDF(){

var element = document.getElementById("resume");

var opt = {
margin:0,
filename:'Professional_Resume.pdf',
html2canvas:{scale:2},
jsPDF:{unit:'mm',format:'a4',orientation:'portrait'}
};

html2pdf().set(opt).from(element).save();

}

</script>

</body>
</html>

