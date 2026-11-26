<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/usuaris.php';

$emailLogin = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$usuari = getUsuariPerEmail($emailLogin);

if ($usuari && password_verify($password, $usuari['password'])) {
    session_regenerate_id(true);
    $_SESSION['usuari_id'] = $usuari['id'];
    $_SESSION['usuari_nom'] = $usuari['nom'];

    header('Location: index.php');
    exit;
    // Redirigim en comptes de mostrar directamen la portada perque la pàgina que veuria l'usuari seria el resultat d'un POST. Si després premés F5, el navegador li preguntaria si vol tornar a enviar el formulari, i axio no te sentit.
}

$errorLogin = 'El correu o la contrasenya no són correctes.';