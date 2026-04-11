<?php
include '../config.php';
session_start();

// Admin credentials now loaded from .env file via config.php
$admin_user = env('ADMIN_USERNAME', 'adminbughunter');
$admin_pass = env('ADMIN_PASSWORD', 'bug@1234');

if(isset($_POST['login'])){
    if($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass){
        $_SESSION['admin'] = true;
        session_regenerate_id(true);
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Credentials";
    }
}
?>

<script>
let lastState = null;

function checkForChanges(){
    fetch('event_status.php')
    .then(res => res.json())
    .then(data => {

        let currentState = JSON.stringify(data);

        if(lastState && lastState !== currentState){
            // 🔥 something changed → reload
            location.reload();
        }

        lastState = currentState;
    });
}

// check every 2 sec
setInterval(checkForChanges, 2000);
</script>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-login">
    <h2>Bug Hunter Admin Panel</h2>

    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>