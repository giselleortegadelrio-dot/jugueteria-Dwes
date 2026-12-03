<?php

namespace Jugueteria\App\Helpers;

use GdImage;
use InvalidArgumentException;
use RuntimeException;

final class Imagen
{
    private GdImage $imagen;
    private int $ancho;
    private int $alto;

    public function __construct(private readonly string $archivo)
    {
        $info = getimagesize($archivo);

        if ($info === false) {
            throw new InvalidArgumentException("No es una imagen válida");
        }

        [$this->ancho, $this->alto] = $info;

        $imagen = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($archivo),
            IMAGETYPE_PNG => imagecreatefrompng($archivo),
            IMAGETYPE_GIF => imagecreatefromgif($archivo),
            IMAGETYPE_WEBP => imagecreatefromwebp($archivo),
            default => throw new InvalidArgumentException('Formato no soportado'),
        };

        if ($imagen === false) {
            throw new RuntimeException("No se pudo abrir la imagen {$archivo}");
        }

        $this->imagen = $imagen;
    }

    public function original(): void
    {
        header('Content-Type: image/jpeg');
        imagejpeg($this->imagen);
    }

    public function miniatura(int $anchoMax = 150, int $altoMax = 150): GdImage
    {
        // Calculamos la escala manteniendo la proporción
        $escala = min($anchoMax / $this->ancho, $altoMax / $this->alto, 1);

        $anchoDestino = max(1, (int) round($this->ancho * $escala));
        $altoDestino = max(1, (int) round($this->alto * $escala));

        $miniatura = imagecreatetruecolor($anchoDestino, $altoDestino);

        // Preservamos la transparencia
        imagealphablending($miniatura, false);
        imagesavealpha($miniatura, true);

        imagecopyresampled(
            $miniatura, $this->imagen,
            0, 0, 0, 0,
            $anchoDestino, $altoDestino,
            $this->ancho, $this->alto
        );

        return $miniatura;
    }

    public function guardarMiniatura(string $destino, int $anchoMax = 150, int $altoMax = 150): void
    {
        imagejpeg($this->miniatura($anchoMax, $altoMax), $destino, 85);
    }
}
