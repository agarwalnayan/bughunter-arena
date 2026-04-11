<?php
include 'config.php';
session_start();

// Security: Disable caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Security: Login check
if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

// Security: Cast to int to prevent injection
$team_id = (int)$_SESSION['team_id'];
$challenge_id = isset($_POST['challenge_id']) ? (int)$_POST['challenge_id'] : 0;
$flag = isset($_POST['flag']) ? trim($_POST['flag']) : '';

/* ================= EVENT CONTROL ================= */

$stmt = $conn->prepare("SELECT start_time, duration_minutes FROM event_control WHERE id=1");
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    die("Event configuration error");
}

$start_time = strtotime($event['start_time']);
// Use duration from database ONLY (admin controlled)
$duration_minutes = (int)($event['duration_minutes'] ?? 120);
$duration = $duration_minutes * 60;
$end_time = $start_time + $duration;

if(time() > $end_time){
    $status = "ended";
    $message = "Event has ended. No more submissions allowed.";
}
else {
    // Security: Use prepared statement
    $stmt = $conn->prepare("SELECT id, type, flag, points FROM challenges WHERE id = ?");
    $stmt->bind_param("i", $challenge_id);
    $stmt->execute();
    $challenge = $stmt->get_result()->fetch_assoc();

    if(!$challenge){
        die("Invalid Challenge.");
    }

    // Security: Simplified flag validation (all types use same comparison)
    $isCorrect = (trim($flag) === trim($challenge['flag']));

    /* ================= CHECK IF ALREADY SOLVED ================= */
    // Security: Use prepared statement
    $check_stmt = $conn->prepare("SELECT id FROM submissions WHERE team_id = ? AND challenge_id = ?");
    $check_stmt->bind_param("ii", $team_id, $challenge_id);
    $check_stmt->execute();
    $already = $check_stmt->get_result();

    if($already->num_rows > 0){

        $status = "info";
        $message = "Challenge already completed.";

    }
    else {
        if($isCorrect){
            // Security: Use prepared statements for all database operations
            $insert_stmt = $conn->prepare("INSERT INTO submissions (team_id, challenge_id) VALUES (?, ?)");
            $insert_stmt->bind_param("ii", $team_id, $challenge_id);
            $insert_stmt->execute();

            $points = (int)$challenge['points'];
            $update_stmt = $conn->prepare("UPDATE teams SET score = score + ?, last_submit = NOW() WHERE id = ?");
            $update_stmt->bind_param("ii", $points, $team_id);
            $update_stmt->execute();

            $status = "correct";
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
            <h2 style="color:#38bdf8;">+<?php echo (int)$points; ?> Points</h2>

        <?php } elseif($status == "wrong"){ ?>
            <h1 style="color:#ef4444;">✖ Invalid Extraction Key</h1>

        <?php } elseif($status == "info"){ ?>
            <h1 style="color:#eab308;">Already Solved</h1>

        <?php } else { ?>
            <h1 style="color:#94a3b8;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php } ?>

        <p style="margin-top:20px;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>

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