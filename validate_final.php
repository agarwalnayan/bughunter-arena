<?php

$data = json_decode(file_get_contents("php://input"), true);

$user = intval($data['user_level']);
$integrity = intval($data['integrity']);
$checksum = intval($data['checksum']);
$code = $data['code'];

// check bug fix
$fixed = strpos($code, "user_level == 0") !== false;

if(!$fixed){
    echo json_encode([
        "msg" => "[!] System behaving unexpectedly\nHint: check comparison operator\n"
    ]);
    exit();
}

// logic after fix
if($user == 0){
    echo json_encode([
        "msg" => "[-] Access Denied (invalid level)\n"
    ]);
    exit();
}

if($integrity < 90){
    echo json_encode([
        "msg" => "[-] Integrity too low\n"
    ]);
    exit();
}

$correct = ($user * 42) + $integrity;

if($checksum != $correct){
    echo json_encode([
        "msg" => "[-] Checksum mismatch\n"
    ]);
    exit();
}

// success
echo json_encode([
    "msg" => "[+] Core Fixed\n[+] ROOT ACCESS GRANTED\nTT{core_breach_mastered}"
]);