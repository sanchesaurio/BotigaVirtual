<?php

require_once __DIR__ . '/productes.php';

function afegirAlCabas($idProducte, $quantitat)
{
    if (!isset($_SESSION['cabas'])) {
        $_SESSION['cabas'] = [];
    }

    if (isset($_SESSION['cabas'][$idProducte])) {
        $_SESSION['cabas'][$idProducte] += $quantitat;
    } else {
        $_SESSION['cabas'][$idProducte] = $quantitat;
    }
}

function getResumCabas()
{
    $quantitat = 0;
    $total = 0;

    foreach ($_SESSION['cabas'] ?? [] as $idProducte => $q) {
        $producte = getProducte($idProducte);
        if ($producte) {
            $quantitat += $q;
            $total += $producte['preu'] * $q;
        }
    }

    return ['quantitat' => $quantitat, 'total' => $total];
}

function getLiniesCabas()
{
    $linies = [];

    foreach ($_SESSION['cabas'] ?? [] as $idProducte => $quantitat) {
        $producte = getProducte($idProducte);
        if ($producte) {
            $producte['quantitat'] = $quantitat;
            $producte['subtotal'] = $producte['preu'] * $quantitat;
            $linies[] = $producte;
        }
    }

    return $linies;
}

function buidarCabas()
{
    unset($_SESSION['cabas']);
}