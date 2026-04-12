<?php
include 'config.php';
session_start();

if(!isset($_SESSION['team_id'])){
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit();
}

$team_id = $_SESSION['team_id'];
$challenge_id = intval($_POST['challenge_id'] ?? 0);
$answer = $_POST['answer'] ?? '';

// Challenge answers
$correct_answers = [
    1 => 'BH5_INSPECT_TOKEN',
    2 => 'admin2026', // Special handling in JS
    3 => 'SERVICE_RESTORED',
    4 => 'Decode Base64,Reverse String,Remove Salt,Runtime Validator',
    5 => 'BREACH_COMPLETE',
    6 => 'BH5_ROOT_FLAG_2026'
];

// Check if already completed
$check = $conn->query("SELECT id FROM submissions WHERE team_id = $team_id AND challenge_id = $challenge_id AND status='correct'");
if($check->num_rows > 0){
    // Get current score
    $score_result = $conn->query("SELECT score FROM teams WHERE id = $team_id");
    $score_row = $score_result->fetch_assoc();
    echo json_encode(['status' => 'already', 'new_score' => $score_row['score']]);
    exit();
}

// Verify answer
$is_correct = false;
if($challenge_id === 2){
    // Special handling - already validated in JS, just check it contains admin
    $is_correct = (strpos($answer, 'admin') !== false);
} else {
    $is_correct = ($answer === ($correct_answers[$challenge_id] ?? ''));
}

if($is_correct){
    // Calculate points (100 base - hint penalties)
    $base_points = 100;
    $hint_result = $conn->query("SELECT COALESCE(SUM(penalty), 0) as total FROM hints WHERE team_id = $team_id AND challenge_id = $challenge_id");
    $hint_row = $hint_result->fetch_assoc();
    $penalty = intval($hint_row['total'] ?? 0);
    $points = max(10, $base_points - $penalty);
    
    // Record submission
    $conn->query("INSERT INTO submissions (team_id, challenge_id, status, points_earned, submitted_at) 
                 VALUES ($team_id, $challenge_id, 'correct', $points, NOW())");
    
    // Update team score
    $conn->query("UPDATE teams SET score = score + $points WHERE id = $team_id");
    
    // Get new score
    $score_result = $conn->query("SELECT score FROM teams WHERE id = $team_id");
    $score_row = $score_result->fetch_assoc();
    
    echo json_encode([
        'status' => 'success',
        'points' => $points,
        'new_score' => $score_row['score']
    ]);
} else {
    // Record failed attempt
    $conn->query("INSERT INTO submissions (team_id, challenge_id, status, submitted_at) 
                 VALUES ($team_id, $challenge_id, 'wrong', NOW())");
    echo json_encode(['status' => 'wrong']);
}
?>
