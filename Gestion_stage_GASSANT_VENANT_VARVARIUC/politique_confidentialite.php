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
    <title>Privacy and policy - Gestion des stages MMI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-accueil page-legal">

<header>
    <a href="index.php"><img src="logo.png" alt="Université Gustave Eiffel"></a>
</header>

<main>
    <h1>Privacy and policy</h1>
    <p class="legal-intro">Politique de confidentialité du site de gestion des stages MMI — Université Gustave Eiffel. Dernière mise à jour : juin 2026.</p>

    <section class="legal-section">
        <h2>1. Responsable du traitement</h2>
        <p>Le traitement des données est assuré dans le cadre pédagogique du département MMI de l'Université Gustave Eiffel, pour la gestion des stages, des candidatures, des soutenances et du suivi des étudiants.</p>
    </section>

    <section class="legal-section">
        <h2>2. Données que nous collectons</h2>
        <p>Selon votre rôle et l'utilisation du site, les informations suivantes peuvent être enregistrées :</p>
        <ul>
            <li><strong>Compte utilisateur :</strong> adresse e-mail, mot de passe (stocké de manière chiffrée), rôle (étudiant, enseignant, administrateur), sous-rôle le cas échéant, date d'inscription, statut de validation du compte.</li>
            <li><strong>Profil étudiant :</strong> matricule, nom, prénom, téléphone, date et lieu de naissance, adresse postale, promotion, groupes TD/TP, année MMI.</li>
            <li><strong>Profil enseignant :</strong> matricule, nom, prénom, téléphone.</li>
            <li><strong>Stages et offres :</strong> intitulé, description, compétences, durée, lieu, dates, rémunération, contacts entreprise, promotions concernées.</li>
            <li><strong>Demandes de stage :</strong> entreprise, contact, sujet, dates, statut de la demande, date de dépôt.</li>
            <li><strong>Soutenances et notes :</strong> date, salle, membres du jury, notes de rapport et d'oral.</li>
            <li><strong>Signalements de problèmes :</strong> description du problème, date, statut.</li>
            <li><strong>Données techniques :</strong> identifiant de session PHP lors de la connexion (nécessaire au fonctionnement du site).</li>
        </ul>
    </section>

    <section class="legal-section">
        <h2>3. Finalités du traitement</h2>
        <p>Vos données sont utilisées uniquement pour :</p>
        <ul>
            <li>vous authentifier et gérer votre accès au portail ;</li>
            <li>permettre la publication et la consultation des offres de stage ;</li>
            <li>traiter et valider les demandes de stage ;</li>
            <li>organiser les soutenances et enregistrer les évaluations ;</li>
            <li>permettre aux enseignants et administrateurs de suivre l'avancement et les notes ;</li>
            <li>traiter les signalements de problèmes liés aux stages.</li>
        </ul>
    </section>

    <section class="legal-section">
        <h2>4. Base légale</h2>
        <p>Le traitement repose sur l'exécution de missions d'enseignement et de gestion administrative des stages au sein de l'établissement, ainsi que sur votre consentement lors de la création de compte et de la saisie volontaire de vos informations de profil.</p>
    </section>

    <section class="legal-section">
        <h2>5. Durée de conservation</h2>
        <p>Les données sont conservées pendant la durée de votre scolarité et, le cas échéant, pendant la période nécessaire aux obligations légales ou archivistiques de l'université. Les comptes non validés peuvent être supprimés après examen par un administrateur.</p>
    </section>

    <section class="legal-section">
        <h2>6. Destinataires et partage</h2>
        <p>Les informations sont accessibles aux personnes habilitées selon leur rôle : étudiants (leurs propres données), enseignants (offres, demandes, notes, soutenances dont ils sont responsables ou jury), administrateurs (gestion des comptes et de l'ensemble du dispositif). Les données ne sont pas vendues à des tiers. Elles ne sont pas transmises à des services publicitaires.</p>
    </section>

    <section class="legal-section">
        <h2>7. Cookies et sessions</h2>
        <p>Ce site utilise une session technique (cookie de session PHP) pour maintenir votre connexion. Aucun cookie publicitaire ou de mesure d'audience tiers n'est déployé par défaut sur ce portail.</p>
    </section>

    <section class="legal-section">
        <h2>8. Sécurité</h2>
        <p>Les mots de passe sont stockés sous forme hachée. L'accès aux pages est protégé par authentification et contrôle des rôles. Malgré ces mesures, aucun système en ligne n'est totalement exempt de risque ; en cas de doute sur la sécurité de votre compte, changez votre mot de passe et contactez l'administration.</p>
    </section>

    <section class="legal-section">
        <h2>9. Vos droits</h2>
        <p>Conformément au RGPD, vous disposez des droits d'accès, de rectification, d'effacement, de limitation, d'opposition et de portabilité sur vos données personnelles, dans la mesure permise par le cadre universitaire. Pour exercer ces droits ou poser une question, contactez le responsable du département MMI ou l'administrateur du site via les coordonnées fournies par l'université.</p>
        <p>Vous pouvez également introduire une réclamation auprès de la CNIL (www.cnil.fr).</p>
    </section>

    <section class="legal-section">
        <h2>10. Modifications</h2>
        <p>Cette politique peut être mise à jour. La date en tête de page sera adaptée en cas de changement important. Nous vous invitons à la consulter régulièrement.</p>
    </section>

    <div class="legal-actions">
        <button type="button" class="privacy-btn-accepter" id="privacy-accepter">Accepter</button>
        <a href="index.php" class="privacy-btn-complet">Retour à l'accueil</a>
    </div>
</main>

<footer class="footer-accueil">
    <span>Université Gustave Eiffel</span>
    <a href="politique_confidentialite.php" class="footer-legal">Privacy and policy</a>
</footer>

<script src="privacy_popup.js"></script>

</body>
</html>
