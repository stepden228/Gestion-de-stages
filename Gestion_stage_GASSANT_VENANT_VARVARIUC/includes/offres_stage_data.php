<?php

function charger_offres_stage($pdo, $role) {
    if ($role === "etudiant") {
        $req = $pdo->prepare("SELECT e.annee FROM etudiant e WHERE e.utilisateur_id = ?");
        $req->execute([$_SESSION["utilisateur_id"]]);
        $etudiant = $req->fetch(PDO::FETCH_ASSOC);
        $annee = $etudiant["annee"] ?? null;

        if ($annee) {
            $req = $pdo->prepare("SELECT o.*, en.nom AS enseignant_nom, en.prenom AS enseignant_prenom FROM offre_stage o JOIN enseignant en ON o.enseignant_id = en.id WHERE o.annee_concernee = ? ORDER BY o.date_creation DESC");
            $req->execute([$annee]);
        } else {
            $req = $pdo->query("SELECT o.*, en.nom AS enseignant_nom, en.prenom AS enseignant_prenom FROM offre_stage o JOIN enseignant en ON o.enseignant_id = en.id ORDER BY o.date_creation DESC");
        }
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    $req = $pdo->query("SELECT o.*, en.nom AS enseignant_nom, en.prenom AS enseignant_prenom FROM offre_stage o JOIN enseignant en ON o.enseignant_id = en.id ORDER BY o.date_creation DESC");
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function formater_date_offre($date) {
    return formater_date_fr($date);
}

function formater_date_fr($date) {
    if (!$date) {
        return "";
    }
    $t = strtotime($date);
    if ($t === false) {
        return "";
    }
    return date("d/m/Y", $t);
}

function libelle_statut_demande($statut) {
    if ($statut === "validee") {
        return "Validée";
    }
    if ($statut === "refusee") {
        return "Non validée";
    }
    return "En attente";
}

function libelle_role_compte($role) {
    if ($role === "etudiant") {
        return "Etudiant";
    }
    if ($role === "enseignant") {
        return "Enseignant";
    }
    return "Admin";
}
