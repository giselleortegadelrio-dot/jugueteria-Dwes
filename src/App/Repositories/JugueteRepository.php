<?php

namespace Jugueteria\App\Repositories;

use Jugueteria\App\Entities\Juguete;
use Jugueteria\Core\QueryBuilder;

class JugueteRepository extends QueryBuilder
{
    public function __construct(
        string $table = 'juguete',
        string $classEntity = Juguete::class,
    )
    {
        parent::__construct($table, $classEntity);
    }
}
