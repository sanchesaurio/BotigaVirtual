<?php

require_once __DIR__ . '/../model/connectaBD.php';
require_once __DIR__ . '/../model/usuaris.php';

$id = $_SESSION['usuari_id'];

$nom = $_POST['nom'] ?? '';
$direccio = $_POST['direccio'] ?? '';
$poblacio = $_POST['poblacio'] ?? '';
$codiPostal = $_POST['codi_postal'] ?? '';

actualitzarUsuari($id, $nom, $direccio, $poblacio, $codiPostal);
$_SESSION['usuari_nom'] = $nom;

if (isset($_FILES['imatge']) && $_FILES['imatge']['error'] === UPLOAD_ERR_OK) {
    $extensio = strtolower(pathinfo($_FILES['imatge']['name'], PATHINFO_EXTENSION));

    if (in_array($extensio, ['jpg', 'jpeg', 'png', 'webp'])) {
        $nomFitxer = 'usuari_' . $id . '.' . $extensio;
        $desti = __DIR__ . '/../uploadedFiles/' . $nomFitxer;

        if (move_uploaded_file($_FILES['imatge']['tmp_name'], $desti)) {
            actualitzarImatgeUsuari($id, 'uploadedFiles/' . $nomFitxer);
        }
    }
}

header('Location: index.php?accio=compte&desat=1');
exit;