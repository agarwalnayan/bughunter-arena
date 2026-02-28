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

/* Fetch Challenge */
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
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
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

        <div class="divider"></div>

        <p class="challenge-description">
            <?php echo $row['description']; ?>
        </p>

        <!-- CHALLENGE CONTENT -->
        <div class="challenge-terminal">

            <?php
            $type = strtolower($row['type']);
            $path = __DIR__ . "/challenges/type_" . $type . ".php";

            if(file_exists($path)){
                include $path;
            } else {
                echo "<p>Challenge configuration missing.</p>";
            }
            ?>

        </div>

        <!-- EXTRACTION FORM (neutral wording) -->
        <form action="submit.php" method="POST" class="flag-form">
            <input type="hidden" name="challenge_id" value="<?php echo $row['id']; ?>">
            <input type="text" name="flag" placeholder="Enter Recovered Output" required>
            <button type="submit">Validate Output</button>
        </form>

        <a href="arena.php" class="back-btn">⬅ Return to Arena</a>

    </div>

</div>

</body>
</html>