(function () {
    var key = "gestion_stages_privacy_accepted";
    var overlay = document.getElementById("privacy-overlay");
    var accepter = document.getElementById("privacy-accepter");

    function enregistrerAcceptation() {
        try {
            localStorage.setItem(key, "1");
        } catch (e) {
        }
    }

    function fermerPopup() {
        if (!overlay) {
            return;
        }
        overlay.classList.remove("privacy-overlay-visible");
        document.body.classList.remove("privacy-modal-open");
    }

    if (accepter) {
        accepter.addEventListener("click", function () {
            enregistrerAcceptation();
            if (overlay) {
                fermerPopup();
            } else {
                window.location.href = "index.php";
            }
        });
    }

    if (!overlay) {
        return;
    }

    if (localStorage.getItem(key) === "1") {
        return;
    }

    overlay.classList.add("privacy-overlay-visible");
    document.body.classList.add("privacy-modal-open");
})();
