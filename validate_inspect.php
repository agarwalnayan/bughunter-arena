<?php
session_start();
include "config.php";

if(!isset($_SESSION['team_id'])){
    exit("<div class='access-denied'>Unauthorized</div>");
}

$team_id = (int)$_SESSION['team_id'];
$challenge_id = isset($_POST['challenge_id']) ? (int)$_POST['challenge_id'] : 1;

$token = trim($_POST['token'] ?? '');

$correct_token = "markup_residue_2026";

if(strtolower($token) !== strtolower($correct_token)){
    echo "<div class='access-denied'>Invalid Token ❌</div>";
    exit();
}

/* Check already solved */
$stmt = $conn->prepare("SELECT id FROM submissions WHERE team_id=? AND challenge_id=?");
$stmt->bind_param("ii",$team_id,$challenge_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    echo "<div class='access-granted'>Already Solved ✔</div>";
    exit();
}

/* Insert submission */
$stmt = $conn->prepare("INSERT INTO submissions (team_id,challenge_id) VALUES (?,?)");
$stmt->bind_param("ii",$team_id,$challenge_id);
$stmt->execute();

/* Get points */
$stmt = $conn->prepare("SELECT points FROM challenges WHERE id=?");
$stmt->bind_param("i",$challenge_id);
$stmt->execute();
$challenge = $stmt->get_result()->fetch_assoc();

$points = (int)$challenge['points'];

/* Update score */
$stmt = $conn->prepare("UPDATE teams SET score = score + ?, last_submit = NOW() WHERE id=?");
$stmt->bind_param("ii",$points,$team_id);
$stmt->execute();

echo "<div class='access-granted'>Trace Confirmed ✔<br>+$points Points Awarded</div>";

?>