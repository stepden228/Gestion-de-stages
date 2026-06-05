<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

actualiser_session_utilisateur($pdo);

$enseignant = exiger_profil_enseignant($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["description"])) {
    $description = trim($_POST["description"]);
    $req = $pdo->prepare("INSERT INTO probleme (enseignant_id, description) VALUES (?, ?)");
    $req->execute([$enseignant["id"], $description]);
    $succes = "Votre problème a été signalé. L'administrateur en sera informé.";
}

$req = $pdo->prepare("SELECT * FROM probleme WHERE enseignant_id = ? ORDER BY date_signalement DESC");
$req->execute([$enseignant["id"]]);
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
        <label for="description">Description du problème :</label>

        <textarea id="description" name="description" rows="6" cols="50" required></textarea>


        <input type="submit" value="Envoyer">
    </form>

    <h2>Mes problèmes signalés</h2>
    <?php if (empty($problemes)) : ?>
        <p>Vous n'avez pas encore signalé de problème.</p>
    <?php else : ?>
        <?php foreach ($problemes as $p) : ?>
            <div class="item">
                <p><strong>Date :</strong> <?= htmlspecialchars($p["date_signalement"]) ?></p>
                <p><strong>Statut :</strong> <?= $p["statut"] === "traite" ? "Traité" : "En cours" ?></p>
                <p><?= htmlspecialchars($p["description"]) ?></p>
            </div>
            
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
