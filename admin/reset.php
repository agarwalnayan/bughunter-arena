<?php
include "../config.php";
session_start();

// Get current duration from database (admin sets this, default 120)
$event = $conn->query("SELECT duration_minutes FROM event_control WHERE id=1")->fetch_assoc();
$duration = (int)($event['duration_minutes'] ?? 120);
$conn->query("UPDATE event_control SET start_time=NOW(), duration_minutes=$duration WHERE id=1");

header("Location: dashboard.php");