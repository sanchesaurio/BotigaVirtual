<?php if (!$producte): ?>
    <p class="missatge">Aquest pòster no existeix o ja no està disponible.</p>
<?php else: ?>
    <article class="detall">
        <img src="<?php echo htmlspecialchars($producte['imatge']); ?>"
             alt="<?php echo htmlspecialchars($producte['nom']); ?>">

        <div class="detall-info">
            <h2><?php echo htmlspecialchars($producte['nom']); ?></h2>
            <p class="preu"><?php echo number_format($producte['preu'], 2, ',', '.'); ?> €</p>

            <p class="descripcio"><?php echo htmlspecialchars($producte['descripcio']); ?></p>

            <form class="form-cistella">
                <input type="hidden" name="id" value="<?php echo $producte['id']; ?>">

                <div class="camp-quantitat">
                    <label for="quantitat">Quantitat</label>
                    <input type="number" id="quantitat" name="quantitat"
                           value="1" min="1" max="10" required>
                </div>

                <button type="submit">Afegir a la cistella</button>
            </form>
            <p class="missatge-cabas"></p>
        </div>
    </article>
<?php endif; ?>