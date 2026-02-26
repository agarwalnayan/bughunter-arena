<?php
include 'config.php';

$result = $conn->query("SELECT * FROM teams 
                        ORDER BY score DESC, last_submit ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leaderboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🏆 Live Leaderboard</h2>
<hr>

<?php
while($row = $result->fetch_assoc()){
    echo "<p>".$row['team_name']." - ".$row['score']." pts</p>";
}
?>

<a href="arena.php">Back to Arena</a>

<script>
setTimeout(function(){
   window.location.reload();
}, 5000);
</script>

</body>
</html>