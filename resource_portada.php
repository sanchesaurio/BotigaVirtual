<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Botiga online de pòsters">
    <title>Botiga de pòsters</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda&display=swap">
    <link rel="stylesheet" href="css/estil.css">
</head>
<body>
    <header>
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-boto">
            <span class="amagat">Obrir el menú</span>
            <span class="ratlla"></span>
            <span class="ratlla"></span>
        </label>
        <nav class="menu-lateral">
            <ul>
                <li><a href="categoria.html?cat=categoria1">Categoria 1</a></li>
                <li><a href="categoria.html?cat=categoria2">Categoria 2</a></li>
                <li><a href="categoria.html?cat=categoria3">Categoria 3</a></li>
                <li><a href="categoria.html?cat=categoria4">Categoria 4</a></li>
                <li><a href="categoria.html?cat=categoria5">Categoria 5</a></li>
            </ul>
        </nav>
        
        <form class="cercador" action="categoria.html" method="get">
            <label for="cerca" class="amagat">Cercar pòsters</label>
            <input type="search" id="cerca" name="q" placeholder="Cercar">
        </form> 

        <nav class="menu-usuari">
            <ul>
                <li><a href="cistella.html">Cistella <span class="comptador">0</span></a></li>
                <li><a href="login.html">Iniciar sessió</a></li>
                <li><a href="ajuda.html">Ajuda</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="portada">
            <h1 class="logo">PosteRS</h1>
        </section>
    </main>
</body>
</html>