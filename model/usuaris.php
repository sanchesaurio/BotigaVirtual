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

    $sql = 'INSERT INTO usuari (nom, email, password, direccio, poblacio, codi_postal)
            VALUES ($1, $2, $3, $4, $5, $6)';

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