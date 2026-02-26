<?php
include 'config.php';

if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

$team_id = $_SESSION['team_id'];
$challenge_id = $_POST['challenge_id'];
$flag = trim($_POST['flag']);

$event = $conn->query("SELECT * FROM event_control WHERE id=1")->fetch_assoc();

$start_time = strtotime($event['start_time']);
$duration = $event['duration_minutes'] * 60;
$end_time = $start_time + $duration;

if(time() > $end_time){
    echo "Event has ended. No more submissions allowed.";
    exit();
}

$challenge = $conn->query("SELECT * FROM challenges WHERE id=$challenge_id")->fetch_assoc();

$already = $conn->query("SELECT * FROM submissions 
                         WHERE team_id=$team_id 
                         AND challenge_id=$challenge_id");

if($already->num_rows == 0){

    if($flag === $challenge['flag']){

        $conn->query("INSERT INTO submissions (team_id, challenge_id) 
                      VALUES ($team_id, $challenge_id)");

        $conn->query("UPDATE teams 
                      SET score = score + ".$challenge['points'].", 
                      last_submit = NOW()
                      WHERE id=$team_id");

        echo "Correct! +".$challenge['points']." points 🎉";

    } else {

        $conn->query("UPDATE teams 
                      SET score = score - 10 
                      WHERE id=$team_id");

        echo "Wrong Flag! -10 penalty ❌";
    }

} else {
    echo "Already Solved!";
}

echo "<br><a href='arena.php'>Back to Arena</a>";
?>