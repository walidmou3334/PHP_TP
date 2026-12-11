<?php

session_start();

if (empty($_SESSION['pseudonyme'])) {
    header('Location: index.php');
    exit;
}

require_once 'config/database.php';

$pseudonyme = $_SESSION['pseudonyme'];

$stmt = $pdo->query(
    "SELECT * FROM (
        SELECT * FROM messages
        ORDER BY id DESC
        LIMIT 50
    ) AS derniers_messages
    ORDER BY id ASC"
);

$messages = $stmt->fetchAll();

$erreur = $_SESSION['erreur'] ?? '';

unset($_SESSION['erreur']);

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

    <title>HUSA Fan Chat - Discussion</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <header class="navbar">

        <a href="chat.php" class="brand">
            <i class="fa-solid fa-shield-halved"></i>
            HUSA<span>FAN CHAT</span>
        </a>

        <div class="nav-label">
            <i class="fa-solid fa-comments"></i>
            Communauté des supporters
        </div>

    </header>

    <main class="chat-container">

        <aside class="sidebar">

            <div class="sidebar-section">

                <h3>SALONS</h3>

                <a href="chat.php" class="channel active">
                    <i class="fa-solid fa-hashtag"></i>
                    Général
                </a>

            </div>

            <div class="sidebar-section">

                <h3>MON PROFIL</h3>

                <div class="profile">

                    <div class="avatar">
                        <?= e(mb_strtoupper(
                            mb_substr($pseudonyme, 0, 1)
                        )) ?>
                    </div>

                    <div>
                        <strong><?= e($pseudonyme) ?></strong>
                        <small>Supporter HUSA</small>
                    </div>

                </div>

            </div>

            <form method="POST" action="quitter.php">

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e($_SESSION['csrf']) ?>"
                >

                <button type="submit" class="logout-btn">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    Quitter le salon

                </button>

            </form>

        </aside>

        <section class="chat-panel">

            <div class="chat-header">

                <div>

                    <h2>
                        <i class="fa-solid fa-hashtag"></i>
                        Discussion générale
                    </h2>

                    <p>Le salon des supporters du Hassania</p>

                </div>

                <a href="chat.php" class="refresh-btn">

                    <i class="fa-solid fa-rotate-right"></i>

                    Actualiser

                </a>

            </div>

            <?php if ($erreur !== ''): ?>

                <div class="alert alert-danger">
                    <?= e($erreur) ?>
                </div>

            <?php endif; ?>

            <div class="messages">

                <?php if (empty($messages)): ?>

                    <div class="empty-chat">

                        <i class="fa-solid fa-comments"></i>

                        <h3>Aucun message</h3>

                        <p>Soyez le premier à lancer la discussion.</p>

                    </div>

                <?php endif; ?>

                <?php foreach ($messages as $message): ?>

                    <?php
                    $isMine = $message['pseudonyme'] === $pseudonyme;
                    ?>

                    <div class="message-row <?= $isMine ? 'mine' : '' ?>">

                        <div class="message-avatar">

                            <?= e(mb_strtoupper(
                                mb_substr(
                                    $message['pseudonyme'],
                                    0,
                                    1
                                )
                            )) ?>

                        </div>

                        <div class="message-content">

                            <div class="message-header">

                                <strong>

                                    <?= $isMine
                                        ? 'Vous'
                                        : e($message['pseudonyme']) ?>

                                </strong>

                                <span>

                                    <?= e(date(
                                        'd/m/Y H:i',
                                        strtotime($message['date_envoi'])
                                    )) ?>

                                </span>

                            </div>

                            <div class="message-bubble">

                                <?= nl2br(e($message['message'])) ?>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <form
                method="POST"
                action="envoyer.php"
                class="message-form"
            >

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e($_SESSION['csrf']) ?>"
                >

                <textarea
                    name="message"
                    placeholder="Écrire un message..."
                    aria-label="Votre message"
                    maxlength="1000"
                    rows="2"
                    required
                ></textarea>

                <button type="submit" class="send-btn">

                    <i class="fa-solid fa-paper-plane"></i>

                    Envoyer

                </button>

            </form>

            <div class="chat-footer">

                <?= count($messages) ?> message(s) affiché(s)

                <span>Maximum 50 messages récents</span>

            </div>

        </section>

    </main>

    <footer>
        HUSA Fan Chat — TP3 PHP & MySQL
    </footer>

</body>

</html>