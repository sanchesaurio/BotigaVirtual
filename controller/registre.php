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
    $codiPostal = $_POST['codipostal'] ?? '';

    if (existeixUsuari($email)){
        $missatge = 'Ja existeix un compte amb aquest correu';
    }
    else {
        $passwordXifrada = password_hash($password, PASSWORD_DEFAULT);
        $registrat = registrarUsuari($nom, $email, $passwordXifrada, $direccio, $poblacio, $codiPostal);
        
        if (registrat == true){
            $missatge = 'Compte creat correctament. Ja pots iniciar sessió.';
        }
        else {
            $missatge = 'No s\'ha pogut crear el compte. Torna-ho a provar.';
        }
    }
}

require __DIR__ . '/../view/registre.php';