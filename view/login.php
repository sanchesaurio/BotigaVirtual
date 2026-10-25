<section class="formulari">
    <h1>Iniciar sessió</h1>

    <form action="index.php?accio=login" method="post">
        <label for="email">Correu electrònic</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contrasenya</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Iniciar sessió</button>
    </form>

    <p>Encara no tens compte? <a href="index.php?accio=registre">Registra't</a></p>
</section>