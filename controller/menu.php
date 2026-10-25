<?php
// controller/menu.php - Capçalera amb el menú de categories

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/categories.php';

$categoriesMenu = getCategories();

require __DIR__ . '/../view/menu.php';