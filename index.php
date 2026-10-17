<?php
$accio = $_GET['accio'] ?? NULL;

switch ($accio) {
    default:
        include __DIR__ . '/resource_portada.php';
        break;
}