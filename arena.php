<?php
date_default_timezone_set('Asia/Kolkata');
session_start();
include 'config.php';

if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

$team_id = $_SESSION['team_id'];

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* ================= EVENT CONTROL ================= */

$event = $conn->query("SELECT * FROM event_control WHERE id=1")->fetch_assoc();

if($event['is_active'] == 0){
    header("Location: waiting.php");
    exit();
}

if(!$event['start_time']){
    header("Location: waiting.php");
    exit();
}

$start_time = strtotime($event['start_time']);
$duration = ($event['duration_minutes'] ?? 180) * 60;
$end_time = $start_time + $duration;

if(time() >= $end_time){
    echo "<h2 style='text-align:center;margin-top:50px;'>Event Ended!</h2>";
    exit();
}

/* ================= FETCH DATA ================= */

$result = $conn->query("SELECT * FROM challenges ORDER BY id ASC");

$team_score = $conn->query("SELECT score FROM teams WHERE id=$team_id")
                   ->fetch_assoc()['score'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bug Hunter Arena</title>
    <link rel="stylesheet" href="/bughunter/style.css">
</head>
<body>

<div class="dashboard-container">

    <!-- HEADER -->
    <div style="text-align:center; margin-bottom:40px;">

        <h2 style="margin:0;">
            <?php echo $_SESSION['team_name']; ?>
        </h2>

        <p style="margin:5px 0 15px 0; color:#38bdf8; font-size:18px;">
            Score: <?php echo $team_score; ?>
        </p>

        <div>
            ⏱ <span id="timer"></span>
            &nbsp;&nbsp; | &nbsp;&nbsp;
            <a href="leaderboard.php">Leaderboard</a>
            &nbsp; | &nbsp;
            <a href="logout.php">Logout</a>
        </div>

    </div>

    <!-- CHALLENGES GRID -->
    <div class="challenge-grid">

    <?php while($row = $result->fetch_assoc()) { 

        $solved = $conn->query("SELECT id FROM submissions 
                                WHERE team_id=$team_id 
                                AND challenge_id=".$row['id']);

        $solve_count = $conn->query("SELECT COUNT(*) as total 
                                     FROM submissions 
                                     WHERE challenge_id=".$row['id'])
                            ->fetch_assoc()['total'];

        $is_locked = false;

        if($row['category'] == 'Advanced' && $team_score < 500){
            $is_locked = true;
        }
    ?>

        <div class="challenge-card">

            <div class="card-header">
                <h3><?php echo $row['title']; ?></h3>
                <span class="badge <?php echo strtolower(str_replace(' ', '-', $row['category'])); ?>">
                    <?php echo $row['category']; ?>
                </span>
            </div>

            <p class="points"><?php echo $row['points']; ?> Points</p>
            <p class="desc"><?php echo $row['description']; ?></p>

            <p class="solve-count">Solved by <?php echo $solve_count; ?> teams</p>

            <?php if($solved->num_rows > 0) { ?>
                <div class="solved-badge">✔ Solved</div>

            <?php } elseif($is_locked) { ?>
                <div class="locked">🔒 Unlock at 500 points</div>

            <?php } else { ?>
                <a href="challenge.php?id=<?php echo $row['id']; ?>" class="play-btn">
                    Play Now
                </a>
            <?php } ?>

           </div>

             <?php } ?>

    </div>

</div>

<!-- TIMER SCRIPT -->
<script>
var endTime = <?php echo $end_time * 1000; ?>;

function updateTimer() {
    var now = new Date().getTime();
    var distance = endTime - now;

    if (distance <= 0) {
        document.getElementById("timer").innerHTML = "Time Up!";
        setTimeout(function(){ location.reload(); }, 2000);
        return;
    }

    var hours = Math.floor(distance / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById("timer").innerHTML =
        hours + "h " + minutes + "m " + seconds + "s";
}

setInterval(updateTimer, 1000);
updateTimer();

</script>

<script src="event_check.js"></script>
</body>
</html>