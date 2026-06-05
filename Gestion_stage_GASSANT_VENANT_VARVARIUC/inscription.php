<?php
session_start();
if (isset($_SESSION["utilisateur_id"])) {
    header("Location: " . $_SESSION["role"] . "/accueil.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once "includes/connexion_bdd.php";

    $email = trim($_POST["email"]);
    $mdp = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    try {
        $req = $pdo->prepare("INSERT INTO utilisateur (email, mot_de_passe, role, compte_valide) VALUES (?, ?, ?, 0)");
        $req->execute([$email, $mdp, $role]);
        $succes = "Votre compte a été créé. Un administrateur doit le valider avant que vous puissiez vous connecter.";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $erreur = "Cette adresse e-mail est déjà utilisée.";
        } else {
            $erreur = "Erreur lors de la création du compte.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Gestion des stages MMI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.php"><img src="logo.png" alt="Université Gustave Eiffel"></a>
</header>

<main>
    <div class="page-split">
        <div>
            <h1>Créer un compte</h1>

            <?php if (isset($erreur)) : ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <?php if (isset($succes)) : ?>
                <p class="succes"><?= htmlspecialchars($succes) ?></p>
                <p><a class="lien" href="connexion.php">Retour à la connexion</a></p>
            <?php else : ?>

            <form method="POST" action="inscription.php">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required>

                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>

                <label for="role">Rôle</label>
                <select id="role" name="role" required>
                    <option value="">Choisir</option>
                    <option value="etudiant">Étudiant</option>
                    <option value="enseignant">Enseignant</option>
                </select>

                <input type="submit" value="Créer mon compte">
            </form>

            <p class="form-lien"><a class="lien" href="connexion.php">Déjà un compte ? Se connecter</a></p>

            <?php endif; ?>
        </div>

        <div class="page-split-deco">
            <img src="logo.png" alt="">
        </div>
    </div>
</main>

<footer>
    <img src="logo.png" alt="Université Gustave Eiffel">
</footer>

</body>
</html>
