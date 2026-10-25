<?php if (empty($productes)): ?>
    <p class="missatge">Aquesta categoria encara no té pòsters.</p>
<?php else: ?>
    <ul class="graella">
        <?php foreach ($productes as $producte): ?>
            <li class="producte">
                <img src="<?php echo htmlspecialchars($producte['imatge']); ?>"
                     alt="<?php echo htmlspecialchars($producte['nom']); ?>">
                <h3><?php echo htmlspecialchars($producte['nom']); ?></h3>
                <p class="preu"><?php echo number_format($producte['preu'], 2, ',', '.'); ?> €</p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>