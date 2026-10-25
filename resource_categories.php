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
    <!-- defer serveix perque el script no s'executi tal qual, s'espera a que la pagina estiqui carregada completament. -->
</head>
<body>
    <header> 
        <?php require __DIR__ . '/controller/menu.php'; ?>
    </header>
    <main class="pagina-productes">
        <?php require __DIR__ . '/controller/categories.php'; ?>

        <section id="productes" class="seccio-productes" hidden>
            <h2 id="productes-titol"></h2>
            <div id="productes-llista"></div>
        </section>
    </main>
</body>
</html>