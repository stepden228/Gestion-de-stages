<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/offres_stage_data.php";
require_once "../includes/profil.php";

actualiser_session_utilisateur($pdo);

$role = $_SESSION["role"];
$offres = charger_offres_stage($pdo, $role);
$page_active = "offres";
$titre_section = "Offres de stage";

$actions_haut = "";
if ($_SESSION["sous_role"] === "responsable_stage") {
    $actions_haut = '<a href="' . lien_enseignant("saisir_offre.php", recuperer_enseignant($pdo)) . '" class="offres-lien-action">Saisir une offre</a>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Offres de stage</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-offres page-portail">

<?php require_once "../includes/header_portail.php"; ?>
<?php require_once "../includes/offres_stage_affichage.php"; ?>
<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
