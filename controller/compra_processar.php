<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/comanda.php';

$idComanda = (int) ($_GET['id'] ?? 0);

$comanda = getComanda($idComanda, $_SESSION['usuari_id']);
$linies = $comanda ? getLiniesComanda($idComanda) : [];

require __DIR__ . '/../view/compra.php';