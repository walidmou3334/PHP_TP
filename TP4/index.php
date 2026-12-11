<?php

$nom = '';
$prenom = '';
$email = '';
$telephone = '';
$ville = '';
$conditions = false;

$erreurs = [];
$succes = false;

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
    $telephone = champ('telephone');
    $ville = champ('ville');

    $password = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password']
        : '';

    $confirmation = isset($_POST['confirmation']) && is_string($_POST['confirmation'])
        ? $_POST['confirmation']
        : '';

    $conditions = isset($_POST['conditions'])
        && $_POST['conditions'] === '1';

    if ($nom === '') {
        $erreurs['nom'] = "Le nom est obligatoire.";
    } elseif (!preg_match("/^[\p{L} '-]{2,50}$/uD", $nom)) {
        $erreurs['nom'] = "Le nom doit contenir entre 2 et 50 caractères valides.";
    }

    if ($prenom === '') {
        $erreurs['prenom'] = "Le prénom est obligatoire.";
    } elseif (!preg_match("/^[\p{L} '-]{2,50}$/uD", $prenom)) {
        $erreurs['prenom'] = "Le prénom doit contenir entre 2 et 50 caractères valides.";
    }

    if ($email === '') {
        $erreurs['email'] = "L'adresse email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "L'adresse email est invalide.";
    }

    if ($telephone === '') {
        $erreurs['telephone'] = "Le téléphone est obligatoire.";
    } elseif (!preg_match('/^0[67][0-9]{8}$/D', $telephone)) {
        $erreurs['telephone'] = "Saisissez un numéro marocain valide.";
    }

    if ($ville === '') {
        $erreurs['ville'] = "La ville est obligatoire.";
    } elseif (!preg_match("/^[\p{L} '-]{2,60}$/uD", $ville)) {
        $erreurs['ville'] = "Veuillez saisir une ville valide.";
    }

    if ($password === '') {
        $erreurs['password'] = "Le mot de passe est obligatoire.";
    } elseif (!preg_match(
        '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^\w\s])\S{8,128}$/D',
        $password
    )) {
        $erreurs['password'] = "Le mot de passe ne respecte pas les conditions de sécurité.";
    }

    if ($confirmation === '') {
        $erreurs['confirmation'] = "Veuillez confirmer le mot de passe.";
    } elseif ($confirmation !== $password) {
        $erreurs['confirmation'] = "Les mots de passe ne correspondent pas.";
    }

    if (!$conditions) {
        $erreurs['conditions'] = "Vous devez accepter les conditions.";
    }

    if (empty($erreurs)) {
        $succes = true;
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

            <i class="fa-solid fa-user-plus"></i>

            Espace supporter

        </div>

    </header>

    <main class="container">

        <?php if ($succes): ?>

            <section class="registration-card success-card">

                <div class="success-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <h1>Formulaire validé !</h1>

                <p class="subtitle">

                    Bienvenue dans la communauté HUSA,
                    <?= e($prenom) ?>.

                </p>

                <div class="summary">

                    <h2>Récapitulatif des informations</h2>

                    <div class="summary-row">
                        <span>Nom</span>
                        <strong><?= e($nom) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Prénom</span>
                        <strong><?= e($prenom) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Email</span>
                        <strong><?= e($email) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Téléphone</span>
                        <strong><?= e($telephone) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Ville</span>
                        <strong><?= e($ville) ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Mot de passe</span>
                        <strong>Validé</strong>
                    </div>

                    <div class="summary-row">
                        <span>Conditions</span>
                        <strong>Acceptées</strong>
                    </div>

                </div>

                <a href="index.php" class="btn-primary">

                    <i class="fa-solid fa-arrow-left"></i>

                    Nouvelle inscription

                </a>

            </section>

        <?php else: ?>

            <section class="registration-card">

                <div class="card-header">

                    <div class="header-icon">

                        <i class="fa-solid fa-user-plus"></i>

                    </div>

                    <span class="eyebrow">
                        REJOIGNEZ LA COMMUNAUTÉ
                    </span>

                    <h1>Créer un compte</h1>

                    <p class="subtitle">

                        Devenez membre de la communauté HUSA.

                    </p>

                </div>

                <?php if (!empty($erreurs)): ?>

                    <div class="alert alert-danger">

                        <i class="fa-solid fa-circle-exclamation"></i>

                        Veuillez corriger les champs invalides.

                    </div>

                <?php endif; ?>

                <form method="POST" action="index.php" novalidate>

                    <div class="form-grid">

                        <div class="form-group">

                            <label for="nom">
                                Nom *
                            </label>

                            <div class="input-wrapper <?= isset($erreurs['nom']) ? 'invalid' : '' ?>">

                                <i class="fa-solid fa-user"></i>

                                <input
                                    type="text"
                                    name="nom"
                                    id="nom"
                                    placeholder="Votre nom"
                                    maxlength="50"
                                    value="<?= e($nom) ?>"
                                    required
                                >

                            </div>

                            <?php afficherErreur($erreurs, 'nom'); ?>

                        </div>

                        <div class="form-group">

                            <label for="prenom">
                                Prénom *
                            </label>

                            <div class="input-wrapper <?= isset($erreurs['prenom']) ? 'invalid' : '' ?>">

                                <i class="fa-solid fa-user"></i>

                                <input
                                    type="text"
                                    name="prenom"
                                    id="prenom"
                                    placeholder="Votre prénom"
                                    maxlength="50"
                                    value="<?= e($prenom) ?>"
                                    required
                                >

                            </div>

                            <?php afficherErreur($erreurs, 'prenom'); ?>

                        </div>

                        <div class="form-group full-width">

                            <label for="email">
                                Adresse email *
                            </label>

                            <div class="input-wrapper <?= isset($erreurs['email']) ? 'invalid' : '' ?>">

                                <i class="fa-solid fa-envelope"></i>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    placeholder="supporter@example.com"
                                    value="<?= e($email) ?>"
                                    required
                                >

                            </div>

                            <?php afficherErreur($erreurs, 'email'); ?>

                        </div>

                        <div class="form-group">

                            <label for="telephone">
                                Téléphone *
                            </label>

                            <div class="input-wrapper <?= isset($erreurs['telephone']) ? 'invalid' : '' ?>">

                                <i class="fa-solid fa-phone"></i>

                                <input
                                    type="tel"
                                    name="telephone"
                                    id="telephone"
                                    placeholder="0612345678"
                                    maxlength="10"
                                    value="<?= e($telephone) ?>"
                                    required
                                >

                            </div>

                            <?php afficherErreur($erreurs, 'telephone'); ?>

                        </div>

                        <div class="form-group">

                            <label for="ville">
                                Ville *
                            </label>

                            <div class="input-wrapper <?= isset($erreurs['ville']) ? 'invalid' : '' ?>">

                                <i class="fa-solid fa-location-dot"></i>

                                <input
                                    type="text"
                                    name="ville"
                                    id="ville"
                                    placeholder="Agadir"
                                    maxlength="60"
                                    value="<?= e($ville) ?>"
                                    required
                                >

                            </div>

                            <?php afficherErreur($erreurs, 'ville'); ?>

                        </div>

                        <div class="form-group full-width">

                            <label for="password">
                                Mot de passe *
                            </label>

                            <div class="input-wrapper <?= isset($erreurs['password']) ? 'invalid' : '' ?>">

                                <i class="fa-solid fa-lock"></i>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Votre mot de passe"
                                    autocomplete="new-password"
                                    maxlength="128"
                                    required
                                >

                            </div>

                            <?php afficherErreur($erreurs, 'password'); ?>

                        </div>

                        <div class="form-group full-width">

                            <label for="confirmation">
                                Confirmer le mot de passe *
                            </label>

                            <div class="input-wrapper <?= isset($erreurs['confirmation']) ? 'invalid' : '' ?>">

                                <i class="fa-solid fa-lock"></i>

                                <input
                                    type="password"
                                    name="confirmation"
                                    id="confirmation"
                                    placeholder="Confirmez votre mot de passe"
                                    autocomplete="new-password"
                                    maxlength="128"
                                    required
                                >

                            </div>

                            <?php afficherErreur($erreurs, 'confirmation'); ?>

                        </div>

                    </div>

                    <div class="password-rules">

                        <h3>Le mot de passe doit contenir :</h3>

                        <p>
                            <i class="fa-solid fa-check"></i>
                            Entre 8 et 128 caractères
                        </p>

                        <p>
                            <i class="fa-solid fa-check"></i>
                            Une lettre majuscule
                        </p>

                        <p>
                            <i class="fa-solid fa-check"></i>
                            Une lettre minuscule
                        </p>

                        <p>
                            <i class="fa-solid fa-check"></i>
                            Un chiffre
                        </p>

                        <p>
                            <i class="fa-solid fa-check"></i>
                            Un caractère spécial
                        </p>

                        <p>
                            <i class="fa-solid fa-check"></i>
                            Aucun espace
                        </p>

                    </div>

                    <div class="conditions">

                        <label>

                            <input
                                type="checkbox"
                                name="conditions"
                                value="1"
                                <?= $conditions ? 'checked' : '' ?>
                            >

                            J'accepte les conditions d'utilisation.

                        </label>

                        <?php afficherErreur($erreurs, 'conditions'); ?>

                    </div>

                    <button type="submit" class="btn-primary">

                        <i class="fa-solid fa-user-plus"></i>

                        Créer mon compte

                    </button>

                </form>

            </section>

        <?php endif; ?>

        <footer>

            HUSA Registration — TP4 PHP & MySQL

        </footer>

    </main>

</body>

</html>