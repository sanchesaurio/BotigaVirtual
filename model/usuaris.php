<?php

function existeixUsuari($email)
{
    $conn = connectaBD();

    $sql = 'SELECT email FROM usuari WHERE email = $1';
    $result = pg_query_params($conn, $sql, [$email]);

    return pg_num_rows($result) > 0;
}

function registrarUsuari($nom, $email, $passwordXifrada, $direccio, $poblacio, $codiPostal)
{
    $conn = connectaBD();

    $sql = 'INSERT INTO usuari (nom, email, password, direccio, poblacio, codi_postal) VALUES ($1, $2, $3, $4, $5, $6)';

    $result = pg_query_params($conn, $sql, [
        $nom,
        $email,
        $passwordXifrada,
        $direccio,
        $poblacio,
        $codiPostal
    ]);

    return $result !== false;
}

function getUsuariPerEmail($email)
{
    $conn = connectaBD();

    $sql = 'SELECT id, nom, email, password FROM usuari WHERE email = $1';
    $result = pg_query_params($conn, $sql, [$email]);

    return pg_fetch_assoc($result);
}

function getUsuari($id)
{
    $conn = connectaBD();

    $sql = 'SELECT id, nom, email, direccio, poblacio, codi_postal, imatge
            FROM usuari
            WHERE id = $1';
    $result = pg_query_params($conn, $sql, [$id]);

    return pg_fetch_assoc($result);
}

function actualitzarUsuari($id, $nom, $direccio, $poblacio, $codiPostal)
{
    $conn = connectaBD();

    $sql = 'UPDATE usuari
            SET nom = $1, direccio = $2, poblacio = $3, codi_postal = $4
            WHERE id = $5';

    pg_query_params($conn, $sql, [$nom, $direccio, $poblacio, $codiPostal, $id]);
}

function actualitzarImatgeUsuari($id, $rutaImatge)
{
    $conn = connectaBD();

    $sql = 'UPDATE usuari SET imatge = $1 WHERE id = $2';

    pg_query_params($conn, $sql, [$rutaImatge, $id]);
}