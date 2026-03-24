<?php
if(isset($_GET['bh5_data'])){
    header('Content-Type: application/json');

    echo json_encode([
        "status" => "error",
        "message" => "System fetch failed",

        "hint1" => "The fix is not alone.",
        "hint2" => "Maybe something is... secret?",
        "hint3" => "Arrays are iterable.",
        "hint4" => "System functions can sometimes be restored."
    ]);
    exit();
}
?>

<div id="bh5-container">

<h2 id="bh5-title">⚠️ CORE SYSTEM FAILURE</h2>
<p id="bh5-subtitle">Critical module corrupted. Restore required.</p>

<button id="bh5-retry-btn">Reinitialize System</button>

<div id="bh5-console" class="console-output"></div>

<div id="bh5-msg"></div>

<p id="bh5-hint-line">“Real hackers don’t guess. They fix.”</p>

</div>

<script>

/* =========================
   🔐 HIDDEN SYSTEM DATA
========================= */

function secret(){
    return ["log_err", "temp_cache", "ROOT_ACCESS_PATCH", "fallback"];
}

/* =========================
   ⚙️ BROKEN SYSTEM FUNCTION
========================= */

function restoreSystem(){

    let data = secret();

    // ❌ BUG (intentional)
    if(data.includes("wrong_patch")){
        completeChallenge();
    } else {
        console.log("System still corrupted...");
    }
}

/* =========================
   🔁 RETRY BUTTON
========================= */

document.getElementById("bh5-retry-btn").addEventListener("click", function(){

    fetch("/bughunter/challenges/type_obfuscated.php?bh5_data=1&source=bh5")
    .then(res => res.json())
    .then(data => {

        document.getElementById("bh5-console").innerHTML =
            "Reinitialization failed...<br><span style='opacity:0.5;'>Check developer tools</span>";

        console.log("=== DEBUG MODE ===");
        console.log(data.hint1);
        console.log(data.hint2);
        console.log(data.hint3);
        console.log(data.hint4);

    });

});


/* =========================
   ✅ COMPLETE CHALLENGE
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