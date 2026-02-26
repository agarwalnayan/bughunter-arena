<?php
session_start();
include "../config.php";

$conn->query("UPDATE event_control SET is_active=1, start_time=NOW() WHERE id=1");

header("Location: dashboard.php");