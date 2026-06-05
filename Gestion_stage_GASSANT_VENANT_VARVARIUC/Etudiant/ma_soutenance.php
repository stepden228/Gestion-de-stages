<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";

$req = $pdo->prepare("SELECT id FROM etudiant WHERE utilisateur_id = ?");
$req->execute([$_SESSION["utilisateur_id"]]);
$etudiant = $req->fetch(PDO::FETCH_ASSOC);

$soutenance = null;
if ($etudiant) {
    $req = $pdo->prepare("SELECT s.*, j1.nom AS jury1_nom, j1.prenom AS jury1_prenom, j2.nom AS jury2_nom, j2.prenom AS jury2_prenom FROM soutenance s LEFT JOIN enseignant j1 ON s.jury1_id = j1.id LEFT JOIN enseignant j2 ON s.jury2_id = j2.id WHERE s.etudiant_id = ?");
    $req->execute([$etudiant["id"]]);
    $soutenance = $req->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma soutenance</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "soutenance";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Ma soutenance</h1>

    <?php if (!$soutenance) : ?>
        <p>Votre soutenance n'a pas encore été programmée.</p>
    <?php else : ?>
        <div class="stats">
            <p><strong>Date et heure :</strong> <?= htmlspecialchars($soutenance["date_soutenance"]) ?></p>
            <p><strong>Salle :</strong> <?= htmlspecialchars($soutenance["salle"] ?? "Non définie") ?></p>
            <p><strong>Jury 1 :</strong> <?= htmlspecialchars($soutenance["jury1_prenom"] . " " . $soutenance["jury1_nom"]) ?></p>
            <p><strong>Jury 2 :</strong> <?= htmlspecialchars($soutenance["jury2_prenom"] . " " . $soutenance["jury2_nom"]) ?></p>
        </div>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
