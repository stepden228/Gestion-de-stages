<?php
session_start();
if (isset($_SESSION["utilisateur_id"])) {
    header("Location: " . $_SESSION["role"] . "/accueil.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des stages MMI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-accueil">

<header>
    <a href="index.php"><img src="logo.png" alt="Université Gustave Eiffel"></a>
</header>

<main>
    <p class="accueil-titre">Bienvenue sur le site de gestion des stages MMI.</p>

    <div class="cards-centre">
    <div class="cards">
        <div class="card">
            <p class="card-texte">Se connecter en tant qu'étudiant</p>
            <a href="connexion.php?role=etudiant" class="card-btn">Se connecter</a>
        </div>

        <div class="card">
            <p class="card-texte">Se connecter en tant qu'enseignant</p>
            <a href="connexion.php?role=enseignant" class="card-btn">Se connecter</a>
        </div>

        <div class="card">
            <p class="card-texte">Se connecter en tant qu'administrateur</p>
            <a href="connexion.php?role=admin" class="card-btn">Se connecter</a>
        </div>
    </div>
    </div>
</main>

<footer class="footer-accueil">
    <span>Université Gustave Eiffel</span>
    <a href="politique_confidentialite.php" class="footer-legal">Privacy and policy</a>
</footer>

<div class="privacy-overlay" id="privacy-overlay">
    <div class="privacy-popup">
        <h2 class="privacy-popup-titre">Privacy and policy</h2>
        <p class="privacy-popup-texte">Ce site collecte des données nécessaires à la gestion des stages MMI : identifiants de connexion, profils étudiants et enseignants, offres et demandes de stage, notes, soutenances et signalements. Ces informations sont utilisées uniquement dans le cadre universitaire et ne sont pas vendues à des tiers.</p>
        <p class="privacy-popup-texte">En cliquant sur Accepter, vous confirmez avoir pris connaissance de cette politique. Vous pouvez la consulter en entier à tout moment.</p>
        <div class="privacy-popup-actions">
            <button type="button" class="privacy-btn-accepter" id="privacy-accepter">Accepter</button>
            <a href="politique_confidentialite.php" class="privacy-btn-complet">Voir en complet</a>
        </div>
    </div>
</div>

<script src="privacy_popup.js"></script>

</body>
</html>
