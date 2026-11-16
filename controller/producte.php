<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/productes.php';

$id = (int) ($_GET['id'] ?? 0);
$producte = getProducte($id);

require __DIR__ . '/../view/producte.php';