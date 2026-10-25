<h1>Categories</h1>

<ul class="graella">
    <?php foreach ($categories as $categoria): ?>
        <li class="producte">
            <a href="#productes" class="enllac-categoria"
                data-categoria-id="<?php echo $categoria['id']; ?>"
                data-categoria-nom="<?php echo htmlspecialchars($categoria['nom']); ?>">
                <img src="<?php echo htmlspecialchars($categoria['imatge']); ?>" alt="">
                <h2><?php echo htmlspecialchars($categoria['nom']); ?></h2>
                <p class="preu"><?php echo htmlspecialchars($categoria['descripcio']); ?></p>
            </a>
        </li>
    <?php endforeach; ?>
</ul>