<?php
include "config.php";

$event = $conn->query("SELECT is_active, registration_open FROM event_control WHERE id=1")->fetch_assoc();

echo json_encode($event);
?>