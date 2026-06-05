<?php
require_once "../includes/session.php";
verifier_role("admin");
require_once "../includes/connexion_bdd.php";

$req = $pdo->query("SELECT id, prenom, nom FROM enseignant ORDER BY nom, prenom");
$enseignants = $req->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $req = $pdo->prepare("INSERT INTO offre_stage (intitule, description, competences, duree, lieu, date_debut, date_fin, remuneration, contact_entreprise, promotion_concernee, annee_concernee, enseignant_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $req->execute([
        trim($_POST["intitule"]),
        trim($_POST["description"]),
        trim($_POST["competences"]),
        trim($_POST["duree"]),
        trim($_POST["lieu"]),
        $_POST["date_debut"],
        $_POST["date_fin"],
        trim($_POST["remuneration"]),
        trim($_POST["contact_entreprise"]),
        trim($_POST["promotion_concernee"]),
        $_POST["annee_concernee"],
        $_POST["enseignant_id"]
    ]);
    $succes = "L'offre de stage a été publiée.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisir une offre</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "offres";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Saisir une offre de stage</h1>

    <?php if (empty($enseignants)) : ?>
        <p class="alerte">Aucun enseignant enregistré. Un profil enseignant doit exister pour publier une offre.</p>
    <?php else : ?>

    <?php if (isset($succes)) : ?>
        <p class="succes"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="POST" action="saisir_offre.php">
        <label for="enseignant_id">Enseignant responsable</label>
        <select id="enseignant_id" name="enseignant_id" required>
            <option value="">Choisir</option>
            <?php foreach ($enseignants as $en) : ?>
                <option value="<?= $en["id"] ?>"><?= htmlspecialchars($en["prenom"] . " " . $en["nom"]) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="intitule">Intitulé du stage</label>
        <input type="text" id="intitule" name="intitule" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" required></textarea>

        <label for="competences">Compétences requises</label>
        <textarea id="competences" name="competences"></textarea>

        <label for="duree">Durée</label>
        <input type="text" id="duree" name="duree" placeholder="Ex : 3 mois" required>

        <label for="lieu">Lieu</label>
        <input type="text" id="lieu" name="lieu" required>

        <label for="date_debut">Date de début</label>
        <input type="date" id="date_debut" name="date_debut" required>

        <label for="date_fin">Date de fin</label>
        <input type="date" id="date_fin" name="date_fin" required>

        <label for="remuneration">Rémunération</label>
        <input type="text" id="remuneration" name="remuneration" placeholder="Ex : 600€/mois ou Non rémunéré">

        <label for="contact_entreprise">Contact de l'entreprise</label>
        <input type="text" id="contact_entreprise" name="contact_entreprise" required>

        <label for="promotion_concernee">Promotion concernée</label>
        <input type="text" id="promotion_concernee" name="promotion_concernee" placeholder="Ex : 2026">

        <label for="annee_concernee">Année concernée</label>
        <select id="annee_concernee" name="annee_concernee" required>
            <option value="">Choisir</option>
            <option value="MMI1">MMI 1ère année</option>
            <option value="MMI2">MMI 2ème année</option>
            <option value="MMI3">MMI 3ème année</option>
        </select>

        <input type="submit" value="Publier l'offre">
    </form>

    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
