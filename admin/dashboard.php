<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "../config.php";
date_default_timezone_set('Asia/Kolkata');

$event = $conn->query("SELECT * FROM event_control WHERE id=1")->fetch_assoc();

$totalTeams = $conn->query("SELECT COUNT(*) as t FROM teams")->fetch_assoc()['t'];
$totalSubs = $conn->query("SELECT COUNT(*) as s FROM submissions")->fetch_assoc()['s'];

$leader = $conn->query("SELECT team_name, score FROM teams ORDER BY score DESC LIMIT 1")->fetch_assoc();
$teams = $conn->query("SELECT * FROM teams ORDER BY score DESC");

/* ================= TIMER LOGIC ================= */
$remaining = 0;

if($event['is_active'] && $event['start_time']){
    
    $start = strtotime($event['start_time']);
    $duration = $event['duration_minutes'] ?? 180;

    $end = $start + ($duration * 60);

    $remaining = $end - time();
    if($remaining < 0) $remaining = 0;

    // Auto stop event
    if($remaining <= 0){
        $conn->query("UPDATE event_control SET is_active=0 WHERE id=1");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bug Hunter Control Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-wrapper">

<h1>Bug Hunter Admin Panel</h1>

<!-- RESET MESSAGE -->
<?php if(isset($_SESSION['reset_message'])) { ?>
    <div style="background:#065f46;padding:12px;border-radius:8px;margin-bottom:20px;">
        <?php 
            echo $_SESSION['reset_message']; 
            unset($_SESSION['reset_message']); 
        ?>
    </div>
<?php } ?>

<!-- STATUS BAR -->
<div class="top-bar">
    <div>
        Event Status:
        <span class="status-pill <?php echo $event['is_active'] ? 'running' : 'stopped'; ?>">
            <?php echo $event['is_active'] ? "Running" : "Stopped"; ?>
        </span>
    </div>

    <div>
        Registration:
        <span class="status-pill <?php echo $event['registration_open'] ? 'running' : 'stopped'; ?>">
            <?php echo $event['registration_open'] ? "Open" : "Closed"; ?>
        </span>
    </div>

    <div>
        Time Left:
        <strong id="timer">
            <?php 
            $h = floor($remaining / 3600);
            $m = floor(($remaining % 3600) / 60);
            $s = $remaining % 60;
            echo sprintf("%02d:%02d:%02d", $h, $m, $s);
            ?>
        </strong>
    </div>
</div>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <p>Total Teams</p>
        <h3><?php echo $totalTeams; ?></h3>
    </div>

    <div class="stat-card">
        <p>Total Submissions</p>
        <h3><?php echo $totalSubs; ?></h3>
    </div>

    <div class="stat-card">
        <p>Top Team</p>
        <h3><?php echo $leader['team_name'] ?? "N/A"; ?></h3>
    </div>

    <div class="stat-card">
        <p>Highest Score</p>
        <h3><?php echo $leader['score'] ?? 0; ?></h3>
    </div>
</div>

<!-- CONTROL BUTTONS -->
<div class="control-panel">
    <a href="start.php" class="btn">Start Event</a>
    <a href="stop.php" class="btn">Stop Event</a>
    <a href="reset.php" class="btn">Reset Timer</a>

    <a href="toggle_registration.php" class="btn">
        <?php echo $event['registration_open'] ? "Close Registration" : "Open Registration"; ?>
    </a>

    <a href="reset_scores.php" class="btn">Reset Scores</a>
    <a href="download.php" class="btn">Download CSV</a>

    <a href="leaderboard_display.php" target="_blank" class="btn">
        Projector Leaderboard
    </a>
</div>

<!-- LEADERBOARD -->
<h2>Live Leaderboard</h2>

<table>
<tr>
    <th>Rank</th>
    <th>Team</th>
    <th>College</th>
    <th>Score</th>
    <th>Actions</th>
</tr>

<?php 
$rank = 1;
while($team = $teams->fetch_assoc()) { 
?>
<tr>
    <td><?php echo $rank++; ?></td>
    <td><?php echo $team['team_name']; ?></td>
    <td><?php echo $team['college']; ?></td>
    <td><?php echo $team['score']; ?></td>
    <td>
        <a href="reset_team_password.php?id=<?php echo $team['id']; ?>" class="btn" style="padding:6px 10px; font-size:12px;">
            Reset Password
        </a>

        <a href="delete_team.php?id=<?php echo $team['id']; ?>" 
           style="color:#f87171; margin-left:8px; font-size:13px; text-decoration:none;">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>

<!-- RECENT SUBMISSIONS -->
<div class="log-box">
    <h3>Recent Submissions</h3>

    <?php
    $logs = $conn->query("
        SELECT teams.team_name, challenges.title, submissions.solved_at
        FROM submissions
        JOIN teams ON submissions.team_id = teams.id
        JOIN challenges ON submissions.challenge_id = challenges.id
        ORDER BY submissions.solved_at DESC
        LIMIT 10
    ");

    if($logs->num_rows > 0){
        while($log = $logs->fetch_assoc()){
            echo "<div class='log-item'>
                    ".$log['team_name']." solved ".$log['title']." at ".$log['solved_at']."
                  </div>";
        }
    } else {
        echo "<div class='log-item'>No submissions yet.</div>";
    }
    ?>
</div>

<div class="logout">
    <a href="logout.php">Logout</a>
</div>

</div>

<!-- TIMER -->
<script>
let timeLeft = <?php echo $remaining; ?>;

function updateTimer(){
    if(timeLeft <= 0){
        document.getElementById("timer").innerText = "Time Up!";
        return;
    }

    let h = Math.floor(timeLeft / 3600);
    let m = Math.floor((timeLeft % 3600) / 60);
    let s = timeLeft % 60;

    document.getElementById("timer").innerText =
        String(h).padStart(2,'0') + ":" +
        String(m).padStart(2,'0') + ":" +
        String(s).padStart(2,'0');

    timeLeft--;
}

setInterval(updateTimer, 1000);
</script>

<!-- ONLY ONE REFRESH SYSTEM -->
<script>
setTimeout(function(){
    window.location.reload();
}, 5000);
</script>

</body>
</html>