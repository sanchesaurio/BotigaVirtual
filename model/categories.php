<?php

function getCategories()
{
    $conn = connectaBD();
    
    $sql = 'SELECT id, nom, descripcio, imatge FROM categoria ORDER BY nom';
    $result = pg_query($conn, $sql);
    $categoria = pg_fetch_all($result);

    return $categoria ?: [];
}