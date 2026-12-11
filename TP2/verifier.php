<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: index.php');
    exit;
}

$email = isset($_POST['email']) && is_string($_POST['email'])
    ? trim($_POST['email'])
    : '';

$captcha = isset($_POST['captcha']) && is_string($_POST['captcha'])
    ? trim($_POST['captcha'])
    : '';

$captchaSession = $_SESSION['captcha'] ?? '';
$captchaTime = $_SESSION['captcha_time'] ?? 0;

unset(
    $_SESSION['captcha'],
    $_SESSION['captcha_time']
);

$_SESSION['email'] = $email;

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $_SESSION['message'] = "Adresse email invalide.";
    $_SESSION['type'] = 'danger';

    header('Location: index.php');
    exit;
}

if ($captchaSession === '') {

    $_SESSION['message'] =
        "Veuillez générer un nouveau CAPTCHA.";

    $_SESSION['type'] = 'danger';

    header('Location: index.php');
    exit;
}

if (time() - $captchaTime > 120) {

    $_SESSION['message'] =
        "Le CAPTCHA a expiré. Veuillez réessayer.";

    $_SESSION['type'] = 'danger';

    header('Location: index.php');
    exit;
}

if ($captcha !== $captchaSession) {

    $_SESSION['message'] =
        "Code CAPTCHA incorrect. Veuillez réessayer.";

    $_SESSION['type'] = 'danger';

    header('Location: index.php');
    exit;
}

$_SESSION['message'] =
    "Vérification réussie ! Votre formulaire a été accepté.";

$_SESSION['type'] = 'success';

unset($_SESSION['email']);

header('Location: index.php');
exit;