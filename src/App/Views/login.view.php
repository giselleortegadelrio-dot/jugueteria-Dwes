<h1>Iniciar sesión</h1>
<?php if (isset($errores) && $errores !== []): ?>
    <ul class="errores">
        <?php foreach ($errores as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<form action="/check-login" method="post" autocomplete="on">
    <label for="usuario">Usuario</label>
    <input type="text" id="usuario" name="username" required
           autocomplete="username"
           value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required
           autocomplete="current-password">
    <button type="submit">Entrar</button>
</form>