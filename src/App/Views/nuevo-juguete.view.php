<h2>Nuevo Juguete</h2>
<form action="/nuevo-juguete" method="POST" enctype="multipart/form-data">
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="text" name="descripcion" placeholder="Descripción">
    <input type="number" name="precio" step="0.01" min="0" placeholder="Precio">
    <select name="categoria">
        <?php foreach ($categorias as $categoria): ?>
            <option value="<?= $categoria->getId() ?>"><?= $categoria->getNombre() ?></option>
        <?php endforeach; ?>
    </select>
    <input type="hidden" name="MAX_FILE_SIZE" value="2097152">
    <label for="imagen">Imagen (JPG o PNG, máximo 2 MB):</label>
    <input type="file" name="imagen" id="imagen" accept="image/jpeg,image/png">
    <input type="submit" value="Nuevo" name="nuevo">
</form>
<?php if (isset($mensaje)): ?>
    <p class="errores"><?= $mensaje ?></p>
<?php endif; ?>
