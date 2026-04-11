<?php
// Ensure challenge_id is available
if(!isset($challenge_id)){
    $challenge_id = 6; // Default to challenge 6
}
?>

<style>
#c6_container {
    text-align: left;
}
#c6_boot {
    background: #0f172a;
    padding: 40px;
    border-radius: 10px;
    font-family: monospace;
    font-size: 14px;
    color: #22d3ee;
    text-align: center;
}
#c6_boot pre {
    margin: 0;
}
.c6_hidden {
    display: none !important;
}
#c6_main {
    text-align: left;
}
#c6_status {
    margin-bottom: 15px;
    padding: 10px 15px;
    background: #0f172a;
    border-radius: 6px;
    font-family: monospace;
    border: 1px solid #1e293b;
}
#c6_title {
    margin: 0 0 20px 0;
    text-align: center;
    font-size: 24px;
}
.c6_layout {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}
.c6_left {
    flex: 1;
    min-width: 280px;
}
.c6_codepanel {
    flex: 1;
    min-width: 280px;
}
.c6_memory, .c6_terminal {
    background: #0f172a;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    border: 1px solid #1e293b;
}
.c6_codepanel {
    background: #0f172a;
    border-radius: 8px;
    padding: 15px;
    border: 1px solid #1e293b;
}
.c6_memory h3, .c6_terminal h3, .c6_codepanel h3 {
    margin-top: 0;
    margin-bottom: 15px;
    font-size: 16px;
    color: #38bdf8;
}
.c6_memory label {
    display: block;
    margin-bottom: 5px;
    color: #94a3b8;
    font-size: 12px;
}
.c6_memory input {
    width: 100%;
    padding: 8px 10px;
    margin-bottom: 12px;
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 6px;
    color: white;
    box-sizing: border-box;
}
.c6_terminal button {
    padding: 8px 16px;
    margin-right: 8px;
    margin-bottom: 8px;
    border: none;
    border-radius: 6px;
    background: linear-gradient(90deg, #38bdf8, #22d3ee);
    color: #0f172a;
    font-weight: bold;
    cursor: pointer;
    font-size: 13px;
}
#c6_output {
    background: #1e293b;
    padding: 12px;
    border-radius: 6px;
    min-height: 80px;
    font-family: monospace;
    font-size: 12px;
    margin-bottom: 15px;
    white-space: pre-wrap;
    border: 1px solid #334155;
}
#c6_code {
    width: 100%;
    min-height: 180px;
    background: #1e293b;
    border: 1px solid #334155;
    border-radius: 6px;
    color: #e2e8f0;
    font-family: monospace;
    font-size: 12px;
    padding: 12px;
    resize: vertical;
    box-sizing: border-box;
}
</style>

<div id="c6_container">

<!-- BOOT -->
<div id="c6_boot">
<pre>
Initializing Kernel...
Loading Memory...
Entering Debug Mode...
</pre>
</div>

<!-- MAIN -->
<div id="c6_main" class="c6_hidden">

    <div id="c6_status">
        STATUS: <span id="c6_status_text">DEBUG MODE</span>
    </div>

    <h2 id="c6_title">⚙ SYSTEM CORE</h2>

    <div class="c6_layout">

        <!-- LEFT -->
        <div class="c6_left">

            <!-- MEMORY -->
            <div class="c6_memory">
                <h3>Memory</h3>

                <label>user_level</label>
                <input type="number" id="c6_user_level" value="1">

                <label>integrity</label>
                <input type="number" id="c6_integrity" value="95">

                <label>checksum</label>
                <input type="number" id="c6_checksum" value="0">
            </div>

            <!-- TERMINAL -->
            <div class="c6_terminal">
                <h3>Execution</h3>

                <div id="c6_output">[ SYSTEM READY ]</div>

                <button onclick="c6_runSystem()">▶ Execute</button>
                <br><br>
                <button onclick="location.reload()">⟲ Reset</button>
            </div>

        </div>

        <!-- RIGHT -->
        <div class="c6_codepanel">
            <h3>Core File (C)</h3>

<textarea id="c6_code">
int user_level = 1;
int integrity = 95;
int checksum = 0;

int calculate_checksum(int level, int integrity){
    return level * 42 + integrity;
}

int validate_access(){
    if(user_level = 0){
        return 0;
    }

    if(integrity < 90){
        return 0;
    }

    if(checksum != calculate_checksum(user_level, integrity)){
        return 0;
    }

    return 1;
}
</textarea>
        </div>

    </div>

</div>

<script>

// BOOT TRANSITION
setTimeout(() => {
    document.getElementById("c6_boot").style.display = "none";
    document.getElementById("c6_main").classList.remove("c6_hidden");
}, 1500);


// TYPE EFFECT
function c6_type(text, element) {
    let i = 0;
    element.innerHTML = "";

    let interval = setInterval(() => {
        element.innerHTML += text[i];
        i++;
        if (i >= text.length) clearInterval(interval);
    }, 10);
}


// RUN SYSTEM
function c6_runSystem(){

    let output = document.getElementById("c6_output");

    c6_type("[*] Running...\n", output);

    let data = {
        user_level: document.getElementById("c6_user_level").value,
        integrity: document.getElementById("c6_integrity").value,
        checksum: document.getElementById("c6_checksum").value,
        code: document.getElementById("c6_code").value
    };

    setTimeout(() => {

        fetch("validate_final.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(res => {

            if(res.msg.includes("ROOT ACCESS")){
                document.getElementById("c6_status_text").innerHTML = "ROOT ACCESS";
            }

            c6_type(res.msg, output);
        });

    }, 500);
}

</script>

</div>