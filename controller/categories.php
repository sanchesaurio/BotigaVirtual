<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/categories.php';
// fem require once perque si s'inclouen dos cops una funció: php peta. en canvi amb views no cal perque no es defineix ninguna funcio.

$categories = getCategories();

require __DIR__ . '/../view/categories.php';