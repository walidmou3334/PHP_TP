<?php

require_once 'config/database.php';
require_once 'config/helpers.php';

$titre = "Ajouter un produit";

$sousTitre = "Complétez les informations du nouveau produit.";

$buttonText = "Enregistrer le produit";

$action = "ajouter.php";

$produit = [
    'nom' => '',
    'description' => '',
    'categorie' => '',
    'prix' => '',
    'stock' => ''
];

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $produit = getProductData();

    $erreurs = validateProduct($produit);

    if (!csrfValid()) {

        $erreurs['general'] = "Requête invalide.";
    }

    if (empty($erreurs)) {

        try {

            $sql = "INSERT INTO produits
                    (nom, description, categorie, prix, stock)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $produit['nom'],
                $produit['description'],
                $produit['categorie'],
                $produit['prix'],
                (int) $produit['stock']
            ]);

            setMessage(
                "Le produit a été ajouté avec succès."
            );

            redirect('index.php');

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $erreurs['general'] =
                "Impossible d'ajouter le produit.";
        }
    }
}

require 'formulaire.php';