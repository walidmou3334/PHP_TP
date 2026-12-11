<?php

session_start();

function rediriger($message, $type = 'error')
{
    $_SESSION['message'] = $message;
    $_SESSION['type'] = $type;

    header('Location: index.php');
    exit;
}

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
    rediriger('Requête invalide.');
}

$nom = $_POST['fichier'] ?? '';

if (
    !is_string($nom) ||
    !preg_match(
        '/^[a-f0-9]{32}\.(jpg|jpeg|png|webp|pdf)$/D',
        $nom
    )
) {
    rediriger('Nom de fichier invalide.');
}

$dossier = __DIR__ . '/uploads/';

$chemin = $dossier . $nom;

if (!is_file($chemin) || is_link($chemin)) {
    rediriger('Le fichier est introuvable.');
}

if (!@unlink($chemin)) {
    rediriger('Impossible de supprimer le fichier.');
}

rediriger(
    'Le fichier a été supprimé avec succès.',
    'success'
);