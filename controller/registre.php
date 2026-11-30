<?php
require_once __DIR__ . '/../model/connectaBD.php';
require __DIR__ . '/../model/usuaris.php';

$missatge = '';
$registrat = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $direccio  = $_POST['direccio'] ?? '';
    $poblacio  = $_POST['poblacio'] ?? '';
    $codiPostal = $_POST['codi_postal'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $missatge = 'El correu electrònic no és vàlid.';
    } elseif (!preg_match('/^[\p{L}· ]+$/u', $nom)) {
        $missatge = 'El nom només pot tenir lletres i espais.';
    } elseif (!preg_match('/^[A-Za-z0-9]+$/', $password)) {
        $missatge = 'La contrasenya només pot tenir lletres i números.';
    } elseif ($direccio === '' || mb_strlen($direccio) > 30) {
        $missatge = "L'adreça és obligatòria i pot tenir com a màxim 30 caràcters.";
    } elseif ($poblacio === '' || mb_strlen($poblacio) > 30) {
        $missatge = 'La població és obligatòria i pot tenir com a màxim 30 caràcters.';
    } elseif (!preg_match('/^\d{5}$/', $codiPostal)) {
        $missatge = 'El codi postal ha de tenir 5 dígits.';
    } elseif (existeixUsuari($email)) {
        $missatge = 'Ja existeix un compte amb aquest correu';
    } else {
        $passwordXifrada = password_hash($password, PASSWORD_DEFAULT);
        $registrat = registrarUsuari($nom, $email, $passwordXifrada, $direccio, $poblacio, $codiPostal);

        if ($registrat) {
            $missatge = 'Compte creat correctament. Ja pots iniciar sessió.';
        } else {
            $missatge = 'No s\'ha pogut crear el compte. Torna-ho a provar.';
        }
    }
}

require __DIR__ . '/../view/registre.php';