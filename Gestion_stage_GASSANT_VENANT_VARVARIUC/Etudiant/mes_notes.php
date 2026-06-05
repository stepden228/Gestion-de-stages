<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/offres_stage_data.php";
require_once "../includes/notes_helpers.php";

$req = $pdo->prepare("SELECT id FROM etudiant WHERE utilisateur_id = ?");
$req->execute([$_SESSION["utilisateur_id"]]);
$etudiant = $req->fetch(PDO::FETCH_ASSOC);

$soutenance = null;
$notes = [];

if ($etudiant) {
    $req = $pdo->prepare("SELECT s.* FROM soutenance s WHERE s.etudiant_id = ?");
    $req->execute([$etudiant["id"]]);
    $soutenance = $req->fetch(PDO::FETCH_ASSOC);

    if ($soutenance) {
        $notes = notes_affichees_etudiant(ligne_notes_depuis_soutenance($etudiant, $soutenance));
    }
}

$page_active = "notes";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes notes</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-liste page-offres page-notes page-portail">

<?php require_once "../includes/header_portail.php"; ?>

<main class="liste-main">
    <div class="hero-liste hero-notes">
        <h1>Mes note</h1>
    </div>

    <div class="section-titre">Dernier note</div>

    <?php if (empty($notes)) : ?>
        <p class="liste-vide">Aucune note disponible pour le moment.</p>
    <?php else : ?>
        <div class="liste-notes">
            <?php foreach ($notes as $ligne) : ?>
                <div class="note-ligne">
                    <div class="note-infos">
                        <strong><?= htmlspecialchars($ligne["titre"]) ?></strong>
                        <span><?= htmlspecialchars($ligne["date"]) ?></span>
                    </div>
                    <div class="note-badge-wrap">
                        <span class="note-label">Note :</span>
                        <span class="note-badge"><?= htmlspecialchars($ligne["note"]) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
