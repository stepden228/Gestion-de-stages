<?php
require_once "../includes/session.php";
verifier_role("admin");
require_once "../includes/connexion_bdd.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["probleme_id"])) {
    $req = $pdo->prepare("UPDATE probleme SET statut = 'traite' WHERE id = ?");
    $req->execute([$_POST["probleme_id"]]);
    header("Location: problemes.php");
    exit();
}

$req = $pdo->query("
    SELECT p.*,
           e.nom AS etu_nom, e.prenom AS etu_prenom,
           en.nom AS ens_nom, en.prenom AS ens_prenom
    FROM probleme p
    LEFT JOIN etudiant e ON p.etudiant_id = e.id
    LEFT JOIN enseignant en ON p.enseignant_id = en.id
    ORDER BY p.date_signalement DESC
");
$problemes = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Problèmes signalés</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "problemes";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Tous les problèmes signalés</h1>

    <?php if (empty($problemes)) : ?>
        <p>Aucun problème signalé.</p>
    <?php else : ?>
        <?php foreach ($problemes as $p) : ?>
            <div class="item">
                <p><strong>Signalé par :</strong>
                    <?php if ($p["etu_nom"]) : ?>
                        Étudiant — <?= htmlspecialchars($p["etu_prenom"] . " " . $p["etu_nom"]) ?>
                    <?php elseif ($p["ens_nom"]) : ?>
                        Enseignant — <?= htmlspecialchars($p["ens_prenom"] . " " . $p["ens_nom"]) ?>
                    <?php else : ?>
                        Inconnu
                    <?php endif; ?>
                </p>
                <p><strong>Date :</strong> <?= htmlspecialchars($p["date_signalement"]) ?></p>
                <p><strong>Statut :</strong>
                    <?php if ($p["statut"] === "traite") : ?>
                        <span class="statut-valide">Traité</span>
                    <?php else : ?>
                        <span class="statut-attente">Ouvert</span>
                    <?php endif; ?>
                </p>
                <p><?= htmlspecialchars($p["description"]) ?></p>

                <?php if ($p["statut"] === "ouvert") : ?>
                    <div class="item-actions">
                        <form method="POST" action="problemes.php">
                            <input type="hidden" name="probleme_id" value="<?= $p["id"] ?>">
                            <input type="submit" value="Marquer comme traité">
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
