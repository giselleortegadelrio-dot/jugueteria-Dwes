<?php

namespace Jugueteria\App\Repositories;

use Jugueteria\App\Entities\Usuario;
use Jugueteria\Core\QueryBuilder;


class UsuarioRepository extends QueryBuilder
{
    public function __construct(
        string $table = 'usuario',
        string $classEntity = Usuario::class,
    )
    {
        parent::__construct($table, $classEntity);
    }
}