<?php

namespace Jugueteria\App\Repositories;

use Jugueteria\App\Entities\Categoria;
use Jugueteria\Core\QueryBuilder;

class CategoriaRepository extends QueryBuilder
{
    public function __construct(
        string $table = 'categoria',
        string $classEntity = Categoria::class,
    )
    {
        parent::__construct($table, $classEntity);
    }
}
