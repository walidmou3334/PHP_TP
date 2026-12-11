<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$csrf = $_POST['csrf'] ?? '';

if (
    !is_string($csrf) ||
    empty($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $csrf)
) {
    http_response_code(403);
    exit('Requête invalide.');
}

unset(
    $_SESSION['pseudonyme'],
    $_SESSION['csrf'],
    $_SESSION['erreur']
);

session_regenerate_id(true);

header('Location: index.php');
exit;