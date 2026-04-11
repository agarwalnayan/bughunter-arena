<?php
include "../config.php";
session_start();

$conn->query("UPDATE teams SET score=0");
$conn->query("DELETE FROM submissions");

header("Location: dashboard.php");