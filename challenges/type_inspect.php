<p id="typedText"></p>

<!-- Hidden Marker -->
<!-- RE_MARKER_2026 -->

<span class="cursor">|</span>

<script>
const text = [
    "System check...",
    "Scanning markup integrity...",
    "No visible anomalies detected.",
    "Sometimes the answer isn't visible."
];

let line = 0;
let charIndex = 0;
const speed = 35;
const output = document.getElementById("typedText");

function typeLine() {
    if(line < text.length){
        if(charIndex < text[line].length){
            output.innerHTML += text[line].charAt(charIndex);
            charIndex++;
            setTimeout(typeLine, speed);
        } else {
            output.innerHTML += "<br>";
            charIndex = 0;
            line++;
            setTimeout(typeLine, 400);
        }
    }
}

typeLine();
</script>