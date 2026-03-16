<?php

include '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json");

if(!isset($_SESSION['team_id'])){
    echo json_encode(["status"=>"error"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$steps = $data['steps'];

$correct = [
"Decode Base64",
"Reverse String",
"Remove Salt",
"Runtime Validator"
];

$team_id = $_SESSION['team_id'];

/* prevent duplicate submissions */

$check = $conn->query("SELECT id FROM submissions WHERE team_id=$team_id AND challenge_id=4");

if($check->num_rows > 0){
    echo json_encode(["status"=>"already"]);
    exit();
}

/* check solution */

if($steps == $correct){

    $conn->query("INSERT INTO submissions(team_id,challenge_id) VALUES($team_id,4)");

    $conn->query("UPDATE teams SET score = score + 200 WHERE id=$team_id");

    echo json_encode(["status"=>"correct"]);

}else{

    echo json_encode(["status"=>"wrong"]);

}