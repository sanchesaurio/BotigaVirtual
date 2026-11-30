<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/productes.php';
require_once __DIR__ . '/../model/cabas.php';

$linies = getLiniesCabas();
$resum = getResumCabas();

require __DIR__ . '/../view/cabas.php';