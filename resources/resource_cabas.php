<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Botiga online de pòsters">
    <title>El meu cabàs - PosteRS</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda&display=swap">
    <link rel="stylesheet" href="css/estil.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="js/menu.js" defer></script>
</head>
<body>
    <header>
        <?php require __DIR__ . '/../controller/menu.php'; ?>
    </header>

    <main class="pagina-productes">
        <?php require __DIR__ . '/../controller/cabas.php'; ?>
    </main>
</body>
</html>