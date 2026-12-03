<?php

// Genera las miniaturas de las fotos de ejemplo. Se ejecuta desde la terminal, una vez.
require __DIR__ . '/vendor/autoload.php';

use Jugueteria\App\Helpers\Imagen;

$fotos = glob(__DIR__ . '/public/uploads/ejemplo_*.jpg');

if (empty($fotos)) {
    echo "No hay fotos ejemplo_*.jpg en public/uploads" . PHP_EOL;
}

foreach ($fotos as $foto) {
    if (mime_content_type($foto) !== 'image/jpeg') {
        echo basename($foto) . " no es un JPG de verdad: " . mime_content_type($foto) . PHP_EOL;
        continue;
    }
    $destino = dirname($foto) . '/thumb_' . basename($foto);
    $imagen = new Imagen($foto);
    $imagen->guardarMiniatura($destino);
    echo "Creada " . basename($destino) . PHP_EOL;
}
