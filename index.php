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
        require __DIR__ . '/resource_producte.php';
        break;

    case 'productes':
        require __DIR__ . '/resource_productes.php';
        break;

    case 'login':
        require __DIR__ . '/resource_login.php';
        break;

    case 'logout':
        require __DIR__ . '/resource_logut.php';
        break;

    case 'compte':
        require __DIR__ . '/resource_compte.php';
        break;

    default:
        require __DIR__ . '/resource_portada.php';
        break;
}
