<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juguetería</title>
    <link rel="stylesheet" href="/css/estilos.css">
</head>
<body>
<header>
    <h1>Juguetería</h1>
</header>
    <nav>
        <ul>
            <li><a href="/">Inicio</a></li>
            <li><a href="/juguetes">Juguetes</a></li>
            <?php if ($usuario !== null): ?>
                <li><a href="/tiendas">Tiendas</a></li>
                <li><a href="/logout">Salir (<?= htmlspecialchars($usuario->getUsername(), ENT_QUOTES,
                                'UTF-8') ?>)</a></li>
            <?php else: ?>
                <li><a href="/login">Login</a></li>
                <li><a href="/register">Registro</a></li>
            <?php endif; ?>
        </ul>
    </nav>
<main>
    <?= $mainContent ?>
</main>
<footer>
    Juguetería DWES
</footer>
</body>
</html>
