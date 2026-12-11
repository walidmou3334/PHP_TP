<?php

session_start();

require_once 'config/database.php';

if (!empty($_SESSION['utilisateur_id'])) {
    header('Location: profil.php');
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$email = '';
$erreur = '';

$message = $_SESSION['message'] ?? '';

unset($_SESSION['message']);

function e($valeur)
{
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? trim($_POST['email'])
        : '';

    $password = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password']
        : '';

    $csrf = isset($_POST['csrf']) && is_string($_POST['csrf'])
        ? $_POST['csrf']
        : '';

    if (!hash_equals($_SESSION['csrf'], $csrf)) {

        $erreur = "Requête invalide.";

    } elseif ($email === '' || $password === '') {

        $erreur = "Tous les champs sont obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $erreur = "Adresse email invalide.";

    } elseif (
        strlen($password) > 72 ||
        strpos($password, "\0") !== false
    ) {

        $erreur = "Email ou mot de passe incorrect.";

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT * FROM utilisateurs WHERE email = ?"
            );

            $stmt->execute([$email]);

            $utilisateur = $stmt->fetch();

            if (
                $utilisateur &&
                password_verify(
                    $password,
                    $utilisateur['mot_de_passe']
                )
            ) {

                session_regenerate_id(true);

                $_SESSION['utilisateur_id'] =
                    $utilisateur['id'];

                $_SESSION['nom'] =
                    $utilisateur['nom'];

                $_SESSION['prenom'] =
                    $utilisateur['prenom'];

                $_SESSION['email'] =
                    $utilisateur['email'];

                $_SESSION['date_connexion'] = time();

                $_SESSION['csrf'] =
                    bin2hex(random_bytes(32));

                header('Location: profil.php');
                exit;

            } else {

                $erreur = "Email ou mot de passe incorrect.";
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $erreur = "Impossible de vous connecter.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Store - Connexion</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <header class="navbar">

        <a href="index.php" class="brand">

            <i class="fa-solid fa-shield-halved"></i>

            HUSA<span>STORE</span>

        </a>

        <div class="nav-label">

            <i class="fa-solid fa-lock"></i>

            Espace membre

        </div>

    </header>

    <main class="container">

        <section class="auth-card">

            <div class="card-header">

                <div class="header-icon">

                    <i class="fa-solid fa-user"></i>

                </div>

                <span class="eyebrow">
                    ESPACE SUPPORTER
                </span>

                <h1>Bienvenue !</h1>

                <p class="subtitle">
                    Connectez-vous à votre compte HUSA.
                </p>

            </div>

            <?php if ($message !== ''): ?>

                <div class="alert alert-success">

                    <i class="fa-solid fa-circle-check"></i>

                    <?= e($message) ?>

                </div>

            <?php endif; ?>

            <?php if ($erreur !== ''): ?>

                <div class="alert alert-danger">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?= e($erreur) ?>

                </div>

            <?php endif; ?>

            <form method="POST" action="index.php" novalidate>

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e($_SESSION['csrf']) ?>"
                >

                <div class="form-group">

                    <label for="email">
                        Adresse email
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="supporter@example.com"
                            value="<?= e($email) ?>"
                            autocomplete="email"
                            maxlength="150"
                            required
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label for="password">
                        Mot de passe
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Votre mot de passe"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                </div>

                <button type="submit" class="btn-primary">

                    <i class="fa-solid fa-right-to-bracket"></i>

                    Se connecter

                </button>

            </form>

            <div class="auth-footer">

                Pas encore de compte ?

                <a href="inscription.php">
                    S'inscrire
                </a>

            </div>

        </section>

        <footer>

            HUSA Member — TP5 PHP & MySQL

        </footer>

    </main>

</body>

</html>