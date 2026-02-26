<?php
session_start();

if(isset($_POST['login'])){
    if($_POST['username']=="adminbughunter" && $_POST['password']=="bug@1234"){
        $_SESSION['admin']=true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error="Invalid Credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-login">
    <h2>Bug Hunter Admin</h2>

    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>