<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

actualiser_session_utilisateur($pdo);

$enseignant = recuperer_enseignant($pdo);
$prenom = $enseignant ? $enseignant["prenom"] : "Enseignant";
$sous_role = $_SESSION["sous_role"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil enseignant</title>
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

    <?php if (!$enseignant) : ?>
        <p class="alerte">Complétez d'abord votre profil (matricule, nom, prénom) pour accéder aux autres pages.</p>
    <?php endif; ?>

    <div class="cards-centre">
    <div class="cards">
        <?php if ($sous_role === "responsable_stage") : ?>
        <div class="card">
            <p class="card-texte">Saisir une offre de stage</p>
            <a href="<?= lien_enseignant("saisir_offre.php", $enseignant) ?>" class="card-btn">Aller</a>
        </div>
        <?php endif; ?>

        <div class="card">
            <p class="card-texte">Voir les offres de stage</p>
            <a href="offres_stage.php" class="card-btn">Voir</a>
        </div>

        <div class="card">
            <p class="card-texte">signaler un probleme</p>
            <a href="<?= lien_enseignant("signaler_probleme.php", $enseignant) ?>" class="card-btn">signaler</a>
        </div>

        <?php if ($sous_role === "responsable_stage") : ?>
        <div class="card">
            <p class="card-texte">programmer une soutenance</p>
            <a href="<?= lien_enseignant("programmer_soutenance.php", $enseignant) ?>" class="card-btn">Voir</a>
        </div>
        <?php endif; ?>

        <div class="card">
            <p class="card-texte">Voir les dates des soutenances</p>
            <a href="soutenances.php" class="card-btn">voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Notes des etudiants</p>
            <a href="notes_etudiants.php" class="card-btn">Voir</a>
        </div>

        <?php if ($sous_role === "responsable_stage") : ?>
        <div class="card">
            <p class="card-texte">Suivre l'avancement des etudiants</p>
            <a href="suivi_etudiants.php" class="card-btn">voir</a>
        </div>

        <div class="card">
            <p class="card-texte">Valider les demandes des stages</p>
            <a href="valider_demandes.php" class="card-btn">voir</a>
        </div>
        <?php endif; ?>
    </div>
    </div>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
