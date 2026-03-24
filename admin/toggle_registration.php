<?php
session_start();
include "../config.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Get current status
$result = $conn->query("SELECT registration_open FROM event_control WHERE id=1");
$row = $result->fetch_assoc();

$current = $row['registration_open'];

// Toggle value
$new = ($current == 1) ? 0 : 1;

// Update DB
$conn->query("UPDATE event_control SET registration_open=$new WHERE id=1");

header("Location: dashboard.php");
exit();
?>