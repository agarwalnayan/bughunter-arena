<?php
include 'config.php';
session_start();

/* =========================
   FETCH REGISTRATION STATUS
========================= */
$reg_stmt = $conn->prepare("SELECT registration_open FROM event_control WHERE id=1");
$reg_stmt->execute();
$regRow = $reg_stmt->get_result()->fetch_assoc();
$registration_open = $regRow['registration_open'] ?? 0;

/* =========================
   LOGIN LOGIC
========================= */
if(isset($_POST['login'])){

    $team = trim($_POST['team']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, team_name, password FROM teams WHERE team_name = ?");
    $stmt->bind_param("s", $team);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        if(password_verify($pass, $row['password'])){
            // Security: Regenerate session ID on login
            session_regenerate_id(true);
            
            $_SESSION['team_id'] = (int)$row['id'];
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

        <?php if(isset($error)) echo "<p class='error'>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</p>"; ?>

        <!-- LOGIN FORM -->
        <form method="POST">
            <input type="text" name="team" placeholder="Team Name" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Enter Arena</button>
        </form>

        <p id="event-status" style="color:orange; text-align:center;"></p>

        <!-- REGISTRATION CONTROL -->
        <p class="register-link">
            <?php if($registration_open == 1){ ?>
                New Team? <a href="register.php">Register Now</a>
            <?php } else { ?>
                <span style="color:red;">⛔ Registration Closed</span>
            <?php } ?>
        </p>

    </div>

</div>

<!-- EVENT LIVE CHECK (AUTO STOP SYSTEM) -->
<script src="event_check.js"></script>

</body>
</html>