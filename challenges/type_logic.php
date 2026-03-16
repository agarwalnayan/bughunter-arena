<div class="challenge-container">

    <h2>⚡ AUTHENTICATION PIPELINE</h2>
    <p>Reconstruct the execution pipeline to recover the system.</p>

    <!-- MODULES -->
    <div class="modules">

        <div class="module" draggable="true">Decode Base64</div>
        <div class="module" draggable="true">Reverse String</div>
        <div class="module" draggable="true">Apply XOR</div>
        <div class="module" draggable="true">Remove Salt</div>
        <div class="module" draggable="true">Runtime Validator</div>
        <div class="module" draggable="true">Hash Compare</div>

    </div>

    <h3 style="margin-top:20px;">Pipeline</h3>

    <div class="pipeline">

        <div class="slot">STEP 1</div>
        <span class="arrow">→</span>

        <div class="slot">STEP 2</div>
        <span class="arrow">→</span>

        <div class="slot">STEP 3</div>
        <span class="arrow">→</span>

        <div class="slot">STEP 4</div>

    </div>

    <button onclick="runPipeline()" class="play-btn">
        EXECUTE PIPELINE
    </button>

    <div id="logs" class="logs">
        > System ready...
    </div>

</div>

<script>

let modules = document.querySelectorAll(".module");
let slots = document.querySelectorAll(".slot");

modules.forEach(module => {

    module.addEventListener("dragstart", e => {
        e.dataTransfer.setData("text", module.innerText);
    });

});

slots.forEach(slot => {

    slot.addEventListener("dragover", e => {
        e.preventDefault();
    });

    slot.addEventListener("drop", e => {

        e.preventDefault();

        let data = e.dataTransfer.getData("text");

        slot.innerText = data;

    });

});

function runPipeline(){

    let steps = [];

    document.querySelectorAll(".slot").forEach(slot => {
        steps.push(slot.innerText);
    });

    fetch("validate_logic.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/json"
        },
        body:JSON.stringify({steps:steps})
    })
    .then(res=>res.json())
   .then(data=>{

let logs = document.getElementById("logs");

if(data.status === "correct"){

logs.innerHTML += "<br>> Pipeline executed successfully!";
logs.innerHTML += "<br>> Access granted";

logs.innerHTML += "<br><br><span style='color:#22c55e;font-size:24px;font-weight:bold;'>Pipeline executed successfully!</span>";

/* disable dragging */
document.querySelectorAll(".module").forEach(m=>{
m.setAttribute("draggable","false");
});

/* redirect after 3 seconds */

setTimeout(()=>{
window.location.href="arena.php";
},3000);

}

else if(data.status === "already"){

logs.innerHTML += "<br>> Challenge already solved.";

setTimeout(()=>{
window.location.href="arena.php";
},2000);

}

else{

logs.innerHTML += "<br>> Pipeline crashed!";

}

})
}

</script>

