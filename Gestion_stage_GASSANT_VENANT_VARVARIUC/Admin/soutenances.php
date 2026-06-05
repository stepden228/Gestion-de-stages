<?php
require_once "../includes/session.php";
verifier_role("admin");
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
$page_active = "";
require_once "../includes/header_portail.php";
?>

<main>
    <h1>Calendrier des soutenances</h1>

    <?php if (empty($soutenances)) : ?>
        <p>Aucune soutenance programmée.</p>
    <?php else : ?>
        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Date et heure</th>
                    <th>Salle</th>
                    <th>Jury 1</th>
                    <th>Jury 2</th>
                    <th>Note rapport</th>
                    <th>Note oral</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($soutenances as $s) : ?>
                    <?php
                    $note_rapport = null;
                    $note_oral = null;
                    if ($s["note_rapport_jury1"] !== null && $s["note_rapport_jury2"] !== null) {
                        $note_rapport = ($s["note_rapport_jury1"] + $s["note_rapport_jury2"]) / 2;
                    }
                    if ($s["note_oral_jury1"] !== null && $s["note_oral_jury2"] !== null) {
                        $note_oral = ($s["note_oral_jury1"] + $s["note_oral_jury2"]) / 2;
                    }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($s["prenom"] . " " . $s["nom"]) ?></td>
                        <td><?= htmlspecialchars($s["date_soutenance"]) ?></td>
                        <td><?= htmlspecialchars($s["salle"] ?? "-") ?></td>
                        <td><?= htmlspecialchars($s["jury1_prenom"] . " " . $s["jury1_nom"]) ?></td>
                        <td><?= htmlspecialchars($s["jury2_prenom"] . " " . $s["jury2_nom"]) ?></td>
                        <td><?= $note_rapport !== null ? number_format($note_rapport, 2) . "/20" : "-" ?></td>
                        <td><?= $note_oral !== null ? number_format($note_oral, 2) . "/20" : "-" ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>

</body>
</html>
