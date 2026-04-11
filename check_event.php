<?php
// Prevent all caching for real-time updates
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header("Content-Type: application/json");

include "config.php";

$event = $conn->query("SELECT is_active, registration_open FROM event_control WHERE id=1")->fetch_assoc();

echo json_encode($event);
?>