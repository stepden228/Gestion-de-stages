<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/connexion_bdd.php";

$req = $pdo->query("SELECT s.*, e.nom, e.prenom, j1.nom AS jury1_nom, j1.prenom AS jury1_prenom, j2.nom AS jury2_nom, j2.prenom AS jury2_prenom FROM soutenance s JOIN etudiant e ON s.etudiant_id = e.id LEFT JOIN enseignant j1 ON s.jury1_id = j1.id LEFT JOIN enseignant j2 ON s.jury2_id = j2.id ORDER BY s.date_soutenance");
$soutenances = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Soutenances</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-portail">

<?php
$page_active = "soutenance";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Calendrier des soutenances</h1>

    <?php if (empty($soutenances)) : ?>
        <p>Aucune soutenance n'est programmée pour le moment.</p>
    <?php else : ?>
        <table >
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Date et heure</th>
                    <th>Salle</th>
                    <th>Jury 1</th>
                    <th>Jury 2</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($soutenances as $s) : ?>
                    <tr>
                        <td><?= htmlspecialchars($s["prenom"] . " " . $s["nom"]) ?></td>
                        <td><?= htmlspecialchars($s["date_soutenance"]) ?></td>
                        <td><?= htmlspecialchars($s["salle"] ?? "-") ?></td>
                        <td><?= htmlspecialchars($s["jury1_prenom"] . " " . $s["jury1_nom"]) ?></td>
                        <td><?= htmlspecialchars($s["jury2_prenom"] . " " . $s["jury2_nom"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
