<?php

require_once 'config/database.php';
require_once 'config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    exit("Méthode non autorisée.");
}

if (!csrfValid()) {

    http_response_code(403);

    exit("Requête invalide.");
}


$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {

    setMessage("Identifiant invalide.", "danger");

    redirect('index.php');
}

try {

    $sql = "DELETE FROM produits WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {

        setMessage(
            "Le produit a été supprimé avec succès."
        );

    } else {

        setMessage(
            "Produit introuvable.",
            "danger"
        );
    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    setMessage(
        "Impossible de supprimer le produit.",
        "danger"
    );
}

redirect('index.php');