<?php
session_start();
include "../config.php";

$conn->query("UPDATE event_control SET is_active=0 WHERE id=1");

header("Location: dashboard.php");