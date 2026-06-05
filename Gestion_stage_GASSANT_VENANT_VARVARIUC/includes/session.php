<?php
session_start();

function verifier_connexion() {
    if (!isset($_SESSION["utilisateur_id"])) {
        header("Location: ../connexion.php");
        exit();
    }
}

function verifier_role($role_requis) {
    verifier_connexion();
    if ($_SESSION["role"] !== $role_requis) {
        header("Location: ../connexion.php");
        exit();
    }
}
