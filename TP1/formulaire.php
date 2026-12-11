<?php

if (!isset($titre, $produit, $erreurs, $action)) {

    http_response_code(403);
    exit("Accès interdit.");
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Store - <?= e($titre) ?></title>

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

            <i class="fa-solid fa-user-tie"></i>

            Administration

        </div>

    </header>

    <main class="container form-container">

        <section class="page-header">

            <div>

                <span class="eyebrow">
                    GESTION DU CATALOGUE
                </span>

                <h1><?= e($titre) ?></h1>

                <p><?= e($sousTitre) ?></p>

            </div>

            <a href="index.php" class="btn btn-secondary">

                <i class="fa-solid fa-arrow-left"></i>

                Retour

            </a>

        </section>

        <section class="card">

            <div class="card-header">

                <h2>

                    <i class="fa-solid fa-box"></i>

                    Informations du produit

                </h2>

            </div>

            <div class="form-body">

                <?php if (isset($erreurs['general'])): ?>

                    <div class="alert alert-danger">

                        <?= e($erreurs['general']) ?>

                    </div>

                <?php endif; ?>

                <form method="POST" action="<?= e($action) ?>">

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= e($_SESSION['csrf']) ?>"
                    >

                    <div class="form-grid">

                        <div class="form-group full-width">

                            <label for="nom">
                                Nom du produit *
                            </label>

                            <input
                                type="text"
                                id="nom"
                                name="nom"
                                maxlength="150"
                                placeholder="Ex : Maillot domicile HUSA"
                                value="<?= e($produit['nom']) ?>"
                                required
                            >

                            <?php if (isset($erreurs['nom'])): ?>

                                <span class="error-message">

                                    <?= e($erreurs['nom']) ?>

                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="form-group full-width">

                            <label for="categorie">
                                Catégorie *
                            </label>

                            <select
                                id="categorie"
                                name="categorie"
                                required
                            >

                                <option value="">
                                    Sélectionner une catégorie
                                </option>

                                <?php foreach (categories() as $cat): ?>

                                    <option
                                        value="<?= e($cat) ?>"
                                        <?= $produit['categorie'] === $cat
                                            ? 'selected' : '' ?>
                                    >

                                        <?= e($cat) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <?php if (isset($erreurs['categorie'])): ?>

                                <span class="error-message">

                                    <?= e($erreurs['categorie']) ?>

                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="form-group">

                            <label for="prix">
                                Prix (DH) *
                            </label>

                            <input
                                type="number"
                                id="prix"
                                name="prix"
                                min="0"
                                max="99999999.99"
                                step="0.01"
                                placeholder="0.00"
                                value="<?= e($produit['prix']) ?>"
                                required
                            >

                            <?php if (isset($erreurs['prix'])): ?>

                                <span class="error-message">

                                    <?= e($erreurs['prix']) ?>

                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="form-group">

                            <label for="stock">
                                Quantité en stock *
                            </label>

                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                min="0"
                                max="2147483647"
                                step="1"
                                placeholder="0"
                                value="<?= e($produit['stock']) ?>"
                                required
                            >

                            <?php if (isset($erreurs['stock'])): ?>

                                <span class="error-message">

                                    <?= e($erreurs['stock']) ?>

                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="form-group full-width">

                            <label for="description">
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                maxlength="2000"
                                placeholder="Description du produit..."
                            ><?= e($produit['description']) ?></textarea>

                            <?php if (isset($erreurs['description'])): ?>

                                <span class="error-message">

                                    <?= e($erreurs['description']) ?>

                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                    <div class="form-actions">

                        <a href="index.php"
                           class="btn btn-secondary">

                            Annuler

                        </a>

                        <button type="submit"
                                class="btn btn-primary">

                            <i class="fa-solid fa-floppy-disk"></i>

                            <?= e($buttonText) ?>

                        </button>

                    </div>

                </form>

            </div>

        </section>

        <footer>

            HUSA Store — TP1 PHP & MySQL

        </footer>

    </main>

</body>

</html>