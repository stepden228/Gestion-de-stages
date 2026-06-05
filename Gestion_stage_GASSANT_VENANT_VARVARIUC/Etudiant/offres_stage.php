<?php
require_once "../includes/session.php";
verifier_role("etudiant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/offres_stage_data.php";

$role = $_SESSION["role"];
$offres = charger_offres_stage($pdo, $role);
$page_active = "offres";
$titre_section = "Offres de stage";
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
