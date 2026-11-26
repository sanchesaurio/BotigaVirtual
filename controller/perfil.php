<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/usuaris.php';

$usuari = getUsuari($_SESSION['usuari_id']);
$desat = isset($_GET['desat']);

require __DIR__ . '/../view/perfil.php';