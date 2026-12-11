<?php

session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['message'] ?? '';
$type = $_SESSION['type'] ?? '';

unset($_SESSION['message'], $_SESSION['type']);

$dossier = __DIR__ . '/uploads/';

$extensionsImages = [
    'jpg',
    'jpeg',
    'png',
    'webp'
];

$fichiers = [];
$nombreImages = 0;
$nombreDocuments = 0;
$tailleTotale = 0;

function e($valeur)
{
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
}

function formaterTaille($taille)
{
    if ($taille >= 1048576) {
        return round($taille / 1048576, 2) . ' Mo';
    }

    if ($taille >= 1024) {
        return round($taille / 1024, 2) . ' Ko';
    }

    return $taille . ' octets';
}

if (is_dir($dossier) && is_readable($dossier)) {

    foreach (scandir($dossier) as $nom) {

        if (!preg_match(
            '/^[a-f0-9]{32}\.(jpg|jpeg|png|webp|pdf)$/D',
            $nom
        )) {
            continue;
        }

        $chemin = $dossier . $nom;

        if (!is_file($chemin) || is_link($chemin)) {
            continue;
        }

        $extension = strtolower(
            pathinfo($nom, PATHINFO_EXTENSION)
        );

        $estImage = in_array(
            $extension,
            $extensionsImages,
            true
        );

        $taille = filesize($chemin);
        $date = filemtime($chemin);

        if ($taille === false || $date === false) {
            continue;
        }

        if ($estImage) {
            $nombreImages++;
        } else {
            $nombreDocuments++;
        }

        $tailleTotale += $taille;

        $fichiers[] = [
            'nom' => $nom,
            'extension' => $extension,
            'image' => $estImage,
            'taille' => $taille,
            'date' => $date
        ];
    }
}

usort($fichiers, function ($a, $b) {
    return $b['date'] <=> $a['date'];
});

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Store - Galerie</title>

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

            <i class="fa-solid fa-images"></i>

            Galerie

        </div>

    </header>

    <main class="container">

        <section class="hero">

            <div>

                <span class="eyebrow">
                    COMMUNAUTÉ HUSA
                </span>

                <h1>Galerie des supporters</h1>

                <p>
                    Partagez vos photos et documents
                    avec la communauté du Hassania.
                </p>

            </div>

            <div class="hero-icon">

                <i class="fa-solid fa-images"></i>

            </div>

        </section>

        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-folder-open"></i>

                </div>

                <div>

                    <span>Fichiers</span>

                    <h2><?= count($fichiers) ?></h2>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-image"></i>

                </div>

                <div>

                    <span>Images</span>

                    <h2><?= $nombreImages ?></h2>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-file-pdf"></i>

                </div>

                <div>

                    <span>Documents</span>

                    <h2><?= $nombreDocuments ?></h2>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-hard-drive"></i>

                </div>

                <div>

                    <span>Stockage utilisé</span>

                    <h2><?= e(formaterTaille($tailleTotale)) ?></h2>

                </div>

            </div>

        </section>

        <?php if ($message !== ''): ?>

            <div class="alert <?= $type === 'success'
                ? 'alert-success'
                : 'alert-danger' ?>">

                <i class="fa-solid <?= $type === 'success'
                    ? 'fa-circle-check'
                    : 'fa-circle-exclamation' ?>"></i>

                <?= e($message) ?>

            </div>

        <?php endif; ?>

        <section class="upload-card">

            <div class="section-title">

                <i class="fa-solid fa-cloud-arrow-up"></i>

                <h2>Ajouter un fichier</h2>

            </div>

            <form
                action="upload.php"
                method="POST"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e($_SESSION['csrf']) ?>"
                >

                <input
                    type="hidden"
                    name="MAX_FILE_SIZE"
                    value="2097152"
                >

                <div class="upload-zone">

                    <div class="upload-icon">

                        <i class="fa-solid fa-cloud-arrow-up"></i>

                    </div>

                    <h3>Sélectionnez votre fichier</h3>

                    <p>
                        JPG, JPEG, PNG, WEBP ou PDF
                    </p>

                    <p>
                        Taille maximale : 2 Mo
                    </p>

                    <input
                        type="file"
                        name="fichier"
                        id="fichier"
                        accept=".jpg,.jpeg,.png,.webp,.pdf"
                        required
                    >

                </div>

                <button type="submit" class="btn-primary">

                    <i class="fa-solid fa-upload"></i>

                    Importer le fichier

                </button>

            </form>

        </section>

        <section class="gallery-section">

            <div class="gallery-header">

                <div class="section-title">

                    <i class="fa-solid fa-images"></i>

                    <h2>Galerie des fichiers</h2>

                </div>

                <span class="file-count">

                    <?= count($fichiers) ?> fichier(s)

                </span>

            </div>

            <?php if (empty($fichiers)): ?>

                <div class="empty-state">

                    <i class="fa-regular fa-folder-open"></i>

                    <h3>Aucun fichier disponible</h3>

                    <p>
                        Importez votre premier fichier
                        pour alimenter la galerie.
                    </p>

                </div>

            <?php else: ?>

                <div class="gallery-grid">

                    <?php foreach ($fichiers as $fichier): ?>

                        <article class="file-card">

                            <div class="file-preview">

                                <?php if ($fichier['image']): ?>

                                    <img
                                        src="telecharger.php?fichier=<?= rawurlencode($fichier['nom']) ?>&amp;mode=preview"
                                        alt="Image de la galerie"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="document-preview">

                                        <i class="fa-solid fa-file-pdf"></i>

                                        <span>Document PDF</span>

                                    </div>

                                <?php endif; ?>

                                <span class="extension-badge">

                                    <?= e(strtoupper(
                                        $fichier['extension']
                                    )) ?>

                                </span>

                            </div>

                            <div class="file-content">

                                <h3 title="<?= e($fichier['nom']) ?>">

                                    <?= e($fichier['nom']) ?>

                                </h3>

                                <div class="file-info">

                                    <span>

                                        <i class="fa-solid fa-hard-drive"></i>

                                        <?= e(formaterTaille(
                                            $fichier['taille']
                                        )) ?>

                                    </span>

                                    <span>

                                        <i class="fa-solid fa-calendar"></i>

                                        <?= e(date(
                                            'd/m/Y',
                                            $fichier['date']
                                        )) ?>

                                    </span>

                                </div>

                                <div class="file-actions">

                                    <a
                                        href="telecharger.php?fichier=<?= rawurlencode($fichier['nom']) ?>"
                                        class="btn-download"
                                        title="Télécharger"
                                    >

                                        <i class="fa-solid fa-download"></i>

                                        Télécharger

                                    </a>

                                    <form
                                        action="supprimer.php"
                                        method="POST"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf"
                                            value="<?= e($_SESSION['csrf']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="fichier"
                                            value="<?= e($fichier['nom']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn-delete"
                                            title="Supprimer"
                                        >

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

        <footer>

            HUSA Gallery — TP6 PHP & MySQL

        </footer>

    </main>

</body>

</html>