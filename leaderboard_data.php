<?php

include "config.php";

$result = $conn->query("
SELECT team_name, score
FROM teams
ORDER BY score DESC, last_submit ASC
");

$teams = [];

while($row = $result->fetch_assoc()){
    $teams[] = $row;
}

echo json_encode($teams);