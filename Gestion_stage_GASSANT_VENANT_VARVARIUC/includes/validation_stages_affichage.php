<?php
$filtre_statuts = ["en_attente" => "En attente", "validee" => "Validée", "refusee" => "Non validée"];
$filtre_promotions = [];
$filtre_dates = [];

foreach ($demandes as $d) {
    $promo = $d["annee"] ?? "Aucune";
    if (!in_array($promo, $filtre_promotions, true)) {
        $filtre_promotions[] = $promo;
    }
    $date = formater_date_fr($d["date_demande"]);
    if ($date && !in_array($date, $filtre_dates, true)) {
        $filtre_dates[] = $date;
    }
}
sort($filtre_promotions);
sort($filtre_dates);
?>
<main class="liste-main">
    <div class="hero-liste hero-stages">
        <h1>Validation des stages</h1>
    </div>

    <?php require_once __DIR__ . "/filtres_liste.php"; ?>

    <div class="tableau-entete tableau-stages">
        <span>Etudiant</span>
        <span>Entreprise</span>
        <span>Poste</span>
        <span>Statut</span>
        <span></span>
    </div>

    <?php if (empty($demandes)) : ?>
        <p class="liste-vide">Aucune demande de stage.</p>
    <?php else : ?>
        <?php foreach ($demandes as $d) : ?>
            <?php
            $nom = trim($d["prenom"] . " " . $d["nom"]);
            $poste = $d["offre_intitule"] ?: $d["sujet"];
            $entreprise = $d["entreprise_nom"] ?: "Nom Entreprise";
            $date = formater_date_fr($d["date_demande"]);
            $promo = $d["annee"] ?? "Aucune";
            ?>
            <div class="liste-ligne liste-ligne-stages" data-statut="<?= htmlspecialchars($d["statut"]) ?>" data-promotion="<?= htmlspecialchars($promo) ?>" data-date="<?= htmlspecialchars($date) ?>">
                <div class="col-etudiant">
                    <div class="avatar-liste"></div>
                    <strong><?= htmlspecialchars($nom) ?></strong>
                    <span class="sous-texte"><?= htmlspecialchars($promo) ?></span>
                </div>
                <div class="col-entreprise">
                    <div class="logo-entreprise"></div>
                    <strong><?= htmlspecialchars($entreprise) ?></strong>
                </div>
                <div class="col-poste-texte"><?= htmlspecialchars($poste) ?></div>
                <div class="col-statut-texte"><?= htmlspecialchars(libelle_statut_demande($d["statut"])) ?></div>
                <div class="col-action">
                    <button type="button" class="btn-voir" data-cible="demande-<?= (int) $d["id"] ?>">Voir</button>
                </div>
            </div>
            <div class="liste-detail" id="demande-<?= (int) $d["id"] ?>" hidden>
                <p><strong>Sujet :</strong> <?= htmlspecialchars($d["sujet"]) ?></p>
                <p><strong>Dates :</strong> du <?= htmlspecialchars(formater_date_fr($d["date_debut"])) ?> au <?= htmlspecialchars(formater_date_fr($d["date_fin"])) ?></p>
                <?php if ($d["offre_intitule"]) : ?>
                    <p><strong>Offre liée :</strong> <?= htmlspecialchars($d["offre_intitule"]) ?></p>
                <?php endif; ?>
                <?php if ($d["statut"] === "en_attente") : ?>
                    <div class="actions-inline">
                        <form method="POST" action="<?= htmlspecialchars($form_action) ?>">
                            <input type="hidden" name="demande_id" value="<?= (int) $d["id"] ?>">
                            <input type="hidden" name="action" value="valider">
                            <button type="submit" class="btn-accepter">Accepter</button>
                        </form>
                        <form method="POST" action="<?= htmlspecialchars($form_action) ?>">
                            <input type="hidden" name="demande_id" value="<?= (int) $d["id"] ?>">
                            <input type="hidden" name="action" value="refuser">
                            <button type="submit" class="btn-refuser">Refuser</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
