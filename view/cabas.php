<h1>El meu cabàs</h1>

<?php if (empty($linies)): ?>
    <p class="missatge">El cabàs és buit. <a href="index.php?accio=categories">Mira els pòsters</a>.</p>
<?php else: ?>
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
                    <td class="cabas-producte">
                        <img src="<?php echo htmlspecialchars($linia['imatge']); ?>" alt="">
                        <?php echo htmlspecialchars($linia['nom']); ?>
                    </td>
                    <td><?php echo number_format($linia['preu'], 2, ',', '.'); ?> €</td>
                    <td><?php echo $linia['quantitat']; ?></td>
                    <td><?php echo number_format($linia['subtotal'], 2, ',', '.'); ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Total (<?php echo $resum['quantitat']; ?> pòsters)</td>
                <td><?php echo number_format($resum['total'], 2, ',', '.'); ?> €</td>
            </tr>
        </tfoot>
    </table>

    <button type="button" class="boto-comprar">Finalitzar la compra</button>
<?php endif; ?>