<section class="formulari">
    <h1>Iniciar sessió</h1>

    <?php if (!empty($errorLogin)): ?>
        <p class="avis avis-error"><?php echo htmlspecialchars($errorLogin); ?></p>
    <?php endif; ?>

    <form action="index.php?accio=login" method="post">
        <label for="email">Correu electrònic</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contrasenya</label>
        <input type="password" id="password" name="password" required value="<?php echo htmlspecialchars($emailLogin ?? ''); ?>">

        <button type="submit">Iniciar sessió</button>
    </form>

    <p>Encara no tens compte? <a href="index.php?accio=registre">Registra't</a></p>
</section>