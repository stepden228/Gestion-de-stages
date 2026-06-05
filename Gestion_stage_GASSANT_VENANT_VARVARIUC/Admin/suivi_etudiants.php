<?php
require_once "../includes/session.php";
verifier_role("admin");
require_once "../includes/connexion_bdd.php";

$req = $pdo->query("SELECT e.id, e.nom, e.prenom, e.annee, e.promotion, e.groupe_td, e.groupe_tp, d.statut AS demande_statut, d.entreprise_nom, d.sujet, d.date_debut, d.date_fin FROM etudiant e LEFT JOIN demande_stage d ON d.etudiant_id = e.id AND d.statut = 'validee' ORDER BY e.annee, e.nom");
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
    <h1>Suivi de tous les étudiants</h1>

    <?php if (empty($etudiants)) : ?>
        <p>Aucun étudiant inscrit.</p>
    <?php else : ?>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Année</th>
                    <th>Promotion</th>
                    <th>TD</th>
                    <th>TP</th>
                    <th>Stage validé</th>
                    <th>Entreprise</th>
                    <th>Sujet</th>
                    <th>Dates</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $e) : ?>
                    <tr>
                        <td><?= htmlspecialchars($e["nom"]) ?></td>
                        <td><?= htmlspecialchars($e["prenom"]) ?></td>
                        <td><?= htmlspecialchars($e["annee"]) ?></td>
                        <td><?= htmlspecialchars($e["promotion"] ?? "-") ?></td>
                        <td><?= htmlspecialchars($e["groupe_td"] ?? "-") ?></td>
                        <td><?= htmlspecialchars($e["groupe_tp"] ?? "-") ?></td>
                        <td><?= $e["demande_statut"] === "validee" ? "<span class='statut-valide'>Oui</span>" : "<span class='statut-refuse'>Non</span>" ?></td>
                        <td><?= htmlspecialchars($e["entreprise_nom"] ?? "-") ?></td>
                        <td><?= htmlspecialchars($e["sujet"] ?? "-") ?></td>
                        <td><?= ($e["date_debut"] && $e["date_fin"]) ? htmlspecialchars($e["date_debut"]) . " → " . htmlspecialchars($e["date_fin"]) : "-" ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
