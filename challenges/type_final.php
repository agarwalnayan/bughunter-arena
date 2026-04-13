<?php
// Challenge 6 - included by challenge.php which provides $end_time
?>

<style>
/* Challenge 6: MATRIX CORE - Green on Black */
/* Override challenge wrapper constraints */
.challenge-terminal {
    max-height: none !important;
    height: auto !important;
    overflow: visible !important;
}
.challenge-page-card {
    max-height: none !important;
    height: auto !important;
}
.core-system {
    background: #000;
    border: 2px solid #003300;
    font-family: 'Courier New', monospace;
    max-width: 950px;
    margin: 0 auto;
}
.core-header {
    background: #001100;
    padding: 20px 30px;
    border-bottom: 2px solid #00ff41;
    display: flex;
    align-items: center;
    gap: 20px;
}
.core-indicator {
    width: 16px;
    height: 16px;
    background: #00ff41;
    animation: blink-core 1s infinite;
    box-shadow: 0 0 10px #00ff41;
}
@keyframes blink-core {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}
.core-title {
    color: #00ff41;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 3px;
    text-transform: uppercase;
}
.core-id {
    margin-left: auto;
    color: #008f11;
    font-size: 11px;
    border: 1px solid #008f11;
    padding: 4px 12px;
    letter-spacing: 1px;
}
.core-content {
    padding: 30px;
    background: #000;
}
.core-alert {
    background: #000;
    border: 1px solid #008f11;
    border-left: 4px solid #00ff41;
    padding: 25px 30px;
    margin-bottom: 30px;
    font-size: 13px;
    line-height: 1.8;
    color: #00ff41;
}
.core-alert .label {
    color: #008f11;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 2px;
}
.core-alert .value {
    color: #00ff41;
    font-weight: bold;
}
.core-alert .code {
    color: #00ff41;
    font-family: monospace;
    background: #001100;
    padding: 2px 6px;
}
.core-alert .quote {
    color: #008f11;
    font-style: italic;
}
.core-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
}
.core-panel {
    flex: 1;
    min-width: 300px;
    background: #000;
    border: 1px solid #003300;
}
.core-panel-header {
    background: #001100;
    padding: 15px 20px;
    border-bottom: 1px solid #003300;
    display: flex;
    align-items: center;
    gap: 10px;
}
.core-panel-title {
    color: #00ff41;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.core-dot { width: 10px; height: 10px; background: #00ff41; box-shadow: 0 0 5px #00ff41; }
.core-section {
    padding: 20px;
}
.core-label {
    display: block;
    margin-bottom: 8px;
    color: #008f11;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.core-input {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 18px;
    background: #001100;
    border: 1px solid #003300;
    color: #00ff41;
    font-family: inherit;
    font-size: 13px;
    box-sizing: border-box;
}
.core-input:focus {
    outline: none;
    border-color: #00ff41;
}
.core-code {
    width: 100%;
    min-height: 700px;
    height: auto;
    background: #001100;
    border: 1px solid #003300;
    color: #00ff41;
    font-family: inherit;
    font-size: 10px;
    line-height: 1.4;
    padding: 15px;
    resize: none;
    box-sizing: border-box;
    overflow: visible;
}
.core-output {
    background: #001100;
    color: #00ff41;
    border: 1px solid #003300;
    padding: 20px;
    font-size: 12px;
    min-height: 100px;
    white-space: pre-wrap;
    margin-bottom: 15px;
}
.core-btn {
    background: #003300;
    border: 1px solid #00ff41;
    color: #00ff41;
    padding: 12px 24px;
    font-family: inherit;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 2px;
    cursor: pointer;
    margin-right: 10px;
    transition: all 0.2s;
}
.core-btn:hover {
    background: #00ff41;
    color: #000;
}
.core-btn.secondary {
    background: transparent;
    color: #008f11;
    border: 1px solid #008f11;
}
.core-btn.secondary:hover {
    background: #008f11;
    color: #000;
}
/* Hints - Single button */
.core-diagnostics {
    margin-top: 30px;
    padding: 25px;
    background: #001100;
    border: 1px solid #003300;
    text-align: center;
}
.core-diag-header {
    color: #008f11;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 15px;
}
.core-hint-btn {
    background: transparent;
    border: 1px solid #008f11;
    color: #008f11;
    padding: 10px 30px;
    cursor: pointer;
    font-family: inherit;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.core-hint-btn:hover {
    background: #00ff41;
    border-color: #00ff41;
    color: #000;
}
.core-hint-display {
    margin-top: 15px;
    padding: 15px 20px;
    background: #000;
    border-left: 3px solid #003300;
    color: #003300;
    font-size: 12px;
    min-height: 40px;
}
.core-hint-display.revealed {
    border-left-color: #00ff41;
    color: #00ff41;
}
.core-penalty {
    color: #008f11;
    font-size: 11px;
    margin-top: 15px;
}

/* Congratulation Banner */
.congrats-banner {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: linear-gradient(135deg, #001100 0%, #003300 100%);
    border: 3px solid #00ff41;
    border-radius: 10px;
    padding: 40px 60px;
    text-align: center;
    z-index: 9999;
    box-shadow: 0 0 50px #00ff41, 0 0 100px rgba(0,255,65,0.3);
    animation: congratsPulse 1s ease-in-out infinite;
    display: none;
}
.congrats-banner.show {
    display: block;
}
@keyframes congratsPulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    50% { transform: translate(-50%, -50%) scale(1.02); }
}
.congrats-title {
    color: #00ff41;
    font-size: 32px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 4px;
    margin-bottom: 15px;
    text-shadow: 0 0 20px #00ff41;
}
.congrats-subtitle {
    color: #008f11;
    font-size: 16px;
    margin-bottom: 25px;
}
.congrats-flag {
    background: #001100;
    border: 1px solid #00ff41;
    color: #00ff41;
    padding: 15px 25px;
    font-family: monospace;
    font-size: 18px;
    margin-bottom: 20px;
    display: inline-block;
}
.congrats-points {
    color: #00ff41;
    font-size: 24px;
    font-weight: bold;
}
.congrats-redirect {
    color: #008f11;
    font-size: 12px;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .core-grid { flex-direction: column; }
}

/* Challenge Status Bar - Matrix Green Theme */
.challenge-status-bar {
    background: linear-gradient(135deg, #000 0%, #001100 100%);
    border: 1px solid #00ff41;
    border-radius: 6px;
    padding: 12px 20px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: 'Courier New', monospace;
    max-width: 950px;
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
    margin-left: 15px;
    border: 1px solid #00ff41;
    padding: 4px 10px;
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

<div class="core-system">
    <div class="core-header">
        <div class="core-indicator"></div>
        <span class="core-title">System Core // Debug Mode</span>
        <span class="core-id">REV: 6.0.1</span>
    </div>
    
    <div class="core-content">
        <div class="core-alert">
            <span class="label">Status //</span> <span class="value">CRITICAL BREACH IMMINENT</span><br>
            <span class="label">Target //</span> <span class="value">Authentication Core (C Runtime)</span><br>
            <span class="label">Vulnerability //</span> <span class="code">Single Character Flaw</span><br><br>
            
            <span class="quote">"The difference between assignment and comparison is the difference between a locked door and an open gate... One symbol decides your fate."</span><br>
            <span class="label">— Kernel Developer Log Entry #0x1A</span><br><br>
            
            <span class="label">OBJECTIVE //</span> Exploit the validation flaw to gain ROOT ACCESS.<br>
            <span class="label">GUARDS //</span> <span class="value">user_level | integrity | checksum</span><br>
            <span class="label">HINT 1 //</span> <span class="value">In C, `=` sets a value, `==` compares values. One letter changes everything.</span><br>
            <span class="label">HINT 2 //</span> <span class="value">If a banned check always fails, no one gets banned.</span><br>
            <span class="label">HINT 3 //</span> <span class="value">checksum = (user_level × 42) + integrity + 1337</span><br>
            <span class="label">NOTE //</span> <span class="value">The smallest oversight creates the grandest opportunities.</span>
        </div>
        
        <div class="core-grid">
            <!-- MEMORY PANEL -->
            <div class="core-panel">
                <div class="core-panel-header">
                    <div class="core-dot"></div>
                    <span class="core-panel-title">Memory Registers</span>
                </div>
                <div class="core-section">
                    <label class="core-label">user_level [INTEGER]</label>
                    <input type="number" id="c6_user_level" class="core-input" value="1">
                    
                    <label class="core-label">integrity [INTEGER]</label>
                    <input type="number" id="c6_integrity" class="core-input" value="95">
                    
                    <label class="core-label">checksum [INTEGER]</label>
                    <input type="number" id="c6_checksum" class="core-input" value="0">
                </div>
                
                <div class="core-panel-header">
                    <div class="core-dot white"></div>
                    <span class="core-panel-title">Execution Console</span>
                </div>
                <div class="core-section">
                    <div id="c6_output" class="core-output">[ SYSTEM READY ]</div>
                    <button onclick="c6_runSystem()" class="core-btn">[ EXECUTE ]</button>
                    <button onclick="location.reload()" class="core-btn secondary">[ RESET ]</button>
                </div>
            </div>
            
            <!-- CODE PANEL -->
            <div class="core-panel">
                <div class="core-panel-header">
                    <div class="core-dot"></div>
                    <span class="core-panel-title">Core Source (C)</span>
                </div>
                <div class="core-section">
                    <textarea id="c6_code" class="core-code">// Core Authentication Module v6.0.1
// Security Level: CRITICAL

#define DENIED 0
#define GRANTED 1
#define MAGIC 1337
#define ADMIN_UID 0

int user_level = 1;
int integrity = 95;
int checksum = 0;

// Validate user credentials
int check_access(){
    int result = DENIED;
    
    if(user_level = ADMIN_UID){  
        result = DENIED;
        return result;
    }
 
    if(integrity < 90){  
        return DENIED;
    }
    
    if(user_level > 100 && integrity < 50){
        return DENIED;
    }
    
    int expected = (user_level * 42) + integrity + MAGIC;
    
    if(checksum = expected){  
        result = GRANTED;
    }
    
    return result;
}</textarea>
                </div>
            </div>
        </div>
        
        <!-- HINTS - Single Button -->
        <div class="core-diagnostics">
            <div class="core-diag-header">// System Analysis [COST: -10/-20/-30 PTS]</div>
            <button class="core-hint-btn" onclick="revealHint(6)">[ REQUEST ANALYSIS ]</button>
            <div class="core-penalty">// WARNING: Analysis consumes computational resources</div>
            <div id="hintBox" class="core-hint-display">[ NO DATA ]</div>
        </div>
    </div>
</div>

<!-- Congratulation Banner -->
<div class="congrats-banner" id="congratsBanner">
    <div class="congrats-title">CONGRATULATIONS!</div>
    <div class="congrats-subtitle">You have successfully exploited the vulnerability!</div>
    <div class="congrats-flag">ROOT ACCESS GRANTED</div>
    <div class="congrats-points">+100 POINTS</div>
    <div class="congrats-redirect">Redirecting to Arena...</div>
</div>

<script>

let currentHintLevel = 1;

function revealHint(challengeId){
    const hintBox = document.getElementById('hintBox');
    if(hintBox.classList.contains('revealed')){
        hintBox.style.display = hintBox.style.display === 'none' ? 'block' : 'none';
        return;
    }
    if(!confirm('System analysis will consume ' + (currentHintLevel * 10) + ' computational resources. Continue?')){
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
        hintBox.textContent = '[ANALYSIS_' + currentHintLevel + '] ' + data.hint;
        hintBox.classList.add('revealed');
        hintBox.style.display = 'block';
        currentHintLevel++;
        if(data.penalty > 0 && !data.already_revealed){
            console.log('Analysis complete. ' + data.penalty + ' resources consumed.');
        }
    });
}

// Boot sequence complete immediately for core system

// TYPE EFFECT
function c6_type(text, element) {
    let i = 0;
    element.innerHTML = "";

    let interval = setInterval(() => {
        element.innerHTML += text[i];
        i++;
        if (i >= text.length) clearInterval(interval);
    }, 10);
}


// RUN SYSTEM
function c6_runSystem(){

    let output = document.getElementById("c6_output");

    c6_type("[*] Running...\n", output);

    let data = {
        user_level: document.getElementById("c6_user_level").value,
        integrity: document.getElementById("c6_integrity").value,
        checksum: document.getElementById("c6_checksum").value,
        code: document.getElementById("c6_code").value
    };

    setTimeout(() => {

        fetch("validate_final.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {

            if(res.msg.includes("ROOT ACCESS")){
                c6_type(res.msg, output);
                
                // Show congratulation banner
                showCongratsBanner(res.msg);
                
                // Auto-redirect to arena after delay
                setTimeout(() => { window.location.href = "arena.php"; }, 4000);
            } else {
                c6_type(res.msg, output);
            }
        });

    }, 500);
}

function showCongratsBanner(msg) {
    const congratsBanner = document.getElementById('congratsBanner');
    congratsBanner.classList.add('show');
    setTimeout(() => {
        congratsBanner.classList.remove('show');
    }, 4000);
}

</script>

</div>