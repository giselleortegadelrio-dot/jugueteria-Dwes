<?php

namespace Jugueteria\Core;

class Security
{
    public static function isUserGranted(string $role): bool
    {
        if ($role === 'ROLE_ANONIMO')
            return true;

        $usuario = App::get('user');
        if ($usuario === null)
            return false;

        $jerarquia = App::get('config')['security']['roles'];
        $nivelUsuario = $jerarquia[$usuario->getRole()] ?? 0;
        $nivelRuta = $jerarquia[$role] ?? PHP_INT_MAX;
        return $nivelUsuario >= $nivelRuta;
    }
}