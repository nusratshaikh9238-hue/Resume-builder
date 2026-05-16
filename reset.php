<?php
include "config.php";

$message="";

if(isset($_GET['token']))
{
$token=$_GET['token'];

$check=mysqli_query($conn,"SELECT * FROM users WHERE reset_token='$token'");

if(mysqli_num_rows($check)==0)
{
die("Invalid Token");
}
}

if(isset($_POST['reset']))
{
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"UPDATE users SET password='$password', reset_token=NULL WHERE reset_token='$token'");

$message="<p class='success'>✔ Password Updated Successfully</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>
<link rel="stylesheet" href="style3.css">
</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<div class="container">

<div class="logo">SR</div>

<h1>Reset Password</h1>

<?php echo $message; ?>

<form method="POST" class="form">

<div class="input-group">
<input type="password" name="password" required>
<label>New Password</label>
</div>

<button class="btn" name="reset">Reset Password</button>

</form>

<br>

<a href="login.php" class="link">Back to Login</a>

</div>

</body>
</html>