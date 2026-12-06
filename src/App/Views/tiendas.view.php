<h2>Tiendas</h2>
<a href="/tiendas/nuevo">Nueva tienda</a>
<br>
<form action="/tiendas/filter" method="POST">
    <input type="text" name="text" placeholder="Buscar por nombre">
    <input type="submit" value="Search" name="search">
</form>
<table border="1">
    <tr>
        <th>ID</th><th>IMAGEN</th><th>NOMBRE</th><th>DIRECCIÓN</th><th>OPERACIONES</th>
    </tr>
    <?php foreach ($tiendas as $tienda): ?>
        <tr>
            <td><?= $tienda->getId() ?></td>
            <td>
                <img src="<?= $tienda->getImagen() ? '/uploads/thumb_' . $tienda->getImagen() : '/img/sin-imagen.png' ?>"
                     alt="<?= $tienda->getNombre() ?>" width="80">
            </td>
            <td><a href="/tiendas/<?= $tienda->getId() ?>"><?= $tienda->getNombre() ?></a></td>
            <td><?= $tienda->getDireccion() ?></td>
            <td>
                <a href="/tiendas/<?= $tienda->getId() ?>">Ver</a>
                <a href="/tiendas">Editar</a>
                <?php if ($usuario->getRole() === 'ROLE_ADMIN'): ?>
                    <a href="/tiendas/<?= $tienda->getId() ?>/delete">Eliminar</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>