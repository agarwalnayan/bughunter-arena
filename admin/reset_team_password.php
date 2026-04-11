<?php
include "../config.php";
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);

if(isset($_POST['update'])){

    $newPassword = $_POST['new_password'];

    $conn->query("UPDATE teams SET password='$newPassword' WHERE id=$id");

    $_SESSION['reset_message'] = "Password Updated Successfully!";
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-wrapper">

<h2>Set New Password</h2>

<form method="POST">
    <input type="password" name="new_password" placeholder="Enter New Password" required>
    <br><br>
    <button type="submit" name="update" class="btn">Update Password</button>
</form>

</div>

</body>
</html>