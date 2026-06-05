<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/connexion_bdd.php";
require_once "../includes/offres_stage_data.php";
require_once "../includes/notes_permissions.php";
require_once "../includes/notes_helpers.php";
require_once "../includes/profil.php";

exiger_acces_notes_etudiants();

$enseignant = recuperer_enseignant($pdo);
if (traiter_saisie_notes($pdo, $enseignant) && $_SERVER["REQUEST_METHOD"] === "POST") {
    header("Location: notes_etudiants.php?enregistre=1");
    exit();
}

$succes = isset($_GET["enregistre"]) ? "Notes enregistrees." : null;

$req = $pdo->query("
    SELECT e.id, e.nom, e.prenom, e.annee,
           s.id AS soutenance_id, s.date_soutenance,
           s.note_rapport_jury1, s.note_rapport_jury2,
           s.note_oral_jury1, s.note_oral_jury2,
           s.jury1_id, s.jury2_id
    FROM etudiant e
    LEFT JOIN soutenance s ON s.etudiant_id = e.id
    ORDER BY e.nom, e.prenom
");
$etudiants = $req->fetchAll(PDO::FETCH_ASSOC);

$peut_modifier = peut_modifier_notes();
$soutenances_modifiables = [];
$mode_modification = "jury";

if ($peut_modifier && ($_SESSION["sous_role"] ?? "") === "chef_departement") {
    $mode_modification = "complet";
    $req = $pdo->query("
        SELECT s.id, s.date_soutenance, e.nom, e.prenom
        FROM soutenance s
        JOIN etudiant e ON s.etudiant_id = e.id
        ORDER BY s.date_soutenance
    ");
    $soutenances_modifiables = $req->fetchAll(PDO::FETCH_ASSOC);
} elseif ($peut_modifier && $enseignant) {
    $req = $pdo->prepare("
        SELECT s.id, s.date_soutenance, e.nom, e.prenom
        FROM soutenance s
        JOIN etudiant e ON s.etudiant_id = e.id
        WHERE s.jury1_id = ? OR s.jury2_id = ?
        ORDER BY s.date_soutenance
    ");
    $req->execute([$enseignant["id"], $enseignant["id"]]);
    $soutenances_modifiables = $req->fetchAll(PDO::FETCH_ASSOC);
}

$page_active = "notes_etudiants";
$form_action = "notes_etudiants.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Notes des etudiants</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-liste page-offres page-notes page-portail">

<?php require_once "../includes/header_portail.php"; ?>
<?php require_once "../includes/notes_etudiants_affichage.php"; ?>
<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
