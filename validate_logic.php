<?php
include "config.php";
session_start();

header("Content-Type: application/json");

// Security: Check authentication
if(!isset($_SESSION['team_id'])){
    echo json_encode(["status"=>"error", "message"=>"Unauthorized"]);
    exit();
}

// Security: Parse and validate input
$data = json_decode(file_get_contents("php://input"), true);
$steps = isset($data['steps']) ? $data['steps'] : [];
$challenge_id = isset($data['challenge_id']) ? (int)$data['challenge_id'] : 4;
$team_id = (int)$_SESSION['team_id'];

// Get correct answer and points from database
$challenge_stmt = $conn->prepare("SELECT flag, points FROM challenges WHERE id = ?");
$challenge_stmt->bind_param("i", $challenge_id);
$challenge_stmt->execute();
$challenge = $challenge_stmt->get_result()->fetch_assoc();

if(!$challenge){
    echo json_encode(["status"=>"error", "message"=>"Invalid challenge"]);
    exit();
}

// Parse correct steps from flag field (stored as JSON array string)
$correct = json_decode($challenge['flag'], true);
if(!is_array($correct)){
    // Fallback to hardcoded if not in proper format
    $correct = ["Decode Base64", "Reverse String", "Remove Salt", "Runtime Validator"];
}

// Security: Use prepared statement to prevent duplicate submissions
$check_stmt = $conn->prepare("SELECT id FROM submissions WHERE team_id = ? AND challenge_id = ?");
$check_stmt->bind_param("ii", $team_id, $challenge_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if($check_result->num_rows > 0){
    echo json_encode(["status"=>"already"]);
    exit();
}

// Check solution
if($steps === $correct){
    $points = (int)$challenge['points'];
    
    // Security: Use prepared statements
    $insert_stmt = $conn->prepare("INSERT INTO submissions (team_id, challenge_id) VALUES (?, ?)");
    $insert_stmt->bind_param("ii", $team_id, $challenge_id);
    $insert_stmt->execute();
    
    $update_stmt = $conn->prepare("UPDATE teams SET score = score + ?, last_submit = NOW() WHERE id = ?");
    $update_stmt->bind_param("ii", $points, $team_id);
    $update_stmt->execute();
    
    echo json_encode(["status"=>"correct"]);
} else {
    echo json_encode(["status"=>"wrong"]);
}