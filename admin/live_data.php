<?php
include "../config.php";

$teams = [];
$result = $conn->query("
    SELECT team_name, score 
    FROM teams 
    ORDER BY score DESC, last_submit ASC
");

while($row = $result->fetch_assoc()){
    $teams[] = $row;
}

$latest = $conn->query("
    SELECT teams.team_name, challenges.title 
    FROM submissions
    JOIN teams ON submissions.team_id = teams.id
    JOIN challenges ON submissions.challenge_id = challenges.id
    ORDER BY submissions.solved_at DESC
    LIMIT 1
")->fetch_assoc();

echo json_encode([
    "teams" => $teams,
    "latest" => $latest
]);