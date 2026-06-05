<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

$etudiant = exiger_profil_etudiant($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $description = trim($_POST["description"]);
    $req = $pdo->prepare("INSERT INTO probleme (etudiant_id, description) VALUES (?, ?)");
    $req->execute([$etudiant["id"], $description]);
    $succes = "Votre problème a été signalé. L'administrateur en sera informé.";
}

$req = $pdo->prepare("SELECT * FROM probleme WHERE etudiant_id = ? ORDER BY date_signalement DESC");
$req->execute([$etudiant["id"]]);
$problemes = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Signaler un problème</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "signaler";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Signaler un problème</h1>

    <?php if (isset($succes)) : ?>
        <p class="succes"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="POST" action="signaler_probleme.php">
        <label for="description">Description du problème</label>
        <textarea id="description" name="description" required></textarea>

        <input type="submit" value="Envoyer">
    </form>

    <h2>Mes problèmes signalés</h2>
    <?php if (empty($problemes)) : ?>
        <p>Vous n'avez pas encore signalé de problème.</p>
    <?php else : ?>
        <?php foreach ($problemes as $p) : ?>
            <div class="item">
                <p><strong>Date :</strong> <?= htmlspecialchars($p["date_signalement"]) ?></p>
                <p><strong>Statut :</strong>
                    <?php if ($p["statut"] === "traite") : ?>
                        <span class="statut-valide">Traité</span>
                    <?php else : ?>
                        <span class="statut-attente">En cours</span>
                    <?php endif; ?>
                </p>
                <p><?= htmlspecialchars($p["description"]) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
