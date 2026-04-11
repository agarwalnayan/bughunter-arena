<?php
// leaderboard.php - Pure client-side rendering via AJAX
// No server-side database queries needed - JavaScript handles all data fetching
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
<tr>
<td colspan="3" style="text-align:center;color:#64748b;">Loading...</td>
</tr>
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