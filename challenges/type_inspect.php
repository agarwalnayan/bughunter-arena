<?php
if(!isset($_SESSION['team_id'])){
    header("Location: index.php");
    exit();
}
?>

<style>
.inspect-container {
    width: 500px;
    padding: 40px;
    border-radius: 20px;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(10px);
    box-shadow: 0 0 40px rgba(56, 189, 248, 0.2);
    text-align: center;
}

.challenge-title {
    font-size: 28px;
    background: linear-gradient(90deg,#38bdf8,#22d3ee);
    -webkit-background-clip:text;
    color:transparent;
    margin-bottom:10px;
}

.challenge-desc{
    font-size:14px;
    color:#94a3b8;
    margin-bottom:25px;
    line-height:1.6;
}

.hint-line{
    margin-top:15px;
    font-size:13px;
    color:#22d3ee;
}

.inspect-input-group{
    display:flex;
    gap:10px;
    margin-top:20px;
}

.inspect-input-group input{
    flex:1;
    padding:12px;
    border-radius:8px;
    border:none;
    background:#1e293b;
    color:white;
}

.inspect-input-group button{
    padding:12px 20px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-weight:bold;
    background:linear-gradient(90deg,#38bdf8,#22d3ee);
    color:#0f172a;
}

.inspect-result{
    margin-top:20px;
}

.access-denied{color:#f87171;}
.access-granted{color:#4ade80;}
</style>


<div class="inspect-container">

<div class="challenge-title">💬 Left in the Comments</div>

<div class="challenge-desc">
The system claims everything is clean.<br>
No visible traces. No exposed secrets.<br><br>

But developers aren’t always perfect.<br>
Sometimes they remove things… but forget where they left them.<br><br>

Investigate the page like a true hacker.<br>
Recover the forgotten developer token.
</div>

<div class="hint-line">
Not everything speaks in HTML. Some whispers echo in developer tools.
</div>

<div class="inspect-input-group">
<input type="text" id="inspectToken" placeholder="Enter recovered token">
<button onclick="validateInspect()">Validate</button>
</div>

<div id="inspectResult" class="inspect-result"></div>
<!-- Recovered fragment: markup_residue_2026 -->
</div>


<script>

console.log("%cRecovered fragment: markup_residue_2026","color:#22d3ee");

function validateInspect(){

let token=document.getElementById("inspectToken").value.trim();
let challengeId=<?php echo (int)$challenge_id; ?>;

fetch("validate_inspect.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"token="+encodeURIComponent(token)+"&challenge_id="+challengeId

})
.then(res=>res.text())
.then(data=>{
document.getElementById("inspectResult").innerHTML=data;
});

}

</script>