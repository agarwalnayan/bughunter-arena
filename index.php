<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){

    $team = trim($_POST['team']);
    $pass = $_POST['password'];

    // Step 1: Get team by name ONLY
    $stmt = $conn->prepare("SELECT * FROM teams WHERE team_name=?");
    $stmt->bind_param("s", $team);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        // Step 2: Verify hashed password
        if(password_verify($pass, $row['password'])){

            $_SESSION['team_id'] = $row['id'];
            $_SESSION['team_name'] = $row['team_name'];

            header("Location: waiting.php");
            exit();

        } else {
            $error = "Invalid Team Name or Password";
        }

    } else {
        $error = "Invalid Team Name or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bug Hunter Arena</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="bg-grid"></div>

<div class="auth-wrapper">

    <div class="auth-card">

        <h1>🐞 Bug Hunter Arena</h1>
        <p class="tagline">
    Reverse. Decode. Dominate<span class="cursor">|</span>
    </p>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="team" placeholder="Team Name" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Enter Arena</button>
        </form>

        <p class="register-link">
            New Team? <a href="register.php">Register Now</a>
        </p>

    </div>

</div>

</body>
</html>