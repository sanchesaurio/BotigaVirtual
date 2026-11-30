<input type="checkbox" id="menu-toggle" class="menu-toggle">
<label for="menu-toggle" class="menu-boto">
    <span class="amagat">Obrir el menú</span>
    <span class="ratlla"></span>
    <span class="ratlla"></span>
</label>

<nav class="menu-lateral">
    <ul>
        <li><a href="index.php">Inici</a></li>
        <li><a href="index.php?accio=categories">Totes les categories</a></li>
        <?php foreach ($categoriesMenu as $categoria): ?>
            <li>
                <a href="index.php?accio=productes&categoria_id=<?php echo $categoria['id']; ?>">
                    <?php echo htmlspecialchars($categoria['nom']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<form class="cercador" action="index.php" method="get">
    <label for="cerca" class="amagat">Cercar pòsters</label>
    <input type="search" id="cerca" name="q" placeholder="Cercar">
</form>


<nav class="menu-usuari">
    <ul>
        <li>
            <a href="index.php?accio=cabas">
                Cistella
                <span class="comptador" id="cabas-quantitat"><?php echo $resumCabas['quantitat']; ?></span>
                <span class="cabas-total" id="cabas-total"><?php echo number_format($resumCabas['total'], 2, ',', '.'); ?> €</span>
            </a>
        </li>

        <li class="menu-compte">
            <button type="button" id="boto-compte" class="boto-compte"
                    aria-expanded="false" aria-controls="desplegable-compte">
                <?php echo $usuariConnectat ? 'Hola, ' . htmlspecialchars($nomUsuari) : 'El meu compte'; ?>
            </button>

            <ul id="desplegable-compte" class="desplegable">
                <?php if ($usuariConnectat): ?>
                    <li><a href="index.php?accio=compte">El meu compte</a></li>
                    <li><a href="index.php?accio=compres">Les meves compres</a></li>
                    <li><a href="index.php?accio=logout">Tancar sessió</a></li>
                <?php else: ?>
                    <li><a href="index.php?accio=login">Iniciar sessió</a></li>
                <?php endif; ?>
            </ul>
        </li>

        <li><a href="ajuda.html">Ajuda</a></li>
    </ul>
</nav>