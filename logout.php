<?php
session_start();

// Security: Clear session data before destroying
$_SESSION = array();

// Security: Delete session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => false, // Set to true if using HTTPS
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
}

// Security: Destroy session
session_destroy();

// Security: Clear any sensitive headers
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header("Location: index.php");
exit();
?>