<?php
session_start();
include 'config.php';

if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

$event = $conn->query("SELECT * FROM event_control WHERE id=1")->fetch_assoc();

if($event['is_active'] == 1){
    header("Location: arena.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Waiting Room</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="style.css">

</head>

<body>

<canvas id="matrix"></canvas>

<div class="center-box">

<h1>🐞 BUG HUNTER ARENA</h1>

<p class="status">Event starting soon...</p>

<div class="loader"></div>

<div class="tips-box">

<h3>💡 Tips to Clear the Game</h3>

<p id="tipText">
Read the challenge carefully before coding.
</p>

</div>

</div>

<script>

/* ================= ROTATING TIPS ================= */

const tips = [

"Read the challenge carefully before solving.",

"Look for small mistakes in code — that's where bugs hide.",

"Use browser console (F12) for debugging.",

"Check network tab if something fails.",

"Sometimes the simplest solution works.",

"Don't rush — logic beats speed.",

"Think like a hacker, not just a coder.",

"Try decoding strings if something looks strange."

];

let tipIndex = 0;

setInterval(()=>{

tipIndex = (tipIndex + 1) % tips.length;

document.getElementById("tipText").innerText = tips[tipIndex];

},4000);



/* ================= MATRIX BACKGROUND ================= */

const canvas = document.getElementById("matrix");

const ctx = canvas.getContext("2d");

const letters = "01BUGHUNTER";

const fontSize = 16;

let columns;

let drops;



function resizeCanvas(){

canvas.width = window.innerWidth;

canvas.height = window.innerHeight;

columns = Math.floor(canvas.width / fontSize);

drops = Array(columns).fill(1);

}

resizeCanvas();

window.addEventListener("resize", resizeCanvas);



function draw(){

ctx.fillStyle = "rgba(0,0,0,0.06)";

ctx.fillRect(0,0,canvas.width,canvas.height);



ctx.fillStyle = "#22d3ee";

ctx.font = fontSize + "px monospace";



for(let i=0;i<drops.length;i++){

const text = letters[Math.floor(Math.random()*letters.length)];

ctx.fillText(text,i*fontSize,drops[i]*fontSize);



if(drops[i]*fontSize > canvas.height && Math.random() > 0.975){

drops[i] = 0;

}



drops[i]++;

}



requestAnimationFrame(draw);

}

draw();



/* ================= CHECK EVENT STATUS ================= */

async function checkArena(){

try{

const res = await fetch("check_event.php");

const data = await res.json();



if(data.active){

showArenaUnlock();

}

}

catch(e){

console.log("Check failed");

}

}



setInterval(checkArena,2000);



/* ================= ARENA UNLOCK SCREEN ================= */

function showArenaUnlock(){

document.body.innerHTML = `

<div style="
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:monospace;
background:black;
color:#38bdf8;
font-size:30px;
text-align:center;
flex-direction:column;
gap:20px;
">

<div>SYSTEM ONLINE</div>

<div>ARENA UNLOCKED</div>

<div>ACCESS GRANTED</div>

</div>

`;



setTimeout(()=>{

window.location.href = "arena.php";

},2000);

}

</script>

</body>

</html>