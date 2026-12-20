<?php

if (!isset($_SESSION['usuari_id'])) {
    header('Location: index.php?accio=login');
    exit;
}

if (empty($_SESSION['cabas'])) {
    header('Location: index.php?accio=cabas');
    exit;
}

require __DIR__ . '/../controller/compra.php';