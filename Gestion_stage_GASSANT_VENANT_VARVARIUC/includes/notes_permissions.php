<?php

function peut_voir_notes_etudiants() {
    return isset($_SESSION["role"]) && $_SESSION["role"] !== "etudiant";
}

function peut_modifier_notes() {
    if (!isset($_SESSION["role"])) {
        return false;
    }
    if ($_SESSION["role"] === "admin") {
        return true;
    }
    if ($_SESSION["role"] === "enseignant") {
        $sous_role = $_SESSION["sous_role"] ?? "";
        return $sous_role === "jury" || $sous_role === "chef_departement";
    }
    return false;
}

function peut_modifier_soutenance($soutenance, $enseignant_id = null) {
    if (!peut_modifier_notes() || !$soutenance) {
        return false;
    }
    if ($_SESSION["role"] === "admin") {
        return true;
    }
    $sous_role = $_SESSION["sous_role"] ?? "";
    if ($sous_role === "chef_departement") {
        return true;
    }
    if ($sous_role === "jury" && $enseignant_id) {
        return $soutenance["jury1_id"] == $enseignant_id || $soutenance["jury2_id"] == $enseignant_id;
    }
    return false;
}

function exiger_acces_notes_etudiants() {
    if (!peut_voir_notes_etudiants()) {
        header("Location: accueil.php");
        exit();
    }
}

function exiger_modification_notes() {
    if (!peut_modifier_notes()) {
        header("Location: notes_etudiants.php");
        exit();
    }
}
