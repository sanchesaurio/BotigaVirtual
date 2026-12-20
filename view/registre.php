<section class="formulari">
    <h1>Crear un compte</h1>

    <?php if ($missatge !== ''): ?>
        <p class="avis <?php echo $registrat ? 'avis-ok' : 'avis-error'; ?>">
            <?php echo htmlspecialchars($missatge); ?>
        </p>
    <?php endif; ?>

    <?php if ($registrat): ?>
        <p><a href="index.php?accio=login">Inicia sessió</a></p>
    <?php else: ?>
        <form action="index.php?accio=registre" method="post">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required pattern="[\p{L}· ]+" title="Només lletres i espais">

            <label for="email">Correu electrònic</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Contrasenya</label>
            <input type="password" id="password" name="password" required pattern="[A-Za-z0-9]+" title="Només lletres i números, sense espais ni símbols">

            <label for="direccio">Adreça</label>
            <input type="text" id="adreca" name="direccio" required maxlength="30">

            <label for="poblacio">Població</label>
            <input type="text" id="poblacio" name="poblacio" required maxlength="30">

            <label for="codi_postal">Codi postal</label>
            <input type="text" id="codi_postal" name="codi_postal" required pattern="\d{5}" inputmode="numeric" maxlength="5" title="5 dígits, per exemple 08201">

            <button type="submit">Crear el compte</button>
        </form>

        <p>Ja tens compte? <a href="index.php?accio=login">Inicia sessió</a></p>
    <?php endif; ?>
</section>