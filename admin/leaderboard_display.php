<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Bug Hunter Live Leaderboard</title>

<style>
body{
    margin:0;
    background:#0b1220;
    font-family:Segoe UI;
    color:white;
    overflow:hidden;
}

h1{
    text-align:center;
    margin-top:30px;
    font-size:48px;
    letter-spacing:2px;
    background:linear-gradient(90deg,#3b82f6,#22d3ee);
    -webkit-background-clip:text;
    color:transparent;
}

table{
    width:75%;
    margin:40px auto;
    border-collapse:collapse;
    font-size:28px;
    text-align:center;
}

th{
    background:#111827;
    padding:20px;
    font-size:22px;
}

td{
    padding:18px;
    border-bottom:1px solid #1f2937;
    transition:all 0.4s ease;
}

.rank{ font-weight:bold; }

.gold{ background:#facc15; color:black; font-weight:bold; }
.silver{ background:#cbd5e1; color:black; }
.bronze{ background:#fb923c; color:black; }

.popup{
    position:fixed;
    bottom:40px;
    right:40px;
    background:#1e293b;
    padding:20px 30px;
    border-radius:12px;
    box-shadow:0 0 20px rgba(0,255,255,0.3);
    font-size:20px;
    display:none;
}

</style>
</head>
<body>

<h1>🐞 BUG HUNTER LIVE LEADERBOARD</h1>

<table id="leaderboard">
<tr>
    <th>Rank</th>
    <th>Team</th>
    <th>Score</th>
</tr>
</table>

<div id="popup" class="popup"></div>

<audio id="solveSound">
    <source src="https://actions.google.com/sounds/v1/cartoon/clang_and_wobble.ogg">
</audio>

<script>

let lastTopTeam = null;
let lastSolve = null;

function loadData(){
    fetch("live_data.php")
    .then(res => res.json())
    .then(data => {

        let table = document.getElementById("leaderboard");
        table.innerHTML = `
            <tr>
                <th>Rank</th>
                <th>Team</th>
                <th>Score</th>
            </tr>
        `;

        data.teams.forEach((team, index) => {

            let medal = "";
            let className = "";

            if(index === 0){
                medal = "🥇";
                className = "gold";
            }
            else if(index === 1){
                medal = "🥈";
                className = "silver";
            }
            else if(index === 2){
                medal = "🥉";
                className = "bronze";
            }

            table.innerHTML += `
                <tr class="${className}">
                    <td class="rank">${medal} ${index+1}</td>
                    <td>${team.team_name}</td>
                    <td>${team.score}</td>
                </tr>
            `;
        });

        // Confetti effect when top team changes
        if(data.teams[0] && lastTopTeam !== data.teams[0].team_name){
            lastTopTeam = data.teams[0].team_name;
            document.body.style.background = "#14532d";
            setTimeout(()=> document.body.style.background="#0b1220", 500);
        }

        // Live solve popup
        if(data.latest && lastSolve !== data.latest.team_name + data.latest.title){
            lastSolve = data.latest.team_name + data.latest.title;

            let popup = document.getElementById("popup");
            popup.innerHTML = `🔥 ${data.latest.team_name} solved "${data.latest.title}"`;
            popup.style.display = "block";

            document.getElementById("solveSound").play();

            setTimeout(()=>{
                popup.style.display="none";
            }, 4000);
        }

    });
}

setInterval(loadData, 3000);
loadData();

</script>

</body>
</html>