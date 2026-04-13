<?php
include 'config.php';
session_start();

// Security: Prevent back button cache (must be first)
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Security: Login check
if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

// Security: Event check with prepared statement
$stmt = $conn->prepare("SELECT is_active, start_time, duration_minutes FROM event_control WHERE id=1");
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if(!$event || !$event['is_active']){
    header("Location: waiting.php");
    exit();
}

// Security: Time check (prevent playing after time ends)
if($event['start_time']){
    $start = strtotime($event['start_time']);
    // Use duration from database ONLY (admin controlled)
    $duration_minutes = (int)($event['duration_minutes'] ?? 120);
    $end = $start + ($duration_minutes * 60);

    if(time() >= $end){
        echo "<h2 style='text-align:center;margin-top:50px;'> Event Ended!</h2>";
        exit();
    }
}

/* ================= VALIDATE CHALLENGE ================= */

if(!isset($_GET['id'])){
    header("Location: arena.php");
    exit();
}

// Security: Cast to int to prevent injection
$challenge_id = (int)$_GET['id'];
$team_id = (int)$_SESSION['team_id'];

// Security: Use prepared statement
$stmt = $conn->prepare("SELECT * FROM challenges WHERE id = ?");
$stmt->bind_param("i", $challenge_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "Invalid Challenge";
    exit();
}

$row = $result->fetch_assoc();

// Calculate event end time for timer
$stmt2 = $conn->prepare("SELECT start_time, duration_minutes FROM event_control WHERE id=1");
$stmt2->execute();
$event = $stmt2->get_result()->fetch_assoc();
$end_time = 0;
if($event && $event['start_time']){
    $start = strtotime($event['start_time']);
    $duration = (int)($event['duration_minutes'] ?? 120) * 60;
    $end_time = $start + $duration;
}

?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($row['title'] ?? 'Challenge', ENT_QUOTES, 'UTF-8'); ?></title>
<link rel="stylesheet" href="/bughunter/style.css">
</head>

<body>

<div class="challenge-wrapper">
    <div class="challenge-page-card">

        <!-- HEADER -->
        <div class="challenge-header">
            <h1 class="challenge-title">
                <?php echo htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
            </h1>

            <div class="challenge-meta">
                <span class="meta-pill">
                    <?php echo (int)($row['points'] ?? 0); ?> Points
                </span>

                <span class="meta-pill difficulty">
                    <?php echo htmlspecialchars($row['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </span>
            </div>
        </div>

        <!-- CHALLENGE CONTENT -->
        <div class="challenge-terminal">

            <?php
            // Security: Whitelist allowed challenge types to prevent LFI
            $allowed_types = ['inspect', 'decode', 'bypass', 'logic', 'obfuscated', 'final'];
            $type = $row['type'] ?? '';
            
            if(in_array($type, $allowed_types, true)){
                $path = "challenges/type_" . $type . ".php";
                if(file_exists($path)){
                    include $path;
                } else {
                    echo "Challenge type not configured.";
                }
            } else {
                echo "Invalid challenge type.";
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