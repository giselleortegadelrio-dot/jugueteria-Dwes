<?php

namespace Jugueteria\Core;
class Request
{
    public static function uri(): string
    {
// 1. Colapsamos las barras repetidas
        $ruta = preg_replace('#/+#', '/', $_SERVER['REQUEST_URI'] ?? '/') ?? '/';
// 2. Nos quedamos sólo con el path, sin querystring
// 3. Quitamos las barras de los extremos
        return trim((string)parse_url($ruta, PHP_URL_PATH), '/');
    }

    public static function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }
}