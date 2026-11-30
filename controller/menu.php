<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/categories.php';
require_once __DIR__ . '/../model/productes.php';
require_once __DIR__ . '/../model/cabas.php';

$categoriesMenu = getCategories();
$usuariConnectat = isset($_SESSION['usuari_id']);
$nomUsuari = $_SESSION['usuari_nom'] ?? '';
$resumCabas = getResumCabas();

require __DIR__ . '/../view/menu.php';