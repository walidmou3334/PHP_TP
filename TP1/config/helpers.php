<?php

session_start();

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function input($source, $name)
{
    return isset($source[$name]) && is_string($source[$name])
        ? trim($source[$name])
        : '';
}

function categories()
{
    return [
        'Maillots',
        'Accessoires',
        'Casquettes',
        'Écharpes',
        'Drapeaux',
        'Autres'
    ];
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function csrfValid()
{
    $token = input($_POST, 'csrf');

    return hash_equals($_SESSION['csrf'], $token);
}

function setMessage($message, $type = 'success')
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getMessage()
{
    $message = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $message;
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function getProductData()
{
    return [
        'nom' => input($_POST, 'nom'),
        'description' => input($_POST, 'description'),
        'categorie' => input($_POST, 'categorie'),
        'prix' => input($_POST, 'prix'),
        'stock' => input($_POST, 'stock')
    ];
}

function validateProduct($produit)
{
    $erreurs = [];

    if ($produit['nom'] === '') {

        $erreurs['nom'] = "Le nom est obligatoire.";

    } elseif (mb_strlen($produit['nom']) > 150) {

        $erreurs['nom'] = "Maximum 150 caractères.";
    }

    if (mb_strlen($produit['description']) > 2000) {

        $erreurs['description'] = "Maximum 2000 caractères.";
    }

    if (!in_array(
        $produit['categorie'],
        categories(),
        true
    )) {

        $erreurs['categorie'] =
            "Sélectionnez une catégorie valide.";
    }

    if (!preg_match(
        '/^\d{1,8}(\.\d{1,2})?$/D',
        $produit['prix']
    )) {

        $erreurs['prix'] = "Veuillez saisir un prix valide.";
    }

    if (filter_var(
        $produit['stock'],
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 0,
                'max_range' => 2147483647
            ]
        ]
    ) === false) {

        $erreurs['stock'] = "Veuillez saisir un stock valide.";
    }

    return $erreurs;
}

function productIcon($categorie)
{
    return match ($categorie) {
        'Maillots' => 'fa-shirt',
        'Casquettes' => 'fa-hat-cowboy',
        'Écharpes' => 'fa-flag',
        'Drapeaux' => 'fa-flag',
        'Accessoires' => 'fa-bag-shopping',
        default => 'fa-box'
    };
}