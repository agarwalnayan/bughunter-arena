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

<!DOCTYPE html>
<html>
<head>
<title>Bug Hunter - Engine Debug</title>
<link rel="stylesheet" href="/bughunter/style.css">
</head>

<body>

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

</body>
</html>