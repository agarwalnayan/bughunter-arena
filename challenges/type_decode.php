<?php
include 'config.php';
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['team_id'])) {
    header("Location: index.php");
    exit();
}

$challenge_id = 3;

// Calculate event end time
$stmt = $conn->prepare("SELECT start_time, duration_minutes FROM event_control WHERE id=1");
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$end_time = 0;
if($event && $event['start_time']){
    $start = strtotime($event['start_time']);
    $duration = (int)($event['duration_minutes'] ?? 120) * 60;
    $end_time = $start + $duration;
}
?>

<style>
/* Challenge 3: ENGINEERING WORKBENCH - Blue/Cyan Technical */
.eng-workbench {
    background: #0d1117;
    border: 1px solid #30363d;
    border-radius: 6px;
    font-family: 'SF Mono', Monaco, 'Courier New', monospace;
    max-width: 950px;
    margin: 0 auto;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
}
.eng-header {
    background: #161b22;
    padding: 12px 20px;
    border-bottom: 1px solid #30363d;
    display: flex;
    align-items: center;
    gap: 12px;
}
.eng-status-led {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #ff4444;
    box-shadow: 0 0 10px #ff4444;
    animation: blink-red 1s infinite;
}
@keyframes blink-red {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.eng-status-led.stable {
    background: #00ff88;
    box-shadow: 0 0 10px #00ff88;
    animation: none;
}
.eng-title {
    color: #58a6ff;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;
}
.eng-badge {
    margin-left: auto;
    background: #238636;
    color: #fff;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
}
.eng-content {
    padding: 25px;
}
.eng-incident {
    background: rgba(88, 166, 255, 0.08);
    border: 1px solid #30363d;
    border-left: 3px solid #58a6ff;
    padding: 18px 22px;
    margin-bottom: 25px;
    font-size: 13px;
    line-height: 1.7;
    color: #c9d1d9;
}
.eng-incident .label {
    color: #8b949e;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.eng-incident .value {
    color: #58a6ff;
}
.eng-incident .error-code {
    color: #f85149;
    font-family: monospace;
    background: rgba(248, 81, 73, 0.1);
    padding: 2px 6px;
    border-radius: 3px;
}
.eng-workspace {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.eng-panel {
    background: #161b22;
    border: 1px solid #30363d;
    border-radius: 6px;
    overflow: hidden;
}
.eng-panel-header {
    background: #21262d;
    padding: 10px 15px;
    border-bottom: 1px solid #30363d;
    display: flex;
    align-items: center;
    gap: 8px;
}
.eng-panel-title {
    color: #c9d1d9;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.eng-dot { width: 10px; height: 10px; border-radius: 50%; }
.eng-dot.yellow { background: #f0883e; }
.eng-dot.blue { background: #58a6ff; }
.eng-code-area {
    padding: 15px;
}
.eng-code-input {
    width: 100%;
    height: 220px;
    background: #0d1117;
    border: 1px solid #30363d;
    border-radius: 4px;
    color: #c9d1d9;
    font-family: inherit;
    font-size: 13px;
    line-height: 1.6;
    padding: 15px;
    resize: vertical;
}
.eng-code-input:focus {
    outline: none;
    border-color: #58a6ff;
}
.eng-console-area {
    padding: 15px;
    background: #0d1117;
    min-height: 220px;
}
.eng-console-output {
    color: #7ee787;
    font-family: inherit;
    font-size: 13px;
    line-height: 1.6;
    min-height: 180px;
}
.eng-btn {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    border: none;
    border-radius: 6px;
    background: #238636;
    color: #fff;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.eng-btn:hover {
    background: #2ea043;
}
/* Hints */
.eng-diagnostics {
    margin-top: 25px;
    padding: 20px;
    background: #161b22;
    border: 1px solid #30363d;
    border-radius: 6px;
}
.eng-diag-header {
    color: #8b949e;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
}
.eng-hint-btn {
    background: #21262d;
    border: 1px solid #30363d;
    color: #8b949e;
    padding: 6px 14px;
    border-radius: 4px;
    cursor: pointer;
    font-family: inherit;
    font-size: 11px;
    margin-right: 8px;
    transition: all 0.2s;
}
.eng-hint-btn:hover {
    background: #30363d;
    color: #c9d1d9;
}
.eng-hint-slot {
    background: #0d1117;
    border-left: 3px solid #30363d;
    padding: 12px 15px;
    margin: 8px 0;
    color: #484f58;
    font-size: 12px;
    min-height: 20px;
}
.eng-hint-slot.revealed {
    border-left-color: #f0883e;
    color: #c9d1d9;
    background: rgba(240, 136, 62, 0.08);
}
.eng-penalty {
    color: #f85149;
    font-size: 11px;
    margin-top: 12px;
}
#statusMessage {
    margin-top: 12px;
    padding: 10px;
    text-align: center;
    font-size: 13px;
}
@media (max-width: 768px) {
    .eng-workspace { grid-template-columns: 1fr; }
}

/* Challenge Status Bar - Green/Cyan Theme */
.challenge-status-bar {
    background: linear-gradient(135deg, #0d1117 0%, #161b22 100%);
    border: 1px solid #00ff88;
    border-radius: 6px;
    padding: 12px 20px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: 'SF Mono', Monaco, 'Courier New', monospace;
    max-width: 950px;
    margin: 0 auto 15px;
}
.challenge-status-bar .timer {
    color: #00ff88;
    font-size: 14px;
    font-weight: bold;
}
.challenge-status-bar .links a {
    color: #00ff88;
    text-decoration: none;
    font-size: 12px;
    margin-left: 15px;
    border: 1px solid #00ff88;
    padding: 4px 10px;
    border-radius: 3px;
    transition: all 0.3s;
}
.challenge-status-bar .links a:hover {
    background: #00ff88;
    color: #0d1117;
}
</style>

<!-- Challenge Status Bar -->
<div class="challenge-status-bar">
    <div class="timer">⏱ <span id="challengeTimer">Loading...</span></div>
    <div class="links">
        <a href="leaderboard.php">🏆 Leaderboard</a>
        <a href="arena.php">← Arena</a>
    </div>
</div>

<!-- Timer Script -->
<script>
var endTime = <?php echo $end_time * 1000; ?>;
function updateChallengeTimer() {
    var now = new Date().getTime();
    var distance = endTime - now;
    if (distance <= 0) {
        document.getElementById("challengeTimer").innerHTML = "Time Up!";
        return;
    }
    var hours = Math.floor(distance / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    document.getElementById("challengeTimer").innerHTML = hours + "h " + minutes + "m " + seconds + "s";
}
setInterval(updateChallengeTimer, 1000);
</script>

<div class="eng-workbench">
    <div class="eng-header">
        <div class="eng-status-led" id="engineStatusLed"></div>
        <span class="eng-title">BUG_HUNTER_ENGINE_v2.3 // MAINTENANCE_MODE</span>
        <span class="eng-badge">INCIDENT #892</span>
    </div>
    
    <div class="eng-content">
        <div class="eng-incident">
            <span class="label">Incident Report //</span> <span class="value">Engine Failure #892</span><br>
            <span class="label">Status //</span> <span class="error-code">CRASHED</span><br>
            <span class="label">Assigned To //</span> <span class="value">Sleep-Deprived Intern</span><br><br>
            
            <span class="value">"It worked on my machine... I don't understand why it's crashing in production..."</span><br>
            <span class="label">— Last known commit message</span><br><br>
            
            <span class="label">OBJECTIVE //</span> Calculation module has logic errors preventing average computation.<br>
            <span class="label">SUCCESS_CRITERIA //</span> <span class="value">Console output must read exactly 20</span><br>
            <span class="label">NOTE //</span> <span class="value">The smallest oversight causes the biggest crashes.</span>
        </div>
        
        <div class="eng-workspace">
            <!-- CODE EDITOR -->
            <div class="eng-panel">
                <div class="eng-panel-header">
                    <div class="eng-dot yellow"></div>
                    <span class="eng-panel-title">calculation_module.js</span>
                </div>
                <div class="eng-code-area">
                    <textarea id="codeEditor" class="eng-code-input">function calculateAverage(scores) {
    let total = 0;

    for (let i = 0; i <= scores.length; i++) {
        total += scores[i];
    }

    return total / scores;
}

console.log(calculateAverage([10,20,30]));</textarea>
                    <button id="runBtn" class="eng-btn">▶ EXECUTE_PATCH</button>
                    <div id="statusMessage"></div>
                </div>
            </div>
            
            <!-- CONSOLE -->
            <div class="eng-panel">
                <div class="eng-panel-header">
                    <div class="eng-dot blue"></div>
                    <span class="eng-panel-title">Runtime_Output</span>
                </div>
                <div class="eng-console-area">
                    <div id="consoleOutput" class="eng-console-output">// Awaiting execution...</div>
                </div>
            </div>
        </div>
        
        <!-- HINTS -->
        <div class="eng-diagnostics">
            <div class="eng-diag-header">// Diagnostic Logs [COST: -10/-20/-30 PTS]</div>
            <button class="eng-hint-btn" onclick="revealHint(3)">[ACCESS_LOGS]</button>
            <div class="eng-penalty">// WARNING: Accessing diagnostic logs will deduct engineering points</div>
            <div id="hintBox" class="eng-hint-slot">[NO LOGS AVAILABLE]</div>
        </div>
    </div>
</div>

<script>

let currentHintLevel = 1;

function revealHint(challengeId){
    const hintBox = document.getElementById('hintBox');
    if(hintBox.classList.contains('revealed')){
        hintBox.style.display = hintBox.style.display === 'none' ? 'block' : 'none';
        return;
    }
    if(!confirm('Accessing diagnostic logs will deduct ' + (currentHintLevel * 10) + ' points. Continue?')){
        return;
    }
    fetch('reveal_hint.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'challenge_id=' + challengeId + '&hint_level=' + currentHintLevel
    })
    .then(res => res.json())
    .then(data => {
        if(data.error){ alert(data.error); return; }
        hintBox.textContent = data.hint;
        hintBox.classList.add('revealed');
        hintBox.style.display = 'block';
        currentHintLevel++;
        if(data.penalty > 0 && !data.already_revealed){
            console.log('Log accessed. ' + data.penalty + ' points deducted.');
        }
    });
}

document.getElementById("runBtn").addEventListener("click", function () {

    const code = document.getElementById("codeEditor").value;
    const consoleDiv = document.getElementById("consoleOutput");
    const engineStatus = document.getElementById("engineStatusLed");
    const statusMsg = document.getElementById("statusMessage");

    consoleDiv.innerHTML = "";
    statusMsg.innerHTML = "";

    try {

        const wrappedCode = `
let consoleOutput=[];
const console={log:(msg)=>consoleOutput.push(msg)};
${code}
return consoleOutput[0];
`;

        const result = new Function(wrappedCode)();

        if (!isNaN(result) && parseFloat(result) === 20) {

            engineStatus.classList.add('stable');

            consoleDiv.innerHTML="Program Output: "+result;

            statusMsg.innerHTML="Engine Stabilized ✔";

            completeChallenge();

        } else {

            consoleDiv.innerHTML="Program Output: "+result;
            statusMsg.innerHTML="Incorrect Output. Fix the bug.";

        }

    }

    catch(e){

        consoleDiv.innerHTML="Error: "+e.message;

    }

});


function completeChallenge(){

let challengeId = <?php echo $challenge_id; ?>;

fetch("validate_decode.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"status=completed&challenge_id="+challengeId

})

.then(res=>res.text())
.then(data=>{

document.getElementById("statusMessage").innerHTML += "<br>"+data;

setTimeout(function(){

window.location.href="/bughunter/arena.php";

},2000);

});

}

</script>