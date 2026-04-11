<?php
include "../config.php";
session_start();

$id = $_GET['id'];

$conn->query("DELETE FROM teams WHERE id=$id");
$conn->query("DELETE FROM submissions WHERE team_id=$id");

header("Location: dashboard.php");