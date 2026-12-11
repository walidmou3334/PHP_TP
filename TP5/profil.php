<?php

session_start();

if (empty($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit;
}

header('Cache-Control: no-store, no-cache, must-revalidate');

require_once 'config/database.php';

$stmt = $pdo->prepare(
    "SELECT id, nom, prenom, email, date_inscription
     FROM utilisateurs
     WHERE id = ?"
);

$stmt->execute([
    $_SESSION['utilisateur_id']
]);

$utilisateur = $stmt->fetch();

if (!$utilisateur) {
    session_unset();
    session_destroy();

    header('Location: index.php');
    exit;
}

function e($valeur)
{
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
}

$initiales = mb_strtoupper(
    mb_substr($utilisateur['prenom'], 0, 1) .
    mb_substr($utilisateur['nom'], 0, 1)
);

$nomComplet = $utilisateur['prenom']
    . ' '
    . $utilisateur['nom'];

$dateInscription = date(
    'd/m/Y',
    strtotime($utilisateur['date_inscription'])
);

$dateConnexion = date(
    'd/m/Y à H:i',
    $_SESSION['date_connexion']
);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Store - Mon profil</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

    <header class="navbar">

        <a href="profil.php" class="brand">

            <i class="fa-solid fa-shield-halved"></i>

            HUSA<span>STORE</span>

        </a>

        <div class="nav-label">

            <i class="fa-solid fa-user-circle"></i>

            <?= e($utilisateur['prenom']) ?>

        </div>

    </header>

    <main class="profile-container">

        <section class="welcome-banner">

            <div>

                <span class="welcome-label">
                    ESPACE MEMBRE
                </span>

                <h1>
                    Bienvenue, <?= e($utilisateur['prenom']) ?> !
                </h1>

                <p>
                    Heureux de vous retrouver dans la communauté HUSA.
                </p>

            </div>

            <div class="welcome-icon">

                <i class="fa-solid fa-shield-halved"></i>

            </div>

        </section>

        <section class="profile-grid">

            <div class="profile-card">

                <div class="profile-header">

                    <div class="avatar">

                        <?= e($initiales) ?>

                    </div>

                    <h2><?= e($nomComplet) ?></h2>

                    <p>Membre HUSA</p>

                    <span class="status-badge">

                        <i class="fa-solid fa-circle"></i>

                        Session active

                    </span>

                </div>

                <div class="profile-actions">

                    <form method="POST"
                          action="deconnexion.php">

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= e($_SESSION['csrf']) ?>"
                        >

                        <button
                            type="submit"
                            class="logout-btn"
                        >

                            <i class="fa-solid fa-right-from-bracket"></i>

                            Se déconnecter

                        </button>

                    </form>

                </div>

            </div>

            <div class="information-card">

                <div class="card-title">

                    <i class="fa-solid fa-id-card"></i>

                    <h2>Informations personnelles</h2>

                </div>

                <div class="info-list">

                    <div class="info-row">

                        <div class="info-icon">

                            <i class="fa-solid fa-fingerprint"></i>

                        </div>

                        <div>

                            <span>Identifiant membre</span>

                            <strong>
                                #<?= e($utilisateur['id']) ?>
                            </strong>

                        </div>

                    </div>

                    <div class="info-row">

                        <div class="info-icon">

                            <i class="fa-solid fa-user"></i>

                        </div>

                        <div>

                            <span>Nom complet</span>

                            <strong><?= e($nomComplet) ?></strong>

                        </div>

                    </div>

                    <div class="info-row">

                        <div class="info-icon">

                            <i class="fa-solid fa-envelope"></i>

                        </div>

                        <div>

                            <span>Adresse email</span>

                            <strong>
                                <?= e($utilisateur['email']) ?>
                            </strong>

                        </div>

                    </div>

                    <div class="info-row">

                        <div class="info-icon">

                            <i class="fa-solid fa-calendar-days"></i>

                        </div>

                        <div>

                            <span>Date d'inscription</span>

                            <strong>
                                <?= e($dateInscription) ?>
                            </strong>

                        </div>

                    </div>

                    <div class="info-row">

                        <div class="info-icon">

                            <i class="fa-solid fa-clock"></i>

                        </div>

                        <div>

                            <span>Date de connexion</span>

                            <strong>
                                <?= e($dateConnexion) ?>
                            </strong>

                        </div>

                    </div>

                    <div class="info-row">

                        <div class="info-icon">

                            <i class="fa-solid fa-shield-halved"></i>

                        </div>

                        <div>

                            <span>Statut du compte</span>

                            <strong class="active-text">
                                Membre connecté
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <section class="security-card">

            <div class="security-icon">

                <i class="fa-solid fa-lock"></i>

            </div>

            <div>

                <h3>Votre espace est sécurisé</h3>

                <p>
                    Cette page est accessible uniquement
                    aux utilisateurs authentifiés.
                </p>

            </div>

        </section>

        <footer>

            HUSA Member — TP5 PHP & MySQL

        </footer>

    </main>

</body>

</html>