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

if (!isset($_FILES['fichier'])) {
    rediriger('Veuillez sélectionner un fichier.');
}

$fichier = $_FILES['fichier'];

if (
    !isset(
        $fichier['error'],
        $fichier['name'],
        $fichier['tmp_name'],
        $fichier['size']
    ) ||
    !is_int($fichier['error']) ||
    !is_string($fichier['name']) ||
    !is_string($fichier['tmp_name']) ||
    !is_int($fichier['size'])
) {
    rediriger('Fichier invalide.');
}

switch ($fichier['error']) {

    case UPLOAD_ERR_OK:
        break;

    case UPLOAD_ERR_INI_SIZE:
    case UPLOAD_ERR_FORM_SIZE:
        rediriger('Le fichier dépasse la taille maximale.');

    case UPLOAD_ERR_PARTIAL:
        rediriger('Le fichier a été partiellement envoyé.');

    case UPLOAD_ERR_NO_FILE:
        rediriger('Aucun fichier sélectionné.');

    case UPLOAD_ERR_NO_TMP_DIR:
        rediriger('Le dossier temporaire est introuvable.');

    case UPLOAD_ERR_CANT_WRITE:
        rediriger('Impossible d’enregistrer le fichier.');

    case UPLOAD_ERR_EXTENSION:
        rediriger('Upload interrompu par une extension PHP.');

    default:
        rediriger('Une erreur est survenue pendant l’upload.');
}

$tailleMax = 2 * 1024 * 1024;

if ($fichier['size'] <= 0) {
    rediriger('Le fichier est vide.');
}

if ($fichier['size'] > $tailleMax) {
    rediriger('La taille maximale autorisée est de 2 Mo.');
}

if (!is_uploaded_file($fichier['tmp_name'])) {
    rediriger('Le fichier envoyé est invalide.');
}

$typesAutorises = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
    'pdf' => 'application/pdf'
];

$extension = strtolower(
    pathinfo($fichier['name'], PATHINFO_EXTENSION)
);

if (!array_key_exists($extension, $typesAutorises)) {
    rediriger('Extension non autorisée.');
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);

if ($finfo === false) {
    rediriger('Impossible de vérifier le type du fichier.');
}

$mime = finfo_file(
    $finfo,
    $fichier['tmp_name']
);

finfo_close($finfo);

if ($mime !== $typesAutorises[$extension]) {
    rediriger('Le contenu du fichier ne correspond pas à son extension.');
}

if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {

    if (@getimagesize($fichier['tmp_name']) === false) {
        rediriger('Le fichier image est invalide.');
    }
}

$dossier = __DIR__ . '/uploads/';

if (!is_dir($dossier) || !is_writable($dossier)) {
    rediriger('Le dossier de stockage est inaccessible.');
}

do {

    $nomUnique = bin2hex(random_bytes(16))
        . '.'
        . $extension;

    $destination = $dossier . $nomUnique;

} while (file_exists($destination));

if (!move_uploaded_file(
    $fichier['tmp_name'],
    $destination
)) {
    rediriger('Impossible de sauvegarder le fichier.');
}

rediriger(
    'Le fichier a été importé avec succès.',
    'success'
);