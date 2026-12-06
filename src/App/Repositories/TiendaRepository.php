<?php

namespace Jugueteria\App\Repositories;

use Jugueteria\App\Entities\Tienda;
use Jugueteria\Core\QueryBuilder;

class TiendaRepository extends QueryBuilder
{
    public function __construct(
        string $table = 'tienda',
        string $classEntity = Tienda::class,
    )
    {
        parent::__construct($table, $classEntity);
    }
}