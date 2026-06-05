<script>
(function () {
    var statut = document.getElementById("filtre-statut");
    var promo = document.getElementById("filtre-promotion");
    var date = document.getElementById("filtre-date");
    var lignes = document.querySelectorAll(".liste-ligne");

    function filtrer() {
        var s = statut ? statut.value : "";
        var p = promo ? promo.value : "";
        var d = date ? date.value : "";
        lignes.forEach(function (ligne) {
            var ok = true;
            if (s && ligne.getAttribute("data-statut") !== s) {
                ok = false;
            }
            if (p && ligne.getAttribute("data-promotion") !== p) {
                ok = false;
            }
            if (d && ligne.getAttribute("data-date") !== d) {
                ok = false;
            }
            ligne.style.display = ok ? "" : "none";
            var id = ligne.querySelector(".btn-voir");
            if (id) {
                var detail = document.getElementById(id.getAttribute("data-cible"));
                if (detail && !ok) {
                    detail.hidden = true;
                }
            }
        });
    }

    if (statut) {
        statut.addEventListener("change", filtrer);
    }
    if (promo) {
        promo.addEventListener("change", filtrer);
    }
    if (date) {
        date.addEventListener("change", filtrer);
    }

    document.querySelectorAll(".btn-voir").forEach(function (btn) {
        btn.addEventListener("click", function () {
            var bloc = document.getElementById(btn.getAttribute("data-cible"));
            if (bloc) {
                bloc.hidden = !bloc.hidden;
            }
        });
    });
})();
</script>
