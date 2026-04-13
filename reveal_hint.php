<?php
include 'config.php';
session_start();

header('Content-Type: application/json');

if(!isset($_SESSION['team_id'])){
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

$team_id = (int)$_SESSION['team_id'];
$challenge_id = isset($_POST['challenge_id']) ? (int)$_POST['challenge_id'] : 0;
$hint_level = isset($_POST['hint_level']) ? (int)$_POST['hint_level'] : 1;

// Points penalty for using hints
$penalties = [
    1 => 20,  // First hint: -20 points
    2 => 40,  // Second hint: -40 points
    3 => 60   // Third hint: -60 points
];

$penalty = $penalties[$hint_level] ?? 10;

// Check if hint already revealed for this team
$check = $conn->prepare("SELECT id FROM hint_usage WHERE team_id = ? AND challenge_id = ? AND hint_level = ?");
$check->bind_param("iii", $team_id, $challenge_id, $hint_level);
$check->execute();

if($check->get_result()->num_rows > 0){
    // Already revealed, just return hint without penalty
    $stmt = $conn->prepare("SELECT hint_text FROM challenge_hints WHERE challenge_id = ? AND hint_level = ?");
    $stmt->bind_param("ii", $challenge_id, $hint_level);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    echo json_encode([
        'hint' => $result['hint_text'] ?? 'No hint available',
        'already_revealed' => true,
        'penalty' => 0
    ]);
    exit();
}

// Record hint usage
$insert = $conn->prepare("INSERT INTO hint_usage (team_id, challenge_id, hint_level, points_deducted) VALUES (?, ?, ?, ?)");
$insert->bind_param("iiii", $team_id, $challenge_id, $hint_level, $penalty);
$insert->execute();

// Deduct points from team
$update = $conn->prepare("UPDATE teams SET score = GREATEST(0, score - ?) WHERE id = ?");
$update->bind_param("ii", $penalty, $team_id);
$update->execute();

// Get hint text
$stmt = $conn->prepare("SELECT hint_text FROM challenge_hints WHERE challenge_id = ? AND hint_level = ?");
$stmt->bind_param("ii", $challenge_id, $hint_level);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode([
    'hint' => $result['hint_text'] ?? 'No hint available',
    'penalty' => $penalty,
    'new_score' => null // Will be updated on page refresh
]);
?>
