<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/productes.php';

$categoriaId = (int) ($_GET['categoria_id'] ?? 0);

$productes = getProductesCategoria($categoriaId);

require __DIR__ . '/../view/productes.php';