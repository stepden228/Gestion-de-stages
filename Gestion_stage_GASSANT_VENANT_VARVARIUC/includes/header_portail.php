<?php
$role = $_SESSION["role"];
$page_active = $page_active ?? "";
?>
<header class="portail-header">
    <a href="../index.php" class="portail-logo"><img src="../logo.png" alt="Université Gustave Eiffel"></a>
    <nav class="portail-nav">
        <?php if ($role === "etudiant") : ?>
            <a href="accueil.php"<?= $page_active === "accueil" ? ' class="actif"' : "" ?>>Accueil</a>
            <a href="signaler_probleme.php"<?= $page_active === "signaler" ? ' class="actif"' : "" ?>>Signaler un probleme</a>
            <a href="mes_notes.php"<?= $page_active === "notes" ? ' class="actif"' : "" ?>>Mes notes</a>
            <a href="ma_soutenance.php"<?= $page_active === "soutenance" ? ' class="actif"' : "" ?>>Soutenances</a>
            <a href="offres_stage.php"<?= $page_active === "offres" ? ' class="actif"' : "" ?>>Offres de stage</a>
        <?php elseif ($role === "enseignant") : ?>
            <a href="accueil.php"<?= $page_active === "accueil" ? ' class="actif"' : "" ?>>Accueil</a>
            <a href="signaler_probleme.php"<?= $page_active === "signaler" ? ' class="actif"' : "" ?>>Signaler un probleme</a>
            <a href="notes_etudiants.php"<?= $page_active === "notes_etudiants" ? ' class="actif"' : "" ?>>Notes etudiants</a>
            <a href="offres_stage.php"<?= $page_active === "offres" ? ' class="actif"' : "" ?>>Offres de stage</a>
            <a href="valider_demandes.php"<?= $page_active === "demandes" ? ' class="actif"' : "" ?>>Validation stages</a>
            <a href="soutenances.php"<?= $page_active === "soutenance" ? ' class="actif"' : "" ?>>Soutenances</a>
        <?php else : ?>
            <a href="accueil.php"<?= $page_active === "accueil" ? ' class="actif"' : "" ?>>Accueil</a>
            <a href="notes_etudiants.php"<?= $page_active === "notes_etudiants" ? ' class="actif"' : "" ?>>Notes etudiants</a>
            <a href="offres_stage.php"<?= $page_active === "offres" ? ' class="actif"' : "" ?>>Offres de stage</a>
            <a href="gerer_comptes.php"<?= $page_active === "comptes" ? ' class="actif"' : "" ?>>Validation comptes</a>
            <a href="valider_demandes.php"<?= $page_active === "demandes" ? ' class="actif"' : "" ?>>Validation stages</a>
            <a href="problemes.php"<?= $page_active === "problemes" ? ' class="actif"' : "" ?>>Problemes</a>
        <?php endif; ?>
    </nav>
    <?php require_once __DIR__ . "/header_utilisateur.php"; ?>
</header>
