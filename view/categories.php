<h1>Categories</h1>

<ul class="graella">
    <?php foreach ($categories as $categoria): ?>
        <li class="producte">
            <a href="#productes" class="enllac-categoria"
                data-categoria-id="<?php echo $categoria['id']; ?>"
                data-categoria-nom="<?php echo htmlentities($categoria['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>">
                <img src="<?php echo htmlspecialchars($categoria['imatge']); ?>" alt="">
                <h2><?php echo htmlentities($categoria['nom'], ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?></h2>
                <p class="preu"><?php echo htmlspecialchars($categoria['descripcio']); ?></p>
            </a>
        </li>
    <?php endforeach; ?>
</ul>