<?php

namespace Jugueteria\App\Helpers;

use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

class MyLogger
{
    private Logger $logger;

    public function __construct()
    {
        // create a log channel
        $this->logger = new Logger('Juguetes');
        $this->logger->pushHandler(new StreamHandler(__DIR__ . '/../../../logs/logs.log', Level::Warning));
    }

    public function logWarning(string $mensaje)
    {
        $this->logger->warning('Nuevo juguete creado');
    }
}
