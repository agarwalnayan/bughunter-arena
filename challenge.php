<?php
date_default_timezone_set('Asia/Kolkata');
session_start();
include 'config.php';

/* ================= SECURITY CHECKS ================= */

// 🔐 Login check
if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

// 🔐 Event check (VERY IMPORTANT)
$event = $conn->query("SELECT is_active, start_time, duration_minutes FROM event_control WHERE id=1")->fetch_assoc();

if(!$event['is_active']){
    header("Location: waiting.php");
    exit();
}

// 🔐 Time check (prevent playing after time ends)
if($event['start_time']){
    $start = strtotime($event['start_time']);
    $end = $start + ($event['duration_minutes'] * 60);

    if(time() >= $end){
        echo "<h2 style='text-align:center;margin-top:50px;'>⛔ Event Ended!</h2>";
        exit();
    }
}

// 🔐 Prevent back button cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* ================= VALIDATE CHALLENGE ================= */

if(!isset($_GET['id'])){
    header("Location: arena.php");
    exit();
}

$challenge_id = intval($_GET['id']);
$team_id = $_SESSION['team_id'];

$result = $conn->query("SELECT * FROM challenges WHERE id=$challenge_id");

if($result->num_rows == 0){
    echo "Invalid Challenge";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<title><?php echo $row['title']; ?></title>
<link rel="stylesheet" href="/bughunter/style.css">
</head>

<body>

<div class="challenge-wrapper">
    <div class="challenge-page-card">

        <!-- HEADER -->
        <div class="challenge-header">
            <h1 class="challenge-title">
                <?php echo $row['title']; ?>
            </h1>

            <div class="challenge-meta">
                <span class="meta-pill">
                    <?php echo $row['points']; ?> Points
                </span>

                <span class="meta-pill difficulty">
                    <?php echo $row['category']; ?>
                </span>
            </div>
        </div>

        <!-- CHALLENGE CONTENT -->
        <div class="challenge-terminal">

            <?php
            $type = $row['type'];
            $path = "challenges/type_" . $type . ".php";

            if(file_exists($path)){
                include $path;
            } else {
                echo "Challenge type not configured.";
            }
            ?>

        </div>

        <!-- BACK BUTTON -->
        <button class="back-btn" onclick="window.location.href='/bughunter/arena.php'">
            ⬅ Back to Arena
        </button>

    </div>
</div>

<!-- 🔥 REAL-TIME EVENT SYNC -->
<script src="event_check.js"></script>

</body>
</html>