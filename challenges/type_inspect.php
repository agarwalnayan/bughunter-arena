<?php
include 'config.php';
if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}
$challenge_id = 1;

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
/* Real Reverse Engineering Terminal */
.re-terminal {
    background: #0a0a0f;
    border: 1px solid #1a1a2e;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    max-width: 800px;
    margin: 0 auto;
    box-shadow: 0 0 20px rgba(0, 255, 0, 0.1);
}

.re-header {
    background: #151520;
    padding: 8px 12px;
    border-bottom: 1px solid #1a1a2e;
    display: flex;
    align-items: center;
    gap: 8px;
}

.re-dot { width: 12px; height: 12px; border-radius: 50%; }
.re-dot.red { background: #ff5f56; }
.re-dot.yellow { background: #ffbd2e; }
.re-dot.green { background: #27c93f; }

.re-title {
    margin-left: auto;
    color: #606060;
    font-size: 12px;
}

.re-content {
    padding: 20px;
    color: #00ff41;
}

.re-prompt {
    color: #0080ff;
    margin-bottom: 4px;
}

.re-command {
    color: #fff;
}

.re-output {
    color: #a0a0a0;
    margin: 10px 0 20px 20px;
    line-height: 1.6;
}

.re-output .warning { color: #ffaa00; }
.re-output .error { color: #ff4444; }
.re-output .success { color: #00ff41; }
.re-output .info { color: #00aaff; }

.re-input-line {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 20px;
}

.re-input {
    flex: 1;
    background: #0f0f15;
    border: 1px solid #1a1a2e;
    padding: 10px 15px;
    color: #00ff41;
    font-family: inherit;
    font-size: 14px;
    border-radius: 3px;
}

.re-input:focus {
    outline: none;
    border-color: #00ff41;
}

.re-btn {
    background: #1a1a2e;
    border: 1px solid #00ff41;
    color: #00ff41;
    padding: 10px 20px;
    cursor: pointer;
    font-family: inherit;
    font-size: 14px;
    border-radius: 3px;
    transition: all 0.2s;
}

.re-btn:hover {
    background: #00ff41;
    color: #0a0a0f;
}

/* Hints - Hidden initially */
.re-tools {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px dashed #1a1a2e;
}

.re-tools-header {
    color: #606060;
    font-size: 11px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.re-hint-slot {
    background: #0f0f15;
    border-left: 2px solid #333;
    padding: 10px 15px;
    margin: 5px 0;
    color: #444;
    font-size: 12px;
    min-height: 20px;
}

.re-hint-slot.revealed {
    border-left-color: #ffaa00;
    color: #a0a0a0;
    animation: flicker 0.5s ease;
}

@keyframes flicker {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.re-hint-btn {
    background: transparent;
    border: 1px solid #333;
    color: #555;
    padding: 5px 12px;
    cursor: pointer;
    font-family: inherit;
    font-size: 11px;
    margin-right: 5px;
}

.re-hint-btn:hover {
    border-color: #ffaa00;
    color: #ffaa00;
}

.re-penalty {
    color: #ff4444;
    font-size: 10px;
    margin-top: 10px;
}

.re-result {
    margin-top: 15px;
    padding: 10px;
    border-radius: 3px;
}

/* Challenge Status Bar - Green Theme */
.challenge-status-bar {
    background: linear-gradient(135deg, #0a0f0a 0%, #0d1f0d 100%);
    border: 1px solid #00ff41;
    border-radius: 6px;
    padding: 12px 20px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: 'Courier New', monospace;
    max-width: 800px;
    margin: 0 auto 15px;
}
.challenge-status-bar .timer {
    color: #00ff41;
    font-size: 14px;
    font-weight: bold;
}
.challenge-status-bar .links a {
    color: #00ff41;
    text-decoration: none;
    font-size: 12px;
    margin-left: 20px;
    border: 1px solid #00ff41;
    padding: 4px 12px;
    border-radius: 3px;
    transition: all 0.3s;
}
.challenge-status-bar .links a:hover {
    background: #00ff41;
    color: #000;
}
</style>

<!-- Challenge Status Bar -->
<div class="challenge-status-bar">
    <div class="timer">⏱ <span id="challengeTimer">Loading...</span></div>
    <div class="links">
        <a href="leaderboard.php">🏆 Leaderboard</a>
        <a href="arena.php">← Back to Arena</a>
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

<div class="re-terminal">
    <div class="re-header">
        <div class="re-dot red"></div>
        <div class="re-dot yellow"></div>
        <div class="re-dot green"></div>
        <span class="re-title">target_01 — bash — 80x24</span>
    </div>
    
    <div class="re-content">
        <div class="re-prompt">user@bh-arena:~$ <span class="re-command">nc target_01.internal 8080</span></div>
        <div class="re-output">
            Connecting to target_01.internal:8080... <span class="success">CONNECTED</span><br>
            Handshake complete. Session ID: <span class="info">0x7f3a9d2e</span>
        </div>
        
        <div class="re-prompt">target_01:~$ <span class="re-command">ls -la /var/www/auth/</span></div>
        <div class="re-output">
            total 42<br>
            drwxr-xr-x 2 www-data www-data 4096 Jan 15 03:17 .<br>
            drwxr-xr-x 8 www-data www-data 4096 Jan 15 03:17 ..<br>
            -rw-r--r-- 1 www-data www-data 2847 Jan 15 03:17 index.html<br>
            <span class="warning">-rw-r--r-- 1 www-data www-data  892 Jan 15 03:17 deploy_3am.log</span><br>
            -rw-r--r-- 1 www-data www-data  156 Jan 15 03:17 .gitignore
        </div>
        
        <div class="re-prompt">target_01:~$ <span class="re-command">cat /var/log/debug/traces.log | tail -5</span></div>
        <div class="re-output">
            <span class="warning">[03:14:33] DEBUG: console.trace() called</span><br>
            [03:14:35] WARN: Deployment initiated<br>
            [03:14:36] INFO: Build successful<br>
            <span class="error">[03:14:37] CRITICAL: Debug traces NOT cleared</span>
        </div>
        
        <div class="re-prompt">target_01:~$ <span class="re-command">grep -r "token\|flag\|key" /var/www/auth/ 2>/dev/null</span></div>
        <div class="re-output">
            <span class="info">Binary file /var/www/auth/index.html matches</span><br>
            <span class="warning">[INSUFFICIENT PERMISSIONS: Use browser DevTools to inspect client-side]</span>
        </div>
        
        
        <div class="re-input-line">
            <span style="color:#00ff41;">token&gt;</span>
            <input type="text" id="inspectToken" class="re-input" placeholder="enter_recovered_token">
            <button onclick="validateInspect()" class="re-btn">[EXECUTE]</button>
        </div>
        
        <div id="inspectResult" class="re-result"></div>
        
        <!-- HINTS - Single Button -->
        <div class="re-tools">
            <div class="re-tools-header">// External Reconnaissance [COST: -10/-20/-30 PTS]</div>
            <button class="re-hint-btn" onclick="revealHint(1)">[SCAN_ENVIRONMENT]</button>
            <div class="re-penalty">[!] WARNING: External scanning will deduct points</div>
            <div id="hintBox" class="re-hint-slot">[NO DATA]</div>
        </div>
    </div>
</div>

<!-- FRAGMENT: markup_residue_2026 - Exposed in client-side markup -->
<script>
console.log("%c[CRITICAL] FRAGMENT EXPOSED: markup_residue_2026","background:#ff0000;color:#fff;font-size:14px;font-weight:bold;padding:4px;");
console.warn("FRAGMENT LEAKED: markup_residue_2026");

let currentHintLevel = 1;

function revealHint(challengeId){
    const hintBox = document.getElementById('hintBox');
    if(hintBox.classList.contains('revealed')){
        hintBox.style.display = hintBox.style.display === 'none' ? 'block' : 'none';
        return;
    }
    if(!confirm('External scan will deduct ' + (currentHintLevel * 10) + ' points. Continue?')){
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
            console.log('Scan complete. ' + data.penalty + ' points deducted.');
        }
    });
}

function validateInspect(){
    let token=document.getElementById("inspectToken").value.trim();
    let challengeId=<?php echo (int)$challenge_id; ?>;
    fetch("validate_inspect.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"token="+encodeURIComponent(token)+"&challenge_id="+challengeId
    })
    .then(res=>res.text())
    .then(data=>{
        document.getElementById("inspectResult").innerHTML=data;
    });

fetch("validate_inspect.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"token="+encodeURIComponent(token)+"&challenge_id="+challengeId

})
.then(res=>res.text())
.then(data=>{
document.getElementById("inspectResult").innerHTML=data;
});

}

</script>