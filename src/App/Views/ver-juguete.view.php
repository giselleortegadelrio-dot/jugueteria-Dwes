<h2>Ver juguete</h2>
<img src="<?= $juguete->getImagen() ? '/uploads/' . $juguete->getImagen() : '/img/sin-imagen.png' ?>"
     alt="<?= $juguete->getNombre() ?>">
<ul>
    <li>Nombre: <?= $juguete->getNombre() ?></li>
    <li>Descripción: <?= $juguete->getDescripcion() ?></li>
    <li>Precio: <?= number_format($juguete->getPrecio(), 2, ',', '.') ?> €</li>
    <li>Categoría: <?= $juguete->getCategoria() ?></li>
</ul>
