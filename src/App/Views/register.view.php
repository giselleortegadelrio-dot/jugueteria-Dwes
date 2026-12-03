<h2>Registro de usuario</h2>

<form action="/register" method="post">
    <label>username:</label>
    <input type="text" name="username"><br>
    <label>password:</label>
    <input type="password" name="password"><br>
    <label>Re-password</label>
    <input type="password" name="repassword"><br>
    <img src="/captcha" alt="Código de verificación"><br>
    <label>Código de la imagen:</label>
    <input type="text" name="captcha" autocomplete="off"><br>
    <input type="submit" value="Enviar">
</form>
<?php if (isset($errores) && !empty($errores)): ?>
    <div>
        <?php foreach ($errores as $error): ?>
            <p><?= $error ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>