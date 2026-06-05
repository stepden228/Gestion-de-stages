<?php

function note_est_renseignee($note) {
    return $note !== null && $note !== "";
}

function note_type_affichee($note1, $note2) {
    $n1 = note_est_renseignee($note1) ? (float) $note1 : null;
    $n2 = note_est_renseignee($note2) ? (float) $note2 : null;

    if ($n1 !== null && $n2 !== null) {
        return number_format(($n1 + $n2) / 2, 1) . "/20";
    }
    if ($n1 !== null) {
        return number_format($n1, 1) . "/20 (jury 1)";
    }
    if ($n2 !== null) {
        return number_format($n2, 1) . "/20 (jury 2)";
    }
    return null;
}

function notes_affichees_etudiant($ligne) {
    $lignes = [];
    if (empty($ligne["soutenance_id"])) {
        return $lignes;
    }
    $date = formater_date_fr($ligne["date_soutenance"]);
    $note_oral = note_type_affichee($ligne["note_oral_jury1"], $ligne["note_oral_jury2"]);
    $note_rapport = note_type_affichee($ligne["note_rapport_jury1"], $ligne["note_rapport_jury2"]);

    if ($note_oral !== null) {
        $lignes[] = [
            "titre" => "Soutenance",
            "date" => $date,
            "note" => $note_oral
        ];
    }
    if ($note_rapport !== null) {
        $lignes[] = [
            "titre" => "Rapport de stage",
            "date" => $date,
            "note" => $note_rapport
        ];
    }
    return $lignes;
}

function ligne_notes_depuis_soutenance($etudiant, $soutenance) {
    return [
        "nom" => $etudiant["nom"] ?? "",
        "prenom" => $etudiant["prenom"] ?? "",
        "annee" => $etudiant["annee"] ?? "",
        "soutenance_id" => $soutenance["id"],
        "date_soutenance" => $soutenance["date_soutenance"],
        "note_rapport_jury1" => $soutenance["note_rapport_jury1"],
        "note_rapport_jury2" => $soutenance["note_rapport_jury2"],
        "note_oral_jury1" => $soutenance["note_oral_jury1"],
        "note_oral_jury2" => $soutenance["note_oral_jury2"]
    ];
}

function traiter_saisie_notes($pdo, $enseignant = null) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["soutenance_id"])) {
        return null;
    }
    exiger_modification_notes();

    $soutenance_id = (int) $_POST["soutenance_id"];
    $note_rapport = $_POST["note_rapport"];
    $note_oral = $_POST["note_oral"];

    $req = $pdo->prepare("SELECT * FROM soutenance WHERE id = ?");
    $req->execute([$soutenance_id]);
    $soutenance = $req->fetch(PDO::FETCH_ASSOC);
    if (!$soutenance) {
        return null;
    }

    $enseignant_id = $enseignant ? $enseignant["id"] : null;
    if (!peut_modifier_soutenance($soutenance, $enseignant_id)) {
        return null;
    }

    if ($_SESSION["role"] === "admin" || ($_SESSION["sous_role"] ?? "") === "chef_departement") {
        $jury = $_POST["jury"] ?? "1";
        if ($jury === "1") {
            $req = $pdo->prepare("UPDATE soutenance SET note_rapport_jury1 = ?, note_oral_jury1 = ? WHERE id = ?");
        } else {
            $req = $pdo->prepare("UPDATE soutenance SET note_rapport_jury2 = ?, note_oral_jury2 = ? WHERE id = ?");
        }
    } elseif (($soutenance["jury1_id"] ?? null) == $enseignant_id) {
        $req = $pdo->prepare("UPDATE soutenance SET note_rapport_jury1 = ?, note_oral_jury1 = ? WHERE id = ?");
    } else {
        $req = $pdo->prepare("UPDATE soutenance SET note_rapport_jury2 = ?, note_oral_jury2 = ? WHERE id = ?");
    }

    $req->execute([$note_rapport, $note_oral, $soutenance_id]);
    return true;
}
