<?php

require_once 'config/database.php';
require_once 'config/helpers.php';

$recherche = input($_GET, 'recherche');
$categorie = input($_GET, 'categorie');

$sql = "SELECT * FROM produits WHERE 1=1";

$params = [];

if ($recherche !== '') {

    $sql .= " AND (nom LIKE ? OR description LIKE ?)";

    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

if ($categorie !== '') {

    $sql .= " AND categorie = ?";
    $params[] = $categorie;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$produits = $stmt->fetchAll();

$categories = categories();

$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(stock), 0) AS stock_total,
        COALESCE(SUM(prix * stock), 0) AS valeur_stock
     FROM produits"
)->fetch();

$flash = getMessage();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>HUSA Store - Gestion des produits</title>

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

    <main class="container">

        <section class="page-header">

            <div>

                <span class="eyebrow">
                    TABLEAU DE BORD
                </span>

                <h1>Gestion des produits</h1>

                <p>
                    Gérez le catalogue de votre boutique HUSA.
                </p>

            </div>

            <a href="ajouter.php" class="btn btn-primary">

                <i class="fa-solid fa-plus"></i>

                Ajouter un produit

            </a>

        </section>

        <?php if ($flash): ?>

            <div class="alert alert-<?= e($flash['type']) ?>">

                <i class="fa-solid <?= $flash['type'] === 'success'
                    ? 'fa-circle-check'
                    : 'fa-circle-exclamation' ?>"></i>

                <?= e($flash['message']) ?>

            </div>

        <?php endif; ?>

        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-box"></i>

                </div>

                <div>

                    <p>Total produits</p>

                    <h2><?= e($stats['total']) ?></h2>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-warehouse"></i>

                </div>

                <div>

                    <p>Stock total</p>

                    <h2><?= e($stats['stock_total']) ?></h2>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-wallet"></i>

                </div>

                <div>

                    <p>Valeur du stock</p>

                    <h2>

                        <?= number_format(
                            (float) $stats['valeur_stock'],
                            2,
                            ',',
                            ' '
                        ) ?> DH

                    </h2>

                </div>

            </div>

        </section>

        <section class="card">

            <div class="card-header">

                <h2>Catalogue des produits</h2>

                <span>
                    <?= count($produits) ?> produit(s)
                </span>

            </div>

            <form method="GET" class="filters">

                <div class="search-input">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="recherche"
                        placeholder="Rechercher un produit..."
                        aria-label="Rechercher un produit"
                        value="<?= e($recherche) ?>"
                    >

                </div>

                <select
                    name="categorie"
                    aria-label="Filtrer par catégorie"
                >

                    <option value="">
                        Toutes les catégories
                    </option>

                    <?php foreach ($categories as $cat): ?>

                        <option
                            value="<?= e($cat) ?>"
                            <?= $categorie === $cat
                                ? 'selected' : '' ?>
                        >

                            <?= e($cat) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit" class="btn btn-primary">

                    <i class="fa-solid fa-filter"></i>

                    Filtrer

                </button>

                <a href="index.php"
                   class="btn btn-secondary"
                   title="Réinitialiser"
                   aria-label="Réinitialiser les filtres">

                    <i class="fa-solid fa-rotate-right"></i>

                </a>

            </form>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Statut</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($produits as $produit): ?>

                            <tr>

                                <td>
                                    #<?= e($produit['id']) ?>
                                </td>

                                <td>

                                    <div class="product-info">

                                        <div class="product-icon">

                                            <i class="fa-solid <?= e(
                                                productIcon(
                                                    $produit['categorie']
                                                )
                                            ) ?>"></i>

                                        </div>

                                        <div>

                                            <strong>
                                                <?= e($produit['nom']) ?>
                                            </strong>

                                            <small>
                                                <?= e($produit['description']) ?>
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>

                                    <?= e($produit['categorie']) ?>

                                </td>

                                <td>

                                    <strong>

                                        <?= number_format(
                                            (float) $produit['prix'],
                                            2,
                                            ',',
                                            ' '
                                        ) ?> DH

                                    </strong>

                                </td>

                                <td>

                                    <?= e($produit['stock']) ?>

                                </td>

                                <td>

                                    <?php if ($produit['stock'] == 0): ?>

                                        <span class="badge danger">
                                            Rupture
                                        </span>

                                    <?php elseif ($produit['stock'] < 10): ?>

                                        <span class="badge warning">
                                            Stock faible
                                        </span>

                                    <?php else: ?>

                                        <span class="badge success">
                                            Disponible
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="modifier.php?id=<?= e($produit['id']) ?>"
                                            class="action-btn edit"
                                            title="Modifier"
                                            aria-label="Modifier le produit"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                        </a>

                                        <form
                                            method="POST"
                                            action="supprimer.php"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?')"
                                        >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= e($produit['id']) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="csrf"
                                                value="<?= e($_SESSION['csrf']) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="action-btn delete"
                                                title="Supprimer"
                                                aria-label="Supprimer le produit"
                                            >

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($produits)): ?>

                            <tr>

                                <td colspan="7" class="empty">

                                    <i class="fa-solid fa-box-open"></i>

                                    <p>Aucun produit trouvé.</p>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <footer>

            HUSA Store — TP1 PHP & MySQL

        </footer>

    </main>

</body>

</html>