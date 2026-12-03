<?php

namespace Jugueteria\Core;

use \PDO;
use \Exception;

class App
{
    private static array $container = [];

    public static function bind(string $key, mixed $value): void
    {
        static::$container[$key] = $value;
    }

    public static function get(string $key): mixed
    {
        if (!array_key_exists($key, static::$container)) {
            throw new Exception("No se ha encontrado la clave {$key} en el contenedor");
        }
        return static::$container[$key];
    }

    public static function getConnection(): PDO
    {
        return static::$container['connection'] ??= Connection::make();
    }
}