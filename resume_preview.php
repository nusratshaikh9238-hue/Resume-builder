<?php
session_start();

/* Personal Info */
$_SESSION['name'] = $_POST['name'] ?? '';
$_SESSION['email'] = $_POST['email'] ?? '';
$_SESSION['phone'] = $_POST['phone'] ?? '';
$_SESSION['address'] = $_POST['address'] ?? '';
$_SESSION['linkedin'] = $_POST['linkedin'] ?? '';
$_SESSION['objective'] = $_POST['objective'] ?? '';

/* Education */
$_SESSION['tenth'] = $_POST['tenth'] ?? '';
$_SESSION['twelfth'] = $_POST['twelfth'] ?? '';
$_SESSION['graduation'] = $_POST['graduation'] ?? '';
$_SESSION['postgrad'] = $_POST['postgrad'] ?? '';

/* Skills (Multiple) */
$_SESSION['skills'] = isset($_POST['skills']) ? $_POST['skills'] : [];

/* Projects (Multiple) */
$_SESSION['project_name'] = isset($_POST['project_name']) ? $_POST['project_name'] : [];
$_SESSION['project_desc'] = isset($_POST['project_desc']) ? $_POST['project_desc'] : [];

/* Experience */
$_SESSION['company'] = $_POST['company'] ?? '';
$_SESSION['role'] = $_POST['role'] ?? '';
$_SESSION['duration'] = $_POST['duration'] ?? '';

/* Achievements */
$_SESSION['achievement'] = $_POST['achievement'] ?? '';

/* Activities */
$_SESSION['activities'] = $_POST['activities'] ?? '';

/* Photo Upload */

$photo = "";

if(isset($_FILES['photo']) && $_FILES['photo']['name'] != "")
{
if(!file_exists("uploads"))
{
mkdir("uploads");
}

$photo = "uploads/" . time() . "_" . $_FILES['photo']['name'];

move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
}

$_SESSION['photo'] = $photo;

/* Redirect */

header("Location: professional.php");
exit();
?>