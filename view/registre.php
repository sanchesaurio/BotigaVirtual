<section class="formulari">
    <h1>Crear un compte</h1>

    <form action="registre.php" method="post">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required pattern="[\p{L}· ]+" title="Només lletres i espais">

        <label for="email">Correu electrònic</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contrasenya</label>
        <input type="password" id="password" name="password" required pattern="[A-Za-z0-9]+" title="Només lletres i números, sense espais ni símbols">

        <label for="adreca">Adreça</label>
        <input type="text" id="adreca" name="adreca" required maxlength="30">

        <label for="poblacio">Població</label>
        <input type="text" id="poblacio" name="poblacio" required maxlength="30">

        <label for="cp">Codi postal</label>
        <input type="text" id="cp" name="cp" required pattern="\d{5}" inputmode="numeric" maxlength="5" title="5 dígits, per exemple 08201">

        <button type="submit">Crear el compte</button>
    </form>

    <p>Ja tens compte? <a href="login.html">Inicia sessió</a></p>
</section>