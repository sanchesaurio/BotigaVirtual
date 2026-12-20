<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/productes.php';
require_once __DIR__ . '/../model/cabas.php';
require_once __DIR__ . '/../model/comanda.php';

$linies = getLiniesCabas();
$resum = getResumCabas();

$idComanda = crearComanda($_SESSION['usuari_id'], $resum['quantitat'], $resum['total'], $linies);

buidarCabas();

header('Location: index.php?accio=compra-processar&id=' . $idComanda);
exit;