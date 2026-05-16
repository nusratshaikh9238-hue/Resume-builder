<?php 
session_start();

if(!isset($_SESSION['user'])) 
{
header("location:login.php");
}

$template = $_GET['template'];
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Resume</title>

<link rel="stylesheet" href="style4.css">

<style>

.form-container{
max-width:900px;
margin:auto;
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
animation:fadeIn 0.8s ease;
}

@keyframes fadeIn{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

.form-container h2{
margin-top:30px;
margin-bottom:10px;
color:#333;
border-bottom:2px solid #eee;
padding-bottom:5px;
}

.form-group{
margin-bottom:20px;
animation:slideUp 0.4s ease;
}

@keyframes slideUp{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

.form-group input,
.form-group textarea{
width:100%;
padding:12px;
border-radius:6px;
border:1px solid #ccc;
font-size:16px;
transition:0.3s;
}

.form-group input:focus,
.form-group textarea:focus{
border-color:#6f9796;
box-shadow:0 0 10px rgba(111,151,150,0.4);
outline:none;
}

textarea{
resize:none;
height:100px;
}

.btn-submit{
width:100%;
padding:15px;
background:#6f9796;
color:white;
border:none;
border-radius:6px;
font-size:18px;
cursor:pointer;
transition:0.3s;
}

.btn-submit:hover{
background:#5a7f7e;
transform:translateY(-2px);
}

.add-btn{
background:#e3c2ae;
color:black;
padding:8px 15px;
border:none;
border-radius:5px;
cursor:pointer;
margin-top:10px;
transition:0.3s;
}

.add-btn:hover{
transform:translateY(-2px);
box-shadow:0 5px 10px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<div class="container dashboard">

<div class="logo">SRB</div>
<h1>Create Your Resume</h1>

<div class="form-container">

<form action="resume_preview.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="template" value="<?php echo $template; ?>">

<!-- Personal Info -->

<h2>Personal Information</h2>

<div class="form-group">
<input type="text" name="name" placeholder="Full Name" required>
</div>

<div class="form-group">
<input type="email" name="email" placeholder="Email" required>
</div>

<div class="form-group">
<input type="text" name="phone" placeholder="Phone Number" required>
</div>

<div class="form-group">
<input type="text" name="address" placeholder="Address">
</div>

<div class="form-group">
<input type="text" name="linkedin" placeholder="LinkedIn Profile">
</div>

<div class="form-group">
<label>Upload Professional Photo</label>
<input type="file" name="photo">
</div>

<!-- Career Objective -->

<h2>Career Objective</h2>

<div class="form-group">
<textarea name="objective" placeholder="Write Career Objective"></textarea>
</div>

<!-- Education -->

<h2>Education</h2>

<div class="form-group">
<input type="text" name="tenth" placeholder="10th School + Percentage">
</div>

<div class="form-group">
<input type="text" name="twelfth" placeholder="12th College + Percentage">
</div>

<div class="form-group">
<input type="text" name="graduation" placeholder="Graduation + Percentage">
</div>

<div class="form-group">
<input type="text" name="postgrad" placeholder="Post Graduation (Optional)">
</div>

<!-- Skills -->

<h2>Skills</h2>

<div id="skills">
<div class="form-group">
<input type="text" name="skills[]" placeholder="Skill">
</div>
</div>

<button type="button" class="add-btn" onclick="addSkill()">+ Add More Skill</button>

<!-- Projects -->

<h2>Projects</h2>

<div id="projects">

<div class="form-group">
<input type="text" name="project_name[]" placeholder="Project Name">
</div>

<div class="form-group">
<textarea name="project_desc[]" placeholder="Project Description"></textarea>
</div>

</div>

<button type="button" class="add-btn" onclick="addProject()">+ Add More Project</button>

<!-- Experience -->

<h2>Experience</h2>

<div class="form-group">
<input type="text" name="company" placeholder="Company Name">
</div>

<div class="form-group">
<input type="text" name="role" placeholder="Role">
</div>

<div class="form-group">
<input type="text" name="duration" placeholder="Duration">
</div>

<!-- Achievements -->

<h2>Achievements</h2>

<div class="form-group">
<textarea name="achievement"></textarea>
</div>

<!-- Activities -->

<h2>Extra Curricular Activities</h2>

<div class="form-group">
<textarea name="activities"></textarea>
</div>

<br>

<button class="btn-submit">Generate Resume</button>

</form>

</div>

</div>

<script>

function addSkill()
{
let html = `
<div class="form-group">
<input type="text" name="skills[]" placeholder="Skill">
</div>
`;

document.getElementById("skills").insertAdjacentHTML("beforeend",html);
}

function addProject()
{
let html = `
<div class="form-group">
<input type="text" name="project_name[]" placeholder="Project Name">
</div>

<div class="form-group">
<textarea name="project_desc[]" placeholder="Project Description"></textarea>
</div>
`;

document.getElementById("projects").insertAdjacentHTML("beforeend",html);
}

</script>

</body>
</html>