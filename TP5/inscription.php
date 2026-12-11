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

$nom = '';
$prenom = '';
$email = '';
$erreurs = [];

function e($valeur)
{
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
}

function champ($nom)
{
    return isset($_POST[$nom]) && is_string($_POST[$nom])
        ? trim($_POST[$nom])
        : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = champ('nom');
    $prenom = champ('prenom');
    $email = champ('email');

    $password = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password']
        : '';

    $confirmation = isset($_POST['confirmation']) && is_string($_POST['confirmation'])
        ? $_POST['confirmation']
        : '';

    if (!hash_equals($_SESSION['csrf'], champ('csrf'))) {
        $erreurs['general'] = "Requête invalide.";
    }

    if ($nom === '') {
        $erreurs['nom'] = "Le nom est obligatoire.";
    } elseif (!preg_match("/^[\p{L} '-]{2,100}$/uD", $nom)) {
        $erreurs['nom'] = "Veuillez saisir un nom valide.";
    }

    if ($prenom === '') {
        $erreurs['prenom'] = "Le prénom est obligatoire.";
    } elseif (!preg_match("/^[\p{L} '-]{2,100}$/uD", $prenom)) {
        $erreurs['prenom'] = "Veuillez saisir un prénom valide.";
    }

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 150
    ) {
        $erreurs['email'] = "Veuillez saisir une adresse email valide.";
    }

    if (!preg_match(
        '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^\w\s])\S{8,72}$/D',
        $password
    )) {
        $erreurs['password'] =
            "Le mot de passe ne respecte pas les conditions.";
    }

    if ($confirmation === '' || $confirmation !== $password) {
        $erreurs['confirmation'] =
            "Les mots de passe ne correspondent pas.";
    }

    if (empty($erreurs)) {

        try {

            $stmt = $pdo->prepare(
                "SELECT id FROM utilisateurs WHERE email = ?"
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {

                $erreurs['email'] =
                    "Cette adresse email est déjà utilisée.";

            } else {

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
                    "INSERT INTO utilisateurs
                    (nom, prenom, email, mot_de_passe)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $nom,
                    $prenom,
                    $email,
                    $passwordHash
                ]);

                $_SESSION['message'] =
                    "Compte créé avec succès. Vous pouvez vous connecter.";

                header('Location: index.php');
                exit;
            }

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {

                $erreurs['email'] =
                    "Cette adresse email est déjà utilisée.";

            } else {

                error_log($e->getMessage());

                $erreurs['general'] =
                    "Impossible de créer votre compte.";
            }
        }
    }
}

function afficherErreur($erreurs, $champ)
{
    if (isset($erreurs[$champ])) {
        echo '<span class="error-message">'
            . e($erreurs[$champ])
            . '</span>';
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Store - Inscription</title>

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

            <i class="fa-solid fa-users"></i>

            Espace membre

        </div>

    </header>

    <main class="container">

        <section class="auth-card register-card">

            <div class="card-header">

                <div class="header-icon">

                    <i class="fa-solid fa-user-plus"></i>

                </div>

                <span class="eyebrow">
                    COMMUNAUTÉ HUSA
                </span>

                <h1>Créer un compte</h1>

                <p class="subtitle">
                    Rejoignez la communauté des supporters.
                </p>

            </div>

            <?php if (!empty($erreurs)): ?>

                <div class="alert alert-danger">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?= e(
                        $erreurs['general']
                        ?? 'Veuillez corriger les champs invalides.'
                    ) ?>

                </div>

            <?php endif; ?>

            <form method="POST"
                  action="inscription.php"
                  novalidate>

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e($_SESSION['csrf']) ?>"
                >

                <div class="form-grid">

                    <div class="form-group">

                        <label for="nom">Nom</label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                name="nom"
                                id="nom"
                                placeholder="Votre nom"
                                maxlength="100"
                                value="<?= e($nom) ?>"
                                required
                            >

                        </div>

                        <?php afficherErreur($erreurs, 'nom'); ?>

                    </div>

                    <div class="form-group">

                        <label for="prenom">Prénom</label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                name="prenom"
                                id="prenom"
                                placeholder="Votre prénom"
                                maxlength="100"
                                value="<?= e($prenom) ?>"
                                required
                            >

                        </div>

                        <?php afficherErreur($erreurs, 'prenom'); ?>

                    </div>

                    <div class="form-group full-width">

                        <label for="email">Adresse email</label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="supporter@example.com"
                                maxlength="150"
                                value="<?= e($email) ?>"
                                required
                            >

                        </div>

                        <?php afficherErreur($erreurs, 'email'); ?>

                    </div>

                    <div class="form-group full-width">

                        <label for="password">Mot de passe</label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Votre mot de passe"
                                autocomplete="new-password"
                                maxlength="72"
                                required
                            >

                        </div>

                        <?php afficherErreur($erreurs, 'password'); ?>

                    </div>

                    <div class="form-group full-width">

                        <label for="confirmation">
                            Confirmer le mot de passe
                        </label>

                        <div class="input-wrapper">

                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                name="confirmation"
                                id="confirmation"
                                placeholder="Confirmez votre mot de passe"
                                autocomplete="new-password"
                                maxlength="72"
                                required
                            >

                        </div>

                        <?php afficherErreur($erreurs, 'confirmation'); ?>

                    </div>

                </div>

                <div class="password-rules">

                    <h3>Conditions du mot de passe :</h3>

                    <p>
                        <i class="fa-solid fa-check"></i>
                        Entre 8 et 72 caractères ASCII
                    </p>

                    <p>
                        <i class="fa-solid fa-check"></i>
                        Une majuscule et une minuscule
                    </p>

                    <p>
                        <i class="fa-solid fa-check"></i>
                        Un chiffre
                    </p>

                    <p>
                        <i class="fa-solid fa-check"></i>
                        Un caractère spécial autre que _
                    </p>

                    <p>
                        <i class="fa-solid fa-check"></i>
                        Aucun espace
                    </p>

                </div>

                <button type="submit" class="btn-primary">

                    <i class="fa-solid fa-user-plus"></i>

                    Créer mon compte

                </button>

            </form>

            <div class="auth-footer">

                Vous avez déjà un compte ?

                <a href="index.php">Se connecter</a>

            </div>

        </section>

        <footer>

            HUSA Member — TP5 PHP & MySQL

        </footer>

    </main>

</body>

</html>