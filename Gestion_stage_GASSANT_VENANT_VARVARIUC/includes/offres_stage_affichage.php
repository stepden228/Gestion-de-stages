<?php
$titre_section = $titre_section ?? "Offres de stage";
?>
<main class="offres-main">
    <div class="recherche-offres">
        <input type="search" id="recherche-offres" class="recherche-offres-input" placeholder="Chercher...">
        <span class="recherche-offres-icone"></span>
    </div>

    <?php if (!empty($actions_haut)) : ?>
        <div class="offres-actions-haut"><?= $actions_haut ?></div>
    <?php endif; ?>

    <div class="section-titre"><?= htmlspecialchars($titre_section) ?></div>

    <?php if (empty($offres)) : ?>
        <p class="offres-vide">Aucune offre de stage disponible pour le moment.</p>
    <?php else : ?>
        <div class="grille-offres" id="grille-offres">
            <?php foreach ($offres as $index => $offre) : ?>
                <?php
                $date_aff = formater_date_offre($offre["date_debut"] ?? $offre["date_fin"] ?? "");
                $lieu = $offre["lieu"] ?? "";
                $competences = $offre["competences"] ?? "";
                $recherche = strtolower($offre["intitule"] . " " . $competences . " " . $lieu);
                $image_class = "offre-image-" . (($index % 3) + 1);
                ?>
                <div class="offre-carte" data-recherche="<?= htmlspecialchars($recherche) ?>">
                    <?php if ($role === "etudiant") : ?>
                        <a href="postuler.php?offre_id=<?= (int) $offre["id"] ?>" class="offre-lien">
                    <?php else : ?>
                        <div class="offre-lien">
                    <?php endif; ?>
                        <div class="offre-image <?= $image_class ?>"></div>
                        <div class="offre-infos">
                            <h2><?= htmlspecialchars($offre["intitule"]) ?></h2>
                            <p>Compétence : <?= htmlspecialchars($competences) ?></p>
                            <p class="offre-meta"><?= htmlspecialchars(trim($date_aff . " " . $lieu)) ?></p>
                        </div>
                    <?php if ($role === "etudiant") : ?>
                        </a>
                    <?php else : ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($role === "admin") : ?>
                        <form method="POST" action="offres_stage.php" class="offre-supprimer">
                            <input type="hidden" name="offre_id" value="<?= (int) $offre["id"] ?>">
                            <button type="submit" class="btn-danger">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
(function () {
    var input = document.getElementById("recherche-offres");
    var cartes = document.querySelectorAll(".offre-carte");
    if (!input || !cartes.length) {
        return;
    }
    input.addEventListener("input", function () {
        var q = input.value.toLowerCase().trim();
        cartes.forEach(function (carte) {
            var texte = carte.getAttribute("data-recherche") || "";
            carte.style.display = texte.indexOf(q) !== -1 ? "" : "none";
        });
    });
})();
</script>
