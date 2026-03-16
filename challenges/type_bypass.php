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