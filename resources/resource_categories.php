<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Botiga online de pòsters">
    <title>Categories</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda&display=swap">
    <link rel="stylesheet" href="css/estil.css">
    <script src="js/productes.js" defer></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="js/menu.js" defer></script>
    <!-- defer serveix perque el script no s'executi tal qual, s'espera a que la pagina estiqui carregada completament. -->
</head>
<body>
    <header> 
        <?php require __DIR__ . '/../controller/menu.php'; ?>
    </header>
    
    <main class="pagina-productes">
        <section id="vista-categories">
            <?php require __DIR__ . '/../controller/categories.php'; ?>
        </section>

        <section id="productes" class="seccio-productes" hidden>
            <button type="button" class="boto-tornar" id="tornar-categories">← Tornar a les categories</button>
            <h2 id="productes-titol"></h2>
            <div id="productes-llista"></div>
        </section>

        <section id="detall" class="seccio-detall" hidden>
            <button type="button" class="boto-tornar" id="tornar-productes">← Tornar als pòsters</button>
            <div id="detall-contingut"></div>
        </section>
    </main>

</body>
</html>