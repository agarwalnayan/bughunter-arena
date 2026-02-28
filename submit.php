<?php
session_start();
include 'config.php';
date_default_timezone_set('Asia/Kolkata');

if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

$team_id = $_SESSION['team_id'];
$challenge_id = intval($_POST['challenge_id']);
$flag = trim($_POST['flag']);

/* ================= EVENT CONTROL ================= */

$event = $conn->query("SELECT * FROM event_control WHERE id=1")->fetch_assoc();

$start_time = strtotime($event['start_time']);
$duration = $event['duration_minutes'] * 60;
$end_time = $start_time + $duration;

if(time() > $end_time){
    $status = "ended";
    $message = "Event has ended. No more submissions allowed.";
}
else {

    $challenge = $conn->query("SELECT * FROM challenges WHERE id=$challenge_id")->fetch_assoc();

    if(!$challenge){
        die("Invalid Challenge.");
    }

    $type = $challenge['type'];
    $isCorrect = false;

    /* ================= TYPE BASED VALIDATION ================= */

    switch($type){

        case "inspect":
        case "decode":
        case "obfuscation":
        case "final":
            if($flag === $challenge['flag']){
                $isCorrect = true;
            }
            break;

        case "logic":
            if(trim($flag) == trim($challenge['flag'])){
                $isCorrect = true;
            }
            break;

        case "bypass":
            if($flag === $challenge['flag']){
                $isCorrect = true;
            }
            break;
    }

    /* ================= CHECK IF ALREADY SOLVED ================= */

    $already = $conn->query("SELECT id FROM submissions 
                             WHERE team_id=$team_id 
                             AND challenge_id=$challenge_id");

    if($already->num_rows > 0){

        $status = "info";
        $message = "Challenge already completed.";

    }
    else {

        if($isCorrect){

            $conn->query("INSERT INTO submissions (team_id, challenge_id) 
                          VALUES ($team_id, $challenge_id)");

            $conn->query("UPDATE teams 
                          SET score = score + ".$challenge['points'].",
                          last_submit = NOW()
                          WHERE id=$team_id");

            $status = "correct";
            $points = $challenge['points'];
            $message = "Extraction Successful.";

        }
        else {

            $status = "wrong";
            $points = 0;
            $message = "Invalid Extraction Key.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submission Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="challenge-wrapper">

    <div class="challenge-page-card">

        <?php if($status == "correct"){ ?>
            <h1 style="color:#22c55e;">✔ Extraction Verified</h1>
            <h2 style="color:#38bdf8;">+<?php echo $points; ?> Points</h2>

        <?php } elseif($status == "wrong"){ ?>
            <h1 style="color:#ef4444;">✖ Invalid Extraction Key</h1>

        <?php } elseif($status == "info"){ ?>
            <h1 style="color:#eab308;">Already Solved</h1>

        <?php } else { ?>
            <h1 style="color:#94a3b8;"><?php echo $message; ?></h1>
        <?php } ?>

        <p style="margin-top:20px;"><?php echo $message; ?></p>

        <div class="divider"></div>

        <p>Redirecting to Arena in <span id="countdown">5</span> seconds...</p>

        <a href="arena.php" class="play-btn" style="margin-top:20px;">
            Return to Arena
        </a>

    </div>

</div>

<script>
let seconds = 5;
let countdown = document.getElementById("countdown");

let timer = setInterval(function(){
    seconds--;
    countdown.innerHTML = seconds;

    if(seconds <= 0){
        clearInterval(timer);
        window.location.href = "arena.php";
    }
}, 1000);
</script>

</body>
</html>