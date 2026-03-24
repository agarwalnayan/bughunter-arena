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