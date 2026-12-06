<h2>Nueva Tienda</h2>
<form action="/nueva-tienda" method="POST" enctype="multipart/form-data">
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="text" name="direccion" placeholder="Dirección">
    <input type="hidden" name="MAX_FILE_SIZE" value="2097152">
    <label for="imagen">Imagen (JPG o PNG, máximo 2 MB):</label>
    <input type="file" name="imagen" id="imagen" accept="image/jpeg,image/png">
    <input type="submit" value="Nuevo" name="nuevo">
</form>
<?php if (isset($mensaje)): ?>
    <p class="errores"><?= $mensaje ?></p>
<?php endif; ?>