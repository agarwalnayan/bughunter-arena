let lastRegState = null;

setInterval(() => {
    fetch('check_event.php')
    .then(res => res.json())
    .then(data => {

        const path = window.location.pathname;

        /* ================= EVENT CONTROL ================= */

        // ONLY control flow on waiting + arena pages

        if(path.includes("waiting")){
            if(data.is_active == 1){
                window.location.href = "arena.php";
                return;
            }
        }

        if(path.includes("arena") || path.includes("challenge")){
            if(data.is_active == 0){
                window.location.href = "waiting.php";
                return;
            }
        }

        /* ================= REGISTRATION CONTROL ================= */

        if(path.includes("index") || path.includes("register")){

            // Check what's currently shown on page
            let isClosedVisible = document.body.innerText.includes("Registration Closed");

            // If mismatch → reload
            if((data.registration_open == 1 && isClosedVisible) ||
               (data.registration_open == 0 && !isClosedVisible)){
                location.reload();
            }
        }

    });
}, 2000);