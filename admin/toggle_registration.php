<?php
session_start();
include "../config.php";

$event = $conn->query("SELECT registration_open FROM event_control WHERE id=1")->fetch_assoc();
$newStatus = $event['registration_open'] ? 0 : 1;

$conn->query("UPDATE event_control SET registration_open=$newStatus WHERE id=1");

header("Location: dashboard.php");