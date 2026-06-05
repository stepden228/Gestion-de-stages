<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

$etudiant = exiger_profil_etudiant($pdo);

$req = $pdo->prepare("SELECT d.*, o.intitule AS offre_intitule FROM demande_stage d LEFT JOIN offre_stage o ON d.offre_id = o.id WHERE d.etudiant_id = ? ORDER BY d.date_demande DESC");
$req->execute([$etudiant["id"]]);
$demandes = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes demandes</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Mes demandes de stage</h1>

    <p><a class="lien" href="postuler.php">+ Déposer une nouvelle demande</a></p>

    <?php if (empty($demandes)) : ?>
        <p>Vous n'avez pas encore déposé de demande de stage.</p>
    <?php else : ?>
        <?php foreach ($demandes as $d) : ?>
            <div class="item">
                <h2><?= htmlspecialchars($d["sujet"]) ?></h2>
                <p><strong>Entreprise :</strong> <?= htmlspecialchars($d["entreprise_nom"]) ?></p>
                <p><strong>Contact :</strong> <?= htmlspecialchars($d["entreprise_contact"]) ?></p>
                <p><strong>Dates :</strong> du <?= htmlspecialchars($d["date_debut"]) ?> au <?= htmlspecialchars($d["date_fin"]) ?></p>
                <?php if ($d["offre_intitule"]) : ?>
                    <p><strong>Offre liée :</strong> <?= htmlspecialchars($d["offre_intitule"]) ?></p>
                <?php endif; ?>
                <p><strong>Déposée le :</strong> <?= htmlspecialchars($d["date_demande"]) ?></p>
                <p><strong>Statut :</strong>
                    <?php if ($d["statut"] === "en_attente") : ?>
                        <span class="statut-attente">En attente</span>
                    <?php elseif ($d["statut"] === "validee") : ?>
                        <span class="statut-valide">Validée</span>
                    <?php else : ?>
                        <span class="statut-refuse">Refusée</span>
                    <?php endif; ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
