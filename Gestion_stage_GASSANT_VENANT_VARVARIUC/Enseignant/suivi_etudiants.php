<?php
require_once "../includes/session.php";
verifier_role("enseignant");
if ($_SESSION["sous_role"] !== "responsable_stage") {
    header("Location: accueil.php");
    exit();
}
require_once "../includes/connexion_bdd.php";

$req = $pdo->query("SELECT e.id, e.nom, e.prenom, e.annee, e.promotion, d.statut AS demande_statut, d.entreprise_nom, d.sujet FROM etudiant e LEFT JOIN demande_stage d ON d.etudiant_id = e.id AND d.statut = 'validee' ORDER BY e.annee, e.nom");
$etudiants = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi des étudiants</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Suivi des étudiants</h1>

    <?php if (empty($etudiants)) : ?>
        <p>Aucun étudiant inscrit pour le moment.</p>
    <?php else : ?>
        <table >
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Année</th>
                    <th>Promotion</th>
                    <th>Stage validé</th>
                    <th>Entreprise</th>
                    <th>Sujet</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $e) : ?>
                    <tr>
                        <td><?= htmlspecialchars($e["nom"]) ?></td>
                        <td><?= htmlspecialchars($e["prenom"]) ?></td>
                        <td><?= htmlspecialchars($e["annee"]) ?></td>
                        <td><?= htmlspecialchars($e["promotion"] ?? "") ?></td>
                        <td><?= $e["demande_statut"] === "validee" ? "Oui" : "Non" ?></td>
                        <td><?= htmlspecialchars($e["entreprise_nom"] ?? "-") ?></td>
                        <td><?= htmlspecialchars($e["sujet"] ?? "-") ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
