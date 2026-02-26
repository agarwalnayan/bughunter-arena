<?php
session_start();
include 'config.php';

if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

$event = $conn->query("SELECT * FROM event_control WHERE id=1")->fetch_assoc();

if($event['is_active'] == 1){
    header("Location: arena.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Waiting Room</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="center-box">
    <h2>Bug Hunter Arena</h2>
    <p>The event has not started yet.</p>
    <p>Please wait...</p>
</div>

<script>
setTimeout(function(){
    window.location.reload();
}, 5000);
</script>

</body>
</html>