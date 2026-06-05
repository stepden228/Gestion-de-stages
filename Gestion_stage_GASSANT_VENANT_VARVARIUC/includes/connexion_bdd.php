<?php
$host = "localhost";
$base = "gestion_stages";
$user = "root";
$mdp = "";

$pdo = new PDO("mysql:host=$host;dbname=$base;charset=utf8", $user, $mdp);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
