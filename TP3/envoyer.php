<?php

session_start();

if (empty($_SESSION['pseudonyme'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: chat.php');
    exit;
}

require_once 'config/database.php';

$csrf = $_POST['csrf'] ?? '';

if (
    !is_string($csrf) ||
    empty($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $csrf)
) {
    http_response_code(403);
    exit('Requête invalide.');
}

$pseudonyme = $_SESSION['pseudonyme'];

$message = isset($_POST['message']) && is_string($_POST['message'])
    ? trim($_POST['message'])
    : '';

if ($message === '') {

    $_SESSION['erreur'] = "Veuillez saisir un message.";

} elseif (mb_strlen($message) > 1000) {

    $_SESSION['erreur'] = "Le message ne doit pas dépasser 1000 caractères.";

} else {

    try {

        $sql = "INSERT INTO messages (pseudonyme, message)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $pseudonyme,
            $message
        ]);

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $_SESSION['erreur'] = "Impossible d'envoyer le message.";
    }
}

header('Location: chat.php');
exit;