<?php

session_start();

$message = $_SESSION['message'] ?? '';
$type = $_SESSION['type'] ?? '';

$email = $_SESSION['email'] ?? '';

unset(
    $_SESSION['message'],
    $_SESSION['type'],
    $_SESSION['email']
);

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Store - CAPTCHA</title>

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

            Espace sécurisé

        </div>

    </header>

    <main class="container">

        <section class="captcha-card">

            <div class="card-header">

                <div class="security-icon">

                    <i class="fa-solid fa-shield-halved"></i>

                </div>

                <span class="eyebrow">
                    PROTECTION ANTI-ROBOT
                </span>

                <h1>Vérification de sécurité</h1>

                <p>
                    Confirmez que vous n'êtes pas un robot
                    pour continuer.
                </p>

            </div>

            <?php if ($message !== ''): ?>

                <div class="alert alert-<?= e($type) ?>">

                    <i class="fa-solid <?= $type === 'success'
                        ? 'fa-circle-check'
                        : 'fa-circle-exclamation' ?>"></i>

                    <?= e($message) ?>

                </div>

            <?php endif; ?>

            <form method="POST" action="verifier.php">

                <div class="form-group">

                    <label for="email">
                        Adresse email
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="supporter@example.com"
                            value="<?= e($email) ?>"
                            required
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label>
                        Code de vérification
                    </label>

                    <div class="captcha-wrapper">

                        <img
                            src="captcha.php"
                            id="captcha-image"
                            alt="Code CAPTCHA de vérification"
                            class="captcha-image"
                        >

                        <button
                            type="button"
                            class="refresh-btn"
                            onclick="refreshCaptcha()"
                            title="Générer un nouveau code"
                            aria-label="Générer un nouveau code"
                        >

                            <i class="fa-solid fa-rotate"></i>

                        </button>

                    </div>

                    <small class="help-text">

                        <i class="fa-solid fa-circle-info"></i>

                        Le code est sensible aux majuscules
                        et minuscules.

                    </small>

                </div>

                <div class="form-group">

                    <label for="captcha">
                        Saisissez le code affiché
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-key"></i>

                        <input
                            type="text"
                            id="captcha"
                            name="captcha"
                            placeholder="Code à 6 caractères"
                            maxlength="6"
                            minlength="6"
                            autocomplete="off"
                            autocapitalize="off"
                            spellcheck="false"
                            required
                        >

                    </div>

                </div>

                <button type="submit" class="submit-btn">

                    <i class="fa-solid fa-shield-halved"></i>

                    Vérifier et continuer

                </button>

            </form>

            <div class="card-footer">

                <i class="fa-solid fa-lock"></i>

                Vérification sécurisée par CAPTCHA

            </div>

        </section>

        <footer>

            HUSA Store — TP2 PHP & MySQL

        </footer>

    </main>

    <script>

        function refreshCaptcha() {

            const image = document.getElementById(
                'captcha-image'
            );

            image.src = 'captcha.php?t=' + Date.now();

            document.getElementById('captcha').value = '';

        }

    </script>

</body>

</html>