<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

$etudiant = recuperer_etudiant($pdo);
$prenom = $etudiant ? $etudiant["prenom"] : "Étudiant";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil étudiant</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-dashboard page-portail">

<?php
$page_active = "accueil";
require_once "../includes/header_portail.php";
?>

<main>
    <div class="bienvenue">
        <div class="avatar"></div>
        <p class="bienvenue-texte">Bienvenue <?= htmlspecialchars($prenom) ?></p>
    </div>

    <?php if (!$etudiant) : ?>
        <p class="alerte">Votre profil n'est pas encore complété. <a class="lien" href="profil.php">Complétez votre profil</a> pour postuler à un stage.</p>
    <?php endif; ?>

    <div class="cards-centre">
    <div class="cards">
        <div class="card">
            <p class="card-texte">chercher un stage</p>
            <a href="offres_stage.php" class="card-btn">chercher</a>
        </div>

        <div class="card">
            <p class="card-texte">signaler un probleme</p>
            <a href="signaler_probleme.php" class="card-btn">signaler</a>
        </div>

        <div class="card">
            <p class="card-texte">Voir mes notes</p>
            <a href="mes_notes.php" class="card-btn">Voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Voir les dates des soutenances</p>
            <a href="ma_soutenance.php" class="card-btn">voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Voir mes demande de stage</p>
            <a href="mes_demandes.php" class="card-btn">Voir</a>
        </div>
    </div>
    </div>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
