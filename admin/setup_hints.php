<?php
/**
 * Setup hints table and add hints
 */

include "../config.php";

echo "<h2>Setting Up Hints...</h2>";

// Create challenge_hints table
$create_table = "CREATE TABLE IF NOT EXISTS challenge_hints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    challenge_id INT NOT NULL,
    hint_level INT NOT NULL DEFAULT 1,
    hint_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_hint (challenge_id, hint_level)
)";

$conn->query($create_table);
echo "✓ Created challenge_hints table<br>";

// Create hint_usage table
$create_usage = "CREATE TABLE IF NOT EXISTS hint_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    challenge_id INT NOT NULL,
    hint_level INT NOT NULL,
    points_deducted INT DEFAULT 0,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_usage (team_id, challenge_id, hint_level)
)";

$conn->query($create_usage);
echo "✓ Created hint_usage table<br>";

// Remove hints from challenges 1, 2, 3, and 6 (keep only 4 and 5)
$conn->query("DELETE FROM challenge_hints WHERE challenge_id IN (1, 2, 3, 6)");
echo "✓ Removed hints from challenges 1, 2, 3, 6<br><br>";

// Hints data (cryptic but helpful - 20 points penalty)
// Only for challenges 4 and 5
$hints = [
    // Challenge 4: Service Grid - find hidden services
    [4, 1, 'Not all who wander are lost, but some services are. The grid displays only what it chooses to show. Dig deeper where the light does not reach.'],
    
    // Challenge 5: Decode/Encode - Caesar cipher ROT3
    [5, 1, 'Julius once shifted his words by three. What was encoded forward must be decoded backward. The alphabet is a circle, not a line.']
];

// Insert hints
$stmt = $conn->prepare("INSERT INTO challenge_hints (challenge_id, hint_level, hint_text) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE hint_text = VALUES(hint_text)");

foreach($hints as $hint) {
    $stmt->bind_param("iis", $hint[0], $hint[1], $hint[2]);
    $stmt->execute();
    echo "✓ Hint for Challenge {$hint[0]} added<br>";
}

echo "<br><h3>Setup complete!</h3>";
echo "<p>Each hint costs 20 points to reveal.</p>";
echo "<a href='dashboard.php'>← Back to Dashboard</a>";
?>
