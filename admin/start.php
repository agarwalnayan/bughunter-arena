<?php
session_start();
include "../config.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(!$conn->query("UPDATE event_control SET is_active=1, start_time=NOW() WHERE id=1")){
    die("DB Error: " . $conn->error);
}

header("Location: dashboard.php");
exit();
?>