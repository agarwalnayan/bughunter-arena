<?php
date_default_timezone_set('Asia/Kolkata');
session_start();
include 'config.php';

if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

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

        <!-- <p class="challenge-description">
            <?php echo $row['description']; ?>
        </p> -->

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


        <a href="arena.php" class="back-btn">⬅ Back to Arena</a>

    </div>

</div>

</body>
</html>