<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['team_id'])) {
    header("Location: index.php");
    exit();
}

$challenge_id = 3;
?>

<style>
.decode-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 30px;
    background: rgba(15, 23, 42, 0.8);
    border-radius: 16px;
    border: 1px solid rgba(56, 189, 248, 0.2);
}
.engine-box {
    margin-bottom: 20px;
}
.engine-box h2 {
    margin: 0 0 15px 0;
    font-family: monospace;
}
.status-crashed {
    color: #ef4444;
}
.status-stable {
    color: #22c55e;
}
.decode-workspace {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 20px;
}
.decode-editor, .decode-console {
    background: #0f172a;
    border-radius: 8px;
    padding: 20px;
}
.code-editor {
    width: 100%;
    height: 200px;
    background: #1e293b;
    border: 1px solid rgba(56, 189, 248, 0.3);
    border-radius: 6px;
    color: #e2e8f0;
    font-family: monospace;
    font-size: 13px;
    padding: 10px;
    resize: vertical;
}
.run-btn {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg, #38bdf8, #22d3ee);
    color: #0f172a;
    font-weight: bold;
    cursor: pointer;
}
.console-output {
    background: #1e293b;
    border-radius: 6px;
    padding: 15px;
    min-height: 150px;
    font-family: monospace;
    font-size: 13px;
    color: #22c55e;
    margin-top: 10px;
}
#statusMessage {
    margin-top: 15px;
    padding: 10px;
    text-align: center;
}
@media (max-width: 768px) {
    .decode-workspace {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="decode-container">

<div class="engine-box">

<h2>=== BUG HUNTER ENGINE v2.3 ===</h2>

<p>Status: <span id="engineStatus" class="status-crashed">CRASHED</span></p>

<div class="decode-workspace">

<!-- EDITOR -->

<div class="decode-editor">

<textarea id="codeEditor" class="code-editor">
function calculateAverage(scores) {
    let total = 0;

    for (let i = 0; i <= scores.length; i++) {
        total += scores[i];
    }

    return total / scores;
}

console.log(calculateAverage([10,20,30]));
</textarea>

<button id="runBtn" class="run-btn">Run Program</button>

<div id="statusMessage"></div>

</div>


<!-- CONSOLE -->

<div class="decode-console">

<h3>Console Output</h3>

<div id="consoleOutput" class="console-output"></div>

</div>

</div>

</div>

</div>

<script>

document.getElementById("runBtn").addEventListener("click", function () {

    const code = document.getElementById("codeEditor").value;
    const consoleDiv = document.getElementById("consoleOutput");
    const engineStatus = document.getElementById("engineStatus");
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

            engineStatus.textContent="STABLE";
            engineStatus.style.color="#00ff88";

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