<?php

namespace Jugueteria\Core;

class Response
{
    public static function renderView(string $name, array $data = []): void
    {
        extract($data);

        $usuario = App::get('user');

        ob_start();
        require __DIR__ . '/../App/Views/' . $name . '.view.php';
        $mainContent = ob_get_clean();
        require __DIR__ . '/../App/Views/layout.view.php';
    }
}