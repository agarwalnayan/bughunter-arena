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
/* Challenge 4: INFRASTRUCTURE MONITOR - Real DevOps Dashboard */
.devops-dashboard {
    background: #0d1117;
    border: 1px solid #30363d;
    border-radius: 6px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, monospace;
    max-width: 1000px;
    margin: 0 auto;
    overflow: hidden;
}
.devops-header {
    background: #161b22;
    padding: 16px 20px;
    border-bottom: 1px solid #30363d;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.devops-title {
    color: #f0f6fc;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}
.devops-status {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #8b949e;
}
.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #da3633;
    animation: pulse-red 2s infinite;
}
@keyframes pulse-red {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.devops-metrics {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1px;
    background: #30363d;
}
.metric-card {
    background: #0d1117;
    padding: 16px;
}
.metric-label {
    color: #8b949e;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}
.metric-value {
    color: #f0f6fc;
    font-size: 24px;
    font-weight: 600;
}
.metric-sub {
    color: #da3633;
    font-size: 11px;
    margin-top: 4px;
}
.sparkline {
    height: 30px;
    margin-top: 8px;
    background: linear-gradient(90deg, #da3633 0%, #da3633 30%, #0d1117 30%, #0d1117 100%);
    border-radius: 2px;
}
.devops-alert {
    background: rgba(218, 54, 51, 0.1);
    border-left: 3px solid #da3633;
    padding: 16px 20px;
    margin: 20px;
    font-size: 13px;
    color: #c9d1d9;
    line-height: 1.6;
}
.devops-alert .label {
    color: #f85149;
    font-size: 11px;
    font-weight: 600;
}
.devops-alert .quote {
    color: #8b949e;
    font-style: italic;
    border-left: 2px solid #30363d;
    padding-left: 12px;
    margin: 12px 0;
}
.devops-workspace {
    padding: 0 20px 20px;
}
.workspace-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
.workspace-title {
    color: #8b949e;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.workspace-actions {
    display: flex;
    gap: 8px;
}
.workspace-btn {
    background: #21262d;
    border: 1px solid #30363d;
    color: #c9d1d9;
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 4px;
    cursor: pointer;
}
.workspace-btn:hover {
    background: #30363d;
}
.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
.service-card {
    background: #161b22;
    border: 1px solid #30363d;
    border-radius: 6px;
    padding: 14px;
    cursor: move;
    transition: all 0.2s;
}
.service-card:hover {
    border-color: #58a6ff;
    background: #1c2128;
}
.service-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}
.service-icon {
    width: 28px;
    height: 28px;
    background: #21262d;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}
.service-name {
    color: #f0f6fc;
    font-size: 13px;
    font-weight: 500;
}
.service-meta {
    color: #8b949e;
    font-size: 11px;
}
.service-status {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    text-transform: uppercase;
    margin-top: 8px;
}
.status-degraded {
    background: rgba(210, 153, 34, 0.15);
    color: #d29922;
}
.status-offline {
    background: rgba(218, 54, 51, 0.15);
    color: #f85149;
}
.deployment-pipeline {
    background: #161b22;
    border: 1px solid #30363d;
    border-radius: 6px;
    padding: 20px;
    margin-bottom: 20px;
}
.pipeline-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}
.pipeline-title-row {
    color: #8b949e;
    font-size: 11px;
    text-transform: uppercase;
}
.pipeline-stages {
    display: flex;
    align-items: center;
    gap: 12px;
}
.stage-node {
    flex: 1;
    min-width: 140px;
    height: 70px;
    background: #0d1117;
    border: 2px dashed #30363d;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #484f58;
    font-size: 12px;
    text-align: center;
}
.stage-node.filled {
    border-style: solid;
    border-color: #238636;
    background: rgba(35, 134, 54, 0.1);
    color: #7ee787;
}
.stage-node.error {
    border-color: #da3633;
    background: rgba(218, 54, 51, 0.1);
    color: #f85149;
}
.stage-connector {
    color: #30363d;
    font-size: 14px;
}
.logs-panel {
    background: #0d1117;
    border: 1px solid #30363d;
    border-radius: 6px;
    padding: 16px;
    font-family: 'SF Mono', Monaco, monospace;
    font-size: 12px;
}
.logs-header {
    color: #8b949e;
    font-size: 11px;
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
}
.logs-content {
    color: #7ee787;
    line-height: 1.6;
    max-height: 120px;
    overflow-y: auto;
}
.logs-content .error {
    color: #f85149;
}
.logs-content .warn {
    color: #d29922;
}
.deploy-btn {
    width: 100%;
    background: #238636;
    border: none;
    color: #fff;
    padding: 12px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 16px;
}
.deploy-btn:hover {
    background: #2ea043;
}
.devops-hint {
    padding: 16px 20px;
    border-top: 1px solid #30363d;
    display: flex;
    align-items: center;
    gap: 16px;
}
.hint-btn {
    background: #21262d;
    border: 1px solid #30363d;
    color: #8b949e;
    padding: 8px 16px;
    font-size: 12px;
    border-radius: 4px;
    cursor: pointer;
    white-space: nowrap;
}
.hint-btn:hover {
    background: #30363d;
    color: #c9d1d9;
}
.hint-display {
    flex: 1;
    padding: 10px 14px;
    background: #161b22;
    border-radius: 4px;
    color: #484f58;
    font-size: 12px;
    min-height: 20px;
}
.hint-display.revealed {
    color: #c9d1d9;
    background: rgba(88, 166, 255, 0.1);
    border-left: 3px solid #58a6ff;
}

/* Challenge Status Bar - Red Theme */
.challenge-status-bar {
    background: linear-gradient(135deg, #0d1117 0%, #161b22 100%);
    border: 1px solid #da3633;
    border-radius: 6px;
    padding: 12px 20px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, monospace;
    max-width: 1000px;
    margin: 0 auto 15px;
}
.challenge-status-bar .timer {
    color: #da3633;
    font-size: 14px;
    font-weight: bold;
}
.challenge-status-bar .links a {
    color: #da3633;
    text-decoration: none;
    font-size: 12px;
    margin-left: 15px;
    border: 1px solid #da3633;
    padding: 4px 10px;
    border-radius: 3px;
    transition: all 0.3s;
}
.challenge-status-bar .links a:hover {
    background: #da3633;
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

<div class="devops-dashboard">
    <div class="devops-header">
        <div class="devops-title">
            <span>◉</span> prod-auth-cluster-01
        </div>
        <div class="devops-status">
            <span class="status-dot"></span>
            Critical Alert - Pipeline Disruption
        </div>
    </div>
    
    <div class="devops-metrics">
        <div class="metric-card">
            <div class="metric-label">Error Rate</div>
            <div class="metric-value">99.8%</div>
            <div class="metric-sub">↑ 94% from baseline</div>
            <div class="sparkline"></div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Failed Requests</div>
            <div class="metric-value">14.2k</div>
            <div class="metric-sub">Last 5 minutes</div>
            <div class="sparkline"></div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Latency P99</div>
            <div class="metric-value">8.4s</div>
            <div class="metric-sub">Degraded</div>
            <div class="sparkline"></div>
        </div>
        <div class="metric-card">
            <div class="metric-label">Active Pods</div>
            <div class="metric-value">2/6</div>
            <div class="metric-sub">4 pods crashing</div>
            <div class="sparkline"></div>
        </div>
    </div>
    
    <div class="devops-alert">
        <span class="label">INCIDENT #INC-2026-0442</span> — P1 Critical<br>
        AI deployment tool "optimized" the auth pipeline at 03:14 UTC. 
        Services now starting in wrong order causing cascade failures.<br>
        <div class="quote">
            "The message arrives concealed - strip away its mask first. <br>
            Turn it backwards upon itself, mirror its form. <br>
            The seasoning must be removed before tasting truth. <br>
            Only clean data may face judgment."
        </div>
        <span class="label">RECOVERY PROCEDURE:</span> Drag services to deployment slots in correct initialization order.
    </div>
    
    <div class="devops-workspace">
        <div class="workspace-header">
            <span class="workspace-title">Available Services</span>
            <div class="workspace-actions">
                <button class="workspace-btn">Filter</button>
                <button class="workspace-btn">Refresh</button>
            </div>
        </div>
        
        <div class="services-grid">
            <div class="service-card" draggable="true">
                <div class="service-header">
                    <div class="service-icon">◈</div>
                    <div>
                        <div class="service-name">auth-decoder</div>
                        <div class="service-meta">v2.4.1 • 3 restarts</div>
                    </div>
                </div>
                <span class="service-status status-degraded">Degraded</span>
            </div>
            <div class="service-card" draggable="true">
                <div class="service-header">
                    <div class="service-icon">◈</div>
                    <div>
                        <div class="service-name">string-reverser</div>
                        <div class="service-meta">v1.8.2 • CrashLoop</div>
                    </div>
                </div>
                <span class="service-status status-offline">Offline</span>
            </div>
            <div class="service-card" draggable="true">
                <div class="service-header">
                    <div class="service-icon">◈</div>
                    <div>
                        <div class="service-name">salt-stripper</div>
                        <div class="service-meta">v1.2.0 • OOMKilled</div>
                    </div>
                </div>
                <span class="service-status status-offline">Offline</span>
            </div>
            <div class="service-card" draggable="true">
                <div class="service-header">
                    <div class="service-icon">◈</div>
                    <div>
                        <div class="service-name">validator-svc</div>
                        <div class="service-meta">v3.1.4 • Running</div>
                    </div>
                </div>
                <span class="service-status status-degraded">Waiting</span>
            </div>
            <div class="service-card" draggable="true">
                <div class="service-header">
                    <div class="service-icon">◈</div>
                    <div>
                        <div class="service-name">hash-compare</div>
                        <div class="service-meta">v2.0.1 • Waiting</div>
                    </div>
                </div>
                <span class="service-status status-offline">Blocked</span>
            </div>
            <div class="service-card" draggable="true">
                <div class="service-header">
                    <div class="service-icon">◈</div>
                    <div>
                        <div class="service-name">xor-processor</div>
                        <div class="service-meta">v1.5.3 • Idle</div>
                    </div>
                </div>
                <span class="service-status status-offline">Offline</span>
            </div>
        </div>
        
        <div class="deployment-pipeline">
            <div class="pipeline-header-row">
                <span class="pipeline-title-row">Deployment Pipeline</span>
                <span style="color:#8b949e;font-size:11px;">Drop services to configure startup order</span>
            </div>
            <div class="pipeline-stages">
                <div class="stage-node" data-slot="0">Stage 1<br><span style="font-size:10px;color:#666;">Drop service here</span></div>
                <span class="stage-connector">→</span>
                <div class="stage-node" data-slot="1">Stage 2</div>
                <span class="stage-connector">→</span>
                <div class="stage-node" data-slot="2">Stage 3</div>
                <span class="stage-connector">→</span>
                <div class="stage-node" data-slot="3">Stage 4</div>
            </div>
            <button onclick="runPipeline()" class="deploy-btn">Redeploy Pipeline</button>
        </div>
        
        <div class="logs-panel">
            <div class="logs-header">
                <span>Pod Logs</span>
                <span style="color:#666;">auth-cluster-01</span>
            </div>
            <div id="logs" class="logs-content">
                [2026-04-12T03:14:32Z] ERROR: Service startup sequence invalid<br>
                [2026-04-12T03:14:33Z] WARN: Dependency resolution failed<br>
                [2026-04-12T03:14:33Z] Waiting for manual pipeline configuration...
            </div>
        </div>
    </div>
    
    <div class="devops-hint">
        <button class="hint-btn" onclick="revealHint(4)">View Runbook</button>
        <div id="hintBox" class="hint-display">No runbook entries loaded</div>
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
    if(!confirm('Archive access will deduct ' + (currentHintLevel * 10) + ' points. Continue?')){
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
            console.log('Archive accessed. ' + data.penalty + ' points deducted.');
        }
    });
}

// Drag and Drop
let services = document.querySelectorAll(".service-card");
let stages = document.querySelectorAll(".stage-node");

services.forEach(service => {
    service.addEventListener("dragstart", e => {
        // Get the service name from the card
        let serviceName = service.querySelector('.service-name').innerText;
        e.dataTransfer.setData("text", serviceName);
    });
});

stages.forEach(stage => {
    stage.addEventListener("dragover", e => {
        e.preventDefault();
    });
    stage.addEventListener("drop", e => {
        e.preventDefault();
        let data = e.dataTransfer.getData("text");
        // Map service names back to original module names for validation
        let moduleMap = {
            'auth-decoder': 'Decode Base64',
            'string-reverser': 'Reverse String',
            'salt-stripper': 'Remove Salt',
            'validator-svc': 'Runtime Validator',
            'hash-compare': 'Hash Compare',
            'xor-processor': 'Apply XOR'
        };
        let moduleName = moduleMap[data] || data;
        stage.innerHTML = data + '<br><span style="font-size:10px;color:#666;">' + moduleName + '</span>';
        stage.classList.add('filled');
        stage.setAttribute('data-value', moduleName);
    });
});

function runPipeline(){
    let steps = [];
    document.querySelectorAll(".stage-node").forEach(stage => {
        let value = stage.getAttribute('data-value');
        if(value){
            steps.push(value);
        }
    });

    fetch("validate_logic.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({steps:steps})
    })
    .then(res=>res.json())
    .then(data=>{
        let logs = document.getElementById("logs");
        if(data.status === "correct"){
            logs.innerHTML += "<br>[2026-04-12T" + new Date().toISOString().substr(11,8) + "Z] INFO: Deployment successful";
            logs.innerHTML += "<br>[2026-04-12T" + new Date().toISOString().substr(11,8) + "Z] INFO: All services healthy";
            setTimeout(()=>{window.location.href="arena.php";},2000);
        } else if(data.status === "already"){
            logs.innerHTML += "<br>[2026-04-12T" + new Date().toISOString().substr(11,8) + "Z] WARN: Pipeline already configured";
        } else {
            logs.innerHTML += "<br>[2026-04-12T" + new Date().toISOString().substr(11,8) + "Z] ERROR: Deployment failed - invalid sequence";
            document.querySelectorAll(".stage-node").forEach(stage => {
                if(stage.getAttribute('data-value')){
                    stage.classList.add('error');
                }
            });
        }
    });
}
</script>
