<?php
require_once "../includes/session.php";
verifier_role("admin");
require_once "../includes/connexion_bdd.php";
require_once "../includes/offres_stage_data.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    $id = $_POST["utilisateur_id"];
    $action = $_POST["action"];

    if ($action === "valider") {
        $req = $pdo->prepare("UPDATE utilisateur SET compte_valide = 1 WHERE id = ?");
        $req->execute([$id]);
    } elseif ($action === "refuser") {
        $req = $pdo->prepare("DELETE FROM utilisateur WHERE id = ?");
        $req->execute([$id]);
    } elseif ($action === "changer_role") {
        $nouveau_role = $_POST["role"];
        $nouveau_sous_role = $_POST["sous_role"] ?: null;
        $req = $pdo->prepare("UPDATE utilisateur SET role = ?, sous_role = ? WHERE id = ?");
        $req->execute([$nouveau_role, $nouveau_sous_role, $id]);
    }

    header("Location: gerer_comptes.php");
    exit();
}

$req = $pdo->query("
    SELECT u.*,
        e.nom AS etu_nom, e.prenom AS etu_prenom, e.annee AS promotion,
        en.nom AS ens_nom, en.prenom AS ens_prenom
    FROM utilisateur u
    LEFT JOIN etudiant e ON e.utilisateur_id = u.id
    LEFT JOIN enseignant en ON en.utilisateur_id = u.id
    WHERE u.role != 'admin'
    ORDER BY u.compte_valide ASC, u.date_inscription DESC
");
$utilisateurs = $req->fetchAll(PDO::FETCH_ASSOC);

$page_active = "comptes";
$filtre_statuts = ["attente" => "En attente", "valide" => "Validé"];
$filtre_promotions = [];
$filtre_dates = [];

foreach ($utilisateurs as $u) {
    $promo = $u["promotion"] ?? "Aucune";
    if (!in_array($promo, $filtre_promotions, true)) {
        $filtre_promotions[] = $promo;
    }
    $date = formater_date_fr($u["date_inscription"]);
    if ($date && !in_array($date, $filtre_dates, true)) {
        $filtre_dates[] = $date;
    }
}
sort($filtre_promotions);
sort($filtre_dates);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation des comptes</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="page-liste page-offres page-portail">

<?php require_once "../includes/header_portail.php"; ?>

<main class="liste-main">
    <div class="hero-liste hero-comptes">
        <h1>Validation des comptes</h1>
    </div>

    <?php require_once "../includes/filtres_liste.php"; ?>

    <div class="tableau-entete tableau-comptes">
        <span>Etudiant</span>
        <span>Promotion</span>
        <span>Poste</span>
        <span>Date</span>
        <span>Statut</span>
    </div>

    <?php if (empty($utilisateurs)) : ?>
        <p class="liste-vide">Aucun compte à afficher.</p>
    <?php else : ?>
        <?php foreach ($utilisateurs as $u) : ?>
            <?php
            if ($u["etu_prenom"] || $u["etu_nom"]) {
                $nom_aff = trim(($u["etu_prenom"] ?? "") . " " . ($u["etu_nom"] ?? ""));
            } elseif ($u["ens_prenom"] || $u["ens_nom"]) {
                $nom_aff = trim(($u["ens_prenom"] ?? "") . " " . ($u["ens_nom"] ?? ""));
            } else {
                $nom_aff = $u["email"];
            }
            $promo = $u["promotion"] ?? "Aucune";
            $date = formater_date_fr($u["date_inscription"]);
            $statut_filtre = $u["compte_valide"] ? "valide" : "attente";
            $role_class = $u["role"] === "enseignant" ? "poste-enseignant" : "poste-etudiant";
            ?>
            <div class="liste-ligne" data-statut="<?= $statut_filtre ?>" data-promotion="<?= htmlspecialchars($promo) ?>" data-date="<?= htmlspecialchars($date) ?>">
                <div class="col-etudiant">
                    <div class="avatar-liste"></div>
                    <strong><?= htmlspecialchars($nom_aff) ?></strong>
                </div>
                <div class="col-promotion"><?= htmlspecialchars($promo) ?></div>
                <div class="col-poste <?= $role_class ?>">
                    <span class="poste-icone"></span>
                    <span><?= htmlspecialchars(libelle_role_compte($u["role"])) ?></span>
                </div>
                <div class="col-date"><?= htmlspecialchars($date) ?></div>
                <div class="col-statut">
                    <?php if (!$u["compte_valide"]) : ?>
                        <form method="POST" action="gerer_comptes.php" class="actions-inline">
                            <input type="hidden" name="utilisateur_id" value="<?= (int) $u["id"] ?>">
                            <input type="hidden" name="action" value="valider">
                            <button type="submit" class="btn-accepter">Accepter</button>
                        </form>
                        <form method="POST" action="gerer_comptes.php" class="actions-inline">
                            <input type="hidden" name="utilisateur_id" value="<?= (int) $u["id"] ?>">
                            <input type="hidden" name="action" value="refuser">
                            <button type="submit" class="btn-refuser">Refuser</button>
                        </form>
                    <?php else : ?>
                        <span class="statut-texte valide">Validé</span>
                        <button type="button" class="btn-voir" data-cible="detail-<?= (int) $u["id"] ?>">Voir</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($u["compte_valide"]) : ?>
            <div class="liste-detail" id="detail-<?= (int) $u["id"] ?>" hidden>
                <p><strong>Email :</strong> <?= htmlspecialchars($u["email"]) ?></p>
                <form method="POST" action="gerer_comptes.php" class="form-role-inline">
                    <input type="hidden" name="utilisateur_id" value="<?= (int) $u["id"] ?>">
                    <input type="hidden" name="action" value="changer_role">
                    <label>Rôle</label>
                    <select name="role">
                        <option value="etudiant" <?= $u["role"] === "etudiant" ? "selected" : "" ?>>Etudiant</option>
                        <option value="enseignant" <?= $u["role"] === "enseignant" ? "selected" : "" ?>>Enseignant</option>
                    </select>
                    <label>Sous-rôle</label>
                    <select name="sous_role">
                        <option value="">Aucun</option>
                        <option value="responsable_stage" <?= $u["sous_role"] === "responsable_stage" ? "selected" : "" ?>>Responsable des stages</option>
                        <option value="jury" <?= $u["sous_role"] === "jury" ? "selected" : "" ?>>Jury</option>
                        <option value="chef_departement" <?= $u["sous_role"] === "chef_departement" ? "selected" : "" ?>>Chef de département</option>
                    </select>
                    <button type="submit">Mettre à jour</button>
                </form>
                <?php if ($u["id"] !== $_SESSION["utilisateur_id"]) : ?>
                <form method="POST" action="gerer_comptes.php">
                    <input type="hidden" name="utilisateur_id" value="<?= (int) $u["id"] ?>">
                    <input type="hidden" name="action" value="refuser">
                    <button type="submit" class="btn-refuser">Supprimer le compte</button>
                </form>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<?php require_once "../includes/footer_portail.php"; ?>
<?php require_once "../includes/liste_scripts.php"; ?>

</body>
</html>
