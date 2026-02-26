<?php
session_start();
include "../config.php";

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=leaderboard.csv');

$output = fopen("php://output", "w");

fputcsv($output, ['Team Name', 'College', 'Score']);

$teams = $conn->query("SELECT team_name, college, score FROM teams ORDER BY score DESC");

while($row = $teams->fetch_assoc()){
    fputcsv($output, $row);
}

fclose($output);
exit();