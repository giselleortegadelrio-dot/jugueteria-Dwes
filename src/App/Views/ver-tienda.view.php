<h2>Ver tienda</h2>
<img src="<?= $tienda->getImagen() ? '/uploads/' . $tienda->getImagen() : '/img/sin-imagen.png' ?>"
     alt="<?= $tienda->getNombre() ?>">
<ul>
    <li>Nombre: <?= $tienda->getNombre() ?></li>
    <li>Dirección: <?= $tienda->getDireccion() ?></li>
</ul>
<a href="/tiendas">Volver al listado</a>