<?php
include 'config.php';
session_start();

// Security: Prevent back cache first
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Security: Login check
if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}

// Security: Fetch event status with prepared statement
$event_stmt = $conn->prepare("SELECT is_active FROM event_control WHERE id=1");
$event_stmt->execute();
$event = $event_stmt->get_result()->fetch_assoc();

// If event already started → go to arena
if($event && $event['is_active'] == 1){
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

    <p class="status">⏳ Waiting for admin to start the event...</p>

    <p style="color:#64748b;font-size:12px;">Logged in as: <?php echo htmlspecialchars($_SESSION['team_name'] ?? 'Unknown', ENT_QUOTES, 'UTF-8'); ?></p>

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
}, 4000);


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
        ctx.fillText(text, i * fontSize, drops[i] * fontSize);

        if(drops[i] * fontSize > canvas.height && Math.random() > 0.975){
            drops[i] = 0;
        }

        drops[i]++;
    }

    requestAnimationFrame(draw);
}

draw();

</script>

<!-- 🔥 ONLY THIS SCRIPT (NO DUPLICATES) -->
<script src="event_check.js"></script>

</body>
</html>