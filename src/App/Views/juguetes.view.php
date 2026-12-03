<a href="/juguetes/nuevo">Nuevo</a>
<br>
<form action="/juguetes/filter" method="POST">
    <input type="text" name="text" placeholder="Search">
    <input type="submit" value="Search" name="search">
</form>
<table border="1" class="tarjetas">
    <tr>
        <th>ID</th><th>IMAGEN</th><th>NOMBRE</th><th>DESCRIPCIÓN</th><th>PRECIO</th><th>CATEGORÍA</th><th>OPERACIONES</th>
    </tr>
    <?php foreach ($juguetes as $juguete): ?>
        <tr>
            <td><?= $juguete->getId() ?></td>
            <td>
                <img src="<?= $juguete->getImagen() ? '/uploads/thumb_' . $juguete->getImagen() : '/img/sin-imagen.png' ?>"
                     alt="<?= $juguete->getNombre() ?>">
            </td>
            <td><a href="/juguetes/<?= $juguete->getId() ?>"><?= $juguete->getNombre() ?></a></td>
            <td><?= $juguete->getDescripcion() ?></td>
            <td><?= number_format($juguete->getPrecio(), 2, ',', '.') ?> €</td>
            <td><?= $juguete->getCategoria() ?></td>
            <td>
                <a href="/juguetes/<?= $juguete->getId() ?>/delete">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
