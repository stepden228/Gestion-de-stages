<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

$etudiant = exiger_profil_etudiant($pdo);

$offre = null;
if (isset($_GET["offre_id"])) {
    $req = $pdo->prepare("SELECT * FROM offre_stage WHERE id = ?");
    $req->execute([$_GET["offre_id"]]);
    $offre = $req->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $offre_id = $_POST["offre_id"] ?: null;
    $entreprise_nom = trim($_POST["entreprise_nom"]);
    $entreprise_contact = trim($_POST["entreprise_contact"]);
    $sujet = trim($_POST["sujet"]);
    $date_debut = $_POST["date_debut"];
    $date_fin = $_POST["date_fin"];

    $req = $pdo->prepare("INSERT INTO demande_stage (etudiant_id, offre_id, entreprise_nom, entreprise_contact, sujet, date_debut, date_fin, statut) VALUES (?,?,?,?,?,?,?,'en_attente')");
    $req->execute([$etudiant["id"], $offre_id, $entreprise_nom, $entreprise_contact, $sujet, $date_debut, $date_fin]);

    $succes = "Votre demande de stage a été envoyée. Elle sera examinée par le responsable des stages.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Postuler pour un stage</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "offres";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Postuler pour un stage</h1>

    <?php if (isset($succes)) : ?>
        <p class="succes"><?= htmlspecialchars($succes) ?></p>
        <p><a class="lien" href="accueil.php">Retour à l'accueil</a></p>
    <?php else : ?>

    <?php if ($offre) : ?>
        <p class="alerte">Vous postulez pour : <strong><?= htmlspecialchars($offre["intitule"]) ?></strong></p>
    <?php else : ?>
        <p>Vous pouvez aussi déclarer un stage que vous avez trouvé vous-même.</p>
    <?php endif; ?>

    <form method="POST" action="postuler.php">
        <input type="hidden" name="offre_id" value="<?= $offre ? $offre["id"] : "" ?>">

        <label for="entreprise_nom">Nom de l'entreprise</label>
        <input type="text" id="entreprise_nom" name="entreprise_nom" value="<?= $offre ? htmlspecialchars($offre["contact_entreprise"]) : "" ?>" required>

        <label for="entreprise_contact">Contact de l'entreprise</label>
        <input type="text" id="entreprise_contact" name="entreprise_contact" required>

        <label for="sujet">Sujet du stage</label>
        <input type="text" id="sujet" name="sujet" value="<?= $offre ? htmlspecialchars($offre["intitule"]) : "" ?>" required>

        <label for="date_debut">Date de début</label>
        <input type="date" id="date_debut" name="date_debut" value="<?= $offre ? htmlspecialchars($offre["date_debut"]) : "" ?>" required>

        <label for="date_fin">Date de fin</label>
        <input type="date" id="date_fin" name="date_fin" value="<?= $offre ? htmlspecialchars($offre["date_fin"]) : "" ?>" required>

        <input type="submit" value="Envoyer la demande">
    </form>

    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
