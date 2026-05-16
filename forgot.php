<?php
include "config.php";

$message="";

if(isset($_POST['submit']))
{
$email=$_POST['email'];

$check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check)>0)
{
$token=md5(rand());

mysqli_query($conn,"UPDATE users SET reset_token='$token' WHERE email='$email'");

header("location:reset.php?token=$token");
exit();
}
else
{
$message="<p class='error'>❌ Email not found</p>";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<link rel="stylesheet" href="style3.css">
</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<div class="container">

<div class="logo">SR</div>

<h1>Forgot Password</h1>

<?php echo $message; ?>

<form method="POST" class="form">

<div class="input-group">
<input type="email" name="email" required>
<label>Email Address</label>
</div>

<button class="btn" name="submit">Send Reset Link</button>

</form>

<br>

<a href="login.php" class="link">Back to Login</a>

</div>

</body>
</html>