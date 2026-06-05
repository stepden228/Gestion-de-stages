<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/offres_stage_data.php";
require_once "../includes/profil.php";

actualiser_session_utilisateur($pdo);

if ($_SESSION["sous_role"] !== "responsable_stage") {
    header("Location: accueil.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $demande_id = $_POST["demande_id"];
    $action = $_POST["action"];

    if ($action === "valider" || $action === "refuser") {
        $statut = $action === "valider" ? "validee" : "refusee";
        $req = $pdo->prepare("UPDATE demande_stage SET statut = ? WHERE id = ?");
        $req->execute([$statut, $demande_id]);
    }
    header("Location: valider_demandes.php");
    exit();
}

$req = $pdo->query("SELECT d.*, e.nom, e.prenom, e.annee, o.intitule AS offre_intitule FROM demande_stage d JOIN etudiant e ON d.etudiant_id = e.id LEFT JOIN offre_stage o ON d.offre_id = o.id ORDER BY d.date_demande DESC");
$demandes = $req->fetchAll(PDO::FETCH_ASSOC);

$page_active = "demandes";
$form_action = "valider_demandes.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation des stages</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-liste page-offres page-portail">

<?php require_once "../includes/header_portail.php"; ?>
<?php require_once "../includes/validation_stages_affichage.php"; ?>
<?php require_once "../includes/footer_portail.php"; ?>
<?php require_once "../includes/liste_scripts.php"; ?>

</body>
</html>
