<?php if (!$comanda): ?>
    <h1>Comanda no trobada</h1>
    <p class="missatge">No hem trobat aquesta comanda. <a href="index.php">Torna a l'inici</a>.</p>
<?php else: ?>
    <h1>Gràcies per la teva compra!</h1>

    <p class="missatge">
        La comanda número <?php echo $comanda['id']; ?> s'ha desat correctament
        el <?php echo date('d/m/Y \a \l\e\s H:i', strtotime($comanda['data'])); ?>.
    </p>

    <table class="taula-cabas">
        <thead>
            <tr>
                <th>Pòster</th>
                <th>Preu</th>
                <th>Quantitat</th>
                <th>Import</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($linies as $linia): ?>
                <tr>
                    <td><?php echo htmlspecialchars($linia['nom']); ?></td>
                    <td><?php echo number_format($linia['preu'], 2, ',', '.'); ?> €</td>
                    <td><?php echo $linia['quantitat']; ?></td>
                    <td><?php echo number_format($linia['import'], 2, ',', '.'); ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total (<?php echo $comanda['quantitat']; ?> pòsters)</td>
                <td><?php echo number_format($comanda['preu'], 2, ',', '.'); ?> €</td>
            </tr>
        </tfoot>
    </table>

    <div class="accions-cabas">
        <a href="index.php?accio=categories" class="boto-comprar">Continuar comprant</a>
        <a href="index.php?accio=compres" class="boto-secundari">Les meves compres</a>
    </div>
<?php endif; ?>