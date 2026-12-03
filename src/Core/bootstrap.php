<?php

// core/bootstrap.php
use Jugueteria\App\Repositories\UsuarioRepository;
use Jugueteria\Core\App;
use Jugueteria\Core\Router;

session_start();

require __DIR__ . '/App.php';
require __DIR__ . '/Router.php';

$usuario = null;
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
    $usuarioRepository = new UsuarioRepository();
    $usuario = $usuarioRepository->find((int)$_SESSION['usuario']);
}

App::bind('user', $usuario);
App::bind('config', require __DIR__ . '/../App/config.php');
App::bind('router', Router::load(__DIR__ . '/../App/routes.php'));