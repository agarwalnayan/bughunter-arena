<?php
include 'config.php';
session_start();

// Security: Login check
if(!isset($_SESSION['team_id'])){
    echo json_encode(["msg" => "[!] Session expired. Please login again."]);
    exit();
}

$team_id = (int)$_SESSION['team_id'];

// Get challenge data from database
$stmt = $conn->prepare("SELECT id, flag, points FROM challenges WHERE type = 'final' LIMIT 1");
$stmt->execute();
$challenge = $stmt->get_result()->fetch_assoc();

if(!$challenge){
    echo json_encode(["msg" => "[!] Challenge configuration error"]);
    exit();
}

$challenge_id = (int)$challenge['id'];
$db_flag = $challenge['flag']; // Should be FLAG{arena_master}
$points = (int)$challenge['points']; // 300 points

// Check if already solved
$check_stmt = $conn->prepare("SELECT id FROM submissions WHERE team_id = ? AND challenge_id = ?");
$check_stmt->bind_param("ii", $team_id, $challenge_id);
$check_stmt->execute();
if($check_stmt->get_result()->num_rows > 0){
    echo json_encode(["msg" => "[i] Challenge already completed."]);
    exit();
}

// Parse input
$data = json_decode(file_get_contents("php://input"), true);
$user = intval($data['user_level'] ?? 0);
$integrity = intval($data['integrity'] ?? 0);
$checksum = intval($data['checksum'] ?? 0);
$code = $data['code'] ?? '';

// Validate the reverse engineering solution
// Step 1: Check if they fixed the bug (comparison operator)
$fixed = strpos($code, "user_level == 0") !== false || strpos($code, "user_level != 0") !== false || strpos($code, "user_level > 0") !== false;

if(!$fixed){
    echo json_encode([
        "msg" => "[!] System behaving unexpectedly\nHint: check comparison operator in validate_access()\n"
    ]);
    exit();
}

// Step 2: Validate logic after fix
if($user == 0){
    echo json_encode([
        "msg" => "[-] Access Denied (invalid user level)\n[!] user_level must be > 0\n"
    ]);
    exit();
}

if($integrity < 90){
    echo json_encode([
        "msg" => "[-] Integrity check failed\n[!] integrity must be >= 90\n"
    ]);
    exit();
}

$expected_checksum = ($user * 42) + $integrity;

if($checksum != $expected_checksum){
    echo json_encode([
        "msg" => "[-] Checksum mismatch\n[!] Expected: (user_level * 42) + integrity\n"
    ]);
    exit();
}

// SUCCESS - All RE checks passed!
// Now record to database
$insert_stmt = $conn->prepare("INSERT INTO submissions (team_id, challenge_id) VALUES (?, ?)");
$insert_stmt->bind_param("ii", $team_id, $challenge_id);
$insert_stmt->execute();

// Update team score
$update_stmt = $conn->prepare("UPDATE teams SET score = score + ?, last_submit = NOW() WHERE id = ?");
$update_stmt->bind_param("ii", $points, $team_id);
$update_stmt->execute();

// Return success with the flag from database
echo json_encode([
    "msg" => "[+] Core Fixed\n[+] Validation Passed\n[+] ROOT ACCESS GRANTED\n[+] Flag: " . $db_flag . "\n[+] +" . $points . " Points",
    "status" => "success"
]);