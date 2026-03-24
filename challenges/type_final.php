<!DOCTYPE html>
<html>
<head>
    <title>CORE BREACH</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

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

</body>
</html>