<?php
require_once "../includes/session.php";
verifier_role("admin");
header("Location: notes_etudiants.php");
exit();
