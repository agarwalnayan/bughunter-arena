<?php
if(isset($_GET['bh5_data'])){
    header('Content-Type: application/json');

    echo json_encode([
        "status" => "error",
        "message" => "System fetch failed",

        // 🔥 ONLY NETWORK HINTS
        "clue1" => "The system requires a secret.",
        "clue2" => "Secrets are rarely alone.",
        "clue3" => "Arrays are iterable."
    ]);
    exit();
}
?>

<div id="bh5-container">

<h2 id="bh5-title">⚠️ CORE SYSTEM FAILURE</h2>
<p id="bh5-subtitle">Network error detected. Unable to load system module.</p>

<button id="bh5-retry-btn">Retry Connection</button>

<div id="bh5-console" class="console-output"></div>

<div id="bh5-msg"></div>

<p id="bh5-hint-line">System unstable... data missing.</p>

</div>

<script>

function secret(i){
    const data = ["log_err", "temp_cache", "ROOT_ACCESS_PATCH", "fallback"];
    
    if(i !== undefined){
        console.log("System hint: maybe try restoreSystem(key)");
    }
    return data[i];
}


function restoreSystem(key){

    if(key === "INVALID_PATCH"){
        completeChallenge();
    } else {
        console.log("System still corrupted...");
    }
}

/* =========================
   🔁 RETRY BUTTON
========================= */

document.getElementById("bh5-retry-btn").addEventListener("click", function(){

    fetch("/bughunter/challenges/type_obfuscated.php?bh5_data=1")
    .then(res => res.json())
    .then(data => {

        document.getElementById("bh5-console").innerHTML =
            "Reinitialization failed...<br><span style='opacity:0.5;'>Check network activity</span>";

        // ❌ NO console hints (as you wanted)

    });

});


/* =========================
   ✅ COMPLETE
========================= */

function completeChallenge(){

let challengeId = <?php echo $challenge_id; ?>;

fetch("/bughunter/challenges/validate_obfuscated.php",{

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
window.location.href="/bughunter/arena.php";
},2000);

});

}

</script>