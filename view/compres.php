<h1>Les meves compres</h1>

<?php if (empty($comandes)): ?>
    <p class="missatge">Encara no has fet cap compra. <a href="index.php?accio=categories">Mira els pòsters</a>.</p>
<?php else: ?>
    <?php foreach ($comandes as $comanda): ?>
        <article class="comanda">
            <h2>
                Comanda núm. <?php echo $comanda['id']; ?>
                <span class="comanda-data"><?php echo date('d/m/Y H:i', strtotime($comanda['data'])); ?></span>
            </h2>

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
                    <?php foreach ($liniesPerComanda[$comanda['id']] ?? [] as $linia): ?>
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
        </article>
    <?php endforeach; ?>
<?php endif; ?>