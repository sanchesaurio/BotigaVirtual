<?php
session_start();
$accio = $_GET['accio'] ?? NULL;

switch ($accio) {
    case 'categories':
        require __DIR__ . '/resources/resource_categories.php';
        break;

    case 'registre':
        require __DIR__ . '/resources/resource_registre.php';
        break;

    case 'producte':
        require __DIR__ . '/resources/resource_producte.php';
        break;

    case 'productes':
        require __DIR__ . '/resources/resource_productes.php';
        break;

    case 'login':
        require __DIR__ . '/resources/resource_login.php';
        break;

    case 'logout':
        require __DIR__ . '/resources/resource_logout.php';
        break;

    case 'compte':
        require __DIR__ . '/resources/resource_compte.php';
        break;
        
    case 'cabas_processar':
        require __DIR__ . '/resources/resource_cabas_processar.php';
        break;

    case 'cabas':
        require __DIR__ . '/resources/resource_cabas.php';
        break;

    case 'cabas-buidar':
        require __DIR__ . '/resources/resource_cabas_buidar.php';
        break;
    
    case 'compra':
        require __DIR__ . '/resources/resource_compra.php';
        break;

    case 'compra-processar':
        require __DIR__ . '/resources/resource_compra_processar.php';
        break;

    case 'compres':
        require __DIR__ . '/resources/resource_compres.php';
        break;

    default:
        require __DIR__ . '/resources/resource_portada.php';
        break;
}
