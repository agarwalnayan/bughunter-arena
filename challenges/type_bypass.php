<?php
include 'config.php';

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
/* Challenge 2: ADMIN PORTAL - Clean Login Interface */
.portal-container {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    border: 1px solid #2d3748;
    border-radius: 8px;
    font-family: 'Courier New', monospace;
    max-width: 450px;
    margin: 0 auto;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}
.portal-header {
    text-align: center;
    margin-bottom: 30px;
}
.portal-title {
    color: #e94560;
    font-size: 20px;
    letter-spacing: 3px;
    margin-bottom: 8px;
}
.portal-subtitle {
    color: #666;
    font-size: 11px;
}
.portal-alert {
    background: rgba(233, 69, 96, 0.1);
    border-left: 3px solid #e94560;
    padding: 15px;
    margin-bottom: 25px;
    font-size: 12px;
    color: #aaa;
    line-height: 1.6;
}
.portal-alert .label {
    color: #e94560;
    font-size: 10px;
}
.portal-form {
    margin-bottom: 20px;
}
.portal-label {
    display: block;
    color: #666;
    font-size: 11px;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.portal-input {
    width: 100%;
    background: #0f0f1a;
    border: 1px solid #2d3748;
    padding: 15px;
    color: #fff;
    font-family: inherit;
    font-size: 14px;
    margin-bottom: 20px;
    box-sizing: border-box;
}
.portal-input:focus {
    outline: none;
    border-color: #e94560;
}
.portal-btn {
    width: 100%;
    background: #e94560;
    border: none;
    color: #fff;
    padding: 15px;
    font-family: inherit;
    font-size: 14px;
    letter-spacing: 2px;
    cursor: pointer;
    text-transform: uppercase;
}
.portal-btn:hover {
    background: #ff6b6b;
}
.portal-result {
    text-align: center;
    margin: 15px 0;
    font-size: 13px;
}
.portal-success {
    color: #4ecca3;
}
.portal-error {
    color: #e94560;
}
.portal-hint {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #2d3748;
    text-align: center;
}
.portal-hint-btn {
    background: transparent;
    border: 1px solid #444;
    color: #666;
    padding: 10px 25px;
    font-family: inherit;
    font-size: 11px;
    cursor: pointer;
    letter-spacing: 1px;
}
.portal-hint-btn:hover {
    border-color: #e94560;
    color: #e94560;
}
.portal-hint-display {
    margin-top: 12px;
    padding: 12px;
    background: #0f0f1a;
    border-left: 3px solid #333;
    color: #444;
    font-size: 11px;
    min-height: 40px;
}
.portal-hint-display.revealed {
    border-left-color: #e94560;
    color: #aaa;
}

/* Challenge Status Bar - Pink/Coral Theme */
.challenge-status-bar {
    background: linear-gradient(135deg, #1a0a0f 0%, #1a1a2e 100%);
    border: 1px solid #e94560;
    border-radius: 6px;
    padding: 12px 20px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: 'Courier New', monospace;
    max-width: 450px;
    margin: 0 auto 15px;
}
.challenge-status-bar .timer {
    color: #e94560;
    font-size: 14px;
    font-weight: bold;
}
.challenge-status-bar .links a {
    color: #e94560;
    text-decoration: none;
    font-size: 12px;
    margin-left: 15px;
    border: 1px solid #e94560;
    padding: 4px 10px;
    border-radius: 3px;
    transition: all 0.3s;
}
.challenge-status-bar .links a:hover {
    background: #e94560;
    color: #fff;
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

<div class="portal-container">
    <div class="portal-header">
        <div class="portal-title">ADMIN PORTAL</div>
        <div class="portal-subtitle">SECURE AUTHENTICATION REQUIRED</div>
    </div>
    
    <div class="portal-alert">
        <div class="label">SECURITY BULLETIN</div>
        Client-side authentication detected in JavaScript.
        <br><br>
        "The master always leaves his mark: <b>admin</b>.<br>
        The key changes with the passage of time...<br>
        Look to the current year for the cipher."
    </div>
    
    <div class="portal-form">
        <label class="portal-label">Username</label>
        <input type="text" id="username" class="portal-input" placeholder="Enter username">
        
        <label class="portal-label">Password</label>
        <input type="password" id="password" class="portal-input" placeholder="Enter password">
        
        <button onclick="checkAccess()" class="portal-btn">[ AUTHENTICATE ]</button>
    </div>
    
    <div id="portalResult" class="portal-result"></div>
    
    <div class="portal-hint">
        <button class="portal-hint-btn" onclick="revealHint(2)">[ REQUEST ASSISTANCE ]</button>
        <div id="hintBox" class="portal-hint-display">[ NO DATA ]</div>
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
    if(!confirm('Requesting assistance will deduct ' + (currentHintLevel * 10) + ' points. Continue?')){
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
            console.log('Assistance received. ' + data.penalty + ' points deducted.');
        }
    });
}

function checkAccess(){
    let user = document.getElementById("username").value.trim();
    let pass = document.getElementById("password").value.trim();
    let key = "admin" + new Date().getFullYear();
    let challengeId = "<?php echo $challenge_id ?? 2; ?>";

    if(user === "admin" && pass === key){
        fetch("validate_bypass.php",{
            method:"POST",
            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },
            body:"status=completed&challenge_id="+challengeId
        })
        .then(res=>res.text())
        .then(data=>{
            document.getElementById("portalResult").innerHTML="<span class='portal-success'>ACCESS GRANTED</span>";
        });
    } else {
        document.getElementById("portalResult").innerHTML = "<span class='portal-error'>AUTHENTICATION FAILED</span>";
        setTimeout(() => {
            document.getElementById("portalResult").innerHTML = "";
        }, 2000);
    }
}
</script>