<?php

return [
    'database' => [
        'name' => 'jugueteria',
        'username' => 'dwes',
        'password' => 'dwes',
        'connection' => 'mysql:host=jugueteria.local;dbname=jugueteria;charset=utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ],
    ],
    'security' => [
        'roles' => [
            'ROLE_ADMIN' => 3,
            'ROLE_USER' => 2,
            'ROLE_ANONIMO' => 1,
        ],
    ],
];
