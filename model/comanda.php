<?php

function crearComanda($usuariId, $quantitat, $total, $linies)
{
    $conn = connectaBD();

    $sql = 'INSERT INTO comanda (usuari_id, quantitat, preu)
            VALUES ($1, $2, $3)
            RETURNING id';
    $result = pg_query_params($conn, $sql, [$usuariId, $quantitat, $total]);
    $idComanda = pg_fetch_assoc($result)['id'];

    $sql = 'INSERT INTO linia_comanda (comanda_id, producte_id, nom, quantitat, preu)
            VALUES ($1, $2, $3, $4, $5)';

    foreach ($linies as $linia) {
        pg_query_params($conn, $sql, [
            $idComanda,
            $linia['id'],
            $linia['nom'],
            $linia['quantitat'],
            $linia['preu']
        ]);
    }

    return $idComanda;
}

function getComanda($idComanda, $usuariId)
{
    $conn = connectaBD();

    $sql = 'SELECT id, data, quantitat, preu
            FROM comanda
            WHERE id = $1 AND usuari_id = $2';
    $result = pg_query_params($conn, $sql, [$idComanda, $usuariId]);

    return pg_fetch_assoc($result);
}

function getLiniesComanda($idComanda)
{
    $conn = connectaBD();

    $sql = 'SELECT nom, quantitat, preu, preu * quantitat AS import
            FROM linia_comanda
            WHERE comanda_id = $1
            ORDER BY id';
    $result = pg_query_params($conn, $sql, [$idComanda]);

    return pg_fetch_all($result) ?: [];
}

function getComandesUsuari($usuariId)
{
    $conn = connectaBD();

    $sql = 'SELECT id, data, quantitat, preu
            FROM comanda
            WHERE usuari_id = $1
            ORDER BY data DESC';
    $result = pg_query_params($conn, $sql, [$usuariId]);

    return pg_fetch_all($result) ?: [];
}

function getLiniesComandesUsuari($usuariId)
{
    $conn = connectaBD();

    $sql = 'SELECT l.comanda_id, l.nom, l.quantitat, l.preu, l.preu * l.quantitat AS import
            FROM linia_comanda l
            JOIN comanda c ON c.id = l.comanda_id
            WHERE c.usuari_id = $1
            ORDER BY l.id';
    $result = pg_query_params($conn, $sql, [$usuariId]);

    return pg_fetch_all($result) ?: [];
}