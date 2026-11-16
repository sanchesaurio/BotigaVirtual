<?php
session_start();
$accio = $_GET['accio'] ?? NULL;

switch ($accio) {
    case 'categories':
        require __DIR__ . '/resource_categories.php';
        break;

    case 'registre':
        require __DIR__ . '/resource_registre.php';
        break;

    case 'producte':
        require __DIR__ . '/controller/producte.php';
        break;

    case 'productes':
        require __DIR__ . '/controller/productes.php';
        break;

    case 'login':
        require __DIR__ . '/resource_login.php';
        break;

    default:
        require __DIR__ . '/resource_portada.php';
        break;
}
