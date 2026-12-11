<?php

require_once 'config/database.php';
require_once 'config/helpers.php';

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {

    setMessage("Identifiant invalide.", "danger");

    redirect('index.php');
}


$stmt = $pdo->prepare(
    "SELECT * FROM produits WHERE id = ?"
);

$stmt->execute([$id]);

$produit = $stmt->fetch();

if (!$produit) {

    setMessage("Produit introuvable.", "danger");

    redirect('index.php');
}

$titre = "Modifier un produit";

$sousTitre = "Modifiez les informations du produit.";

$buttonText = "Enregistrer les modifications";

$action = "modifier.php?id=" . $id;

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $produit = getProductData();

    $erreurs = validateProduct($produit);

    if (!csrfValid()) {

        $erreurs['general'] = "Requête invalide.";
    }

    if (empty($erreurs)) {

        try {

            $sql = "UPDATE produits
                    SET nom = ?,
                        description = ?,
                        categorie = ?,
                        prix = ?,
                        stock = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $produit['nom'],
                $produit['description'],
                $produit['categorie'],
                $produit['prix'],
                (int) $produit['stock'],
                $id
            ]);

            setMessage(
                "Le produit a été modifié avec succès."
            );

            redirect('index.php');

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $erreurs['general'] =
                "Impossible de modifier le produit.";
        }
    }
}

require 'formulaire.php';