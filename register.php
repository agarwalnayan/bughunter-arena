<?php
include 'config.php';
session_start();

// Check registration status with prepared statement
$event_stmt = $conn->prepare("SELECT registration_open FROM event_control WHERE id=1");
$event_stmt->execute();
$event = $event_stmt->get_result()->fetch_assoc();

if(isset($_POST['register']) && $event['registration_open']){

    $team = trim($_POST['team']);
    $member1 = trim($_POST['member1']);
    $member2 = trim($_POST['member2']);
    $college = trim($_POST['college']);

    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM teams WHERE team_name = ?");
    $check->bind_param("s", $team);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $error = "Team Name already exists!";
    } else {

        $stmt = $conn->prepare("INSERT INTO teams (team_name, password, member1, member2, college, score) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("sssss", $team, $pass, $member1, $member2, $college);

        if($stmt->execute()){
            $success = "Registration Successful! You can login now.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Bug Hunter Arena</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="bg-grid"></div>

<div class="auth-wrapper">

    <div class="auth-card">

        <h1>Team Registration</h1>

        <p id="reg-status" style="color:red; text-align:center;"></p>

        <?php 
        if(isset($error)) echo "<p class='error'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</p>";
        if(isset($success)) echo "<p class='success'>" . htmlspecialchars($success, ENT_QUOTES, 'UTF-8') . "</p>";
        ?>

        <?php if($event['registration_open']) { ?>
        <form method="POST">
            <input type="text" name="team" placeholder="Team Name" required>
            <input type="text" name="member1" placeholder="Member 1 Name" required>
            <input type="text" name="member2" placeholder="Member 2 Name" required>
            <input type="text" name="college" placeholder="College Name" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <button name="register">Register Team</button>
        </form>
        <?php } else { ?>
            <p style="color:red; text-align:center;">Registration is closed</p>
        <?php } ?>

        <p class="register-link">
            Already Registered? <a href="index.php">Login Here</a>
        </p>

    </div>

</div>

<script src="event_check.js"></script>

</body>
</html>