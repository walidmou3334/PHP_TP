<?php

session_start();

if (!empty($_SESSION['pseudonyme'])) {
    header('Location: chat.php');
    exit;
}

$pseudonyme = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pseudonyme = isset($_POST['pseudonyme']) 
        && is_string($_POST['pseudonyme'])
        ? trim($_POST['pseudonyme'])
        : '';

    if ($pseudonyme === '') {

        $erreur = "Veuillez saisir un pseudonyme.";

    } elseif (mb_strlen($pseudonyme) < 3 || mb_strlen($pseudonyme) > 50) {

        $erreur = "Le pseudonyme doit contenir entre 3 et 50 caractères.";

    } else {

        session_regenerate_id(true);

        $_SESSION['pseudonyme'] = $pseudonyme;

        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        header('Location: chat.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Fan Chat - Connexion</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <header class="navbar">

        <a href="index.php" class="brand">

            <i class="fa-solid fa-shield-halved"></i>

            HUSA<span>FAN CHAT</span>

        </a>

        <div class="nav-label">

            <i class="fa-solid fa-comments"></i>

            Communauté des supporters

        </div>

    </header>

    <main class="login-container">

        <section class="login-card">

            <div class="login-icon">

                <i class="fa-solid fa-comments"></i>

            </div>

            <span class="eyebrow">
                COMMUNAUTÉ HUSA
            </span>

            <h1>Rejoindre le salon</h1>

            <p class="subtitle">
                Discutez avec les supporters du Hassania d'Agadir.
            </p>

            <?php if ($erreur !== ''): ?>

                <div class="alert alert-danger">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?= htmlspecialchars(
                        $erreur,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>

            <form method="POST" action="index.php">

                <div class="form-group">

                    <label for="pseudonyme">
                        Votre pseudonyme
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            name="pseudonyme"
                            id="pseudonyme"
                            placeholder="Ex : Supporter HUSA"
                            minlength="3"
                            maxlength="50"
                            value="<?= htmlspecialchars(
                                $pseudonyme,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            required
                        >

                    </div>

                </div>

                <button type="submit" class="btn btn-primary">

                    <i class="fa-solid fa-arrow-right-to-bracket"></i>

                    Rejoindre le chat

                </button>

            </form>

            <div class="login-footer">

                <i class="fa-solid fa-users"></i>

                Unis par la passion du Hassania.

            </div>

        </section>

        <footer>

            HUSA Fan Chat — TP3 PHP & MySQL

        </footer>

    </main>

</body>

</html>