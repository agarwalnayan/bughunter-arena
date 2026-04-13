<?php
// Challenge 5: THE BREACH - Full Screen Interactive Hacking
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

setcookie('x7_session', 'C00K_2', time() + 3600, '/');

if(isset($_GET['network'])){
    header('Content-Type: application/json');
    echo json_encode(["sig" => "N3T_1", "hz" => "14.7THz", "enc" => true, "_comment" => "Console: probe_14_7()"]);
    exit();
}

if(isset($_POST['verify'])){
    header('Content-Type: application/json');
    $stage = $_POST['stage'];
    $answer = $_POST['answer'] ?? '';
    
    $correct = [
        'network' => 'N3T_1',
        'cookie' => 'C00K_2', 
        'console' => 'C0NS_3'
    ];
    
    if($answer === $correct[$stage]){
        echo json_encode(["status" => "verified", "next" => true]);
    } else {
        echo json_encode(["status" => "denied"]);
    }
    exit();
}

if(isset($_POST['final'])){
    header('Content-Type: application/json');
    $code = $_POST['code'] ?? '';
    // FRAGMENT_A + FRAGMENT_B + FRAGMENT_C = BREACH_COMPLETE
    if($code === 'UNL0CK_2026'){
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
    exit();
}
?>
<style>
    /* Challenge 5: THE BREACH - Full Screen Interactive Hacking */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    /* Override global body/html styles */
    body, html {
        margin: 0 !important;
        padding: 0 !important;
        height: 100vh !important;
        max-height: 100vh !important;
        overflow: hidden !important;
        background: #0a0a0f !important;
    }

    /* Disable background effects */
    body::after, body::before {
        display: none !important;
    }

    /* Override parent container constraints - BREAK OUT */
    .challenge-wrapper {
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
        min-height: 100vh !important;
        max-height: 100vh !important;
        height: 100vh !important;
        overflow: hidden !important;
    }

    .challenge-page-card {
        width: 100% !important;
        max-width: none !important;
        min-height: 100vh !important;
        max-height: 100vh !important;
        height: 100vh !important;
        border-radius: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        position: static !important;
        overflow: hidden !important;
    }

    .challenge-page-card::before {
        display: none !important;
    }

    .challenge-terminal {
        padding: 0 !important;
        border-radius: 0 !important;
        max-height: 100vh !important;
        height: 100vh !important;
        background: transparent !important;
        animation: none !important;
        overflow: hidden !important;
    }

    .challenge-header {
        display: none !important;
    }

    .back-btn {
        display: none !important;
    }

    .breach-fullscreen {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        height: 100vh !important;
        width: 100vw !important;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 9999 !important;
    }

/* Header */
.breach-top {
    background: linear-gradient(90deg, #1a0a15 0%, #0d050a 100%);
    border-bottom: 1px solid #ff0055;
    padding: 6px 15px;
    height: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
}

.breach-logo {
    color: #ff0055;
    font-size: 16px;
    letter-spacing: 2px;
    text-shadow: 0 0 10px #ff0055;
}

.breach-stats {
    display: flex;
    gap: 15px;
    font-size: 11px;
    color: #666;
}

.stat { display: flex; align-items: center; gap: 8px; }
.stat-value { color: #00ff88; }

/* Main Content - Fixed height (40px header + 32px bottom = 72px) */
.breach-main {
    height: calc(100vh - 72px);
    display: flex;
    padding: 8px 12px;
    gap: 8px;
    overflow: hidden;
}

/* Left Panel - System Map - Fixed height */
.system-map {
    width: 22%;
    min-width: 180px;
    max-height: 100%;
    background: rgba(0,0,0,0.3);
    border: 1px solid #330022;
    border-radius: 8px;
    padding: 12px;
    display: flex;
    flex-direction: column;
}

.map-title {
    color: #ff0055;
    font-size: 13px;
    letter-spacing: 2px;
    margin-bottom: 12px;
    text-transform: uppercase;
    text-align: center;
    border-bottom: 1px solid #330022;
    padding-bottom: 8px;
}

.node-track {
    display: flex;
    flex-direction: column;
    gap: 6px;
    overflow-y: hidden;
    justify-content: center;
    flex: 1;
}

.track-node {
    background: rgba(0,0,0,0.4);
    border: 1px solid #330022;
    border-radius: 6px;
    padding: 10px 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    position: relative;
    transition: all 0.3s;
    flex-shrink: 0;
}

.track-node.active {
    border-color: #ff0055;
    box-shadow: 0 0 20px rgba(255,0,85,0.2);
    animation: pulse-border 2s infinite;
}

@keyframes pulse-border {
    0%, 100% { box-shadow: 0 0 20px rgba(255,0,85,0.2); }
    50% { box-shadow: 0 0 30px rgba(255,0,85,0.4); }
}

.track-node.complete {
    border-color: #00ff88;
    background: linear-gradient(135deg, #0a1f15 0%, #051009 100%);
}

.track-node.locked {
    opacity: 0.4;
    border-color: #222;
}

.node-icon {
    font-size: 18px;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,0,85,0.15);
    border-radius: 50%;
    flex-shrink: 0;
    border: 1px solid #330022;
}

.track-node.complete .node-icon {
    background: #0a1f15;
    border-color: #00ff88;
}

.node-info h4 {
    color: #fff;
    font-size: 13px;
    margin-bottom: 4px;
    font-weight: 600;
}

.node-info p {
    color: #888;
    font-size: 11px;
}

.node-status {
    position: absolute;
    right: 12px;
    font-size: 16px;
}

/* Center Panel - Terminal - Fixed height */
.terminal-panel {
    width: 48%;
    height: 100%;
    background: #050508;
    border: 1px solid #330022;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.terminal-header {
    background: #0a0a0f;
    padding: 6px 10px;
    border-bottom: 1px solid #330022;
    display: flex;
    align-items: center;
    gap: 6px;
    height: 32px;
}

.terminal-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.dot-red { background: #ff0055; }
.dot-yellow { background: #ffaa00; }
.dot-green { background: #00ff88; }

.terminal-title {
    color: #666;
    font-size: 11px;
    margin-left: 8px;
}

.terminal-body {
    height: calc(100% - 32px);
    padding: 10px 12px;
    overflow-y: auto;
    font-size: 12px;
    line-height: 1.5;
}

.terminal-line {
    margin: 2px 0;
}

.prompt { color: #ff0055; }
.cmd { color: #fff; }
.output { color: #00ff88; }
.error { color: #ff0055; }
.hint { color: #ffaa00; }

/* Right Panel - Action Area - Fixed height */
.action-panel {
    width: 28%;
    min-width: 220px;
    max-height: 100%;
    background: rgba(0,0,0,0.3);
    border: 1px solid #330022;
    border-radius: 8px;
    padding: 14px;
    display: flex;
    flex-direction: column;
}

.action-title {
    color: #ff0055;
    font-size: 14px;
    letter-spacing: 2px;
    margin-bottom: 12px;
    text-transform: uppercase;
    text-align: center;
    border-bottom: 1px solid #330022;
    padding-bottom: 8px;
}

.current-task {
    background: linear-gradient(135deg, #1a0a12 0%, #0d0509 100%);
    border: 1px solid #ff0055;
    border-radius: 8px;
    padding: 14px;
    margin-bottom: 12px;
}

.task-label {
    color: #666;
    font-size: 11px;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.task-name {
    color: #ff0055;
    font-size: 15px;
    margin-bottom: 8px;
    font-weight: 600;
}

.task-desc {
    color: #aaa;
    font-size: 12px;
    line-height: 1.5;
}

.verify-box {
    margin-top: 8px;
    padding-top: 12px;
}

.verify-input {
    width: 100%;
    background: #0a0a0f;
    border: 1px solid #330022;
    padding: 10px;
    color: #00ff88;
    font-family: inherit;
    font-size: 13px;
    border-radius: 6px;
    margin-bottom: 8px;
    text-align: center;
    letter-spacing: 1px;
}

.verify-input:focus {
    outline: none;
    border-color: #ff0055;
}

.verify-btn {
    width: 100%;
    background: linear-gradient(90deg, #ff0055 0%, #cc0044 100%);
    border: none;
    color: #fff;
    padding: 10px;
    font-family: inherit;
    font-size: 13px;
    letter-spacing: 2px;
    cursor: pointer;
    border-radius: 6px;
    transition: all 0.3s;
    font-weight: 600;
}

.verify-btn:hover {
    box-shadow: 0 5px 15px rgba(255,0,85,0.3);
}

.verify-btn:disabled {
    background: #333;
    cursor: not-allowed;
    box-shadow: none;
}

/* Final Breach Panel */
.breach-final {
    display: none;
    text-align: center;
    margin-top: auto;
    padding-top: 12px;
}

.breach-final.show {
    display: block;
}

@keyframes glow {
    0%, 100% { box-shadow: 0 0 20px rgba(0,255,136,0.3); }
    50% { box-shadow: 0 0 40px rgba(0,255,136,0.5); }
}

.final-input {
    width: 100%;
    background: #0a0a0f;
    border: 1px solid #00ff88;
    padding: 10px;
    color: #00ff88;
    font-family: inherit;
    font-size: 13px;
    letter-spacing: 1px;
    border-radius: 6px;
    margin-bottom: 8px;
}

.breach-btn {
    width: 100%;
    background: linear-gradient(90deg, #00ff88 0%, #00cc66 100%);
    border: none;
    color: #000;
    padding: 10px;
    font-family: inherit;
    font-size: 13px;
    font-weight: bold;
    letter-spacing: 2px;
    cursor: pointer;
    border-radius: 6px;
}

/* Bottom Bar - Fixed height */
.breach-bottom {
    background: #0a0a0f;
    border-top: 1px solid #330022;
    padding: 4px 12px;
    height: 32px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11px;
    color: #444;
    flex-shrink: 0;
}

.hint-btn {
    background: transparent;
    border: 1px solid #444;
    color: #666;
    padding: 5px 12px;
    cursor: pointer;
    border-radius: 4px;
    font-size: 11px;
}

.hint-btn:hover {
    border-color: #ff0055;
    color: #ff0055;
}

/* Progress Connector */
.node-connector {
    width: 2px;
    height: 8px;
    background: #330022;
    margin-left: 28px;
    flex-shrink: 0;
}

.node-connector.active {
    background: linear-gradient(180deg, #ff0055, #00ff88);
}

/* Challenge Status Bar - Pink/Magenta Theme */
.challenge-status-bar {
    background: linear-gradient(135deg, #1a0a12 0%, #1a0a1a 100%);
    border: 1px solid #ff0055;
    border-radius: 4px;
    padding: 10px 20px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-family: 'Courier New', monospace;
    grid-column: 1 / -1;
    grid-row: 1;
}
.challenge-status-bar .timer {
    color: #ff0055;
    font-size: 14px;
    font-weight: bold;
}
.challenge-status-bar .links a {
    color: #ff0055;
    text-decoration: none;
    font-size: 11px;
    margin-left: 15px;
    border: 1px solid #ff0055;
    padding: 4px 10px;
    border-radius: 3px;
    transition: all 0.3s;
}
.challenge-status-bar .links a:hover {
    background: #ff0055;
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

<div class="breach-fullscreen">
    <div class="breach-top">
        <div class="breach-logo">◉ SYSTEM BREACH ◉</div>
        <div class="breach-stats">
            <div class="stat">STATUS: <span class="stat-value" id="statusText">INFILTRATING</span></div>
            <div class="stat">PROGRESS: <span class="stat-value" id="progressText">0%</span></div>
            <div class="stat">PHASE: <span class="stat-value" id="phaseText">NETWORK_SCAN</span></div>
        </div>
    </div>
    
    <div class="breach-main">
        <!-- System Map -->
        <div class="system-map">
            <div class="map-title">◉ Target Systems</div>
            <div class="node-track">
                <div class="track-node active" id="node1">
                    <div class="node-icon">◉</div>
                    <div class="node-info">
                        <h4>Layer 0x01</h4>
                        <p>Signal traces at 14.7THz</p>
                    </div>
                    <div class="node-status" id="status1">◉</div>
                </div>
                <div class="node-connector" id="conn1"></div>
                
                <div class="track-node locked" id="node2">
                    <div class="node-icon">◉</div>
                    <div class="node-info">
                        <h4>Layer 0x02</h4>
                        <p>Persistence layer detected</p>
                    </div>
                    <div class="node-status" id="status2">🔒</div>
                </div>
                <div class="node-connector" id="conn2"></div>
                
                <div class="track-node locked" id="node3">
                    <div class="node-icon">◉</div>
                    <div class="node-info">
                        <h4>Layer 0x03</h4>
                        <p>Execute runtime functions in console</p>
                    </div>
                    <div class="node-status" id="status3">🔒</div>
                </div>
                <div class="node-connector" id="conn3"></div>
                
                <div class="track-node locked" id="node4">
                    <div class="node-icon">◉</div>
                    <div class="node-info">
                        <h4>Layer 0x04</h4>
                        <p>Synthesis pending...</p>
                    </div>
                    <div class="node-status" id="status4">🔒</div>
                </div>
            </div>
        </div>
        
        <!-- Terminal -->
        <div class="terminal-panel">
            <div class="terminal-header">
                <div class="terminal-dot dot-red"></div>
                <div class="terminal-dot dot-yellow"></div>
                <div class="terminal-dot dot-green"></div>
                <div class="terminal-title">breach_terminal_v2.0 — bash — 80x24</div>
            </div>
            <div class="terminal-body" id="terminalBody">
                <div class="terminal-line"><span class="prompt">$</span> <span class="cmd">init</span></div>
                <div class="terminal-line output">Connected.</div>
                <div class="terminal-line output">Security: MAXIMUM</div>
                <div class="terminal-line"></div>
                <div class="terminal-line hint">[!] 3 sequences required for access</div>
                <div class="terminal-line hint">[!] DevTools detected in environment</div>
                <div class="terminal-line hint">[!] Refresh to intercept transmission at 14.7THz</div>
                <div class="terminal-line hint">[!] Or explore the console for signal probes...</div>
            </div>
        </div>
        
        <!-- Action Panel -->
        <div class="action-panel">
            <div class="action-title">◉ Active Operation</div>
            
            <div class="current-task" id="taskPanel">
                <div class="task-label">ACTIVE</div>
                <div class="task-name" id="taskName">Sequence 0x01</div>
                <div class="task-desc" id="taskDesc">
                    Signal traces at 14.7THz. Transmission detected in network layer. Console may contain probing functions.
                </div>
            </div>
            
            <div class="verify-box" id="verifyBox">
                <input type="text" id="fragmentInput" class="verify-input" placeholder="ENTER_KEY">
                <button class="verify-btn" id="verifyBtn" onclick="verifyFragment()">AUTHENTICATE</button>
            </div>
            
            <div style="margin-top: 12px; text-align: center;">
                <a href="arena.php" style="display: inline-block; background: linear-gradient(135deg, #ff0055 0%, #cc0044 100%); color: #fff; font-size: 12px; text-decoration: none; letter-spacing: 1px; padding: 8px 16px; border-radius: 4px; border: 1px solid #ff0055; text-transform: uppercase; font-weight: 600;">← Back to Arena</a>
            </div>
            
            <div class="breach-final" id="finalPanel">
                <div style="color:#00ff88;margin-bottom:10px;font-size:14px;font-weight:600;">✓ SYNTHESIS COMPLETE</div>
                <div style="color:#00ff88;margin-bottom:8px;font-size:12px;">The breach awaits. Open it with the combined sequence.</div>
                <input type="text" id="finalCode" class="final-input" placeholder="CONCATENATE_KEYS">
                <button class="breach-btn" onclick="executeBreach()">EXECUTE</button>
            </div>
        </div>
    </div>
    
    <div class="breach-bottom">
        <div>System Time: <span id="sysTime"></span></div>
        <button class="hint-btn" onclick="showHint()">REQUEST INTEL (-10 PTS)</button>
    </div>
</div>

<script>
let currentPhase = 1;
let fragments = { network: false, cookie: false, console: false };
let hintLevel = 1;

// Load progress from localStorage
const savedProgress = localStorage.getItem('breach_progress');
if(savedProgress){
    const progress = JSON.parse(savedProgress);
    currentPhase = progress.currentPhase || 1;
    fragments = progress.fragments || { network: false, cookie: false, console: false };
    // Restore terminal lines
    if(progress.terminalLines){
        const terminal = document.getElementById('terminalBody');
        progress.terminalLines.forEach(line => {
            const lineDiv = document.createElement('div');
            lineDiv.className = 'terminal-line';
            let className = line.type || 'output';
            if(line.type === 'cmd') className = 'cmd';
            lineDiv.innerHTML = `<span class="prompt">root@breach:~$</span> <span class="${className}">${line.text}</span>`;
            terminal.appendChild(lineDiv);
        });
        terminal.scrollTop = terminal.scrollHeight;
    }
    // Restore UI state
    if(currentPhase > 1){
        for(let i = 1; i < currentPhase; i++){
            document.getElementById('node' + i).classList.remove('active');
            document.getElementById('node' + i).classList.add('complete');
            document.getElementById('status' + i).textContent = '✓';
            if(i < 3) document.getElementById('conn' + i)?.classList.add('active');
        }
        document.getElementById('node' + currentPhase).classList.remove('locked');
        document.getElementById('node' + currentPhase).classList.add('active');
        document.getElementById('status' + currentPhase).textContent = '◉';
        if(currentPhase > 1) updateTaskPanel();
        updateProgress();
    }
    if(currentPhase === 4){
        document.getElementById('node4').classList.remove('locked');
        document.getElementById('node4').classList.add('active');
        document.getElementById('status4').textContent = '◉';
        document.getElementById('verifyBox').style.display = 'none';
        document.getElementById('finalPanel').classList.add('show');
    }
}

// Hidden functions for console - cryptic names
const probe_14_7 = function(){
    fetch('challenges/type_obfuscated.php?network=1');
    addTerminalLine('Probing 14.7THz...', 'output');
    setTimeout(() => {
        addTerminalLine('Signal acquired.', 'output');
        addTerminalLine('Payload: {"sig": "N3T_1"}', 'hint');
        addTerminalLine('Key pattern: N3T_#', 'hint');
    }, 800);
    return "Sequence 0x01 complete";
};

const read_persistent = function(){
    const cookie = document.cookie.match(/x7_session=([^;]+)/);
    if(cookie){
        addTerminalLine('Reading persistence store...', 'output');
        addTerminalLine('Store: x7_session=' + cookie[1], 'hint');
        addTerminalLine('Key fragment: C00K_2', 'hint');
        addTerminalLine('Pattern: C00K_#', 'hint');
        return "Sequence 0x02 complete";
    } else {
        addTerminalLine('ERROR: No persistence data', 'error');
        return "Check Application tab";
    }
};

const invoke_runtime = function(){
    addTerminalLine('Invoking runtime...', 'output');
    addTerminalLine('Access granted.', 'output');
    addTerminalLine('Runtime key: C0NS_3', 'hint');
    addTerminalLine('Pattern: C0NS_#', 'hint');
    addTerminalLine('[!] Synthesis: N3T_1 + C00K_2 + C0NS_3 = UNL0CK_2026', 'hint');
    return "Sequence 0x03 complete";
};

// Make functions global for console access
window.probe_14_7 = probe_14_7;
window.read_persistent = read_persistent;
window.invoke_runtime = invoke_runtime;

function verifyFragment(){
    const input = document.getElementById('fragmentInput').value.trim().toUpperCase();
    const phases = ['network', 'cookie', 'console'];
    const correct = ['N3T_1', 'C00K_2', 'C0NS_3'];
    
    if(input === correct[currentPhase - 1]){
        // Mark current phase complete
        document.getElementById('node' + currentPhase).classList.remove('active');
        document.getElementById('node' + currentPhase).classList.add('complete');
        document.getElementById('status' + currentPhase).textContent = '✓';
        document.getElementById('conn' + currentPhase)?.classList.add('active');
        
        addTerminalLine('✓ Key ' + currentPhase + ' authenticated', 'output');
        
        if(currentPhase < 3){
            // Unlock next phase
            currentPhase++;
            document.getElementById('node' + currentPhase).classList.remove('locked');
            document.getElementById('node' + currentPhase).classList.add('active');
            document.getElementById('status' + currentPhase).textContent = '◉';
            
            updateTaskPanel();
            updateProgress();
            // Save progress (preserve terminalLines)
            const savedData = localStorage.getItem('breach_progress');
            const existingData = savedData ? JSON.parse(savedData) : {};
            localStorage.setItem('breach_progress', JSON.stringify({...existingData, currentPhase, fragments}));
        } else {
            // All fragments complete - show final
            document.getElementById('node4').classList.remove('locked');
            document.getElementById('node4').classList.add('active');
            document.getElementById('status4').textContent = '◉';
            document.getElementById('verifyBox').style.display = 'none';
            document.getElementById('finalPanel').classList.add('show');
            addTerminalLine('All sequences authenticated', 'output');
            addTerminalLine('[!] Synthesis: N3T_1 + C00K_2 + C0NS_3', 'hint');
            updateProgress();
            // Save progress (preserve terminalLines)
            const savedData2 = localStorage.getItem('breach_progress');
            const existingData2 = savedData2 ? JSON.parse(savedData2) : {};
            localStorage.setItem('breach_progress', JSON.stringify({...existingData2, currentPhase, fragments}));
        }
        
        document.getElementById('fragmentInput').value = '';
    } else {
        addTerminalLine('✗ Authentication failed. Sequence rejected.', 'error');
        document.getElementById('fragmentInput').style.borderColor = '#ff0055';
        setTimeout(() => document.getElementById('fragmentInput').style.borderColor = '', 500);
    }
}

function updateTaskPanel(){
    const tasks = [
        { name: 'Sequence 0x02', desc: 'Persistence layer detected. The application stores cookies that survive refresh.' },
        { name: 'Sequence 0x03', desc: 'Runtime environment ready. The console holds executable functions. Try invoking the runtime.' }
    ];
    
    document.getElementById('taskName').textContent = tasks[currentPhase - 2].name;
    document.getElementById('taskDesc').textContent = tasks[currentPhase - 2].desc;
}

function updateProgress(){
    const percent = ((currentPhase - 1) / 3) * 100;
    document.getElementById('progressText').textContent = Math.round(percent) + '%';
    
    const phases = ['0x01_ACTIVE', '0x02_ACTIVE', '0x03_ACTIVE', 'SYNTHESIS_RDY'];
    document.getElementById('phaseText').textContent = phases[currentPhase - 1];
    
    if(currentPhase === 4){
        document.getElementById('statusText').textContent = 'READY TO BREACH';
        document.getElementById('statusText').style.color = '#00ff88';
    }
}

function executeBreach(){
    const code = document.getElementById('finalCode').value.trim();
    
    fetch('challenges/type_obfuscated.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'final=1&code=' + encodeURIComponent(code)
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success'){
            addTerminalLine('◉ BREACH SUCCESSFUL ◉', 'output');
            addTerminalLine('Awarding points...', 'output');
            
            // Award points via validator
            fetch('validate_obfuscated.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'status=completed&challenge_id=5'
            })
            .then(() => {
                // Clear localStorage progress
                localStorage.removeItem('breach_progress');
                addTerminalLine('Redirecting to secure area...', 'output');
                setTimeout(() => window.location.href = 'arena.php', 1500);
            });
        } else {
            addTerminalLine('✗ Invalid breach code', 'error');
        }
    });
}

function addTerminalLine(text, type){
    const terminal = document.getElementById('terminalBody');
    const line = document.createElement('div');
    line.className = 'terminal-line';
    
    let className = type || 'output';
    if(type === 'cmd') className = 'cmd';
    
    line.innerHTML = `<span class="prompt">root@breach:~$</span> <span class="${className}">${text}</span>`;
    terminal.appendChild(line);
    terminal.scrollTop = terminal.scrollHeight;
    
    // Save terminal line to localStorage
    const savedProgress = localStorage.getItem('breach_progress');
    const progress = savedProgress ? JSON.parse(savedProgress) : {currentPhase: 1, fragments: {}};
    if(!progress.terminalLines) progress.terminalLines = [];
    progress.terminalLines.push({text, type});
    localStorage.setItem('breach_progress', JSON.stringify(progress));
}

function showHint(){
    if(!confirm('Request intel (-10 points)?')) return;
    
    // Cryptic hints for Challenge 5
    const hints = [
        'Phase ' + currentPhase + ': Inspect the system. Keys are hidden in plain sight.',
        'DevTools is your gateway. Network, Application, Console - each holds a fragment.',
        'When all 3 fragments are yours, combine them. The order matters: first + second + third.'
    ];
    
    const localHint = hints[hintLevel % hints.length];
    
    fetch('reveal_hint.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'challenge_id=5&hint_level=' + hintLevel
    })
    .then(res => res.json())
    .then(data => {
        addTerminalLine('[INTEL] ' + localHint, 'hint');
        if(data.hint) addTerminalLine('[SERVER] ' + data.hint, 'hint');
        hintLevel++;
    })
    .catch(() => {
        addTerminalLine('[INTEL] ' + localHint, 'hint');
        hintLevel++;
    });
}

// Auto-fetch to show request in Network tab
fetch('challenges/type_obfuscated.php?network=1');

// Update system time
setInterval(() => {
    document.getElementById('sysTime').textContent = new Date().toLocaleTimeString();
}, 1000);
document.getElementById('sysTime').textContent = new Date().toLocaleTimeString();
</script>
