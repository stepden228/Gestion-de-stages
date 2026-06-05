<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

$etudiant = recuperer_etudiant($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricule = trim($_POST["matricule"]);
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $telephone = trim($_POST["telephone"]);
    $date_naissance = $_POST["date_naissance"];
    $lieu_naissance = trim($_POST["lieu_naissance"]);
    $adresse_postale = trim($_POST["adresse_postale"]);
    $promotion = trim($_POST["promotion"]);
    $groupe_td = trim($_POST["groupe_td"]);
    $groupe_tp = trim($_POST["groupe_tp"]);
    $annee = $_POST["annee"];

    try {
        if ($etudiant) {
            $req = $pdo->prepare("UPDATE etudiant SET matricule=?, nom=?, prenom=?, telephone=?, date_naissance=?, lieu_naissance=?, adresse_postale=?, promotion=?, groupe_td=?, groupe_tp=?, annee=? WHERE utilisateur_id=?");
            $req->execute([$matricule, $nom, $prenom, $telephone, $date_naissance, $lieu_naissance, $adresse_postale, $promotion, $groupe_td, $groupe_tp, $annee, $_SESSION["utilisateur_id"]]);
        } else {
            $req = $pdo->prepare("INSERT INTO etudiant (utilisateur_id, matricule, nom, prenom, telephone, date_naissance, lieu_naissance, adresse_postale, promotion, groupe_td, groupe_tp, annee) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $req->execute([$_SESSION["utilisateur_id"], $matricule, $nom, $prenom, $telephone, $date_naissance, $lieu_naissance, $adresse_postale, $promotion, $groupe_td, $groupe_tp, $annee]);
        }

        $retour = page_retour_valide();
        if ($retour) {
            header("Location: " . $retour);
            exit();
        }

        $succes = "Vos informations ont été enregistrées.";
        $etudiant = recuperer_etudiant($pdo);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $erreur = "Ce matricule est déjà utilisé.";
        } else {
            $erreur = "Erreur lors de l'enregistrement.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil - Étudiant</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Mon profil</h1>

    <?php if (isset($_GET["profil_requis"])) : ?>
        <p class="alerte">Veuillez compléter votre profil pour accéder à cette fonctionnalité.</p>
    <?php endif; ?>

    <?php if (isset($erreur)) : ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <?php if (isset($succes)) : ?>
        <p class="succes"><?= htmlspecialchars($succes) ?></p>
    <?php endif; ?>

    <form method="POST" action="profil.php">
        <?php if ($retour = page_retour_valide()) : ?>
            <input type="hidden" name="retour" value="<?= htmlspecialchars($retour) ?>">
        <?php endif; ?>

        <label for="matricule">Matricule</label>
        <input type="text" id="matricule" name="matricule" value="<?= htmlspecialchars($etudiant["matricule"] ?? "") ?>" required>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($etudiant["nom"] ?? "") ?>" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($etudiant["prenom"] ?? "") ?>" required>

        <label for="annee">Année</label>
        <select id="annee" name="annee" required>
            <option value="">Choisir</option>
            <option value="MMI1" <?= ($etudiant["annee"] ?? "") === "MMI1" ? "selected" : "" ?>>MMI 1ère année</option>
            <option value="MMI2" <?= ($etudiant["annee"] ?? "") === "MMI2" ? "selected" : "" ?>>MMI 2ème année</option>
            <option value="MMI3" <?= ($etudiant["annee"] ?? "") === "MMI3" ? "selected" : "" ?>>MMI 3ème année</option>
        </select>

        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone" placeholder="06 XX XX XX XX" value="<?= htmlspecialchars($etudiant["telephone"] ?? "") ?>">

        <label for="date_naissance">Date de naissance</label>
        <input type="date" id="date_naissance" name="date_naissance" value="<?= htmlspecialchars($etudiant["date_naissance"] ?? "") ?>">

        <label for="lieu_naissance">Lieu de naissance</label>
        <input type="text" id="lieu_naissance" name="lieu_naissance" value="<?= htmlspecialchars($etudiant["lieu_naissance"] ?? "") ?>">

        <label for="adresse_postale">Adresse postale</label>
        <input type="text" id="adresse_postale" name="adresse_postale" value="<?= htmlspecialchars($etudiant["adresse_postale"] ?? "") ?>">

        <label for="promotion">Promotion</label>
        <input type="text" id="promotion" name="promotion" placeholder="Ex : 2026" value="<?= htmlspecialchars($etudiant["promotion"] ?? "") ?>">

        <label for="groupe_td">Groupe TD</label>
        <input type="text" id="groupe_td" name="groupe_td" value="<?= htmlspecialchars($etudiant["groupe_td"] ?? "") ?>">

        <label for="groupe_tp">Groupe TP</label>
        <input type="text" id="groupe_tp" name="groupe_tp" value="<?= htmlspecialchars($etudiant["groupe_tp"] ?? "") ?>">

        <input type="submit" value="Enregistrer">
    </form>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
