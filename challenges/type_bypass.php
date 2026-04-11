<style>
.breach-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 30px;
    background: rgba(15, 23, 42, 0.8);
    border-radius: 16px;
    border: 1px solid rgba(56, 189, 248, 0.2);
}
.breach-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(56, 189, 248, 0.2);
}
.breach-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #ef4444;
    box-shadow: 0 0 10px #ef4444;
}
.breach-indicator.granted {
    background: #22c55e;
    box-shadow: 0 0 10px #22c55e;
}
.breach-version {
    margin-left: auto;
    font-size: 12px;
    color: #64748b;
}
.breach-terminal {
    background: #0f172a;
    padding: 20px;
    border-radius: 8px;
    font-family: monospace;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 20px;
}
.breach-terminal .faded {
    color: #64748b;
}
.breach-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.5), transparent);
    margin: 20px 0;
}
.breach-input-area label {
    display: block;
    margin-bottom: 10px;
    font-size: 14px;
    color: #94a3b8;
}
.breach-input-group {
    display: flex;
    gap: 10px;
}
.breach-input-group input {
    flex: 1;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid rgba(56, 189, 248, 0.3);
    background: #1e293b;
    color: white;
}
.breach-input-group button {
    padding: 12px 24px;
    border-radius: 8px;
    border: none;
    background: linear-gradient(90deg, #38bdf8, #22d3ee);
    color: #0f172a;
    font-weight: bold;
    cursor: pointer;
}
.breach-result {
    margin-top: 20px;
}
.access-denied {
    color: #ef4444;
    font-weight: bold;
}
</style>

<div class="breach-container">

    <div class="breach-header">
        <div class="breach-indicator"></div>
        <h2>SECURE ADMIN GATEWAY</h2>
        <span class="breach-version">v3.2</span>
    </div>

    <div class="breach-terminal">
        <p>Boot sequence initiated...</p>
        <p>Loading secure environment...</p>
        <p>Firewall handshake complete.</p>
        <p class="faded">System ready. Awaiting credentials.</p>
        <p class="faded">[system-log] Initializing access code generator...</p>
    </div>

    <div class="breach-divider"></div>

    <div class="breach-input-area">

        <label>Admin Access Code</label>

        <div class="breach-input-group">
            <input type="text" id="adminCode" placeholder="Enter Access Code">
            <button type="button" onclick="checkAccess()">Authenticate</button>
        </div>

    </div>

    <div id="result" class="breach-result"></div>

</div>

<script>
    /*Challenge 2 Solution Logic
    Password format = admin + current year
    Players must inspect the JS and reverse the logic.*/

function checkAccess(){

    let input = document.getElementById("adminCode").value.trim();

    let key = "admin" + new Date().getFullYear();

    let challengeId = "<?php echo $challenge_id ?? 2; ?>";

    if(input === key){

        fetch("validate_bypass.php",{
            method:"POST",
            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },
            body:"status=completed&challenge_id="+challengeId
        })
        .then(res=>res.text())
        .then(data=>{
            document.getElementById("result").innerHTML=data;
            document.querySelector(".breach-indicator").classList.add("granted");
        });

    } else {

        document.getElementById("result").innerHTML =
        "<div class='access-denied'>ACCESS DENIED</div>";

    }

}
</script>