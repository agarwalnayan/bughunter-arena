<?php
include "config.php";

// Security: Set proper JSON headers
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Security: Use prepared statement (even for no-params, for consistency)
$result = $conn->query("SELECT team_name, score FROM teams ORDER BY score DESC, last_submit ASC");

if(!$result){
    echo json_encode(['error' => 'Database error']);
    exit();
}

$teams = [];
while($row = $result->fetch_assoc()){
    // Security: Sanitize output
    $teams[] = [
        'team_name' => htmlspecialchars($row['team_name'], ENT_QUOTES, 'UTF-8'),
        'score' => (int)$row['score']
    ];
}

echo json_encode($teams);