<?php
require_once "../includes/session.php";
verifier_role("enseignant");
if ($_SESSION["sous_role"] !== "responsable_stage") {
    header("Location: accueil.php");
    exit();
}
require_once "../includes/connexion_bdd.php";

$req = $pdo->query("SELECT e.id, e.nom, e.prenom FROM etudiant e ORDER BY e.nom");
$etudiants = $req->fetchAll(PDO::FETCH_ASSOC);

$req = $pdo->query("SELECT en.id, en.nom, en.prenom FROM enseignant en ORDER BY en.nom");
$enseignants = $req->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $etudiant_id = $_POST["etudiant_id"];
    $date_soutenance = $_POST["date_soutenance"];
    $salle = trim($_POST["salle"]);
    $jury1_id = $_POST["jury1_id"];
    $jury2_id = $_POST["jury2_id"];

    $req = $pdo->prepare("SELECT id FROM soutenance WHERE etudiant_id = ?");
    $req->execute([$etudiant_id]);
    $existe = $req->fetch();

    if ($existe) {
        $req = $pdo->prepare("UPDATE soutenance SET date_soutenance=?, salle=?, jury1_id=?, jury2_id=? WHERE etudiant_id=?");
        $req->execute([$date_soutenance, $salle, $jury1_id, $jury2_id, $etudiant_id]);
    } else {
        $req = $pdo->prepare("INSERT INTO soutenance (etudiant_id, date_soutenance, salle, jury1_id, jury2_id) VALUES (?,?,?,?,?)");
        $req->execute([$etudiant_id, $date_soutenance, $salle, $jury1_id, $jury2_id]);
    }

    $succes = "La soutenance a été enregistrée.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Programmer une soutenance</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Programmer une soutenance</h1>

    <?php if (isset($succes)) : ?>
        <p><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="POST" action="programmer_soutenance.php">
        <label for="etudiant_id">Étudiant :</label>

        <select id="etudiant_id" name="etudiant_id" required>
            <option value="">Choisir un étudiant</option>
            <?php foreach ($etudiants as $e) : ?>
                <option value="<?= $e["id"] ?>"><?= htmlspecialchars($e["prenom"] . " " . $e["nom"]) ?></option>
            <?php endforeach; ?>
        </select>


        <label for="date_soutenance">Date et heure :</label>

        <input type="datetime-local" id="date_soutenance" name="date_soutenance" required>


        <label for="salle">Salle :</label>

        <input type="text" id="salle" name="salle" required>


        <label for="jury1_id">Jury 1 :</label>

        <select id="jury1_id" name="jury1_id" required>
            <option value="">Choisir</option>
            <?php foreach ($enseignants as $en) : ?>
                <option value="<?= $en["id"] ?>"><?= htmlspecialchars($en["prenom"] . " " . $en["nom"]) ?></option>
            <?php endforeach; ?>
        </select>


        <label for="jury2_id">Jury 2 :</label>

        <select id="jury2_id" name="jury2_id" required>
            <option value="">Choisir</option>
            <?php foreach ($enseignants as $en) : ?>
                <option value="<?= $en["id"] ?>"><?= htmlspecialchars($en["prenom"] . " " . $en["nom"]) ?></option>
            <?php endforeach; ?>
        </select>


        <input type="submit" value="Enregistrer">
    </form>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
