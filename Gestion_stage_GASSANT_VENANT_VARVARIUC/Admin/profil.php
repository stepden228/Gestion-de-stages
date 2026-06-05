<?php
require_once "../includes/session.php";
verifier_role("admin");
require_once "../includes/connexion_bdd.php";

$req = $pdo->prepare("SELECT email FROM utilisateur WHERE id = ?");
$req->execute([$_SESSION["utilisateur_id"]]);
$admin = $req->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-dashboard page-portail">

<?php
$page_active = "";
require_once "../includes/header_portail.php";
?>

<main>
    <div class="bienvenue">
        <div class="avatar"></div>
        <p class="bienvenue-texte">Profil administrateur</p>
    </div>

    <div class="cards-centre">
    <div class="cards">
        <div class="card">
            <p class="card-texte">Adresse e-mail du compte</p>
            <p class="card-texte"><?= htmlspecialchars($admin["email"] ?? "") ?></p>
            <a href="accueil.php" class="card-btn">Retour accueil</a>
        </div>
    </div>
    </div>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
