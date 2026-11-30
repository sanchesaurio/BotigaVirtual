<?php

function getProductesCategoria($categoriaId)
{
    $conn = connectaBD();

    $sql = 'SELECT id, nom, preu, imatge
            FROM producte
            WHERE categoria_id = $1 AND actiu = TRUE
            ORDER BY nom';

    $result = pg_query_params($conn, $sql, [$categoriaId]);
    $productes = pg_fetch_all($result);

    return $productes ?: [];
}

function getProducte($id)
{

    $conn = connectaBD();
    
    $sql = 'SELECT id, nom, descripcio, preu, imatge
            FROM producte
            WHERE id = $1 AND actiu = TRUE';
    $result = pg_query_params($conn, $sql, [$id]);

    return pg_fetch_assoc($result);
}