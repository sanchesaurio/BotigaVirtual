<section class="formulari">
    <h1>El meu compte</h1>

    <?php if ($desat): ?>
        <p class="avis avis-ok">Canvis desats correctament.</p>
    <?php endif; ?>

    <?php if (!empty($errorsPerfil)): ?>
        <ul class="avis avis-error">
            <?php foreach ($errorsPerfil as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="foto-perfil">
        <?php if (!empty($usuari['imatge'])): ?>
            <img src="<?php echo htmlspecialchars($usuari['imatge']); ?>" alt="Foto de perfil">
        <?php else: ?>
            <span class="sense-foto"><?php echo htmlspecialchars(mb_substr($usuari['nom'], 0, 1)); ?></span>
        <?php endif; ?>
    </div>

    <form action="index.php?accio=compte" method="post" enctype="multipart/form-data">
        <label for="imatge">Foto de perfil</label>
        <input type="file" id="imatge" name="imatge" accept="image/jpeg,image/png,image/webp">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required
               pattern="[\p{L}· ]+" title="Només lletres i espais"
               value="<?php echo htmlspecialchars($usuari['nom']); ?>">

        <label for="email">Correu electrònic</label>
        <input type="email" id="email" readonly
               value="<?php echo htmlspecialchars($usuari['email']); ?>">

        <label for="direccio">Adreça</label>
        <input type="text" id="direccio" name="direccio" required maxlength="30"
               value="<?php echo htmlspecialchars($usuari['direccio']); ?>">

        <label for="poblacio">Població</label>
        <input type="text" id="poblacio" name="poblacio" required maxlength="30"
               value="<?php echo htmlspecialchars($usuari['poblacio']); ?>">

        <label for="codi_postal">Codi postal</label>
        <input type="text" id="codi_postal" name="codi_postal" required
               pattern="\d{5}" inputmode="numeric" maxlength="5"
               title="5 dígits, per exemple 08201"
               value="<?php echo htmlspecialchars($usuari['codi_postal']); ?>">

        <button type="submit">Desar els canvis</button>
    </form>
</section>