<?php
session_start();
include "config.php";

$message="";

if(isset($_POST['login']))
{
$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
$row=mysqli_fetch_assoc($result);

if(password_verify($password,$row['password']))
{
$_SESSION['user']=$row['name'];
header("location:dashboard.php");
}
else
{
$message="<p class='error'>❌ Wrong Password</p>";
}
}
else
{
$message="<p class='error'>❌ Email not registered</p>";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="style3.css">
</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<div class="container">

<div class="logo">SR</div>

<h1>Welcome Back</h1>

<?php echo $message; ?>

<form method="POST" class="form">

<div class="input-group">
<input type="email" name="email" required>
<label>Email Address</label>
</div>

<div class="input-group">
<input type="password" name="password" required>
<label>Password</label>
</div>

<button class="btn" name="login">Login</button>

</form>

<br>

<a href="forgot.php" class="link">Forgot Password?</a>

<br><br>

<a href="register.php" class="link">Create New Account</a>

</div>

</body>
</html>