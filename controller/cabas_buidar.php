<?php

require_once __DIR__ . '/../model/cabas.php';

buidarCabas();

header('Location: index.php?accio=cabas');

exit;