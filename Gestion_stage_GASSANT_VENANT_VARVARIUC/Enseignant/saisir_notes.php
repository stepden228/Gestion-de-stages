<?php
require_once "../includes/session.php";
verifier_role("enseignant");
require_once "../includes/notes_permissions.php";
if (!peut_modifier_notes()) {
    header("Location: accueil.php");
    exit();
}
header("Location: notes_etudiants.php");
exit();
