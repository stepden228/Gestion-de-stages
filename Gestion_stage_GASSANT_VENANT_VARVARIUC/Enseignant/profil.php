<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/profil.php";

$enseignant = recuperer_enseignant($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricule = trim($_POST["matricule"]);
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $telephone = trim($_POST["telephone"]);

    try {
        if ($enseignant) {
            $req = $pdo->prepare("UPDATE enseignant SET matricule=?, nom=?, prenom=?, telephone=? WHERE utilisateur_id=?");
            $req->execute([$matricule, $nom, $prenom, $telephone, $_SESSION["utilisateur_id"]]);
        } else {
            $req = $pdo->prepare("INSERT INTO enseignant (utilisateur_id, matricule, nom, prenom, telephone) VALUES (?,?,?,?,?)");
            $req->execute([$_SESSION["utilisateur_id"], $matricule, $nom, $prenom, $telephone]);
        }

        $retour = page_retour_valide();
        if ($retour) {
            header("Location: " . $retour);
            exit();
        }

        $succes = "Vos informations ont été enregistrées.";
        $enseignant = recuperer_enseignant($pdo);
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
    <title>Mon profil - Enseignant</title>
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
        <p class="alerte">Veuillez compléter votre profil (matricule, nom, prénom) puis enregistrer. Vous serez redirigé vers la page demandée.</p>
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
        <input type="text" id="matricule" name="matricule" value="<?= htmlspecialchars($enseignant["matricule"] ?? "") ?>" required>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($enseignant["nom"] ?? "") ?>" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($enseignant["prenom"] ?? "") ?>" required>

        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone" placeholder="06 XX XX XX XX" value="<?= htmlspecialchars($enseignant["telephone"] ?? "") ?>">

        <input type="submit" value="Enregistrer">
    </form>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
