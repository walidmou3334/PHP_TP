# PHP & MySQL — Travaux Pratiques

## Présentation

Ce repository regroupe six travaux pratiques réalisés dans le cadre du module Développement Web Dynamique PHP & MySQL.

Les applications sont développées autour du thème HUSA Store, inspiré du Hassania Union Sport d'Agadir.

## Étudiant

- **Nom et prénom :** MOUMNI WALID
- **Établissement :** ENSA Safi
- **Filière :** Génie Informatique et Intelligence Artificielle
- **Année universitaire :** 2026-2027

## Travaux pratiques

| TP | Application | Sujet | Branche |
|---|---|---|---|
| TP1 | HUSA Store | Gestion CRUD | [tp1-crud](https://github.com/walidmou3334/PHP_TP/tree/tp1-crud) |
| TP2 | HUSA Contact | CAPTCHA | [tp2-captcha](https://github.com/walidmou3334/PHP_TP/tree/tp2-captcha) |
| TP3 | HUSA Fan Chat | Messagerie | [tp3-chat](https://github.com/walidmou3334/PHP_TP/tree/tp3-chat) |
| TP4 | HUSA Registration | Validation des formulaires | [tp4-formulaire](https://github.com/walidmou3334/PHP_TP/tree/tp4-formulaire) |
| TP5 | HUSA Member | Authentification et sessions | [tp5-session](https://github.com/walidmou3334/PHP_TP/tree/tp5-session) |
| TP6 | HUSA Gallery | Upload de fichiers | [tp6-upload](https://github.com/walidmou3334/PHP_TP/tree/tp6-upload) |

## Technologies utilisées

- PHP natif
- MySQL
- HTML5
- CSS3
- PDO
- Font Awesome
- WampServer
- Git et GitHub

## Installation

1. Installer WampServer.
2. Démarrer les services Apache et MySQL.
3. Cloner le repository dans le dossier `C:\wamp64\www`.

```bash
git clone https://github.com/walidmou3334/PHP_TP.git
cd PHP_TP
```

4. Sélectionner la branche correspondant au TP souhaité.

```bash
git switch tp1-crud
```

5. Importer le fichier SQL dans phpMyAdmin lorsque le TP nécessite une base de données.
6. Vérifier les paramètres de connexion MySQL.

| Paramètre | Valeur locale |
|---|---|
| Hôte | localhost |
| Port | 3309 |
| Utilisateur | root |
| Mot de passe | Vide |

7. Accéder au TP depuis le navigateur.

```text
http://localhost/PHP_TP/TP1/
```

## Sécurité

Les applications mettent en pratique plusieurs mécanismes de sécurité selon les besoins de chaque TP :

- Requêtes préparées PDO.
- Protection contre les injections SQL.
- Protection XSS.
- Validation des données côté serveur.
- Protection CSRF.
- Hachage des mots de passe.
- Gestion des sessions.
- Validation des fichiers uploadés.

## Organisation

Chaque travail pratique est indépendant et disponible dans une branche Git dédiée.

La branche principale `main` contient la documentation générale du repository.

## Auteur

MOUMNI WALID

Année universitaire 2026-2027.