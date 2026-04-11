<?php
if(isset($_GET['bh5_data'])){
    header('Content-Type: application/json');

    echo json_encode([
        "status" => "error",
        "message" => "System fetch failed",
        "hint1" => "The system requires a secret",
        "hint2" => "Secrets are rarely alone",
        "hint3" => "Arrays are iterable",
        "hint4" => "Index matters"
    ]);
    exit();
}
?>

<style>
#bh5-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 30px;
    background: rgba(15, 23, 42, 0.8);
    border-radius: 16px;
    border: 1px solid rgba(56, 189, 248, 0.2);
}
#bh5-title {
    text-align: center;
    margin-bottom: 10px;
}
#bh5-subtitle {
    text-align: center;
    color: #94a3b8;
    margin-bottom: 30px;
}
#bh5-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 30px;
}
.bh5-node {
    padding: 20px;
    background: #1e293b;
    border: 2px solid rgba(56, 189, 248, 0.3);
    border-radius: 10px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
}
.bh5-node.active {
    background: rgba(34, 197, 94, 0.2);
    border-color: #22c55e;
}
.bh5-node.locked {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
    cursor: not-allowed;
}
#coreNode {
    grid-column: span 2;
}
#bh5-action-btn {
    width: 100%;
    padding: 15px;
    margin-bottom: 20px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg, #38bdf8, #22d3ee);
    color: #0f172a;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
}
#bh5-console, #bh5-msg {
    margin-top: 15px;
    padding: 15px;
    background: #0f172a;
    border-radius: 8px;
    font-family: monospace;
    text-align: center;
    min-height: 50px;
}
</style>

<div id="bh5-container">

<h2 id="bh5-title">⚠️ SYSTEM DEFENSE GRID</h2>
<p id="bh5-subtitle">Activate all nodes to access core system</p>

<!-- NODES -->
<div id="bh5-grid">

    <div class="bh5-node" onclick="toggleNode(this)">NODE A 🔴</div>
    <div class="bh5-node" onclick="toggleNode(this)">NODE B 🔴</div>

    <div id="coreNode" class="bh5-node locked">
        CORE NODE 🔒
    </div>

</div>

<!-- ACTION BUTTON -->
<button id="bh5-action-btn" onclick="applyPatch()">Apply Patch</button>

<div id="bh5-console"></div>
<div id="bh5-msg"></div>

</div>

<script>

/* =========================
   🎮 NODE INTERACTION
========================= */

function toggleNode(el){
    if(el.classList.contains("active")) return;

    el.classList.add("active");
    el.innerText = el.innerText.replace("🔴","🟢");
}

/* =========================
   🔐 SYSTEM STATE
========================= */

let systemPatched = false;

/* =========================
   🔍 SECRET FUNCTION
========================= */

const secret = (function(){

    const hidden = ["log_err", "temp_cache", btoa("ROOT_ACCESS_PATCH"), "fallback"];

    return function(i){

        let value = hidden[i];

        if(i === 2){
            value = atob(value);
            systemPatched = true;
            console.log("System ready...");
        }

        return value;
    }

})();

/* =========================
   🧠 APPLY PATCH LOGIC
========================= */

function applyPatch(){

    // trigger network (for hints)
    fetch("challenges/type_obfuscated.php?bh5_data=1");

    if(!systemPatched){
        document.getElementById("bh5-console").innerHTML =
        "Patch failed... Possible Network issues.";
        return;
    }

    unlockCore();
}

/* =========================
   🔓 UNLOCK CORE
========================= */

function unlockCore(){

    let core = document.getElementById("coreNode");

    core.classList.remove("locked");
    core.classList.add("active");

    core.innerText = "CORE NODE 🟢";

    document.getElementById("bh5-console").innerHTML =
        "Core unlocked successfully...";

    completeChallenge();
}

/* =========================
   ✅ COMPLETE
========================= */

function completeChallenge(){

let challengeId = <?php echo $challenge_id; ?>;

fetch("validate_obfuscated.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"status=completed&challenge_id="+challengeId

})
.then(res=>res.text())
.then(data=>{

document.getElementById("bh5-msg").innerHTML = data;

setTimeout(function(){
window.location.href="arena.php";
},2000);

});

}

</script>