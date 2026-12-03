<?php

namespace Jugueteria\App\Controllers;

use Jugueteria\Core\Response;

class PagesController
{
    public function inicio(): void
    {
        Response::renderView('inicio');
    }

    public function unauthorized()
    {
        Response::renderView('unauthorized');
    }

    public function notFound()
    {
        Response::renderView('not-found');
    }
}