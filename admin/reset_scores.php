<?php
session_start();
include "../config.php";

$conn->query("UPDATE teams SET score=0");
$conn->query("DELETE FROM submissions");

header("Location: dashboard.php");