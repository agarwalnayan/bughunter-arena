<?php
if(!isset($_SESSION['team_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Challenge 1 - Ghost in the Markup</title>

<style>
body {
    margin: 0;
    font-family: 'Courier New', monospace;
    background: linear-gradient(135deg, #0f172a, #020617);
    color: #e2e8f0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Container */
.inspect-container {
    width: 500px;
    padding: 40px;
    border-radius: 20px;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(10px);
    box-shadow: 0 0 40px rgba(56, 189, 248, 0.2);
    text-align: center;
}

/* Title */
.challenge-title {
    font-size: 28px;
    background: linear-gradient(90deg, #38bdf8, #22d3ee);
    -webkit-background-clip: text;
    color: transparent;
    margin-bottom: 10px;
}

/* Description */
.challenge-desc {
    font-size: 14px;
    color: #94a3b8;
    margin-bottom: 25px;
    line-height: 1.6;
}

/* Hint */
.hint-line {
    margin-top: 15px;
    font-size: 13px;
    color: #22d3ee;
    opacity: 0.8;
}

/* Input Area */
.inspect-input-group {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

input {
    flex: 1;
    padding: 12px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: #1e293b;
    color: white;
}

button {
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    background: linear-gradient(90deg, #38bdf8, #22d3ee);
    color: #0f172a;
    transition: 0.3s;
}

button:hover {
    opacity: 0.8;
}

.inspect-result {
    margin-top: 20px;
}

.access-denied {
    color: #f87171;
}

.access-granted {
    color: #4ade80;
}
</style>
</head>

<body>

<div class="inspect-container">

    <div class="challenge-title">🕵️ Ghost in the Markup</div>

    <div class="challenge-desc">
        The system claims everything is clean.<br>
        No visible traces. No exposed secrets.<br><br>

        But developers aren’t always perfect.<br>
        Sometimes they remove things… but forget where they left them.<br><br>

        Investigate the page like a true hacker.<br>
        Recover the forgotten developer token.
    </div>

    <div class="hint-line">
        Not everything speaks in HTML. Some whispers echo in the developer tools.
    </div>

    <div class="inspect-input-group">
        <input type="text" id="inspectToken" placeholder="Enter recovered token">
        <button onclick="validateInspect()">Validate</button>
    </div>

    <div id="inspectResult" class="inspect-result"></div>

</div>

<script>

/* ===== Hidden Console Clue ===== */
console.log("%c[System Log]", "color:#38bdf8; font-weight:bold;");
console.log("Cleanup operation incomplete...");
console.log("Recovered fragment: markup_residue_2026");

/* ===== Validation ===== */
function validateInspect(){
    const token = document.getElementById("inspectToken").value.trim();

    if(token === ""){
        document.getElementById("inspectResult").innerHTML =
            "<div class='access-denied'>Enter a token first</div>";
        return;
    }

    fetch("validate_inspect.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "token=" + encodeURIComponent(token)
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("inspectResult").innerHTML = data;
    });
}

</script>

</body>
</html>