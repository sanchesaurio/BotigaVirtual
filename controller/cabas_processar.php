<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/productes.php';
require_once __DIR__ . '/../model/cabas.php';

$idProducte = (int) ($_POST['id'] ?? 0);
$quantitat = (int) ($_POST['quantitat'] ?? 0);

$producte = getProducte($idProducte);

if ($producte && $quantitat >= 1) {
    afegirAlCabas($idProducte, $quantitat);
    $ok = true;
    $missatge = 'S\'ha afegit "' . $producte['nom'] . '" al cabàs.';
} else {
    $ok = false;
    $missatge = 'No s\'ha pogut afegir el producte al cabàs.';
}

$resum = getResumCabas();

require __DIR__ . '/../view/cabas_processar.php';