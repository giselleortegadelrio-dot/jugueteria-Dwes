<?php

use Jugueteria\Core\App;
use Jugueteria\Core\Request;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Core/bootstrap.php';
require_once __DIR__ . '/../src/Core/Request.php';

$router = App::get('router');
$router->direct(Request::uri(), Request::method());