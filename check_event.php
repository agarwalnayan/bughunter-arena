<?php

include "config.php";

$event = $conn->query("SELECT is_active FROM event_control WHERE id=1")->fetch_assoc();

echo json_encode([
    "active" => $event['is_active'] == 1
]);