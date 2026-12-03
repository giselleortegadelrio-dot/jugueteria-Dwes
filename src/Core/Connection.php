<?php

namespace Jugueteria\Core;

use \PDO;
use Jugueteria\Exceptions\BDException;
use \PDOException;

class Connection
{
    public static function make(): PDO
    {
        try {
            $config = require __DIR__ . '/../App/config.php';

            return new PDO(
                $config['database']['connection'],
                $config['database']['username'],
                $config['database']['password'],
                $config['database']['options']
            );
        } catch (PDOException $e) {
            throw new BDException($e->getMessage());
        }
    }
}