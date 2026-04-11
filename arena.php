<?php
include 'config.php';
session_start();

// Security: Disable caching first
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Security: Login check
if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

$team_id = (int)$_SESSION['team_id'];

/* ================= EVENT CONTROL ================= */

$stmt = $conn->prepare("SELECT is_active, start_time, duration_minutes FROM event_control WHERE id=1");
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if($event['is_active'] == 0){
    header("Location: waiting.php");
    exit();
}

if(!$event['start_time']){
    header("Location: waiting.php");
    exit();
}

$start_time = strtotime($event['start_time']);
// Use duration from database ONLY (set by admin, default 120 = 2 hours)
$duration_minutes = (int)($event['duration_minutes'] ?? 120);
$duration = $duration_minutes * 60;
$end_time = $start_time + $duration;

if(time() >= $end_time){
    echo "<h2 style='text-align:center;margin-top:50px;'>Event Ended!</h2>";
    exit();
}

/* ================= FETCH DATA ================= */

// Security: Use prepared statement for team score
$score_stmt = $conn->prepare("SELECT score FROM teams WHERE id = ?");
$score_stmt->bind_param("i", $team_id);
$score_stmt->execute();
$score_result = $score_stmt->get_result()->fetch_assoc();
$team_score = $score_result ? (int)$score_result['score'] : 0;

// Efficiency: Single query with JOIN to get challenges, solve status, and counts
$challenges_sql = "SELECT 
    c.*,
    s.id AS is_solved,
    (SELECT COUNT(*) FROM submissions WHERE challenge_id = c.id) AS solve_count
FROM challenges c
LEFT JOIN submissions s ON c.id = s.challenge_id AND s.team_id = ?
ORDER BY c.id ASC";

$challenges_stmt = $conn->prepare($challenges_sql);
$challenges_stmt->bind_param("i", $team_id);
$challenges_stmt->execute();
$result = $challenges_stmt->get_result();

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
            <?php echo htmlspecialchars($_SESSION['team_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8'); ?>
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

    <?php while($row = $result->fetch_assoc()): 
        $is_solved = !is_null($row['is_solved']);
        $solve_count = (int)$row['solve_count'];
        $is_locked = ($row['category'] === 'Advanced' && $team_score < 500);
    ?>

        <div class="challenge-card">

            <div class="card-header">
                <h3><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <span class="badge <?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $row['category'])), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
            </div>

            <p class="points"><?php echo (int)$row['points']; ?> Points</p>
            <p class="desc"><?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?></p>

            <p class="solve-count">Solved by <?php echo $solve_count; ?> team<?php echo $solve_count !== 1 ? 's' : ''; ?></p>

            <?php if($is_solved) { ?>
                <div class="solved-badge">✔ Solved</div>

            <?php } elseif($is_locked) { ?>
                <div class="locked">🔒 Unlock at 500 points</div>

            <?php } else { ?>
                <a href="challenge.php?id=<?php echo (int)$row['id']; ?>" class="play-btn">
                    Play Now
                </a>
            <?php } ?>

           </div>

    <?php endwhile; ?>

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