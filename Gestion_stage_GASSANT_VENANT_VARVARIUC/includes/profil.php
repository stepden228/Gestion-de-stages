<?php

function recuperer_etudiant($pdo) {
    $req = $pdo->prepare("SELECT * FROM etudiant WHERE utilisateur_id = ?");
    $req->execute([$_SESSION["utilisateur_id"]]);
    return $req->fetch(PDO::FETCH_ASSOC);
}

function recuperer_enseignant($pdo) {
    $req = $pdo->prepare("SELECT * FROM enseignant WHERE utilisateur_id = ?");
    $req->execute([$_SESSION["utilisateur_id"]]);
    return $req->fetch(PDO::FETCH_ASSOC);
}

function exiger_profil_etudiant($pdo) {
    $etudiant = recuperer_etudiant($pdo);
    if (!$etudiant) {
        $page = basename($_SERVER["PHP_SELF"]);
        header("Location: profil.php?profil_requis=1&retour=" . urlencode($page));
        exit();
    }
    return $etudiant;
}

function exiger_profil_enseignant($pdo) {
    $enseignant = recuperer_enseignant($pdo);
    if (!$enseignant) {
        $page = basename($_SERVER["PHP_SELF"]);
        header("Location: profil.php?profil_requis=1&retour=" . urlencode($page));
        exit();
    }
    return $enseignant;
}



function page_retour_valide() {
    $retour = $_GET["retour"] ?? $_POST["retour"] ?? null;
    if ($retour && preg_match('/^[a-z_]+\.php$/', $retour)) {
        return $retour;
    }
    return null;
}

function lien_enseignant($page, $enseignant) {
    if ($enseignant) {
        return $page;
    }
    return "profil.php?profil_requis=1&retour=" . urlencode($page);
}

function actualiser_session_utilisateur($pdo) {
    $req = $pdo->prepare("SELECT sous_role FROM utilisateur WHERE id = ?");
    $req->execute([$_SESSION["utilisateur_id"]]);
    $utilisateur = $req->fetch(PDO::FETCH_ASSOC);
    if ($utilisateur) {
        $_SESSION["sous_role"] = $utilisateur["sous_role"];
    }
}
