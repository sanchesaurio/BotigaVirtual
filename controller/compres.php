<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/comanda.php';

$usuariId = $_SESSION['usuari_id'];

$comandes = getComandesUsuari($usuariId);
$linies = getLiniesComandesUsuari($usuariId);

$liniesPerComanda = [];
foreach ($linies as $linia) {
    $liniesPerComanda[$linia['comanda_id']][] = $linia;
}

require __DIR__ . '/../view/compres.php';