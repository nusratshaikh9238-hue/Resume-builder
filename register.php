<?php
session_start();
include "config.php";

$message="";

if(isset($_POST['register']))
{
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check duplicate email

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0)
{
$message = "<p class='error'>❌ Email already registered</p>";
}
else
{
$insert = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";

if(mysqli_query($conn,$insert))
{
$_SESSION['user']=$name;
header("location:dashboard.php");
exit();
}
else
{
$message = "<p class='error'>Something went wrong</p>";
}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<link rel="stylesheet" href="style2.css">
</head>

<body>

<div class="bg1"></div>
<div class="bg2"></div>

<div class="container">

<div class="logo">SRB</div>

<h1>Create Account</h1>

<?php echo $message; ?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<small id="strength"></small>

<button type="submit" name="register" class="btn">Register</button>

</form>

<br>

<a href="login.php" class="link">Already have account? Login</a>

</div>

<script>

const password = document.querySelector('input[name="password"]');
const strength = document.getElementById('strength');

password.addEventListener('keyup', () => {

if(password.value.length < 6){
strength.innerHTML="Weak Password";
strength.style.color="red";
}
else if(password.value.length < 10){
strength.innerHTML="Medium Password";
strength.style.color="orange";
}
else{
strength.innerHTML="Strong Password";
strength.style.color="lightgreen";
}

});

</script>

</body>
</html>