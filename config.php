<?php
/**
 * Bug Hunter Arena - Configuration
 * Loads settings from .env file for security
 */

// Set session configuration BEFORE any session starts
// Using hardcoded 7200 (2 hours) - env will be loaded after
ini_set('session.gc_maxlifetime', 7200); 
ini_set('session.cookie_lifetime', 7200);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Load environment variables from .env file
function loadEnv($file) {
    if(!file_exists($file)) return;
    
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach($lines as $line) {
        if(strpos($line, '#') === 0) continue; // Skip comments
        if(strpos($line, '=') === false) continue; // Skip invalid lines
        
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        
        if(!empty($key)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Load .env file
loadEnv(__DIR__ . '/.env');

// Helper function to get env variable with fallback
function env($key, $default = null) {
    return $_ENV[$key] ?? getenv($key) ?? $default;
}

// Database Configuration (from env or fallback to defaults)
$db_host = env('DB_HOST', 'localhost');
$db_user = env('DB_USER', 'root');
$db_pass = env('DB_PASS', '');
$db_name = env('DB_NAME', 'bughunter');

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset for proper Unicode support
$conn->set_charset("utf8mb4");

// Feature flags from .env (static settings that don't change during event)
define('ENABLE_REGISTRATION', env('ENABLE_REGISTRATION', 'true') === 'true');
define('MAX_CONCURRENT_TEAMS', (int)env('MAX_CONCURRENT_TEAMS', 50));
?>