<?php

namespace Jugueteria\App\Helpers;

use GdImage;

class Captcha
{
    // Sin I, O, 0 ni 1 porque se confunden
    private const ALFABETO = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const FUENTE = __DIR__ . '/../recursos/DejaVuSans-Bold.ttf';
    private const FONDO = __DIR__ . '/../recursos/textura.png';
    private const MARGEN = 15;

    private function generarCodigo(): string
    {
        $codigo = '';
        for ($i = 0, $n = random_int(5, 8); $i < $n; $i++) {
            $codigo .= self::ALFABETO[random_int(0, strlen(self::ALFABETO) - 1)];
        }
        return $codigo;
    }

    private function dibujarFondo(GdImage $imagen, int $ancho, int $alto): void
    {
        $textura = imagecreatefrompng(self::FONDO);
        imagecopyresampled(
            $imagen, $textura,
            0, 0, 0, 0,
            $ancho, $alto,
            imagesx($textura), imagesy($textura)
        );
    }

    private function dibujarLineas(GdImage $imagen, int $ancho, int $alto, int $tamano): void
    {
        [$numero, $grosor] = $tamano > 35 ? [6, 3] : [8, 2];
        $color = imagecolorallocate($imagen, 120, 120, 120);
        imagesetthickness($imagen, $grosor);

        // Cada línea va de arriba abajo, con distinta inclinación
        for ($i = 0; $i < $numero; $i++) {
            imageline($imagen, random_int(0, $ancho), 0, random_int(0, $ancho), $alto, $color);
        }
    }

    public function mostrar(): void
    {
        $codigo = $this->generarCodigo();
        $_SESSION['captcha'] = $codigo;

        // El lienzo se calcula a partir de la fuente y el texto
        $tamano = random_int(30, 40);
        $caja = imagettfbbox($tamano, 0, self::FUENTE, $codigo);
        $ancho = abs($caja[2] - $caja[0]) + 2 * self::MARGEN;
        $alto = abs($caja[7] - $caja[1]) + 2 * self::MARGEN;

        $imagen = imagecreatetruecolor($ancho, $alto);
        $this->dibujarFondo($imagen, $ancho, $alto);
        $this->dibujarLineas($imagen, $ancho, $alto, $tamano);

        // El texto se dibuja al final
        $color = imagecolorallocate($imagen, 25, 35, 80);
        imagettftext(
            $imagen, $tamano, 0,
            self::MARGEN - $caja[0], self::MARGEN - $caja[7],
            $color, self::FUENTE, $codigo
        );

        header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        imagepng($imagen);
    }

    public static function comprobar(string $codigo): bool
    {
        // Sin isset, hash_equals('', '') daría por bueno un envío vacío
        $correcto = isset($_SESSION['captcha'])
            && hash_equals($_SESSION['captcha'], strtoupper(trim($codigo)));
        unset($_SESSION['captcha']);

        return $correcto;
    }
}
