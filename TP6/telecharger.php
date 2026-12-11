<?php

$nom = $_GET['fichier'] ?? '';
$mode = $_GET['mode'] ?? 'download';

if (
    !is_string($nom) ||
    !preg_match(
        '/^[a-f0-9]{32}\.(jpg|jpeg|png|webp|pdf)$/D',
        $nom
    )
) {
    http_response_code(400);
    exit('Nom de fichier invalide.');
}

$dossier = __DIR__ . '/uploads/';

$chemin = $dossier . $nom;

if (
    !is_file($chemin) ||
    !is_readable($chemin) ||
    is_link($chemin)
) {
    http_response_code(404);
    exit('Fichier introuvable.');
}

$extension = strtolower(
    pathinfo($nom, PATHINFO_EXTENSION)
);

$typesAutorises = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
    'pdf' => 'application/pdf'
];

$mime = $typesAutorises[$extension];

$finfo = finfo_open(FILEINFO_MIME_TYPE);

if ($finfo === false) {
    http_response_code(500);
    exit('Impossible de vérifier le fichier.');
}

$mimeReel = finfo_file($finfo, $chemin);

finfo_close($finfo);

if ($mimeReel !== $mime) {
    http_response_code(403);
    exit('Type de fichier non autorisé.');
}

$taille = filesize($chemin);

if ($taille === false) {
    http_response_code(500);
    exit('Impossible de lire le fichier.');
}

header('Content-Type: ' . $mime);

header('Content-Length: ' . $taille);

header('X-Content-Type-Options: nosniff');

if (
    $mode === 'preview' &&
    in_array(
        $extension,
        ['jpg', 'jpeg', 'png', 'webp'],
        true
    )
) {

    header(
        'Content-Disposition: inline; filename="' . $nom . '"'
    );

} else {

    header(
        'Content-Disposition: attachment; filename="' . $nom . '"'
    );
}

readfile($chemin);

exit;