<?php
include "../config.php";
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(!$conn->query("UPDATE event_control SET is_active=0 WHERE id=1")){
    die("DB Error: " . $conn->error);
}

header("Location: dashboard.php");
exit();
?>