<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Gestion des stages MMI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.php"><img src="logo.png" alt="Université Gustave Eiffel"></a>
</header>

<main>
    <div class="page-split">
        <div>
            <h1>Connexion</h1>

            <?php
            session_start();
            if (isset($_SESSION["utilisateur_id"])) {
                header("Location: " . $_SESSION["role"] . "/accueil.php");
                exit();
            }

            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                require_once "includes/connexion_bdd.php";

                $email = trim($_POST["email"]);
                $mdp = $_POST["mot_de_passe"];

                $req = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
                $req->execute([$email]);
                $utilisateur = $req->fetch(PDO::FETCH_ASSOC);

                if ($utilisateur && password_verify($mdp, $utilisateur["mot_de_passe"])) {
                    if ($utilisateur["compte_valide"] == 0) {
                        $erreur = "Votre compte n'est pas encore validé par un administrateur.";
                    } else {
                        $_SESSION["utilisateur_id"] = $utilisateur["id"];
                        $_SESSION["role"] = $utilisateur["role"];
                        $_SESSION["sous_role"] = $utilisateur["sous_role"];

                        if ($utilisateur["role"] === "etudiant") {
                            header("Location: Etudiant/accueil.php");
                        } elseif ($utilisateur["role"] === "enseignant") {
                            header("Location: Enseignant/accueil.php");
                        } else {
                            header("Location: Admin/accueil.php");
                        }
                        exit();
                    }
                } else {
                    $erreur = "Email ou mot de passe incorrect.";
                }
            }
            ?>

            <?php if (isset($erreur)) : ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <form method="POST" action="connexion.php">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required>

                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>

                <input type="submit" value="Se connecter">
            </form>

            <p class="form-lien"><a class="lien" href="inscription.php">Pas encore de compte ? S'inscrire</a></p>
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
