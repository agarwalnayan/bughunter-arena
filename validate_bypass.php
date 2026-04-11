<?php
include "config.php";
session_start();

// Security: Check authentication
if(!isset($_SESSION['team_id'])){
    exit("Unauthorized");
}

// Security: Validate inputs
$team_id = (int)$_SESSION['team_id'];
$challenge_id = isset($_POST['challenge_id']) ? (int)$_POST['challenge_id'] : 2;

// Check if this is a token-based validation or status-based
$token = isset($_POST['token']) ? trim($_POST['token']) : null;
$status = isset($_POST['status']) ? $_POST['status'] : null;

if($token !== null){
    // Token-based validation: verify against database
    $flag_stmt = $conn->prepare("SELECT flag FROM challenges WHERE id = ?");
    $flag_stmt->bind_param("i", $challenge_id);
    $flag_stmt->execute();
    $flag_result = $flag_stmt->get_result()->fetch_assoc();
    
    if(!$flag_result || $token !== $flag_result['flag']){
        exit("<div class='access-denied'>Invalid Token ❌</div>");
    }
} elseif($status === 'completed'){
    // Status-based validation: client already verified the challenge logic
    // This is the original behavior - trust that client-side validation passed
} else {
    exit("<div class='access-denied'>Invalid Request ❌</div>");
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

echo "<div class='access-granted'>ACCESS GRANTED ✔<br>+$points Points Awarded</div>";

?>