<?php
require_once "../includes/session.php";
verifier_role("admin");
require_once "../includes/connexion_bdd.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil administrateur</title>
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
        <p class="bienvenue-texte">Bienvenue Admin</p>
    </div>

    <div class="cards-centre">
    <div class="cards">
        <div class="card">
            <p class="card-texte">Voir les offres de stage</p>
            <a href="offres_stage.php" class="card-btn">Voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Voir les problemes soulevé</p>
            <a href="problemes.php" class="card-btn">Voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Gerer les comptes</p>
            <a href="gerer_comptes.php" class="card-btn">Voir</a>
        </div>

        <div class="card">
            <p class="card-texte">programmer une soutenance</p>
            <a href="programmer_soutenance.php" class="card-btn">Voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Voir les dates des soutenances</p>
            <a href="soutenances.php" class="card-btn">voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Notes des etudiants</p>
            <a href="notes_etudiants.php" class="card-btn">Voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Suivre l'avancement des etudiants</p>
            <a href="suivi_etudiants.php" class="card-btn">voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Valider les demandes des stages</p>
            <a href="valider_demandes.php" class="card-btn">voir</a>
        </div>
    </div>
    </div>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
