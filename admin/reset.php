<?php
session_start();
include "../config.php";

$conn->query("UPDATE event_control SET start_time=NOW(), duration_minutes=180 WHERE id=1");

header("Location: dashboard.php");