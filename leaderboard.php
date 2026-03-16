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

<div class="leaderboard-wrapper">

<h2 class="leaderboard-title">🏆 LIVE LEADERBOARD</h2>

<div class="leaderboard-card">

<table class="leaderboard-table">

<tr>
<th>Rank</th>
<th>Team</th>
<th>Score</th>
</tr>

<?php
$rank = 1;

while($row = $result->fetch_assoc()){

$class = "";
if($rank == 1) $class = "gold";
elseif($rank == 2) $class = "silver";
elseif($rank == 3) $class = "bronze";

echo "<tr class='$class'>
<td>".$rank."</td>
<td>".$row['team_name']."</td>
<td>".$row['score']." pts</td>
</tr>";

$rank++;
}
?>

</table>

</div>

<a class="back-btn" href="arena.php">⬅ Back to Arena</a>

</div>

<script>
async function loadLeaderboard(){

const res = await fetch("leaderboard_data.php");
const data = await res.json();

let html = `
<tr>
<th>Rank</th>
<th>Team</th>
<th>Score</th>
</tr>
`;

data.forEach((team,index)=>{

let className="";

if(index==0) className="gold";
else if(index==1) className="silver";
else if(index==2) className="bronze";

html += `
<tr class="${className}">
<td>${index+1}</td>
<td>${team.team_name}</td>
<td>${team.score} pts</td>
</tr>
`;

});

document.querySelector(".leaderboard-table").innerHTML = html;

}

loadLeaderboard();

setInterval(loadLeaderboard,10000);
</script>

</body>
</html>