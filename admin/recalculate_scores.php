<?php
/**
 * Bug Hunter Arena - Recalculate Scores
 * Recalculates team scores based on actual submissions
 */

include "../config.php";
session_start();

// Check if admin
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    die("Access denied. Admin only.");
}

echo "<h2>Recalculating Scores...</h2>";

// Get all teams
$teams_result = $conn->query("SELECT id, team_name FROM teams");

while($team = $teams_result->fetch_assoc()) {
    $team_id = $team['id'];
    $team_name = $team['team_name'];
    
    // Calculate total score from submissions (join with challenges to get points)
    $score_query = $conn->prepare("SELECT COALESCE(SUM(c.points), 0) as total_score 
                                    FROM submissions s 
                                    JOIN challenges c ON s.challenge_id = c.id 
                                    WHERE s.team_id = ?");
    $score_query->bind_param("i", $team_id);
    $score_query->execute();
    $score_result = $score_query->get_result();
    $score_data = $score_result->fetch_assoc();
    $new_score = $score_data['total_score'];
    
    // Subtract hint penalties
    $penalty_query = $conn->prepare("SELECT COALESCE(SUM(penalty), 0) as total_penalty FROM hint_usage WHERE team_id = ?");
    $penalty_query->bind_param("i", $team_id);
    $penalty_query->execute();
    $penalty_result = $penalty_query->get_result();
    $penalty_data = $penalty_result->fetch_assoc();
    $total_penalty = $penalty_data['total_penalty'];
    
    $final_score = max(0, $new_score - $total_penalty);
    
    // Update team score
    $update = $conn->prepare("UPDATE teams SET score = ? WHERE id = ?");
    $update->bind_param("ii", $final_score, $team_id);
    $update->execute();
    
    echo "Team: $team_name - New Score: $final_score (Submissions: $new_score, Penalties: $total_penalty)<br>";
}

echo "<br><h3>Scores recalculated successfully!</h3>";
echo "<a href='dashboard.php'>← Back to Dashboard</a>";
?>
