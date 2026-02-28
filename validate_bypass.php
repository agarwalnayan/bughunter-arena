<?php
session_start();
include "config.php";

if(!isset($_SESSION['team_id'])){
    exit("Unauthorized");
}

$team_id = $_SESSION['team_id'];
$challenge_id = 2;

$already = $conn->query("SELECT id FROM submissions 
                         WHERE team_id=$team_id 
                         AND challenge_id=$challenge_id");

if($already->num_rows > 0){
    echo "<div class='access-granted'>Already Solved ✔</div>";
    exit();
}

$conn->query("INSERT INTO submissions (team_id, challenge_id)
              VALUES ($team_id, $challenge_id)");

$challenge = $conn->query("SELECT points FROM challenges WHERE id=$challenge_id")->fetch_assoc();
$conn->query("UPDATE teams 
              SET score = score + ".$challenge['points'].",
              last_submit = NOW()
              WHERE id=$team_id");

echo "<div class='access-granted'>ACCESS GRANTED ✔<br>Points Awarded</div>";
?>